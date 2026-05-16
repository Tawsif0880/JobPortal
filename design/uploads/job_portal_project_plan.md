# 🏢 Job Portal — Full Project Plan

> **Stack:** PHP · MySQL · MVC (no framework) · Plain CSS · AJAX (XMLHttpRequest) · XAMPP  
> **Roles:** Job Seeker · Employer · Recruiter · Admin  
> **Version Control:** Git (feature branches + Pull Requests)

---

## Table of Contents

1. [Tech Stack](#tech-stack)
2. [Database Schema](#database-schema)
3. [File Structure](#file-structure)
4. [Development Workflow](#development-workflow)
5. [Role Features Breakdown](#role-features-breakdown)
6. [AJAX Pattern](#ajax-pattern)
7. [Git Workflow](#git-workflow)
8. [Submission Checklist](#submission-checklist)

---

## Tech Stack

| Layer        | Technology                                        |
|--------------|---------------------------------------------------|
| Server-side  | PHP 8.x                                           |
| Database     | MySQL via `mysqli` + prepared statements          |
| Frontend     | Plain HTML5 + CSS3                                |
| JS/AJAX      | Vanilla JS (XMLHttpRequest)                       |
| Local Server | XAMPP (Apache + MySQL)                            |
| Pattern      | MVC — Models / Views / Controllers                |
| Auth         | PHP Sessions with role-based access               |
| Version Ctrl | Git CLI — feature branches + PRs                  |

---

## Database Schema

> All tables live in one shared database. Each role seeds only its own data.

```sql
-- ─────────────────────────────────────────
-- USERS
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- SEEKER PROFILE
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- EMPLOYER PROFILE
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- RECRUITER PROFILE
-- ─────────────────────────────────────────
CREATE TABLE recruiter_profiles (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT NOT NULL,
  agency_name    VARCHAR(150),
  specialization VARCHAR(150),
  description    TEXT,
  website        VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ─────────────────────────────────────────
-- RECRUITER → CLIENT COMPANIES
-- ─────────────────────────────────────────
CREATE TABLE recruiter_clients (
  id                    INT AUTO_INCREMENT PRIMARY KEY,
  recruiter_id          INT NOT NULL,
  employer_id           INT,
  company_name_override VARCHAR(150),
  added_at              TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (recruiter_id) REFERENCES users(id),
  FOREIGN KEY (employer_id)  REFERENCES users(id)
);

-- ─────────────────────────────────────────
-- CATEGORIES
-- ─────────────────────────────────────────
CREATE TABLE categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  description TEXT
);

-- ─────────────────────────────────────────
-- JOBS
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- APPLICATIONS
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- SAVED JOBS
-- ─────────────────────────────────────────
CREATE TABLE saved_jobs (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id  INT NOT NULL,
  job_id   INT NOT NULL,
  saved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (job_id)  REFERENCES jobs(id)
);

-- ─────────────────────────────────────────
-- JOB ALERTS
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- RECRUITER OUTREACH
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- MESSAGES
-- ─────────────────────────────────────────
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

-- ─────────────────────────────────────────
-- COMPLAINTS
-- ─────────────────────────────────────────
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

---

## File Structure

> No separate `api/` folder. AJAX requests hit the **same controllers** — the controller
> detects whether the request came from XHR and returns JSON or renders a view accordingly.

```
job-portal/
│
├── index.php                         ← Front controller (routes all requests)
├── .htaccess                         ← Rewrite all requests → index.php
│
├── config/
│   └── db.php                        ← mysqli connection (singleton)
│
├── core/
│   ├── Router.php                    ← Maps URL segments to controller + method
│   ├── Controller.php                ← Base: render(), isAjax(), json(), requireRole()
│   └── Model.php                     ← Base: DB helpers, prepared query runner
│
├── app/
│   │
│   ├── controllers/
│   │   ├── AuthController.php        ← register, login, logout (all roles)
│   │   ├── SeekerController.php      ← All seeker pages + AJAX filter
│   │   ├── EmployerController.php    ← All employer pages + AJAX actions
│   │   ├── RecruiterController.php   ← All recruiter pages + AJAX search
│   │   └── AdminController.php       ← All admin pages + AJAX featured toggle
│   │
│   ├── models/
│   │   ├── User.php                  ← Auth, role check, account management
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
│       │
│       ├── layouts/
│       │   ├── header.php            ← Shared <head>, nav, session info
│       │   └── footer.php            ← Closing tags, shared scripts
│       │
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php          ← Role selector dropdown
│       │
│       ├── seeker/
│       │   ├── dashboard.php
│       │   ├── profile_edit.php
│       │   ├── jobs_browse.php       ← Filter form + results div (AJAX target)
│       │   ├── job_detail.php
│       │   ├── applications.php
│       │   ├── bookmarks.php
│       │   ├── alerts.php
│       │   └── messages.php
│       │
│       ├── employer/
│       │   ├── dashboard.php
│       │   ├── profile_edit.php
│       │   ├── jobs_list.php         ← Status toggle button (AJAX)
│       │   ├── job_form.php          ← Create / edit job posting
│       │   ├── applicants_list.php   ← Status dropdown (AJAX)
│       │   ├── applicant_view.php
│       │   ├── shortlisted.php
│       │   ├── analytics.php
│       │   └── messages.php
│       │
│       ├── recruiter/
│       │   ├── dashboard.php
│       │   ├── profile_edit.php
│       │   ├── clients.php
│       │   ├── jobs_list.php
│       │   ├── job_form.php
│       │   ├── candidate_search.php  ← Search form + results div (AJAX)
│       │   ├── outreach.php
│       │   ├── pipeline.php
│       │   └── analytics.php
│       │
│       └── admin/
│           ├── dashboard.php
│           ├── employers.php
│           ├── recruiters.php
│           ├── seekers.php
│           ├── categories.php
│           ├── jobs.php              ← Featured toggle button (AJAX)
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
    ├── schema.sql                    ← Full CREATE TABLE script (run this first)
    ├── seed_seeker.sql
    ├── seed_employer.sql
    ├── seed_recruiter.sql
    └── seed_admin.sql
```

---

## AJAX Pattern — No Separate Endpoint Needed

Every AJAX call hits the **same controller method** as the normal page load.
The controller checks `X-Requested-With` to decide whether to return JSON or render HTML.

### Base helpers in `core/Controller.php`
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

### Example — Seeker job filter (`SeekerController::jobs`)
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
        $this->json(['jobs' => $jobs]);                        // ← JSON for XHR
    } else {
        $this->render('seeker/jobs_browse', ['jobs' => $jobs]); // ← HTML for normal load
    }
}
```

### `public/js/seeker.js`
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
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest'); // ← key header
    xhr.onload = function () {
        if (xhr.status === 200) {
            const data = JSON.parse(xhr.responseText);
            renderJobs(data.jobs);
        }
    };
    xhr.send();
}
```

> The URL `/seeker/jobs` is the **same route** for both the full page and the AJAX call.
> No separate file, no separate endpoint — just one controller method that handles both.

### All AJAX actions at a glance

| Role      | Controller Method                       | Trigger                        |
|-----------|-----------------------------------------|--------------------------------|
| Seeker    | `SeekerController::jobs()`              | Filter form change             |
| Employer  | `EmployerController::toggleJob()`       | Active ↔ Closed button         |
| Employer  | `EmployerController::updateAppStatus()` | Status dropdown change         |
| Recruiter | `RecruiterController::searchSeekers()`  | Search form submit             |
| Admin     | `AdminController::toggleFeatured()`     | Featured checkbox / button     |

---

## Development Workflow

### Phase 0 — Setup (Day 1)
- [ ] Create XAMPP virtual host pointing to `job-portal/`
- [ ] Configure `.htaccess` rewrite rules → `index.php`
- [ ] Create MySQL database and run `schema.sql`
- [ ] Build `config/db.php` — single `mysqli` connection
- [ ] Build `core/Router.php`, `core/Controller.php`, `core/Model.php`
- [ ] Wire up `index.php` front controller
- [ ] Push skeleton to Git `main`

---

### Phase 1 — Auth Layer (Days 1–2)

```
Request → index.php → Router → AuthController → User model → Session → Redirect by role
```

- [ ] `register()` — role selector form; hash password with `password_hash()`
- [ ] `login()` — verify with `password_verify()`; store `$_SESSION['user_id']` + `$_SESSION['role']`
- [ ] `logout()` — destroy session
- [ ] Post-login redirect: seeker → `/seeker/dashboard`, employer → `/employer/dashboard`, etc.
- [ ] `requireRole()` guard — first line of every protected controller method

---

### Phase 2 — Job Seeker (Days 3–5)

```
Register → Login → Dashboard
                 → Browse Jobs ──(AJAX filter)──→ filtered results
                   → Job Detail → Apply
                 → My Applications (status tracking)
                 → Saved Jobs
                 → Job Alerts (CRUD)
                 → Messages (read + reply)
                 → Edit Profile + Upload Resume
                 → Submit Complaint
```

**Build order:**
1. Seeker profile model + profile edit view + avatar upload
2. Resume upload (PDF only, max 5 MB)
3. Job browse — static first, then add AJAX filter on top
4. Job detail + apply form (duplicate application check in model)
5. Application tracking page (submitted / reviewed / shortlisted / etc.)
6. Save / unsave jobs
7. Job alerts CRUD
8. Messages inbox + reply
9. Recruiter outreach inbox + respond
10. Submit complaint form

---

### Phase 3 — Employer (Days 6–8)

```
Register (pending) → Admin approves → Login → Dashboard
                                            → Post Job (draft / publish)
                                            → Manage Jobs ──(AJAX toggle)──→ status changes
                                            → Applicants ──(AJAX dropdown)──→ status updates
                                            → View Applicant Profile + Download Resume
                                            → Shortlisted View
                                            → Analytics (funnel per job)
                                            → Messages → applicants
                                            → Submit Complaint
```

**Build order:**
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

---

### Phase 4 — Recruiter (Days 9–11)

```
Register (pending) → Admin approves → Login → Dashboard
                                            → Manage Clients
                                            → Post Jobs (on behalf of client)
                                            → View All Client Jobs
                                            → Search Seekers ──(AJAX)──→ results
                                            → Send Outreach
                                            → Candidate Pipeline
                                            → Analytics + Client Report
```

**Build order:**
1. Recruiter profile model + profile edit
2. Client management (link to employer or standalone name)
3. Job posting with client selector
4. Jobs list filtered by client / status / category
5. Seeker search with AJAX (keyword, skills, location, experience)
6. Seeker public profile view
7. Outreach — send + view all + read/responded status
8. Applications to client jobs — view + update status
9. Unified pipeline view (all candidates across all clients)
10. Placement history + analytics + per-client report

---

### Phase 5 — Admin (Days 12–14)

```
Login (pre-seeded) → Dashboard (platform summary stats)
                  → Approve / Reject Employers & Recruiters
                  → Manage Seekers (deactivate)
                  → Manage Categories (add / rename / delete)
                  → All Jobs ──(AJAX featured toggle)──→ is_featured changes
                  → Complaints (view + resolve)
                  → Platform Analytics
                  → Announcements + Monthly Report
```

**Build order:**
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

---

### Phase 6 — Polish & Testing (Day 15)
- [ ] Each role cannot access another role's routes (session guard test)
- [ ] All forms validated server-side with descriptive error messages
- [ ] File uploads checked for type (PDF) and size (5 MB)
- [ ] Prepared statement audit — zero raw `$_POST` in SQL
- [ ] AJAX actions return correct JSON + HTTP status codes
- [ ] CSS consistency pass across all four roles
- [ ] Fresh clone test on XAMPP — import `schema.sql`, all routes work

---

## Role Features Breakdown

### Role 1 — Job Seeker

| # | Feature | AJAX? |
|---|---------|-------|
| 1 | Register / Login / Logout | — |
| 2 | Build profile (headline, summary, skills, salary, location) | — |
| 3 | Upload & replace resume (PDF, max 5 MB) | — |
| 4 | Upload profile picture | — |
| 5 | Browse all active jobs | — |
| 6 | Filter jobs by category, location, job type, experience, salary | ✅ |
| 7 | View full job detail page | — |
| 8 | Apply to a job (cover letter + resume) | — |
| 9 | Duplicate application prevention | — |
| 10 | Withdraw a pending application | — |
| 11 | Track all applications with status | — |
| 12 | Save / unsave job bookmarks | — |
| 13 | Create / delete job alerts | — |
| 14 | In-platform notifications when alert matches a new job | — |
| 15 | Read & reply to employer/recruiter messages | — |
| 16 | Respond to recruiter outreach | — |
| 17 | Submit complaint about a job or employer | — |

---

### Role 2 — Employer

| # | Feature | AJAX? |
|---|---------|-------|
| 1 | Register → pending → admin approves → login | — |
| 2 | Manage company profile + logo upload | — |
| 3 | Create job (save as draft or publish) | — |
| 4 | Edit / close / delete / repost jobs | — |
| 5 | Toggle job active ↔ closed | ✅ |
| 6 | Dashboard: all jobs with app count + deadline | — |
| 7 | View applicants per job (filter by status / experience / date) | — |
| 8 | View individual applicant profile + download resume | — |
| 9 | Update application status per applicant | ✅ |
| 10 | Send in-platform messages to applicants | — |
| 11 | Shortlisted candidates view across all jobs | — |
| 12 | Per-job analytics (funnel + conversion rates) | — |
| 13 | Company-wide recruitment analytics | — |
| 14 | View recruiters posting on company's behalf | — |
| 15 | Submit complaint about a recruiter or seeker | — |

---

### Role 3 — Recruiter

| # | Feature | AJAX? |
|---|---------|-------|
| 1 | Register → pending → admin approves → login | — |
| 2 | Manage recruiter / agency profile | — |
| 3 | Add and manage client companies | — |
| 4 | Post jobs on behalf of client companies | — |
| 5 | View all jobs across clients (filter by client / status / category) | — |
| 6 | Search seeker database (skills, location, experience, salary) | ✅ |
| 7 | View seeker public profile | — |
| 8 | Send outreach messages to seekers | — |
| 9 | View all outreach + read/response status | — |
| 10 | View and update applications to client jobs | — |
| 11 | Unified candidate pipeline across all clients | — |
| 12 | Track placement history | — |
| 13 | Recruiter analytics (outreach rate, placement rate per client) | — |
| 14 | Per-client report (jobs, apps, pipeline counts) | — |

---

### Role 4 — Admin

| # | Feature | AJAX? |
|---|---------|-------|
| 1 | Admin dashboard (platform summary stats) | — |
| 2 | Approve / reject employers (with reason) | — |
| 3 | Approve / reject recruiters | — |
| 4 | Manage seeker accounts (search + deactivate) | — |
| 5 | Manage job categories (add / rename / delete) | — |
| 6 | View all jobs (search / filter) + remove violating ones | — |
| 7 | Toggle featured status on jobs | ✅ |
| 8 | Handle complaints (view + resolve with note) | — |
| 9 | Set platform-wide policies | — |
| 10 | Platform analytics (jobs by category, volume, top employers) | — |
| 11 | User growth report (registrations per role per month) | — |
| 12 | Post platform-wide announcements | — |
| 13 | Monthly summary report | — |

---

## Key Implementation Notes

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

### Prepared Statement Pattern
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

### Simple Router — `index.php`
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

---

## Git Workflow

```bash
git clone <repo-url>
cd job-portal

# Branch per feature — never push directly to main
git checkout -b feature/auth-system
git checkout -b feature/seeker-job-filter-ajax
git checkout -b feature/employer-applicants-ajax
# ...

git add .
git commit -m "feat: AJAX job filter for seeker role"
git push origin feature/seeker-job-filter-ajax
# Open Pull Request → merge to main
```

| Branch | Feature |
|--------|---------|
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

## Submission Checklist

- [ ] Each role has its own login, dashboard, and protected routes
- [ ] No role can access another role's pages (session guard on every controller method)
- [ ] `schema.sql` runs cleanly on a fresh database
- [ ] At least **one AJAX feature per role** — all handled inside controllers, no separate files
- [ ] `X-Requested-With: XMLHttpRequest` header sent from every XHR call
- [ ] All forms have **server-side validation** with descriptive error messages
- [ ] All queries use **prepared statements** — zero raw `$_POST` in SQL
- [ ] File uploads validated for type (PDF) and size (5 MB max)
- [ ] Git history shows feature branches and PRs for every major feature
- [ ] Project clones and runs on XAMPP without extra configuration
- [ ] Hardcopy report written for each role's features
