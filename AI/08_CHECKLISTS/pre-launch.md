# Pre-Launch Checklist
## ITI Project Manager

### Code Quality
- [ ] Remove all console.log / var_dump / die()
- [ ] Remove dead code (unused functions, commented code)
- [ ] Check for hardcoded values (use config/constants instead)
- [ ] Verify error handling (no blank pages)
- [ ] Test all CRUD operations

### Security
- [ ] CSRF tokens on all forms
- [ ] Input validation on all endpoints
- [ ] Output escaping (e() function)
- [ ] SQL injection prevention (prepared statements)
- [ ] File upload security (type checking, size limit)
- [ ] Session configuration (httponly, secure)
- [ ] Security headers (X-Frame-Options, etc.)
- [ ] No sensitive data in error messages

### Database
- [ ] Schema matches code (no missing columns)
- [ ] Seed data ready (demo accounts)
- [ ] Backup created
- [ ] Indexes optimized
- [ ] No direct SQL concatenation

### Performance
- [ ] CSS files optimized
- [ ] Images compressed
- [ ] No unnecessary DB queries
- [ ] Pagination implemented
- [ ] Loading states for slow operations

### Mobile
- [ ] Bottom nav visible on all pages
- [ ] Header sticky on all pages
- [ ] Cards responsive (no horizontal scroll)
- [ ] Forms usable (min-height 44px)
- [ ] Touch targets adequate
- [ ] Drawer menu functional

### Desktop
- [ ] Sidebar visible and functional
- [ ] Tables readable
- [ ] Forms usable
- [ ] Charts render properly
- [ ] Export functions work

### Cross-Browser
- [ ] Chrome desktop
- [ ] Firefox desktop
- [ ] Safari desktop
- [ ] Chrome mobile (Android)
- [ ] Safari mobile (iOS)

### Documentation
- [ ] README updated
- [ ] Database schema documented
- [ ] API endpoints documented (if any)
- [ ] Deployment guide ready

### Backup
- [ ] Full backup before launch
- [ ] Backup tested (restore works)
- [ ] Backup schedule defined
