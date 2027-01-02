<?php

declare(strict_types=1);

final class User
{
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_STAFF = 'staff';
    public const ROLE_ADMIN = 'admin';

    private function __construct(
        public readonly int $userId,
        public readonly string $name,
        public readonly string $email,
        private readonly string $passwordHash,
        public readonly string $role
    ) {
    }

    public static function register(string $name, string $email, string $password): self
    {
        Database::run(
            'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)',
            [$name, $email, password_hash($password, PASSWORD_DEFAULT), self::ROLE_CUSTOMER]
        );

        return self::findById((int) Database::connection()->lastInsertId());
    }

    public static function authenticate(string $email, string $password): ?self
    {
        $user = self::findByEmail($email);

        if ($user === null || !password_verify($password, $user->passwordHash)) {
            return null;
        }

        return $user;
    }

    public static function findById(int $userId): ?self
    {
        return self::fromRow(Database::run('SELECT * FROM users WHERE user_id = ?', [$userId])->fetch());
    }

    public static function findByEmail(string $email): ?self
    {
        return self::fromRow(Database::run('SELECT * FROM users WHERE email = ?', [$email])->fetch());
    }

    private static function fromRow(array|false $row): ?self
    {
        if ($row === false) {
            return null;
        }

        return new self((int) $row['user_id'], $row['name'], $row['email'], $row['password_hash'], $row['role']);
    }
}
