<?php

require_once __DIR__ . "/../config/database.php";

class User
{
    public static function findUserByEmail(string $email)
    {
        $db = Database::getConnection();
        try {
            $stmt = $db->prepare(
                "SELECT * from users WHERE email =  :email LIMIT 1",
            );
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            return $user ?: null;
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function createUser(
        string $name,
        string $email,
        string $hash,
        ?string $rememberToken = null,
        ?string $rememberTokenExpiry = null,
    ) {
        $db = Database::getConnection();

        try {
            $stmt = $db->prepare("INSERT INTO users (name, email, password_hash, remember_token, remember_token_expiry)
            VALUES (:name, :email, :password_hash, :remember_token, :remember_token_expiry) ");
            $stmt->execute([
                ":name" => $name,
                ":email" => $email,
                ":password_hash" => $hash,
                ":remember_token" => $rememberToken,
                ":remember_token_expiry" => $rememberTokenExpiry,
            ]);

            return $db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }
}

?>
