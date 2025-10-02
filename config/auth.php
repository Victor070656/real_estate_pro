<?php
// Authentication Functions

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get current user data
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }

    global $conn;
    $user_id = $_SESSION['user_id'];

    $stmt = mysqli_prepare($conn, "SELECT id, name, email, phone, role, profile_image, status FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

// Check if user has specific role
function hasRole($role) {
    if (!isLoggedIn()) {
        return false;
    }
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
}

// Require specific role
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header('Location: ' . SITE_URL . '/index.php');
        exit();
    }
}

// Require admin role
function requireAdmin() {
    requireRole('admin');
}

// Require agent role
function requireAgent() {
    requireRole('agent');
}

// Require buyer role
function requireBuyer() {
    requireRole('buyer');
}

// Login user
function loginUser($email, $password) {
    global $conn;

    $stmt = mysqli_prepare($conn, "SELECT id, name, email, password, role, status FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if ($user['status'] !== 'active') {
            return ['success' => false, 'message' => 'Your account has been deactivated.'];
        }

        if ($password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            return ['success' => true, 'role' => $user['role']];
        }
    }

    return ['success' => false, 'message' => 'Invalid email or password.'];
}

// Register user
function registerUser($name, $email, $password, $phone = null, $role = 'buyer') {
    global $conn;

    // Check if email already exists
    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        return ['success' => false, 'message' => 'Email already exists.'];
    }

    // Insert user
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $password, $phone, $role);

    if (mysqli_stmt_execute($stmt)) {
        return ['success' => true, 'message' => 'Registration successful!'];
    }

    return ['success' => false, 'message' => 'Registration failed. Please try again.'];
}

// Logout user
function logoutUser() {
    session_destroy();
    header('Location: ' . SITE_URL . '/login.php');
    exit();
}

// Redirect based on role
function redirectToDashboard($role) {
    switch ($role) {
        case 'admin':
            header('Location: ' . SITE_URL . '/admin/index.php');
            break;
        case 'agent':
            header('Location: ' . SITE_URL . '/agent/index.php');
            break;
        case 'buyer':
            header('Location: ' . SITE_URL . '/buyer/index.php');
            break;
        default:
            header('Location: ' . SITE_URL . '/index.php');
    }
    exit();
}
?>
