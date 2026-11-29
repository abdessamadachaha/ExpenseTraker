<?php 
    declare(strict_types = 1);

    class AuthMiddleware {
        public function handle(): void {
            if (!isset($_SESSION['user_id'])) {
                header("Location: /expensetraker/login");
                exit;
            }
        }
    }
?>