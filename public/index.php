<?php
// index.php

// A very simple “router”
$page = $_GET["page"] ?? "home";

if ($page === "home") {
    echo "<h1>Welcome</h1>";
}

if ($page === "about") {
    echo "<h1>About Page</h1>";
}
