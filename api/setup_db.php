<?php
$host = "localhost";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Read SQL
    $sql = file_get_contents(__DIR__ . "/../database.sql");
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $stmt) {
        if (!empty($stmt)) {
            $pdo->exec($stmt);
        }
    }

    // Seed Admin
    $admin_pass = password_hash("admin123", PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO sivs_db.users (username, email, password_hash, full_name, role) VALUES ('admin', 'admin@school.edu', :pass, 'System Administrator', 'admin') ON DUPLICATE KEY UPDATE password_hash=:pass");
    $stmt->execute([':pass' => $admin_pass]);

    echo "Database setup complete. Admin user created (Pass: admin123).";
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}
?>