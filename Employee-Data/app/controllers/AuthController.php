<?php

require_once __DIR__ . '/../core/Controller.php';

class AuthController extends Controller
{
    public function login()
    {
        $db = require __DIR__ . '/../../config/database.php';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $stmt = $db->prepare(
                "SELECT * FROM users WHERE username = ?"
            );

            $stmt->execute([
                $_POST['username'] ?? ''
            ]);

            $user = $stmt->fetch();

            if (
                $user &&
                password_verify(
                    $_POST['password'] ?? '',
                    $user['password']
                )
            ) {
                session_regenerate_id(true);
                $_SESSION['user'] = $user['username'];

                $this->redirect('/employees');
            }

            $error = 'Username atau password salah.';
        }

        $this->view('employee/login', [
            'error' => $error ?? ''
        ]);
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();

        $this->redirect('/login');
    }
}