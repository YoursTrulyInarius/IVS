<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/db.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (
    !empty($data->username) &&
    !empty($data->email) &&
    !empty($data->password) &&
    !empty($data->full_name)
) {
    // Sanitize
    $username = htmlspecialchars(strip_tags($data->username));
    $email = htmlspecialchars(strip_tags($data->email));
    $full_name = htmlspecialchars(strip_tags($data->full_name));
    $role = isset($data->role) ? htmlspecialchars(strip_tags($data->role)) : 'student';
    $student_id = isset($data->student_id) ? htmlspecialchars(strip_tags($data->student_id)) : null;
    $department = isset($data->department) ? htmlspecialchars(strip_tags($data->department)) : null;

    // Validate Status Logic
    if ($role === 'student' && empty($student_id)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Student ID is required for students."]);
        exit;
    }

    if ($role === 'teacher' && empty($department)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Department is required for teachers."]);
        exit;
    }

    // Check if user exists
    $check_query = "SELECT id FROM users WHERE username = :username OR email = :email";
    $stmt = $db->prepare($check_query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Username or Email already exists."]);
        exit;
    }

    // Create User
    $query = "INSERT INTO users SET username=:username, email=:email, password_hash=:password, full_name=:full_name, role=:role, student_id=:student_id, department=:department";
    $stmt = $db->prepare($query);

    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);

    $stmt->bindParam(":username", $username);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":password", $password_hash);
    $stmt->bindParam(":full_name", $full_name);
    $stmt->bindParam(":role", $role);
    $stmt->bindParam(":student_id", $student_id);
    $stmt->bindParam(":department", $department);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(["status" => "success", "message" => "User was created."]);
    } else {
        http_response_code(503);
        echo json_encode(["status" => "error", "message" => "Unable to create user."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Incomplete data."]);
}