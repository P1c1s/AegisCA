<?php
// src/Classes/Auth.php

class Auth {

    public static function updateLanguage($userId, $lang) {
        global $pdo;
        $allowedLangs = $GLOBALS['supported_langs'] ?? ['it', 'en'];
        if (!in_array($lang, $allowedLangs, true)) {
            return false;
        }

        $stmt = $pdo->prepare("UPDATE users SET default_lang = ? WHERE id = ?");
        if ($stmt->execute([$lang, $userId])) {
            $_SESSION['lang'] = $lang;
            return true;
        }
        return false;
    }

    public static function login($username, $password) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Hash fittizio per mantenere costante il tempo di risposta ed evitare user enumeration
        $dummyHash = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        $hashToVerify = $user ? $user['password'] : $dummyHash;

        if (password_verify($password, $hashToVerify) && $user) {
            // Rigenera l'ID di sessione per prevenire attacchi di Session Fixation
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }

            // Aggiorna l'hash della password se l'algoritmo o il costo predefinito è cambiato
            if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $upd->execute([$newHash, $user['id']]);
            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['lang'] = $user['default_lang'] ?? 'it';
            return true;
        }

        return false;
    }

    public static function signup($username, $password) {
        global $pdo;
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            return $stmt->execute([$username, $hashedPassword]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public static function changePassword($userId, $newPassword) {
        global $pdo;
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hashedPassword, $userId])) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            return true;
        }
        return false;
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
}