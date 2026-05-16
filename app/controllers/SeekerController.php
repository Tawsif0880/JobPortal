<?php

class SeekerController extends Controller {

    public function dashboard(): void {
        $this->requireRole('seeker');
        $userId = $_SESSION['user_id'];

        $profile    = (new SeekerProfile())->findByUser($userId);
        $apps       = (new Application())->findBySeeker($userId);
        $alerts     = (new JobAlert())->findBySeeker($userId);
        $matchJobs  = (new JobAlert())->matchingJobs($userId, 3);
        $strength   = (new SeekerProfile())->profileStrength($profile ?? []);
        $statusCounts = (new Application())->countByStatus($userId);
        $recentApps = array_slice($apps, 0, 4);

        $this->render('seeker/dashboard', compact(
            'profile', 'recentApps', 'alerts', 'matchJobs', 'strength', 'statusCounts', 'apps'
        ));
    }

    public function profile(): void {
        $this->requireRole('seeker');
        $userId  = $_SESSION['user_id'];
        $errors  = [];
        $success = null;
        $profile = (new SeekerProfile())->findByUser($userId) ?? [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $d = [
                'headline'           => trim($_POST['headline']           ?? ''),
                'summary'            => trim($_POST['summary']            ?? ''),
                'skills'             => trim($_POST['skills']             ?? ''),
                'years_experience'   => (int)($_POST['years_experience']  ?? 0),
                'education_level'    => trim($_POST['education_level']    ?? ''),
                'current_salary'     => $_POST['current_salary']  ? (float)$_POST['current_salary']  : null,
                'expected_salary'    => $_POST['expected_salary'] ? (float)$_POST['expected_salary'] : null,
                'preferred_location' => trim($_POST['preferred_location'] ?? ''),
            ];

            if (!empty($_FILES['profile_pic']['name'])) {
                $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                if (!in_array($_FILES['profile_pic']['type'], $allowed)) {
                    $errors[] = 'Profile picture must be JPG, PNG, or WebP.';
                } elseif ($_FILES['profile_pic']['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Profile picture must be under 5 MB.';
                } else {
                    $ext  = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
                    $name = uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['profile_pic']['tmp_name'], BASE_PATH . '/public/uploads/profile_pics/' . $name);
                    (new User())->updateProfilePic($userId, $name);
                    $_SESSION['profile_pic'] = $name;
                }
            }

            if (!empty($_FILES['resume']['name'])) {
                if ($_FILES['resume']['type'] !== 'application/pdf') {
                    $errors[] = 'Resume must be a PDF file.';
                } elseif ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
                    $errors[] = 'Resume must be under 5 MB.';
                } else {
                    $name = uniqid() . '.pdf';
                    move_uploaded_file($_FILES['resume']['tmp_name'], BASE_PATH . '/public/uploads/resumes/' . $name);
                    (new SeekerProfile())->updateResume($userId, $name);
                }
            }

            // Only save text fields when the main profile form was submitted
            // (the sidebar photo-only form does not include 'headline', so we
            // guard here to prevent it from overwriting profile text with blanks).
            if (empty($errors) && isset($_POST['headline'])) {
                (new SeekerProfile())->upsert($userId, $d);
            }

            if (empty($errors)) {
                $profile = (new SeekerProfile())->findByUser($userId);
                $_SESSION['name'] = $profile['name'] ?? $_SESSION['name'];
                $success = 'Profile updated successfully.';
            }
        }

