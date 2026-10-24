<?php

declare(strict_types=1);

final class AuthController extends Controller
{
    public function login(): void
    {
        if (isset($_SESSION['user']['id'])) {
            $this->redirect('dashboard');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $submittedToken = $_POST['csrf_token'] ?? '';
            $sessionToken = $_SESSION['csrf_token'] ?? '';

            if (
                !is_string($submittedToken)
                || !is_string($sessionToken)
                || $sessionToken === ''
                || !hash_equals($sessionToken, $submittedToken)
            ) {
                http_response_code(403);
                $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
            } else {
                $username = trim((string) ($_POST['username'] ?? ''));
                $password = (string) ($_POST['password'] ?? '');

                if ($username === '' || $password === '') {
                    $error = 'Username dan password wajib diisi.';
                } else {
                    try {
                        $user = $this->model('User')->findByUsername($username);

                        if (
                            $user !== null
                            && password_verify($password, $user['password'])
                        ) {
                            session_regenerate_id(true);

                            $_SESSION['user'] = [
                                'id' => (int) $user['id'],
                                'name' => $user['name'],
                                'username' => $user['username'],
                                'role' => $user['role'],
                            ];

                            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                            $this->redirect('dashboard');
                        }

                        $error = 'Username atau password salah.';
                    } catch (Throwable $exception) {
                        error_log('Login error: ' . $exception->getMessage());
                        http_response_code(500);
                        $error = 'Login gagal karena masalah server. Periksa log PHP.';
                    }
                }
            }
        }

        if (
            !isset($_SESSION['csrf_token'])
            || !is_string($_SESSION['csrf_token'])
        ) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $this->view('auth/login', [
            'title' => 'Login',
            'error' => $error,
            'csrfToken' => $_SESSION['csrf_token'],
        ]);
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method Not Allowed';
            return;
        }

        $submittedToken = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            !is_string($submittedToken)
            || !is_string($sessionToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $submittedToken)
        ) {
            http_response_code(403);
            echo 'Token CSRF tidak valid.';
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $cookie['path'],
                'domain' => $cookie['domain'],
                'secure' => $cookie['secure'],
                'httponly' => $cookie['httponly'],
                'samesite' => $cookie['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();

        $this->redirect('auth/login');
    }
}