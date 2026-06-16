# Test Plan
## ITI Project Manager

### 1. Test Strategy
- Type: Manual testing
- Environment: XAMPP local, production server
- Browsers: Chrome, Firefox, Safari (mobile + desktop)

### 2. Test Cases

#### 2.1 Authentication
| ID | Test Case | Expected | Status |
|----|-----------|----------|--------|
| TC-AUTH-01 | Login with valid credentials | Redirect to dashboard | |
| TC-AUTH-02 | Login with invalid password | Show error message | |
| TC-AUTH-03 | Session timeout after 2 hours | Redirect to login | |
| TC-AUTH-04 | CSRF token validation | Reject invalid token | |

#### 2.2 Dashboard
| ID | Test Case | Expected | Status |
|----|-----------|----------|--------|
| TC-DASH-01 | KPI numbers match DB | Correct values | |
| TC-DASH-02 | Charts render properly | No JS errors | |
| TC-DASH-03 | Mobile hero displays | Greeting + CTA | |

#### 2.3 Projects
| ID | Test Case | Expected | Status |
|----|-----------|----------|--------|
| TC-PROJ-01 | Create new project | Project created | |
| TC-PROJ-02 | Edit project | Changes saved | |
| TC-PROJ-03 | Archive project | Status = archived | |
| TC-PROJ-04 | Add member | Member added | |

#### 2.4 Tasks
| ID | Test Case | Expected | Status |
|----|-----------|----------|--------|
| TC-TASK-01 | Create task | Task created | |
| TC-TASK-02 | Submit with file | Submission saved | |
| TC-TASK-03 | Approve submission | Status = approved | |
| TC-TASK-04 | Reject submission | Status = rejected | |

### 3. Mobile Testing
| ID | Test Case | Expected | Status |
|----|-----------|----------|--------|
| TC-MOB-01 | Bottom nav visible | 5 items displayed | |
| TC-MOB-02 | Drawer opens | Menu slides in | |
| TC-MOB-03 | Cards responsive | Full width, no overflow | |
| TC-MOB-04 | Forms usable | Inputs min-height 44px | |

### 4. Security Testing
| ID | Test Case | Expected | Status |
|----|-----------|----------|--------|
| TC-SEC-01 | SQL injection | Query rejected | |
| TC-SEC-02 | XSS in input | Output escaped | |
| TC-SEC-03 | CSRF bypass | Request rejected | |
| TC-SEC-04 | Unauthorized access | Redirect to login | |

### 5. Bug Tracking
| Bug ID | Description | Severity | Status |
|--------|-------------|----------|--------|
| | | | |
