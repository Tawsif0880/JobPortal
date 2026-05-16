<?php

class AdminController extends Controller {

    public function dashboard(): void {
        $this->requireRole('admin');
        $userModel = new User();
        $counts    = $userModel->countByRole();
        $stats = [
            'seekers'    => $counts['seeker']    ?? 0,
            'employers'  => $counts['employer']   ?? 0,
            'recruiters' => $counts['recruiter']  ?? 0,
            'jobs'       => (new Job())->countActive(),
            'apps'       => (new Application())->recentCount(30),
            'complaints' => (new Complaint())->countOpen(),
        ];
        $pendingEmployers  = $userModel->findPendingByRole('employer');
        $pendingRecruiters = $userModel->findPendingByRole('recruiter');
        $this->render('admin/dashboard', compact('stats', 'pendingEmployers', 'pendingRecruiters'));
    }

    public function employers(): void {
        $this->requireRole('admin');
        $employers = (new User())->findAllByRole('employer');
        $this->render('admin/employers', compact('employers'));
    }

    public function approveEmployer(): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('admin/employers'); return; }
        $action = $_POST['action'] ?? '';
        $userId = (int)($_POST['user_id'] ?? 0);
        if ($action === 'approve') (new User())->approve($userId);
        elseif ($action === 'deactivate') (new User())->deactivate($userId);
        $this->redirect('admin/employers');
    }

    public function recruiters(): void {
        $this->requireRole('admin');
        $recruiters = (new User())->findAllByRole('recruiter');
        $this->render('admin/recruiters', compact('recruiters'));
    }

    public function approveRecruiter(): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('admin/recruiters'); return; }
        $action = $_POST['action'] ?? '';
        $userId = (int)($_POST['user_id'] ?? 0);
        if ($action === 'approve') (new User())->approve($userId);
        elseif ($action === 'deactivate') (new User())->deactivate($userId);
        $this->redirect('admin/recruiters');
    }

    public function seekers(): void {
        $this->requireRole('admin');
        $seekers = (new User())->findAllByRole('seeker');
        $this->render('admin/seekers', compact('seekers'));
    }

    public function deactivateSeeker(): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('admin/seekers'); return; }
        (new User())->deactivate((int)($_POST['user_id'] ?? 0));
        $this->redirect('admin/seekers');
    }

    public function categories(): void {
        $this->requireRole('admin');
        $categories = (new Category())->jobCounts();
        $errors     = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            if ($action === 'create') {
                $name = trim($_POST['name'] ?? '');
                if (!$name) $errors[] = 'Category name is required.';
                else (new Category())->create($name, trim($_POST['description'] ?? ''));
            } elseif ($action === 'delete') {
                $catId = (int)($_POST['cat_id'] ?? 0);
                if ((new Category())->hasActiveJobs($catId)) {
                    $errors[] = 'Cannot delete a category that has active jobs.';
                } else {
                    (new Category())->delete($catId);
                }
            }
            $categories = (new Category())->jobCounts();
        }

        $this->render('admin/categories', compact('categories', 'errors'));
    }

    public function jobs(): void {
        $this->requireRole('admin');
        $keyword = trim($_GET['keyword'] ?? '');
        $status  = trim($_GET['status']  ?? '');
        $jobs = (new Job())->findAll(array_filter(['keyword' => $keyword, 'status' => $status]));
        $this->render('admin/jobs', compact('jobs', 'keyword', 'status'));
    }

    public function toggleFeatured(): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['error' => 'Method not allowed'], 405);
            return;
        }
        $jobId   = (int)($_POST['job_id'] ?? 0);
        $newVal  = (new Job())->toggleFeatured($jobId);
        $this->json(['featured' => $newVal]);
    }

    public function complaints(): void {
        $this->requireRole('admin');
        $status     = $_GET['status'] ?? '';
        $complaints = (new Complaint())->findAll($status);
        $this->render('admin/complaints', compact('complaints', 'status'));
    }

    public function resolveComplaint(): void {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('admin/complaints'); return; }
        $id   = (int)($_POST['complaint_id'] ?? 0);
        $note = trim($_POST['admin_note'] ?? '');
        (new Complaint())->resolve($id, $note);
        $this->redirect('admin/complaints');
    }

    public function analytics(): void {
        $this->requireRole('admin');
        $userModel = new User();
        $counts    = $userModel->countByRole();
        $stats = [
            'seekers'    => $counts['seeker']    ?? 0,
            'employers'  => $counts['employer']   ?? 0,
            'recruiters' => $counts['recruiter']  ?? 0,
            'jobs_active'=> (new Job())->countActive(),
            'apps_30'    => (new Application())->recentCount(30),
            'jobs_30'    => (new Job())->recentCount(30),
        ];
        $byCat = (new Job())->countByCategory();
        $this->render('admin/analytics', compact('stats', 'byCat'));
    }
}
