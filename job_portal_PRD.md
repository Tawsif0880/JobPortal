# Product Requirements Document — Job Portal

**Version:** 1.0  
**Stack:** PHP 8.x · MySQL · MVC (no framework) · Plain CSS · Vanilla JS (XMLHttpRequest) · XAMPP  
**Environment:** Local development via XAMPP (Apache + MySQL)  
**Auth:** PHP Sessions with role-based access control  
**Version Control:** Git — feature branches + Pull Requests  

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Tech Stack](#2-tech-stack)
3. [User Roles](#3-user-roles)
4. [Database Schema](#4-database-schema)
5. [File & Folder Structure](#5-file--folder-structure)
6. [Core Architecture](#6-core-architecture)
7. [Feature Specifications by Role](#7-feature-specifications-by-role)
8. [AJAX Requirements](#8-ajax-requirements)
9. [Security & Validation Requirements](#9-security--validation-requirements)
10. [Development Phases & Build Order](#10-development-phases--build-order)
11. [Git Workflow](#11-git-workflow)
12. [Acceptance Criteria](#12-acceptance-criteria)

---

## 1. Project Overview

A multi-role job portal web application where Job Seekers can find and apply for jobs, Employers can post and manage listings, Recruiters can headhunt candidates on behalf of client companies, and an Admin manages the entire platform. The application runs locally via XAMPP and requires no external framework — pure PHP MVC, plain CSS, and vanilla JavaScript with XMLHttpRequest for AJAX features.

### Goals

- Implement four fully isolated role dashboards with session-guarded routes
- Support the full job lifecycle: post → apply → review → hire
- Include at least one AJAX-powered feature per role
- All SQL queries must use prepared statements — zero raw `$_POST` in SQL
- Project must clone and run on a fresh XAMPP installation by importing `schema.sql`

---

## 2. Tech Stack

| Layer | Technology |
|---|---|
| Server-side | PHP 8.x |
| Database | MySQL via `mysqli` + prepared statements |
| Frontend | Plain HTML5 + CSS3 |
| JS / AJAX | Vanilla JS — `XMLHttpRequest` only (no fetch, no jQuery) |
| Local Server | XAMPP (Apache + MySQL) |
| Architecture | MVC — `app/controllers/`, `app/models/`, `app/views/` |
| Auth | PHP Sessions with role-based access (`$_SESSION['role']`) |
| Version Control | Git CLI — feature branches + PRs, never push directly to `main` |

---

## 3. User Roles

| Role | Registration Flow | Dashboard Route |
|---|---|---|
| Job Seeker | Register → immediate access | `/seeker/dashboard` |
| Employer | Register → pending → admin approves → login | `/employer/dashboard` |
| Recruiter | Register → pending → admin approves → login | `/recruiter/dashboard` |
| Admin | Pre-seeded in DB (no self-registration) | `/admin/dashboard` |

**Role isolation is strictly enforced.** Every protected controller method must call `$this->requireRole('role_name')` as its first line. No role may access another role's routes.

---

## 4. Database Schema

All tables share one MySQL database. Run `sql/schema.sql` on a fresh DB before starting. Seed files exist per role.

```sql
-- USERS
CREATE TABLE users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100)  NOT NULL,
  email         VARCHAR(150)  NOT NULL UNIQUE,
  password_hash VARCHAR(255)  NOT NULL,
  phone         VARCHAR(20),
  role          ENUM('seeker','employer','recruiter','admin') NOT NULL,
  profile_pic   VARCHAR(255),
  is_active     TINYINT(1)    DEFAULT 1,
  is_verified   TINYINT(1)    DEFAULT 0,
  created_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- SEEKER PROFILE
CREATE TABLE seeker_profiles (
  id                 INT AUTO_INCREMENT PRIMARY KEY,
  user_id            INT NOT NULL,
  headline           VARCHAR(200),
  summary            TEXT,
  skills             TEXT,
  years_experience   INT,
  education_level    VARCHAR(100),
  current_salary     DECIMAL(12,2),
  expected_salary    DECIMAL(12,2),
  preferred_location VARCHAR(150),
  resume_path        VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- EMPLOYER PROFILE
CREATE TABLE employer_profiles (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  user_id      INT NOT NULL,
  company_name VARCHAR(150),
  industry     VARCHAR(100),
  company_size VARCHAR(50),
  description  TEXT,
  website      VARCHAR(255),
  address      TEXT,
  logo_path    VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- RECRUITER PROFILE
CREATE TABLE recruiter_profiles (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT NOT NULL,
  agency_name    VARCHAR(150),
  specialization VARCHAR(150),
  description    TEXT,
  website        VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- RECRUITER → CLIENT COMPANIES
CREATE TABLE recruiter_clients (
  id                    INT AUTO_INCREMENT PRIMARY KEY,
  recruiter_id          INT NOT NULL,
  employer_id           INT,
  company_name_override VARCHAR(150),
  added_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (recruiter_id) REFERENCES users(id),
  FOREIGN KEY (employer_id)  REFERENCES users(id)
);

-- CATEGORIES
CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  description TEXT
);

-- JOBS
CREATE TABLE jobs (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  employer_id      INT NOT NULL,
  recruiter_id     INT,
  category_id      INT NOT NULL,
  title            VARCHAR(200) NOT NULL,
  description      TEXT,
  requirements     TEXT,
  benefits         TEXT,
  salary_min       DECIMAL(12,2),
  salary_max       DECIMAL(12,2),
  location         VARCHAR(150),
  job_type         ENUM('full-time','part-time','remote','contract'),
  experience_level ENUM('entry','mid','senior'),
  deadline         DATE,
  status           ENUM('active','closed','draft') DEFAULT 'draft',
  is_featured      TINYINT(1) DEFAULT 0,
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employer_id)  REFERENCES users(id),
  FOREIGN KEY (recruiter_id) REFERENCES users(id),
  FOREIGN KEY (category_id)  REFERENCES categories(id)
);

-- APPLICATIONS
CREATE TABLE applications (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  job_id       INT NOT NULL,
  seeker_id    INT NOT NULL,
  recruiter_id INT,
  cover_letter TEXT,
  resume_path  VARCHAR(255),
  status       ENUM('submitted','reviewed','shortlisted','interview','rejected','withdrawn') DEFAULT 'submitted',
  applied_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_id)       REFERENCES jobs(id),
  FOREIGN KEY (seeker_id)    REFERENCES users(id),
  FOREIGN KEY (recruiter_id) REFERENCES users(id)
);

-- SAVED JOBS
CREATE TABLE saved_jobs (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id  INT NOT NULL,
  job_id   INT NOT NULL,
  saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (job_id)  REFERENCES jobs(id)
);

-- JOB ALERTS
CREATE TABLE job_alerts (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  seeker_id   INT NOT NULL,
  keyword     VARCHAR(150),
  category_id INT,
  location    VARCHAR(150),
  job_type    ENUM('full-time','part-time','remote','contract'),
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (seeker_id)   REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- RECRUITER OUTREACH
CREATE TABLE recruiter_outreach (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  recruiter_id INT NOT NULL,
  seeker_id    INT NOT NULL,
  job_id       INT,
  message      TEXT,
  status       ENUM('sent','read','responded') DEFAULT 'sent',
  sent_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (recruiter_id) REFERENCES users(id),
  FOREIGN KEY (seeker_id)    REFERENCES users(id),
  FOREIGN KEY (job_id)       REFERENCES jobs(id)
);

-- MESSAGES
CREATE TABLE messages (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  sender_id      INT NOT NULL,
  recipient_id   INT NOT NULL,
  application_id INT,
  body           TEXT,
  sent_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  is_read        TINYINT(1) DEFAULT 0,
  FOREIGN KEY (sender_id)      REFERENCES users(id),
  FOREIGN KEY (recipient_id)   REFERENCES users(id),
  FOREIGN KEY (application_id) REFERENCES applications(id)
);

-- COMPLAINTS
CREATE TABLE complaints (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  submitter_id INT NOT NULL,
  subject_id   INT NOT NULL,
  description  TEXT,
  status       ENUM('open','resolved') DEFAULT 'open',
  admin_note   TEXT,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (submitter_id) REFERENCES users(id),
  FOREIGN KEY (subject_id)   REFERENCES users(id)
);
```

**Seed files required:**
- `sql/seed_seeker.sql`
- `sql/seed_employer.sql`
- `sql/seed_recruiter.sql`
- `sql/seed_admin.sql` — must include a pre-seeded admin user

---

## 5. File & Folder Structure

> No separate `api/` folder. AJAX and page requests hit the **same controller methods**. The controller detects `X-Requested-With: XMLHttpRequest` and returns JSON or renders HTML accordingly.

```
job-portal/
│
├── index.php                         ← Front controller (routes all requests)
├── .htaccess                         ← Rewrite all requests → index.php
│
├── config/
│   └── db.php                        ← mysqli singleton connection
│
├── core/
│   ├── Router.php                    ← Maps URL segments to controller + method
│   ├── Controller.php                ← Base: render(), isAjax(), json(), requireRole()
│   └── Model.php                     ← Base: DB helpers, prepared query runner
│
├── app/
│   ├── controllers/
│   │   ├── AuthController.php        ← register, login, logout (all roles)
│   │   ├── SeekerController.php
│   │   ├── EmployerController.php
│   │   ├── RecruiterController.php
│   │   └── AdminController.php
│   │
│   ├── models/
│   │   ├── User.php
│   │   ├── SeekerProfile.php
│   │   ├── EmployerProfile.php
│   │   ├── RecruiterProfile.php
│   │   ├── RecruiterClient.php
│   │   ├── Category.php
│   │   ├── Job.php                   ← CRUD, search, filter
│   │   ├── Application.php
│   │   ├── SavedJob.php
│   │   ├── JobAlert.php
│   │   ├── RecruiterOutreach.php
│   │   ├── Message.php
│   │   └── Complaint.php
│   │
│   └── views/
│       ├── layouts/
│       │   ├── header.php
│       │   └── footer.php
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php          ← Role selector dropdown
│       ├── seeker/
│       │   ├── dashboard.php
│       │   ├── profile_edit.php
│       │   ├── jobs_browse.php       ← Filter form + AJAX results target div
│       │   ├── job_detail.php
│       │   ├── applications.php
│       │   ├── bookmarks.php
│       │   ├── alerts.php
│       │   └── messages.php
│       ├── employer/
│       │   ├── dashboard.php
│       │   ├── profile_edit.php
│       │   ├── jobs_list.php         ← AJAX status toggle button
│       │   ├── job_form.php
│       │   ├── applicants_list.php   ← AJAX status dropdown
│       │   ├── applicant_view.php
│       │   ├── shortlisted.php
│       │   ├── analytics.php
│       │   └── messages.php
│       ├── recruiter/
│       │   ├── dashboard.php
│       │   ├── profile_edit.php
│       │   ├── clients.php
│       │   ├── jobs_list.php
│       │   ├── job_form.php
│       │   ├── candidate_search.php  ← AJAX search results target div
│       │   ├── outreach.php
│       │   ├── pipeline.php
│       │   └── analytics.php
│       └── admin/
│           ├── dashboard.php
│           ├── employers.php
│           ├── recruiters.php
│           ├── seekers.php
│           ├── categories.php
│           ├── jobs.php              ← AJAX featured toggle
│           ├── complaints.php
│           └── analytics.php
│
├── public/
│   ├── css/
│   │   ├── main.css                  ← Shared reset, typography, layout
│   │   ├── auth.css
│   │   ├── seeker.css
│   │   ├── employer.css
│   │   ├── recruiter.css
│   │   └── admin.css
│   ├── js/
│   │   ├── seeker.js                 ← XHR job filter
│   │   ├── employer.js               ← XHR status toggle + app status update
│   │   ├── recruiter.js              ← XHR candidate search
│   │   └── admin.js                  ← XHR featured toggle
│   └── uploads/
│       ├── resumes/
│       ├── profile_pics/
│       └── logos/
│
└── sql/
    ├── schema.sql
    ├── seed_seeker.sql
    ├── seed_employer.sql
    ├── seed_recruiter.sql
    └── seed_admin.sql
```

---

## 6. Core Architecture

### Front Controller — `index.php`

```php
$uri    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts  = explode('/', $uri);
$role   = $parts[0] ?? 'auth';
$action = $parts[1] ?? 'index';

$map = [
    'auth'      => AuthController::class,
    'seeker'    => SeekerController::class,
    'employer'  => EmployerController::class,
    'recruiter' => RecruiterController::class,
    'admin'     => AdminController::class,
];

$controllerClass = $map[$role] ?? AuthController::class;
$controller      = new $controllerClass();
$method          = lcfirst(str_replace('-', '', ucwords($action, '-')));

if (method_exists($controller, $method)) {
    $controller->$method();
} else {
    http_response_code(404);
    echo '404 Not Found';
}
```

### Session Guard — `core/Controller.php`

```php
protected function requireRole(string $role): void {
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== $role) {
        header('Location: /auth/login');
        exit;
    }
}
```

### AJAX Detection — `core/Controller.php`

```php
protected function isAjax(): bool {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH'])
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

protected function json(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
```

### Prepared Statement Pattern — `core/Model.php`

```php
$stmt = $conn->prepare(
    "SELECT * FROM jobs WHERE category_id = ? AND status = 'active'"
);
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();
```

### File Upload Pattern

```php
if ($_FILES['resume']['type'] !== 'application/pdf') {
    $errors[] = 'Only PDF files are allowed.';
}
if ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
    $errors[] = 'File must be under 5 MB.';
}
if (empty($errors)) {
    $filename = uniqid() . '.pdf';
    move_uploaded_file(
        $_FILES['resume']['tmp_name'],
        __DIR__ . '/public/uploads/resumes/' . $filename
    );
}
```

---

## 7. Feature Specifications by Role

### Role 1 — Job Seeker

Seekers register and have immediate access. They browse jobs, apply, and track their applications.

| # | Feature | AJAX? | Notes |
|---|---|---|---|
| 1 | Register / Login / Logout | — | Role selector on registration form |
| 2 | Edit profile (headline, summary, skills, salary, location) | — | |
| 3 | Upload & replace resume | — | PDF only, max 5 MB |
| 4 | Upload profile picture | — | |
| 5 | Browse all active jobs | — | |
| 6 | Filter jobs by category, location, type, experience, salary | ✅ | XHR on filter change, re-renders results div |
| 7 | View full job detail page | — | |
| 8 | Apply to job (cover letter + resume) | — | |
| 9 | Duplicate application prevention | — | Model-level check before insert |
| 10 | Withdraw a pending application | — | Only allowed in `submitted` status |
| 11 | Track all applications with status | — | |
| 12 | Save / unsave job bookmarks | — | |
| 13 | Create / delete job alerts | — | Keyword, category, location, job type |
| 14 | In-platform notifications when alert matches a new job | — | |
| 15 | Read & reply to employer/recruiter messages | — | |
| 16 | Respond to recruiter outreach | — | |
| 17 | Submit complaint about a job or employer | — | |

---

### Role 2 — Employer

Employers must be approved by Admin before gaining access.

| # | Feature | AJAX? | Notes |
|---|---|---|---|
| 1 | Register → pending → admin approves → login | — | `is_verified = 0` until approved |
| 2 | Manage company profile + logo upload | — | |
| 3 | Create job (save as draft or publish) | — | `status = 'draft'` or `'active'` |
| 4 | Edit / close / delete / repost jobs | — | |
| 5 | Toggle job active ↔ closed | ✅ | Single button, updates `status` in DB |
| 6 | Dashboard: all jobs with app count + deadline | — | |
| 7 | View applicants per job (filter by status / experience / date) | — | |
| 8 | View individual applicant profile + download resume | — | |
| 9 | Update application status per applicant | ✅ | Dropdown change fires XHR |
| 10 | Send in-platform messages to applicants | — | |
| 11 | Shortlisted candidates view across all jobs | — | |
| 12 | Per-job analytics (funnel + conversion rates) | — | |
| 13 | Company-wide recruitment analytics | — | |
| 14 | View recruiters posting on company's behalf | — | |
| 15 | Submit complaint about a recruiter or seeker | — | |

---

### Role 3 — Recruiter

Recruiters must be approved by Admin. They act on behalf of client companies.

| # | Feature | AJAX? | Notes |
|---|---|---|---|
| 1 | Register → pending → admin approves → login | — | Same flow as Employer |
| 2 | Manage recruiter / agency profile | — | |
| 3 | Add and manage client companies | — | Can link to registered Employer or use name override |
| 4 | Post jobs on behalf of client companies | — | `jobs.recruiter_id` is set |
| 5 | View all jobs across clients (filter by client / status / category) | — | |
| 6 | Search seeker database (skills, location, experience, salary) | ✅ | XHR on search submit |
| 7 | View seeker public profile | — | |
| 8 | Send outreach messages to seekers | — | Stored in `recruiter_outreach` |
| 9 | View all outreach + read/response status | — | |
| 10 | View and update applications to client jobs | — | |
| 11 | Unified candidate pipeline across all clients | — | |
| 12 | Track placement history | — | |
| 13 | Recruiter analytics (outreach rate, placement rate per client) | — | |
| 14 | Per-client report (jobs, apps, pipeline counts) | — | |

---

### Role 4 — Admin

Admin account is pre-seeded. No registration flow.

| # | Feature | AJAX? | Notes |
|---|---|---|---|
| 1 | Dashboard (platform summary stats) | — | User counts by role, active jobs, apps today, pending verifications |
| 2 | Approve / reject employers (with reason) | — | Sets `is_verified = 1` or sends reason |
| 3 | Approve / reject recruiters | — | Same flow as employer approval |
| 4 | Manage seeker accounts (search + deactivate) | — | Sets `is_active = 0` |
| 5 | Category CRUD (add / rename / delete) | — | Block delete if active jobs reference the category |
| 6 | View all jobs (search / filter) + remove violating ones | — | |
| 7 | Toggle featured status on jobs | ✅ | Checkbox/button fires XHR, updates `is_featured` |
| 8 | Handle complaints (view + resolve with admin note) | — | Sets `status = 'resolved'`, stores `admin_note` |
| 9 | Set platform-wide policies | — | |
| 10 | Platform analytics (jobs by category, volume, top employers) | — | |
| 11 | User growth report (registrations per role per month) | — | |
| 12 | Post platform-wide announcements | — | |
| 13 | Monthly summary report | — | |

---

## 8. AJAX Requirements

Every AJAX call must hit the **same controller method** as the normal page — no separate endpoint files. The controller checks `X-Requested-With` and branches to JSON or HTML.

Every XHR request **must** send the header:
```
X-Requested-With: XMLHttpRequest
```

### All AJAX Actions

| Role | JS File | Controller Method | Trigger |
|---|---|---|---|
| Seeker | `seeker.js` | `SeekerController::jobs()` | Filter form change |
| Employer | `employer.js` | `EmployerController::toggleJob()` | Active ↔ Closed button |
| Employer | `employer.js` | `EmployerController::updateAppStatus()` | Status dropdown change |
| Recruiter | `recruiter.js` | `RecruiterController::searchSeekers()` | Search form submit |
| Admin | `admin.js` | `AdminController::toggleFeatured()` | Featured checkbox / button |

### Example — Seeker Job Filter

**Controller (`SeekerController::jobs`):**
```php
public function jobs(): void {
    $this->requireRole('seeker');
    $filters = [
        'category'   => $_GET['category']   ?? null,
        'location'   => $_GET['location']   ?? null,
        'job_type'   => $_GET['job_type']   ?? null,
        'experience' => $_GET['experience'] ?? null,
        'salary_min' => $_GET['salary_min'] ?? null,
        'salary_max' => $_GET['salary_max'] ?? null,
    ];
    $jobs = (new Job())->filter($filters);
    if ($this->isAjax()) {
        $this->json(['jobs' => $jobs]);
    } else {
        $this->render('seeker/jobs_browse', ['jobs' => $jobs]);
    }
}
```

**Client (`public/js/seeker.js`):**
```js
function filterJobs() {
    const params = new URLSearchParams({
        category:   document.getElementById('category').value,
        location:   document.getElementById('location').value,
        job_type:   document.getElementById('job_type').value,
        experience: document.getElementById('experience').value,
    });
    const xhr = new XMLHttpRequest();
    xhr.open('GET', '/seeker/jobs?' + params.toString());
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhr.onload = function () {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);
            renderJobs(data.jobs);
        }
    };
    xhr.send();
}
```

All AJAX responses must return correct HTTP status codes alongside JSON.

---

## 9. Security & Validation Requirements

These are hard requirements — not optional polish.

### Authentication & Sessions

- Passwords hashed with `password_hash()` on registration; verified with `password_verify()` on login
- Session stores only `$_SESSION['user_id']` and `$_SESSION['role']`
- `requireRole()` is the **first call** in every protected controller method
- `logout()` calls `session_destroy()`
- Pending/unverified employers and recruiters cannot log in until Admin approves

### SQL Injection Prevention

- Zero raw `$_POST` or `$_GET` values in any SQL string
- All queries use `mysqli` prepared statements with `bind_param()`
- No exceptions — this will be audited

### File Uploads

- Allowed type: `application/pdf` only (resumes); appropriate image types for avatars/logos
- Maximum size: **5 MB**
- Saved to `public/uploads/{resumes|profile_pics|logos}/` with a `uniqid()`-generated filename
- Original filename is never used in the filesystem path

### Server-Side Form Validation

- All forms validate server-side with descriptive, user-visible error messages
- Client-side validation is optional and supplementary only
- Duplicate application check: model rejects if `(job_id, seeker_id)` already exists in `applications`
- Category delete blocked if any job references that `category_id`

---

## 10. Development Phases & Build Order

### Phase 0 — Project Skeleton (Day 1)

- XAMPP virtual host pointing to `job-portal/`
- `.htaccess` rewrite rules → `index.php`
- MySQL database + run `schema.sql`
- `config/db.php` — single `mysqli` connection (singleton)
- `core/Router.php`, `core/Controller.php`, `core/Model.php`
- Wire up `index.php` front controller
- Push skeleton to Git `main`

### Phase 1 — Auth Layer (Days 1–2)

Flow: `Request → index.php → Router → AuthController → User model → Session → Redirect by role`

- `register()` — role selector form, hash password with `password_hash()`
- `login()` — verify with `password_verify()`, store `$_SESSION['user_id']` + `$_SESSION['role']`
- `logout()` — destroy session
- Post-login redirect per role
- `requireRole()` guard tested and confirmed working

### Phase 2 — Job Seeker (Days 3–5)

Build order:
1. Seeker profile model + profile edit view + avatar upload
2. Resume upload (PDF only, max 5 MB)
3. Job browse — static first, then add AJAX filter
4. Job detail + apply form (duplicate application check in model)
5. Application tracking page
6. Save / unsave jobs
7. Job alerts CRUD
8. Messages inbox + reply
9. Recruiter outreach inbox + respond
10. Submit complaint form

### Phase 3 — Employer (Days 6–8)

Flow: `Register (pending) → Admin approves → Login → Dashboard`

Build order:
1. Employer profile model + profile edit + logo upload
2. Job form (create / edit / draft / publish)
3. Jobs list with AJAX active ↔ closed toggle
4. Applicants list with AJAX status dropdown
5. Individual applicant view + resume download
6. Shortlisted aggregated view across all jobs
7. Per-job analytics funnel
8. Company-wide analytics
9. Messaging to applicants
10. Recruiter relationship view + complaint form

### Phase 4 — Recruiter (Days 9–11)

Flow: `Register (pending) → Admin approves → Login → Dashboard`

Build order:
1. Recruiter profile model + profile edit
2. Client management (link to employer or standalone name)
3. Job posting with client selector
4. Jobs list filtered by client / status / category
5. Seeker search with AJAX (keyword, skills, location, experience)
6. Seeker public profile view
7. Outreach — send + view all + read/responded status
8. Applications to client jobs — view + update status
9. Unified pipeline view across all clients
10. Placement history + analytics + per-client report

### Phase 5 — Admin (Days 12–14)

Flow: `Login (pre-seeded) → Dashboard`

Build order:
1. Admin dashboard (user counts by role, active jobs, apps today, pending verifications)
2. Employer approval queue (approve / reject with reason)
3. Recruiter approval queue
4. Seeker management (search + deactivate)
5. Category CRUD (block delete if active jobs reference it)
6. All-jobs view with AJAX featured toggle
7. Complaints — view + resolve with admin note
8. Platform analytics
9. User growth report
10. Announcements + monthly summary report

### Phase 6 — Polish & Testing (Day 15)

- Each role cannot access another role's routes (session guard test)
- All forms validated server-side with descriptive error messages
- File uploads checked for type (PDF) and size (5 MB)
- Prepared statement audit — zero raw `$_POST` in SQL
- AJAX actions return correct JSON + HTTP status codes
- CSS consistency pass across all four roles
- Fresh clone test on XAMPP — import `schema.sql`, confirm all routes work

---

## 11. Git Workflow

- Never push directly to `main`
- One feature branch per feature; open a PR to merge into `main`
- Commit messages follow `feat:`, `fix:`, `refactor:` convention

| Branch | Feature |
|---|---|
| `feature/auth-system` | Login, register, logout, session |
| `feature/seeker-profile` | Profile edit, avatar, resume upload |
| `feature/seeker-job-browse-ajax` | Browse + AJAX filter |
| `feature/seeker-applications` | Apply, track, withdraw |
| `feature/seeker-alerts-messages` | Alerts, bookmarks, messages |
| `feature/employer-job-management` | Job CRUD, AJAX toggle |
| `feature/employer-applicants-ajax` | Applicant view, status AJAX |
| `feature/employer-analytics` | Funnel + company stats |
| `feature/recruiter-clients` | Client management, job posting |
| `feature/recruiter-search-ajax` | AJAX seeker search, outreach |
| `feature/recruiter-pipeline` | Pipeline, placements, analytics |
| `feature/admin-approvals` | Employer/recruiter approval |
| `feature/admin-jobs-featured-ajax` | All jobs, AJAX featured toggle |
| `feature/admin-analytics` | Analytics, reports, announcements |

---

## 12. Acceptance Criteria

The project is considered complete when all of the following pass:

- [ ] Each role has its own login, dashboard, and protected routes
- [ ] No role can access another role's pages — session guard on every controller method
- [ ] `sql/schema.sql` runs cleanly on a fresh MySQL database with no errors
- [ ] At least **one AJAX feature per role** — all handled inside the role's controller, no separate AJAX files
- [ ] Every XHR call sends `X-Requested-With: XMLHttpRequest`
- [ ] All forms have **server-side validation** with descriptive error messages
- [ ] All queries use **prepared statements** — zero raw `$_POST` in SQL
- [ ] File uploads validated for type (PDF) and size (5 MB max)
- [ ] Git history shows feature branches and PRs for every major feature
- [ ] Project clones and runs on XAMPP without extra configuration beyond importing `schema.sql`
- [ ] Hardcopy/written report completed for each role's features
