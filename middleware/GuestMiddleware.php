<?php 
    declare(strict_types = 1);

    class GuestMiddleware {
        public function handle(): void {
            if (isset($_SESSION['user_id'])) {
                header("Location: /expensetraker/");
                exit;
            }
        }
    }
?>