<?php 
    declare(strict_types = 1);

    class Usercontroller {
        private Usermodel $usermodel;

        public function __construct(Usermodel $usermodel)
        {
            $this->usermodel = $usermodel;
        }

        public function showSignup(array $response = []): void {
            require __DIR__. "/../views/auth/sign.php";
        }

        public function showLogin(array $response = []): void {
            require __DIR__. "/../views/auth/login.php";
        }

        public function store(): void {
            $response = [];
            if (isset($_POST['sign'])) {
                $fullname = trim($_POST['fullname']);
                $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
                $password = trim($_POST['password']) ?? '';

                if (!empty($fullname) && !empty($email) && !empty($password) && $this->usermodel->findByEmail($email) === false) {
                    $pattern = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
                    if (strlen($password) >= 8 && preg_match($pattern, $email)) {
                        try {
                            $success = $this->usermodel->create($fullname, $email, $password);

                            if ($success) {
                                $response['success'] = true;
                                $response['message'] = 'user signup by successfly';
                                $this->showSignup($response);
                                return;
                            } else {
                                $response['success'] = false;
                                $response['message'] = 'Unable to create use';
                            }
                        } catch (PDOException $e) {
                            error_log($e->getMessage());
                            $response['success'] = false;
                            $response['message'] = 'Failed to create user';
                        }
                    } else {
                        $response['success'] = false;
                        $response['message'] = 'Invalid Email and Password should contains at less 8 characters';
                    }
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Please fill all Fields';
                }
            }
            $this->showSignup($response);
        }



        public function check(): void {
            $response = [];

            if (isset($_POST['login'])) {
                $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
                $password = trim($_POST['password']) ?? '';

                $user = $email !== false ? $this->usermodel->findByEmail($email) : false;

                if ($user !== false && password_verify($password, $user->password)) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user->id;

                    header("Location: /expensetraker/dashboard");
                    exit;
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Invalid email or password.';
                }

            }
            $this->showLogin($response);
        }

        public function dashboard(): void {
            if (!isset($_SESSION['user_id'])) {
                header("Location: /expensetraker/login");
                exit;
            }
            $userId = (int) $_SESSION['user_id'];
            $user = $this->usermodel->findById($userId);

            if ($user === false) {
                header("Location: /expensetraker/login");
                exit;
            }

            require __DIR__. "/../views/dashboard.php";
        }
    }


?>