<?php
class SessionManager {
    public function __construct() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login($username) {
        $_SESSION['username'] = $username;
    }

    public function logout() {
        session_destroy();
    }

    public function isLoggedIn() {
        return isset($_SESSION['username']);
    }

    public function requireLogin() {
        if(!$this->isLoggedIn()) {
            header("Location: login.php");
            exit;
        }
    }

    public function getUsername() {
        return $_SESSION['username'] ?? null;
    }
}
?>
