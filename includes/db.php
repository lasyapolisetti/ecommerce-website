<?php
$host = 'sql100.infinityfree.com';
$dbname = 'if0_40772925_ecommerce';
$user = 'if0_40772925';
$password = getenv('DB_PASSWORD') ?: 'YOUR_DB_PASSWORD';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>