<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

include_once '../config/db.php';

$database = new Database();
$db = $database->getConnection();

// Total users
$query = "SELECT COUNT(*) as total FROM users";
$stmt = $db->prepare($query);
$stmt->execute();
$total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Pending Verifications
$query = "SELECT COUNT(*) as pending FROM verifications WHERE status = 'pending'";
$stmt = $db->prepare($query);
$stmt->execute();
$pending_verifications = $stmt->fetch(PDO::FETCH_ASSOC)['pending'];

// Verified Users
$query = "SELECT COUNT(*) as verified FROM verifications WHERE status = 'verified'";
$stmt = $db->prepare($query);
$stmt->execute();
$verified_users = $stmt->fetch(PDO::FETCH_ASSOC)['verified'];

// Rejected Users
$query = "SELECT COUNT(*) as rejected FROM verifications WHERE status = 'rejected'";
$stmt = $db->prepare($query);
$stmt->execute();
$rejected_users = $stmt->fetch(PDO::FETCH_ASSOC)['rejected'];

// Pending List Detailed
$query = "SELECT v.id, v.document_type, v.created_at, u.full_name 
          FROM verifications v 
          JOIN users u ON v.user_id = u.id 
          WHERE v.status = 'pending' 
          ORDER BY v.created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_pending = $stmt->fetchAll(PDO::FETCH_ASSOC);

// All Students
$query = "SELECT u.id, u.full_name, u.email, u.username, u.role, 
          (SELECT status FROM verifications WHERE user_id = u.id ORDER BY created_at DESC LIMIT 1) as v_status
          FROM users u 
          WHERE u.role = 'student'
          ORDER BY u.full_name ASC";
$stmt = $db->prepare($query);
$stmt->execute();
$all_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    "stats" => [
        "total_users" => $total_users,
        "pending" => $pending_verifications,
        "verified" => $verified_users,
        "rejected" => $rejected_users
    ],
    "pending_list" => $recent_pending,
    "all_students" => $all_students
]);
?>