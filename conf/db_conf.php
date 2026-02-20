<?php

$dsn = "mysql:host=localhost;dbname=myfirstapp";

$dbemail = "root";
$dbpassword = "";   // no space!

try {
    $pdo = new PDO($dsn, $dbemail, $dbpassword);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
