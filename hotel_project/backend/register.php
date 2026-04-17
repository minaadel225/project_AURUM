<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $errors = [];
    
    if (empty($first_name)) $errors[] = 'First name required';
    if (empty($last_name)) $errors[] = 'Last name required';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
    
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
        
        try {
            $stmt->execute([$first_name, $last_name, $email, $phone, $hashed]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            $_SESSION['role'] = 'user';
            redirect('../x.html?registered=1');
        } catch(PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $errors[] = 'Email already exists';
            } else {
                $errors[] = 'Registration failed';
            }
        }
    }
    
    $_SESSION['register_errors'] = $errors;
    redirect('../x.html');
}
?>