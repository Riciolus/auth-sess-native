<?php
require_once __DIR__ . "/../app/core/User.php";
require_once __DIR__ . "/../app/core/Auth.php";

$createacc = Auth::register("rici", "rici@gmail.com", "password123", false);

var_dump($createacc);
?>
