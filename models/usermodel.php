<?php 
    declare(strict_types = 1);

    class Usermodel {
        private PDO $database;

        public function __construct(PDO $database)
        {
            $this->database = $database;
        }

        public function create(string $fullname, string $email, string $password): bool {
            $stmt = $this->database->prepare("INSERT INTO user(full_name, email, password) VALUES(:fullname, :email, :password)");
            return $stmt->execute([
                "fullname" => $fullname,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ]);
        }

        public function findByEmail(string $email): object | false {
            $stmt = $this->database->prepare("SELECT * FROM user WHERE email = :email");
            $stmt->execute([
                "email" => $email
            ]);

            return $stmt->fetch();
        }

         public function findById(int $id): object | false {
            $stmt = $this->database->prepare("SELECT * FROM user WHERE id = :id");
            $stmt->execute([
                "id" => $id
            ]);

            return $stmt->fetch();
        }
    }
?>