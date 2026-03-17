<?php
include_once 'config/db.php';
$database = new Database();
$db = $database->getConnection();
$query = "SELECT id, status FROM verifications ORDER BY id DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows);
?>
