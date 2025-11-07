<?php
require 'db.php'; // ✅ gumamit ng existing mo

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $address = trim($_POST['address']);
    $birthdate = $_POST['birthdate'];
    $phone_number = $_POST['phone_number'];
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        // ✅ 1. Kunin latest ID sa table
        $stmt = $pdo->query("SELECT id FROM users ORDER BY id DESC LIMIT 1");
        $lastRow = $stmt->fetch();
        $nextId = $lastRow ? $lastRow['id'] + 1 : 1;

        // ✅ 2. Format account_id as 3 digits (001, 002, 003…)
        $account_id = str_pad($nextId, 3, '0', STR_PAD_LEFT);

        // ✅ 3. Insert user record
        $insert = $pdo->prepare("
            INSERT INTO users (account_id, full_name, address, birthdate, phone_number, email, password)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $insert->execute([$account_id, $full_name, $address, $birthdate, $phone_number, $email, $password]);

        // ✅ 4. Redirect or success response
        echo "<script>alert('Account created successfully! Your Account ID: $account_id');
              window.location.href='login.html';</script>";

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}
?>
