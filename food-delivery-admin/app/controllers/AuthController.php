<?php
class AuthController extends Controller {

    public function login() {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            require_once "app/models/Users.php";

            $userModel = new User();

            $user = $userModel->findByEmail($email);

            if ($user) {

                if (password_verify($password, $user['password_hash'])) {

                    if ($user['role'] !== 'admin') {
                        die("Access Denied");
                    }

                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_name'] = $user['name'];
                    $_SESSION['admin_role'] = $user['role'];

                    header("Location: " . BASE_URL . "dashboard");
                    exit;

                } else {

                    $error = "Invalid Password";
                }

            } else {

                $error = "User Not Found";
            }

            $this->view("auth/login", [
                "error" => $error
            ]);

        } else {

            $this->view("auth/login");
        }
    }

    public function logout() {

        session_destroy();

        header("Location: " . BASE_URL . "auth/login");
        exit;
    }
}