        $this->render('seeker/profile_edit', compact('profile', 'errors', 'success'));
    }

    public function jobs(): void {
        $this->requireRole('seeker');

        $filters = [
            'keyword'    => $_GET['keyword']    ?? '',
            'category'   => $_GET['category']   ?? '',
            'location'   => $_GET['location']   ?? '',
            'job_type'   => $_GET['job_type']   ?? '',
            'experience' => $_GET['experience'] ?? '',
            'salary_min' => $_GET['salary_min'] ?? '',
            'salary_max' => $_GET['salary_max'] ?? '',
        ];

        $jobs       = (new Job())->filter(array_filter($filters));
        $categories = (new Category())->findAll();
        $savedIds   = (new SavedJob())->savedJobIds($_SESSION['user_id']);

        if ($this->isAjax()) {
            $this->json(['jobs' => $jobs, 'count' => count($jobs)]);
            return;
        }

        $this->render('seeker/jobs_browse', compact('jobs', 'filters', 'categories', 'savedIds'));
    }

    public function jobDetail(?string $id = null): void {
        $this->requireRole('seeker');
        $jobId = (int)($id ?? $_GET['id'] ?? 0);
        $job   = (new Job())->findById($jobId);

        if (!$job || $job['status'] !== 'active') {
            http_response_code(404);
            echo '404 Job not found';
            return;
        }

        $userId  = $_SESSION['user_id'];
        $applied = (new Application())->exists($jobId, $userId);
        $saved   = (new SavedJob())->isSaved($userId, $jobId);
        $errors  = [];

        $this->render('seeker/job_detail', compact('job', 'applied', 'saved', 'errors'));
    }

    public function apply(): void {
        $this->requireRole('seeker');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('seeker/jobs');
            return;
        }

        $userId  = $_SESSION['user_id'];
        $jobId   = (int)($_POST['job_id'] ?? 0);
        $errors  = [];

        $job = (new Job())->findById($jobId);
        if (!$job || $job['status'] !== 'active') {
            $errors[] = 'Job not found or no longer active.';
        } elseif ((new Application())->exists($jobId, $userId)) {
            $errors[] = 'You have already applied to this job.';
        }

        $resumePath = '';
        if (!empty($_FILES['resume']['name'])) {
            if ($_FILES['resume']['type'] !== 'application/pdf') {
                $errors[] = 'Resume must be a PDF file.';
            } elseif ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
                $errors[] = 'Resume must be under 5 MB.';
            } else {
                $name = uniqid() . '.pdf';
                move_uploaded_file($_FILES['resume']['tmp_name'], BASE_PATH . '/public/uploads/resumes/' . $name);
                $resumePath = $name;
            }
        }

        if (empty($errors)) {
            (new Application())->create([
                'job_id'       => $jobId,
                'seeker_id'    => $userId,
                'cover_letter' => trim($_POST['cover_letter'] ?? ''),
                'resume_path'  => $resumePath,
            ]);
            $this->redirect('seeker/applications');
            return;
        }

        $applied = false;
        $saved   = (new SavedJob())->isSaved($userId, $jobId);
        $this->render('seeker/job_detail', compact('job', 'applied', 'saved', 'errors'));
    }

    public function applications(): void {
        $this->requireRole('seeker');
        $apps = (new Application())->findBySeeker($_SESSION['user_id']);
        $this->render('seeker/applications', compact('apps'));
    }

    public function withdraw(): void {
        $this->requireRole('seeker');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('seeker/applications');
            return;
        }
        $appId = (int)($_POST['app_id'] ?? 0);
        (new Application())->withdraw($appId, $_SESSION['user_id']);
        $this->redirect('seeker/applications');
    }

    public function bookmarks(): void {
        $this->requireRole('seeker');
        $saved = (new SavedJob())->findByUser($_SESSION['user_id']);
        $this->render('seeker/bookmarks', compact('saved'));
    }

    public function saveJob(): void {
        $this->requireRole('seeker');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('seeker/jobs');
            return;
        }
        $jobId = (int)($_POST['job_id'] ?? 0);
        (new SavedJob())->toggle($_SESSION['user_id'], $jobId);
        $ref = $_SERVER['HTTP_REFERER'] ?? base_url('seeker/jobs');
        header('Location: ' . $ref);
        exit;
    }

    public function alerts(): void {
        $this->requireRole('seeker');
        $userId     = $_SESSION['user_id'];
        $errors     = [];
        $success    = null;
        $alertModel = new JobAlert();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'create') {
                if (empty($_POST['keyword']) && empty($_POST['location']) && empty($_POST['job_type'])) {
                    $errors[] = 'Please specify at least one alert criterion (keyword, location, or type).';
                } else {
                    $alertModel->create($userId, [
                        'keyword'     => trim($_POST['keyword']     ?? ''),
                        'category_id' => $_POST['category_id'] ?: null,
                        'location'    => trim($_POST['location']    ?? ''),
                        'job_type'    => $_POST['job_type']    ?: null,
                    ]);
                    $success = 'Alert created.';
                }
            } elseif ($action === 'delete') {
                $alertModel->delete((int)$_POST['alert_id'], $userId);
                $success = 'Alert deleted.';
            }
        }

        $alerts     = $alertModel->findBySeeker($userId);
        $categories = (new Category())->findAll();

        foreach ($alerts as &$a) {
            $a['match_count'] = $alertModel->matchCount($a);
        }
        unset($a);

        $this->render('seeker/alerts', compact('alerts', 'categories', 'errors', 'success'));
    }

    public function messages(): void {
        $this->requireRole('seeker');
        $userId   = $_SESSION['user_id'];
        $msgModel = new Message();
        $outreachModel = new RecruiterOutreach();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $recipientId   = (int)($_POST['recipient_id']   ?? 0);
            $body          = trim($_POST['body'] ?? '');
            $applicationId = (int)($_POST['application_id'] ?? 0) ?: null;
            $outreachId    = (int)($_POST['outreach_id']    ?? 0);
            if ($body && $recipientId) {
                $msgModel->send($userId, $recipientId, $body, $applicationId);
                if ($outreachId) {
                    $outreachModel->markResponded($outreachId, $userId);
                }
                if ($this->isAjax()) {
                    $this->json(['ok' => true]);
                    return;
                }
                $this->redirect('seeker/messages?with=' . $recipientId);
                return;
            }
            if ($this->isAjax()) {
                $this->json(['ok' => false, 'error' => 'Missing fields']);
                return;
            }
        }

        $conversations = $msgModel->conversations($userId);
        $outreach      = $outreachModel->findForSeeker($userId);

        // Mark all unread outreach as read
        foreach ($outreach as $o) {
            if ($o['status'] === 'sent') {
                $outreachModel->markRead($o['id'], $userId);
            }
        }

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

        $this->render('seeker/messages', compact('conversations', 'outreach', 'activeThread', 'messages', 'withId'));
    }
}
