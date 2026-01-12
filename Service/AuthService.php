<?php

namespace Service;

use Models\UserDAO;

class AuthService {
    
    public static function login(string $username, string $password): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $userDAO = new UserDAO();
        $userData = $userDAO->getByUsername($username);
        
        if (!$userData) {
            return;
        }
        
        if (!password_verify($password, $userData['hash_pwd'])) {
            return;
        }
        
        $_SESSION['userUID'] = $userData['id'];
        $_SESSION['username'] = $userData['username'];
        $_SESSION['timeout'] = time() + 1800;
    }
    
    public static function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['userUID']);
        unset($_SESSION['username']);
        unset($_SESSION['timeout']);
        session_destroy();
    }
    
    public static function isLoggedIn(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['userUID']) || !isset($_SESSION['timeout'])) {
            return false;
        }
        
        if (time() > $_SESSION['timeout']) {
            self::logout();
            return false;
        }
        
        $_SESSION['timeout'] = time() + 1800;
        return true;
    }
}