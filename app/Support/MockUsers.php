<?php

namespace App\Support;

/**
 * Mock authentication (mirrors ngo/react stores/auth.ts).
 *
 * Any non-empty email/password logs in. A suggested demo account
 * (gestor@ong.org / demo123) is shown on the login screen.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'gestor@ong.org';
    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,org:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Gestor';
        $raw = trim(preg_replace('/[._-]/', ' ', $handle)) ?: 'Gestor';
        $name = $isDemo ? 'Marina Lopes' : ucfirst($raw);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Gestora da ONG',
            'org' => 'Instituto Semear',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Gestora da ONG',
            'org' => '',
        ];
    }
}
