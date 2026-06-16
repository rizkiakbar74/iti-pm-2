# Software Design Document
## ITI Project Manager

### 1. Architecture Overview
- Pattern: Page-based MVC (simplified)
- Routing: index.php?page=X → pages/X.php
- Controllers: actions/*.php (standalone)
- Views: pages/*.php + actions/views/*.php

### 2. Component Design
#### 2.1 Frontend Components
- Mobile Header (global-mobile-header)
- Mobile Bottom Nav (global-mobile-bottom)
- Mobile Drawer (mobile-navigation-drawer)
- Dashboard Hero (mobile-dashboard-hero)
- KPI Cards
- Data Tables
- Form Modals

#### 2.2 Backend Components
- Auth System (includes/auth.php)
- Helper Functions (includes/functions.php)
- Database Layer (config/database.php)

### 3. Data Flow
1. User Request → index.php
2. Auth Check → includes/auth.php
3. Route → pages/{page}.php
4. Query → config/database.php
5. Render → HTML + CSS + JS
6. Response → Browser

### 4. CSS Architecture
- Inline styles: header.php (mobile components)
- External CSS: Per-page files (deadline.css, notification.css, etc.)
- Theme: theme-unified.css (variables, global rules)
- UI Set: ui-set-3.css, ui-set-additional.css

### 5. Security Design
- Session-based authentication
- CSRF token per session
- Role-based access control
- Output escaping (e() function)
- Prepared statements for SQL
