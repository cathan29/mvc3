<?php
class AuthController {
    
    // No model needed for a hardcoded login
    public function __construct() {
        // No dependencies
    }

    /**
     * 🧩 LOGIN with hardcoded admin credentials
     */
    public function login($input) {
        $email = trim($input['email'] ?? '');
        $password = trim($input['password'] ?? '');

        // Your hardcoded admin credentials
        $ADMIN_EMAIL = 'admin@local.com';
        $ADMIN_PASS  = 'admin123';

        if ($email === $ADMIN_EMAIL && $password === $ADMIN_PASS) {
            // Password is correct! Start the session.
            session_start(); // Ensure session is started
            $_SESSION['user'] = [
                'id' => 1,
                'fullname' => 'Admin User'
            ];

            return ['status' => 'success', 'message' => 'Login successful!'];
        } else {
            // Invalid credentials
            return ['status' => 'error', 'message' => 'Invalid email or password.'];
        }
    }

    /**
     * 🧩 LOGOUT
     */
    public function logout() {
        // This method remains unchanged
        session_start();
        session_unset();
        session_destroy();
        header("Location: /mvc_crud_oop/public/login.php");
        exit;
    }

    // The 'register' method has been removed.
    // The 'faceLogin' method has been removed.
}
?>