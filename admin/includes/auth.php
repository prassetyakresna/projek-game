<?php
// Authentication Functions

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }
}

function getAdminData() {
    if (!isAdminLoggedIn()) {
        return null;
    }
    
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}

function hasPermission($module, $action) {
    if (!isAdminLoggedIn()) {
        return false;
    }
    
    $admin = getAdminData();
    if ($admin['role'] === 'super_admin') {
        return true;
    }
    
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT can_view, can_create, can_edit, can_delete 
        FROM admin_permissions 
        WHERE role = ? AND module = ?
    ");
    $stmt->execute([$admin['role'], $module]);
    $perm = $stmt->fetch();
    
    if (!$perm) return false;
    
    switch ($action) {
        case 'view': return $perm['can_view'];
        case 'create': return $perm['can_create'];
        case 'edit': return $perm['can_edit'];
        case 'delete': return $perm['can_delete'];
        default: return false;
    }
}

function loginAdmin($username, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['admin_name'] = $admin['full_name'];
        
        // Update last login
        $updateStmt = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE admin_id = ?");
        $updateStmt->execute([$admin['admin_id']]);
        
        return true;
    }
    
    return false;
}

function logoutAdmin() {
    session_destroy();
    header('Location: ' . ADMIN_URL . '/login.php');
    exit;
}
