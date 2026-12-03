<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "PHP: OK <br>";
echo "VERSION: " . phpversion() . "<br>";
echo "PDO loaded: " . (extension_loaded('pdo') ? 'YES' : 'NO') . "<br>";
echo "PDO_MYSQL loaded: " . (extension_loaded('pdo_mysql') ? 'YES' : 'NO') . "<br>";

try {
    $host = getenv('DB_HOST') ?: 'localhost';
    $port = getenv('DB_PORT') ?: '3306';
    $name = getenv('DB_NAME') ?: 'laravel';
    $user = getenv('DB_USERNAME') ?: 'root';
    $pass = getenv('DB_PASSWORD') ?: '';

    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name", $user, $pass);
    echo "DATABASE: BERHASIL TERSAMBUNG";
} catch (\Throwable $e) {
    echo "DATABASE GAGAL: " . $e->getMessage();
}
?>