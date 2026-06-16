# Panduan Deploy ke Vercel

## Overview

**Penting:** Vercel TIDAK mendukung PHP native secara langsung. Vercel hanya mendukung framework JavaScript/TypeScript seperti Next.js, Nuxt.js, Remix, Astro, dan lainnya.

## Mengapa Vercel Tidak Cocok untuk Project Ini?

ITI Project Manager dibangun dengan **PHP native + MySQL**, yang memiliki kendala berikut di Vercel:

1. **Tidak ada PHP runtime** - Vercel serverless functions hanya mendukung Node.js, Go, Python
2. **Tidak ada persistent filesystem** - File upload dan session tidak bisa disimpan secara permanen
3. **Database tidak persistent** - Vercel Postgres tersedia, tapi membutuhkan rewrite total
4. **Cost tinggi** - Migrasi ke stack baru membutuhkan waktu dan biaya signifikan

## Rekomendasi

### Untuk PHP Project (ITI Project Manager)

**Gunakan salah satu opsi berikut:**

| Opsi | Kelebihan | Kekurangan |
|------|-----------|------------|
| **Shared Hosting (Hostinger, Niagahoster)** | Murah, mudah setup, support PHP | Limited resources |
| **VPS (DigitalOcean, Linode, Vultr)** | Full control, scalable | Perlu manage sendiri |
| **Railway / Render** | Support PHP, auto deploy | Biaya lebih tinggi |
| **Cloudways** | Managed hosting, support PHP | Premium pricing |

### Alternatif: Frontend di Vercel + Backend Terpisah

Jika ingin menggunakan Vercel untuk frontend:

1. **Frontend** (Vercel): Dashboard/admin panel dengan Next.js
2. **Backend** (VPS/Shared Hosting): API PHP yang sudah ada
3. **Database**: Di server backend

```
[User] → [Vercel: Next.js Frontend] → [VPS: PHP API + MySQL]
```

## Jika Tetap Ingin Vercel (Full Rewrite)

> **Catatan:** Ini membutuhkan rewrite total project dan TIDAK direkomendasikan.

### Arsitektur yang Dibutuhkan

```
itipm/
├── app/                    # Next.js App Router
│   ├── api/               # API Routes (menggantikan PHP)
│   │   ├── auth/
│   │   ├── tasks/
│   │   ├── projects/
│   │   └── users/
│   ├── dashboard/
│   ├── login/
│   └── layout.tsx
├── components/
├── lib/
│   ├── db.ts              # Database connection
│   └── auth.ts            # Auth utilities
├── prisma/                # Database schema (Prisma ORM)
│   └── schema.prisma
└── package.json
```

### Langkah Migrasi ke Vercel

#### 1. Setup Next.js Project

```bash
npx create-next-app@latest itipm-next --typescript --tailwind --app
cd itipm-next
```

#### 2. Setup Database (Prisma + PlanetScale/Vercel Postgres)

```prisma
// prisma/schema.prisma
generator client {
  provider = "prisma-client-js"
}

datasource db {
  provider = "mysql" // atau "postgresql"
  url      = env("DATABASE_URL")
}

model User {
  id        Int      @id @default(autoincrement())
  username  String   @unique
  password  String
  name      String
  role      String   @default("user")
  createdAt DateTime @default(now())
  tasks     Task[]
}

model Project {
  id          Int      @id @default(autoincrement())
  name        String
  description String?
  status      String   @default("active")
  createdAt   DateTime @default(now())
  tasks       Task[]
}

model Task {
  id          Int      @id @default(autoincrement())
  title       String
  description String?
  status      String   @default("pending")
  priority    String   @default("medium")
  projectId   Int
  project     Project  @relation(fields: [projectId], references: [id])
  userId      Int?
  user        User?    @relation(fields: [userId], references: [id])
  dueDate     DateTime?
  createdAt   DateTime @default(now())
  updatedAt   DateTime @updatedAt
}
```

#### 3. Setup API Routes

```typescript
// app/api/auth/login/route.ts
import { NextResponse } from 'next/server';
import { PrismaClient } from '@prisma/client';
import bcrypt from 'bcryptjs';

const prisma = new PrismaClient();

export async function POST(request: Request) {
  const { username, password } = await request.json();

  const user = await prisma.user.findUnique({
    where: { username }
  });

  if (!user || !(await bcrypt.compare(password, user.password))) {
    return NextResponse.json(
      { error: 'Invalid credentials' },
      { status: 401 }
    );
  }

  return NextResponse.json({
    id: user.id,
    username: user.username,
    name: user.name,
    role: user.role
  });
}
```

#### 4. Deploy ke Vercel

```bash
# Install Vercel CLI
npm i -g vercel

# Login
vercel login

# Deploy
vercel

# Set environment variables
vercel env add DATABASE_URL
vercel env add NEXTAUTH_SECRET
```

#### 5. Database Migration

```bash
npx prisma migrate dev
npx prisma db push
```

### Environment Variables

```env
# .env.local
DATABASE_URL="mysql://user:password@host:3306/itipm_db"
NEXTAUTH_SECRET="your-secret-key-here"
NEXTAUTH_URL="https://your-app.vercel.app"
```

## Kesimpulan

| Aspek | PHP Native (Sekarang) | Next.js + Vercel |
|-------|----------------------|------------------|
| **Kemudahan Setup** | Mudah | Kompleks |
| **Biaya** | Murah (shared hosting) | Lebih mahal |
| **Maintenance** | Minimal | Perlu maintain Node.js |
| **Performance** | Cukup | Sangat baik |
| **Scalability** | Terbatas | Sangat baik |
| **Waktu Migrasi** | - | 2-4 minggu |

**Rekomendasi final:** Pertahankan PHP native dan deploy ke shared hosting atau VPS. Migrasi ke Vercel hanya worth it jika ada rencana scale besar-besaran atau fitur real-time yang membutuhkan WebSocket.
