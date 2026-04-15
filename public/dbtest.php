<?php

echo "php";

try {
    $pdo = new PDO("pgsql:host=localhost;dbname=assetmanagement", "admin", "admin");
    echo "OK CONNECTED!";
} catch (PDOException $e) {
    echo $e->getMessage();
}
