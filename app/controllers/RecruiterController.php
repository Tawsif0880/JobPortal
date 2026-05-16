<?php

class RecruiterController extends Controller {

    public function dashboard(): void {
        $this->requireRole('recruiter');
        $userId   = $_SESSION['user_id'];
        $profile  = (new RecruiterProfile())->findByUser($userId);
        $clients  = (new RecruiterClient())->findByRecruiter($userId);
        $jobs     = (new Job())->findByRecruiter($userId);
        $outreach = (new RecruiterOutreach())->findByRecruiter($userId);
        $this->render('recruiter/dashboard', compact('profile', 'clients', 'jobs', 'outreach'));
    }

    public function profile(): void {
        $this->requireRole('recruiter');
        $userId  = $_SESSION['user_id'];
        $errors  = [];
        $success = null;
        $profile = (new RecruiterProfile())->findByUser($userId) ?? [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = [
                'agency_name'    => trim($_POST['agency_name']    ?? ''),
                'specialization' => trim($_POST['specialization'] ?? ''),
                'description'    => trim($_POST['description']    ?? ''),
                'website'        => trim($_POST['website']        ?? ''),
            ];
            if (!$d['agency_name']) $errors[] = 'Agency name is required.';

            if (empty($errors)) {
                (new RecruiterProfile())->upsert($userId, $d);
                $profile = (new RecruiterProfile())->findByUser($userId);
                $success = 'Profile updated.';
            }
        }

        $this->render('recruiter/profile_edit', compact('profile', 'errors', 'success'));
    }

