<?php

class Auth
{
    public static function register(
        string $name,
        string $email,
        string $password,
        bool $remember,
    ) {
        #sanitize
        $name = trim($name);
        $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
        $password = trim($password);

        #validate
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ["error" => "Invalid email format"];
        }

        if (strlen($password) < 6) {
            return ["error" => "Password must be at least 6 characters"];
        }

        $existing = User::findUserByEmail($email);
        if ($existing) {
            return ["error" => "Email already exists"];
        }

        #hash pw
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $newUserId = User::createUser($name, $email, $hash, $remember);

        if (!$newUserId) {
            return ["error" => "Failed to create user (Database error)"];
        }

        return [
            "success" => true,
            "user_id" => $newUserId,
        ];
    }
}

?>
