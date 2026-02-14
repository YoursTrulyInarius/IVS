<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/db.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->verification_id) && !empty($data->status)) {
    // START TRANSACTION
    $db->beginTransaction();

    try {
        $query = "UPDATE verifications SET status = :status, notes = :notes WHERE id = :id";
        $stmt = $db->prepare($query);

        $status = htmlspecialchars(strip_tags($data->status));
        $notes = isset($data->notes) ? htmlspecialchars(strip_tags($data->notes)) : '';
        $id = htmlspecialchars(strip_tags($data->verification_id));

        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':notes', $notes);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            $db->commit();
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "Verification updated."]);
        } else {
            $db->rollBack();
            http_response_code(503);
            echo json_encode(["status" => "error", "message" => "Unable to update verification."]);
        }
    } catch (Exception $e) {
        $db->rollBack();
        http_response_code(503);
        echo json_encode(["status" => "error", "message" => "Error: " . $e->getMessage()]);
    }

} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Incomplete data."]);
}
?>