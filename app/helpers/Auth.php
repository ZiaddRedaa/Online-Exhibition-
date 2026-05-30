<?php

class Auth
{
    private static function ensureSessionStarted()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    public static function login($user)
    {
        self::ensureSessionStarted();
        $_SESSION['user'] = [
            'name'  => $user['name'],
            'national_id' => $user['national_id'],
            'email' => $user['email'],
            'role'  => $user['role'] ,
            'phone' => $user['phone'],
            'city'  => $user['city']
        ];
    }

    public static function logout()
    {
        self::ensureSessionStarted();
        unset($_SESSION['user']);
    }

    public static function user()
    {
        self::ensureSessionStarted();
        return $_SESSION['user'] ?? null;
    }

    public static function check()
    {
        self::ensureSessionStarted();
        return isset($_SESSION['user']);
    }

    public static function role($requiredRole)
    {
        if (!self::check()) {
            return false;
        }

        return $_SESSION['user']['role'] === $requiredRole;
    }



}
