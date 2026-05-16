<?php

class EmployerController extends Controller {

    public function dashboard(): void {
        $this->requireRole('employer');
        $userId  = $_SESSION['user_id'];
        $jobs    = (new Job())->findByEmployer($userId);
        $profile = (new EmployerProfile())->findByUser($userId);
        $appFunnel = (new Application())->funnel($userId);

        $activeJobs   = array_filter($jobs, fn($j) => $j['status'] === 'active');
        $totalApps    = array_sum(array_column($jobs, 'app_count'));
        $shortlisted  = array_sum(array_column($jobs, 'shortlisted_count'));

        $this->render('employer/dashboard', compact('jobs', 'profile', 'activeJobs', 'totalApps', 'shortlisted', 'appFunnel'));
    }

    public function profile(): void {
        $this->requireRole('employer');
        $userId  = $_SESSION['user_id'];
        $errors  = [];
        $success = null;
        $profile = (new EmployerProfile())->findByUser($userId) ?? [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = [
                'company_name' => trim($_POST['company_name'] ?? ''),
                'industry'     => trim($_POST['industry']     ?? ''),
                'company_size' => trim($_POST['company_size'] ?? ''),
                'description'  => trim($_POST['description']  ?? ''),
                'website'      => trim($_POST['website']      ?? ''),
                'address'      => trim($_POST['address']      ?? ''),
            ];
            if (!$d['company_name']) $errors[] = 'Company name is required.';

            if (!empty($_FILES['logo']['name'])) {
                $allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!in_array($_FILES['logo']['type'], $allowed)) {
                    $errors[] = 'Logo must be JPG, PNG, or WebP.';
                } elseif ($_FILES['logo']['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Logo must be under 5 MB.';
                } else {
                    $ext  = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
                    $name = uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['logo']['tmp_name'], BASE_PATH . '/public/uploads/logos/' . $name);
                    (new EmployerProfile())->updateLogo($userId, $name);
                }
            }

            if (empty($errors)) {
                (new EmployerProfile())->upsert($userId, $d);
                $profile = (new EmployerProfile())->findByUser($userId);
                $success = 'Company profile updated.';
            }
        }

