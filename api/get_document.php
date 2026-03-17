<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

include_once '../config/db.php';

if (!isset($_GET['id'])) {
    echo json_encode(["status" => "error", "message" => "Missing verification ID"]);
    exit;
}

$database = new Database();
$db = $database->getConnection();

$query = "SELECT document_data, document_type FROM verifications WHERE id = ? LIMIT 1";
$stmt = $db->prepare($query);
$stmt->execute([$_GET['id']]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result) {
    $response = [
        "status" => "success",
        "document_data" => $result['document_data'],
        "document_type" => $result['document_type']
    ];
    $json = json_encode($response);
    if ($json === false) {
        echo json_encode(["status" => "error", "message" => "JSON Encoding Error: " . json_last_error_msg()]);
    } else {
        echo $json;
    }
} else {
    echo json_encode(["status" => "error", "message" => "Document record not found in database"]);
}
