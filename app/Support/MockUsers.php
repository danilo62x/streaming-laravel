<?php

namespace App\Support;

/**
 * Mock authentication (mirrors streaming/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (admin@stream.com / demo123) is shown on the login screen. Login derives a
 * display name from the email handle, just like the React store.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'admin@stream.com';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,avatar:string,role:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $handle = explode('@', $email)[0] ?: 'Usuário';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Usuário';
        $name = ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'avatar' => 'https://i.pravatar.cc/240?img=12',
            'role' => 'Gestor de conteúdo',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'avatar' => 'https://i.pravatar.cc/240?img=12',
            'role' => 'Gestor de conteúdo',
        ];
    }
}
