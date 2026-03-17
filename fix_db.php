<?php
include_once 'config/db.php';
$database = new Database();
$db = $database->getConnection();

try {
    // Add document_data column to verifications table
    $query = "ALTER TABLE verifications ADD COLUMN document_data LONGTEXT AFTER document_type";
    $db->exec($query);
    echo json_encode(["status" => "success", "message" => "Column added successfully"]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
