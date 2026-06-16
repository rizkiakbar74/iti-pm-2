# Software Requirement Specification
## ITI Project Manager

### 1. Introduction
- Purpose: Document functional and non-functional requirements
- Scope: Web-based project management system for ITI

### 2. Functional Requirements
#### 2.1 Authentication
- FR-AUTH-01: User can login with email + password
- FR-AUTH-02: Session expires after 2 hours idle
- FR-AUTH-03: CSRF token required for all POST requests

#### 2.2 Dashboard
- FR-DASH-01: Display KPI cards (projects, tasks, deadlines)
- FR-DASH-02: Show recent projects and upcoming tasks
- FR-DASH-03: Display charts (progress, status distribution)

#### 2.3 Projects
- FR-PROJ-01: Create new project
- FR-PROJ-02: Edit project details
- FR-PROJ-03: Archive project
- FR-PROJ-04: Add/remove project members

#### 2.4 Tasks
- FR-TASK-01: Create task within project
- FR-TASK-02: Assign task to user
- FR-TASK-03: Submit task with proof
- FR-TASK-04: Review and approve/reject submission

### 3. Non-Functional Requirements
- NFR-SEC-01: All passwords hashed with bcrypt
- NFR-SEC-02: SQL injection prevention via prepared statements
- NFR-SEC-03: XSS prevention via output escaping
- NFR-PERF-01: Page load < 3 seconds
- NFR-USAB-01: Mobile responsive (320px - 1920px)
- NFR-USAB-02: Touch targets min 44px

### 4. Data Requirements
[Refer to database schema]

### 5. Interface Requirements
- Web browser (Chrome, Firefox, Safari)
- Mobile browser support
- Minimum viewport: 320px
