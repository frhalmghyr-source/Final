<?php

declare(strict_types=1);

final class AuthController
{
    public function register(string $name, string $email, string $password, string $confirmation): array
    {
        $errors = $this->validateRegistration($name, $email, $password, $confirmation);

        if ($errors !== []) {
            return $errors;
        }

        try {
            User::register($name, $email, $password);
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? null) !== 1062) {
                throw $exception;
            }

            return ['email' => 'An account with this email already exists.'];
        }

        return [];
    }

    public function login(string $email, string $password): ?User
    {
        $user = User::authenticate($email, $password);

        if ($user !== null) {
            session_regenerate_id(true);
            unset($_SESSION['csrf_token'], $_SESSION['cart']);
            $_SESSION['user_id'] = $user->userId;
        }

        return $user;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    private function validateRegistration(string $name, string $email, string $password, string $confirmation): array
    {
        $errors = [];

        if ($name === '' || mb_strlen($name) > 100) {
            $errors['name'] = 'Enter your name (up to 100 characters).';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            $errors['email'] = 'Enter a valid email address.';
        }

        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors['password'] = 'Use a password of 8 to 72 characters.';
        }

        if ($password !== $confirmation) {
            $errors['password_confirmation'] = 'The two passwords do not match.';
        }

        return $errors;
    }
}
