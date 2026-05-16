<?php

class AuthController extends Controller {

    public function index(): void {
        $this->redirect('auth/login');
    }

    public function login(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        // Already logged in
        if (isset($_SESSION['user_id'])) {
            $validRoles = ['seeker', 'employer', 'recruiter', 'admin'];
            if (!in_array($_SESSION['role'] ?? '', $validRoles)) {
                // Corrupt/stale session with an unrecognised role — clear it to
                // avoid an infinite redirect loop and let the user log in fresh.
                session_unset();
                session_destroy();
                session_start();
            } else {
                // Re-check DB for employer/recruiter with stale unverified session
                if (in_array($_SESSION['role'], ['employer', 'recruiter']) && empty($_SESSION['is_verified'])) {
                    $fresh = (new User())->findById((int)$_SESSION['user_id']);
                    if ($fresh && $fresh['is_verified']) {
                        $_SESSION['is_verified'] = 1;
                    } else {
                        $this->redirect('auth/pending');
                        return;
                    }
                }
                $this->redirectByRole($_SESSION['role']);
                return;
            }
        }

        $errors = [];
        $email  = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password =       $_POST['password'] ?? '';

            if (!$email || !$password) {
                $errors[] = 'Email and password are required.';
            } else {
                $user = (new User())->findByEmail($email);
                if (!$user || !password_verify($password, $user['password_hash'])) {
                    $errors[] = 'Invalid email or password.';
                } elseif (!$user['is_active']) {
                    $errors[] = 'Your account has been deactivated. Contact support.';
                } elseif (!$user['is_verified'] && in_array($user['role'], ['employer', 'recruiter'])) {
                    // Let them through but flag for the session guard
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['role']       = $user['role'];
                    $_SESSION['name']       = $user['name'];
                    $_SESSION['email']      = $user['email'];
                    $_SESSION['is_verified'] = 0;
                    $_SESSION['profile_pic'] = $user['profile_pic'];
                    $this->redirect('auth/pending');
                    return;
                } else {
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['role']       = $user['role'];
                    $_SESSION['name']       = $user['name'];
                    $_SESSION['email']      = $user['email'];
                    $_SESSION['is_verified'] = (int)$user['is_verified'];
                    $_SESSION['profile_pic'] = $user['profile_pic'];
                    $this->redirectByRole($user['role']);
                    return;
                }
            }
        }

        $this->render('auth/login', ['errors' => $errors, 'email' => $email]);
    }

    public function register(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (isset($_SESSION['user_id'])) {
            $validRoles = ['seeker', 'employer', 'recruiter', 'admin'];
            if (!in_array($_SESSION['role'] ?? '', $validRoles)) {
                session_unset();
                session_destroy();
                session_start();
            } else {
                if (in_array($_SESSION['role'], ['employer', 'recruiter']) && empty($_SESSION['is_verified'])) {
                    $fresh = (new User())->findById((int)$_SESSION['user_id']);
                    if ($fresh && $fresh['is_verified']) {
                        $_SESSION['is_verified'] = 1;
                    } else {
                        $this->redirect('auth/pending');
                        return;
                    }
                }
                $this->redirectByRole($_SESSION['role']);
                return;
            }
        }

        $errors = [];
        $input  = ['name' => '', 'email' => '', 'phone' => '', 'role' => 'seeker'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input['name']  = trim($_POST['name']     ?? '');
            $input['email'] = trim($_POST['email']    ?? '');
            $input['phone'] = trim($_POST['phone']    ?? '');
            $input['role']  =       $_POST['role']    ?? 'seeker';
            $password       =       $_POST['password'] ?? '';
            $confirm        =       $_POST['confirm']  ?? '';

            if (!$input['name'])  $errors[] = 'Full name is required.';
            if (!$input['email'] || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'A valid email address is required.';
            }
            if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
            if ($password !== $confirm) $errors[] = 'Passwords do not match.';
            if (!in_array($input['role'], ['seeker', 'employer', 'recruiter'])) {
                $errors[] = 'Invalid role selected.';
            }

            if (empty($errors)) {
                $userModel = new User();
                if ($userModel->findByEmail($input['email'])) {
                    $errors[] = 'An account with that email already exists.';
                } else {
                    $userId = $userModel->create([
                        'name'     => $input['name'],
                        'email'    => $input['email'],
                        'phone'    => $input['phone'],
                        'password' => $password,
                        'role'     => $input['role'],
                    ]);

                    if ($input['role'] === 'seeker') {
                        $stmt = db()->prepare('INSERT INTO seeker_profiles (user_id) VALUES (?)');
                        $stmt->bind_param('i', $userId);
                        $stmt->execute();

                        $_SESSION['user_id']     = $userId;
                        $_SESSION['role']        = 'seeker';
                        $_SESSION['name']        = $input['name'];
                        $_SESSION['email']       = $input['email'];
                        $_SESSION['is_verified'] = 1;
                        $_SESSION['profile_pic'] = null;
                        $this->redirect('seeker/dashboard');
                        return;
                    } else {
                        $this->redirect('auth/pending');
                        return;
                    }
                }
            }
        }

        $this->render('auth/register', ['errors' => $errors, 'input' => $input]);
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        $this->redirect('auth/login');
    }

    public function pending(): void {
        $this->render('auth/pending', []);
    }

    private function redirectByRole(string $role): void {
        $map = [
            'seeker'    => 'seeker/dashboard',
            'employer'  => 'employer/dashboard',
            'recruiter' => 'recruiter/dashboard',
            'admin'     => 'admin/dashboard',
        ];
        $this->redirect($map[$role] ?? 'auth/login');
    }
}