        $this->render('employer/profile_edit', compact('profile', 'errors', 'success'));
    }

    public function jobs(): void {
        $this->requireRole('employer');
        $jobs       = (new Job())->findByEmployer($_SESSION['user_id']);
        $categories = (new Category())->findAll();
        $this->render('employer/jobs_list', compact('jobs', 'categories'));
    }

    public function jobForm(?string $id = null): void {
        $this->requireRole('employer');
        $jobId = (int)($id ?? $_GET['id'] ?? 0);
        $job   = $jobId ? (new Job())->findById($jobId) : null;
        if ($job && $job['employer_id'] !== $_SESSION['user_id']) {
            $this->redirect('employer/jobs');
            return;
        }
        $categories = (new Category())->findAll();
        $errors     = [];
        $this->render('employer/job_form', compact('job', 'categories', 'errors'));
    }

    public function saveJob(): void {
        $this->requireRole('employer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('employer/jobs');
            return;
        }

        $userId = $_SESSION['user_id'];
        $jobId  = (int)($_POST['job_id'] ?? 0);
        $errors = [];

        if (!trim($_POST['title'] ?? '')) $errors[] = 'Job title is required.';
        if (!(int)($_POST['category_id'] ?? 0)) $errors[] = 'Category is required.';

        if (!empty($errors)) {
            $job        = $jobId ? (new Job())->findById($jobId) : null;
            $categories = (new Category())->findAll();
            $this->render('employer/job_form', compact('job', 'categories', 'errors'));
            return;
        }

        $d = [
            'employer_id'     => $userId,
            'category_id'     => (int)$_POST['category_id'],
            'title'           => trim($_POST['title']),
            'description'     => trim($_POST['description']  ?? ''),
            'requirements'    => trim($_POST['requirements'] ?? ''),
            'benefits'        => trim($_POST['benefits']     ?? ''),
            'salary_min'      => $_POST['salary_min'] ? (float)$_POST['salary_min'] : null,
            'salary_max'      => $_POST['salary_max'] ? (float)$_POST['salary_max'] : null,
            'location'        => trim($_POST['location']     ?? ''),
            'job_type'        => $_POST['job_type']        ?: null,
            'experience_level'=> $_POST['experience_level'] ?: null,
            'deadline'        => $_POST['deadline']         ?: null,
            'status'          => $_POST['action'] === 'publish' ? 'active' : 'draft',
        ];

        if ($jobId) {
            (new Job())->update($jobId, $d);
        } else {
            (new Job())->create($d);
        }
        $this->redirect('employer/jobs');
    }

    public function toggleJob(): void {
        $this->requireRole('employer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
            return;
        }
        $jobId    = (int)($_POST['job_id'] ?? 0);
        $newStatus = (new Job())->toggleStatus($jobId, $_SESSION['user_id']);
        if (!$newStatus) {
            $this->json(['error' => 'Job not found'], 404);
            return;
        }
        $this->json(['status' => $newStatus]);
    }

    public function applicants(): void {
        $this->requireRole('employer');
        $userId = $_SESSION['user_id'];
        $jobs   = (new Job())->findByEmployer($userId);
        $jobId  = (int)($_GET['job_id'] ?? 0);

        if ($jobId) {
            $jobObj = (new Job())->findById($jobId);
            if (!$jobObj || $jobObj['employer_id'] !== $userId) {
                $this->redirect('employer/applicants');
                return;
            }
            $apps = (new Application())->findByJob($jobId);
        } else {
            $apps = (new Application())->findByEmployer($userId, $_GET['status'] ?? '');
        }

        $this->render('employer/applicants_list', compact('apps', 'jobs', 'jobId'));
    }

    public function applicantView(?string $id = null): void {
        $this->requireRole('employer');
        $appId = (int)($id ?? $_GET['id'] ?? 0);
        $app   = (new Application())->findById($appId);
        if (!$app) {
            http_response_code(404); echo '404'; return;
        }
        $this->render('employer/applicant_view', compact('app'));
    }

    public function updateAppStatus(): void {
        $this->requireRole('employer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
            return;
        }
        $appId  = (int)($_POST['app_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        (new Application())->updateStatus($appId, $status);
        $this->json(['status' => $status]);
    }

    public function shortlisted(): void {
        $this->requireRole('employer');
        $userId = $_SESSION['user_id'];
        $jobs   = (new Job())->findByEmployer($userId);
        $jobId  = (int)($_GET['job_id'] ?? 0);
        $apps   = (new Application())->shortlistedByEmployer($userId, $jobId ?: null);
        $this->render('employer/shortlisted', compact('apps', 'jobs', 'jobId'));
    }

    public function analytics(): void {
        $this->requireRole('employer');
        $userId     = $_SESSION['user_id'];
        $funnel     = (new Application())->funnel($userId);
        $perJob     = (new Job())->findByEmployer($userId);
        $totalApps  = array_sum(array_column($perJob, 'app_count'));
        $activeJobs = count(array_filter($perJob, fn($j) => $j['status'] === 'active'));
        $byCat      = (new Job())->appsByCategory($userId);
        $this->render('employer/analytics', compact('funnel', 'perJob', 'totalApps', 'activeJobs', 'byCat'));
    }

    public function messages(): void {
        $this->requireRole('employer');
        $userId   = $_SESSION['user_id'];
        $msgModel = new Message();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $recipientId   = (int)($_POST['recipient_id']   ?? 0);
            $body          = trim($_POST['body'] ?? '');
            $applicationId = (int)($_POST['application_id'] ?? 0) ?: null;
            if ($body && $recipientId) {
                $msgModel->send($userId, $recipientId, $body, $applicationId);
                $this->redirect('employer/messages?with=' . $recipientId);
                return;
            }
        }

        $threads       = $msgModel->conversations($userId);
        $withId        = (int)($_GET['with'] ?? 0);
        $activeThread  = null;
        $messages      = [];

        if ($withId) {
            $msgModel->markRead($userId, $withId);
            $messages = $msgModel->thread($userId, $withId);
            foreach ($threads as $t) {
                if ((int)$t['other_id'] === $withId) {
                    $activeThread = $t;
                    break;
                }
            }
            if (!$activeThread) {
                $u = (new User())->findById($withId);
                if ($u) $activeThread = ['other_id' => $withId, 'other_name' => $u['name'], 'other_email' => $u['email']];
            }
        }

        $this->render('employer/messages', compact('threads', 'activeThread', 'messages'));
    }

    public function deleteJob(): void {
        $this->requireRole('employer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('employer/jobs');
            return;
        }
        $jobId = (int)($_POST['job_id'] ?? 0);
        (new Job())->delete($jobId, $_SESSION['user_id']);
        $this->redirect('employer/jobs');
    }
}
