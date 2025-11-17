# PDO Connection
<?php class Database
{
    // Hold single PDO instance (singleton style)
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        // If already connected, just return it
        if (self::$connection !== null) {
            return self::$connection;
        }

        $host = "127.0.0.1";
        $db = "db_auth-sessoion";
        $user = "root";
        $pass = "";
        $charset = "utf8mb4";

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // throw exceptions
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // fetch as assoc arrays
            PDO::ATTR_EMULATE_PREPARES => false, // use real prepared statements
        ];

        try {
            self::$connection = new PDO($dsn, $user, $pass, $options);
            return self::$connection;
        } catch (PDOException $e) {
            // Don't echo raw error to user in real apps
            // For now, you can log it and throw a generic exception
            throw new RuntimeException("Database connection error.");
        }
    }
}
?>