    public function clients(): void {
        $this->requireRole('recruiter');
        $userId  = $_SESSION['user_id'];
        $errors  = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'add') {
                $name = trim($_POST['company_name'] ?? '');
                if (!$name) $errors[] = 'Company name is required.';
                else (new RecruiterClient())->add($userId, $name);
            } elseif ($action === 'remove') {
                (new RecruiterClient())->remove((int)$_POST['client_id'], $userId);
            }
        }

        $clients = (new RecruiterClient())->findByRecruiter($userId);
        $this->render('recruiter/clients', compact('clients', 'errors'));
    }

    public function jobs(): void {
        $this->requireRole('recruiter');
        $jobs = (new Job())->findByRecruiter($_SESSION['user_id']);
        $this->render('recruiter/jobs_list', compact('jobs'));
    }

    public function jobForm(?string $id = null): void {
        $this->requireRole('recruiter');
        $jobId = (int)($id ?? $_GET['id'] ?? 0);
        $job   = $jobId ? (new Job())->findById($jobId) : null;
        $categories = (new Category())->findAll();
        $clients    = (new RecruiterClient())->findByRecruiter($_SESSION['user_id']);
        $errors     = [];
        $this->render('recruiter/job_form', compact('job', 'categories', 'clients', 'errors'));
    }

    public function saveJob(): void {
        $this->requireRole('recruiter');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('recruiter/jobs');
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
            $clients    = (new RecruiterClient())->findByRecruiter($userId);
            $this->render('recruiter/job_form', compact('job', 'categories', 'clients', 'errors'));
            return;
        }

        $d = [
            'employer_id'      => null,
            'recruiter_id'     => $userId,
            'category_id'      => (int)$_POST['category_id'],
            'title'            => trim($_POST['title']),
            'description'      => trim($_POST['description']   ?? ''),
            'requirements'     => trim($_POST['requirements']  ?? ''),
            'benefits'         => trim($_POST['benefits']      ?? ''),
            'salary_min'       => $_POST['salary_min'] ? (float)$_POST['salary_min'] : null,
            'salary_max'       => $_POST['salary_max'] ? (float)$_POST['salary_max'] : null,
            'location'         => trim($_POST['location']      ?? ''),
            'job_type'         => $_POST['job_type']           ?: null,
            'experience_level' => $_POST['experience_level']   ?: null,
            'deadline'         => $_POST['deadline']            ?: null,
            'status'           => $_POST['action'] === 'publish' ? 'active' : 'draft',
        ];

        if ($jobId) (new Job())->update($jobId, $d);
        else        (new Job())->create($d);
        $this->redirect('recruiter/jobs');
    }

    public function searchSeekers(): void {
        $this->requireRole('recruiter');
        $filters = [
            'keyword'    => trim($_GET['keyword']    ?? ''),
            'skills'     => trim($_GET['skills']     ?? ''),
            'location'   => trim($_GET['location']   ?? ''),
            'experience' => trim($_GET['experience'] ?? ''),
            'salary_min' => (float)($_GET['salary_min'] ?? 0),
        ];
        $seekers = (new SeekerProfile())->search($filters);

        if ($this->isAjax()) {
            $this->json(['seekers' => $seekers, 'count' => count($seekers)]);
            return;
        }

        $this->render('recruiter/candidate_search', compact('seekers', 'filters'));
    }

    public function seekerView(?string $id = null): void {
        $this->requireRole('recruiter');
        $seekerId = (int)($id ?? $_GET['id'] ?? 0);
        $seeker   = (new SeekerProfile())->findByUser($seekerId);
        if (!$seeker) { http_response_code(404); echo '404'; return; }
        $this->render('recruiter/seeker_view', compact('seeker'));
    }

    public function messages(): void {
        $this->requireRole('recruiter');
        $userId   = $_SESSION['user_id'];
        $msgModel = new Message();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $recipientId = (int)($_POST['recipient_id'] ?? 0);
            $body        = trim($_POST['body'] ?? '');
            if ($body && $recipientId) {
                $msgModel->send($userId, $recipientId, $body);
                if ($this->isAjax()) {
                    $this->json(['ok' => true]);
                    return;
                }
                $this->redirect('recruiter/messages?with=' . $recipientId);
                return;
            }
            if ($this->isAjax()) {
                $this->json(['ok' => false]);
                return;
            }
        }

        $conversations = $msgModel->conversations($userId);
        $outreach      = (new RecruiterOutreach())->findByRecruiter($userId);

        $withId       = (int)($_GET['with'] ?? 0);
        $activeThread = null;
        $messages     = [];

        if ($withId) {
            $msgModel->markRead($userId, $withId);
            $messages = $msgModel->thread($userId, $withId);

            foreach ($conversations as $c) {
                if ((int)$c['other_id'] === $withId) {
                    $activeThread = $c;
                    break;
                }
            }
            if (!$activeThread) {
                $u = (new User())->findById($withId);
                if ($u) {
                    $activeThread = ['other_id' => $withId, 'other_name' => $u['name'], 'other_email' => $u['email']];
                }
            }

            if ($this->isAjax()) {
                $this->json(['messages' => $messages, 'count' => count($messages)]);
                return;
            }
        }

        $this->render('recruiter/messages', compact('conversations', 'outreach', 'activeThread', 'messages', 'withId'));
    }

    public function outreach(): void {
        $this->requireRole('recruiter');
        $userId  = $_SESSION['user_id'];
        $sent    = (new RecruiterOutreach())->findByRecruiter($userId);
        $this->render('recruiter/outreach', compact('sent'));
    }

    public function sendOutreach(): void {
        $this->requireRole('recruiter');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('recruiter/outreach');
            return;
        }
        $seekerId = (int)($_POST['seeker_id'] ?? 0);
        $message  = trim($_POST['message'] ?? '');
        $jobId    = (int)($_POST['job_id'] ?? 0) ?: null;

        if ($seekerId && $message) {
            (new RecruiterOutreach())->send($_SESSION['user_id'], $seekerId, $message, $jobId);
        }
        $this->redirect('recruiter/outreach');
    }

    public function pipeline(): void {
        $this->requireRole('recruiter');
        $userId   = $_SESSION['user_id'];
        $outreach = (new RecruiterOutreach())->findByRecruiter($userId);
        $this->render('recruiter/pipeline', compact('outreach'));
    }

    public function analytics(): void {
        $this->requireRole('recruiter');
        $userId   = $_SESSION['user_id'];
        $jobs     = (new Job())->findByRecruiter($userId);
        $outreach = (new RecruiterOutreach())->findByRecruiter($userId);
        $clients  = (new RecruiterClient())->findByRecruiter($userId);
        $this->render('recruiter/analytics', compact('jobs', 'outreach', 'clients'));
    }
}
