<?php
class AuthController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        $this->users = new UserModel();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->users->findByEmail($email);
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'company_id' => $user['company_id'],
                    'store_id' => $user['store_id'],
                ];

                if ($user['role'] === 'provider') {
                    redirect('provider/dashboard');
                }

                redirect('company/dashboard');
            }

            $error = 'Invalid credentials.';
            $this->renderPartial('auth/login', compact('error'));
            return;
        }

        $this->renderPartial('auth/login');
    }

    public function logout(): void
    {
        session_destroy();
        redirect('auth/login');
    }
}
