<?php
require_once 'Database.php';
use App\Config\Database;
try {
$db = Database::connect();
echo "Databse connected";
} catch(Exception $e) {
    echo "Database error: " . $e->getMessage();
}
?>