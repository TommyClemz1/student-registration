<?php

class Database
{
    public static function connect(): PDO
    {
        // XAMPP's default login is "root" with no password.
        // This is for local development only.
        return new PDO(
            'mysql:host=localhost;dbname=student_registration;charset=utf8mb4',
            'root',
            '',
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
}