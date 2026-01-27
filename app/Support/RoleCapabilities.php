<?php

namespace App\Support;

class RoleCapabilities
{
    /**
     * @return array<string, array<string, string>>
     */
    protected static function defaultMatrix(): array
    {
        return [
            'users' => [
                'owner' => 'Manage',
                'admin' => 'Manage',
                'client' => 'View',
                'manager' => 'View',
                'accountant' => 'View',
                'viewer' => 'View',
            ],
            'reconciliation' => [
                'owner' => 'Manage',
                'admin' => 'Manage',
                'client' => 'View',
                'manager' => 'View',
                'accountant' => 'Manage',
                'viewer' => 'View',
            ],
            'payments' => [
                'owner' => 'Manage',
                'admin' => 'Manage',
                'client' => 'Manage',
                'manager' => 'View',
                'accountant' => 'Manage',
                'viewer' => 'View',
            ],
            'reports' => [
                'owner' => 'View',
                'admin' => 'View',
                'client' => 'View',
                'manager' => 'View',
                'accountant' => 'View',
                'viewer' => 'View',
            ],
            'ledger' => [
                'owner' => 'Manage',
                'admin' => 'Manage',
                'manager' => 'View',
                'accountant' => 'Manage',
                'viewer' => 'View',
            ],
            'communications' => [
                'owner' => 'Manage',
                'admin' => 'Manage',
                'client' => 'Manage',
                'manager' => 'View',
                'accountant' => 'View',
                'viewer' => 'View',
            ],
        ];
    }

    public static function get(string $role, string $functionKey): ?string
    {
        $matrix = self::defaultMatrix();

        return $matrix[$functionKey][$role] ?? null;
    }

    /**
     * @param  array<string>  $allowed
     */
    public static function allows(?string $role, string $functionKey, array $allowed): bool
    {
        $normalizedRole = RoleKey::normalize($role);
        if ($normalizedRole === '') {
            return false;
        }

        $capability = self::get($normalizedRole, $functionKey);
        if (! $capability) {
            return false;
        }

        $capTokens = self::tokenize($capability);
        $allowedTokens = collect($allowed)
            ->flatMap(fn ($value) => self::tokenize($value))
            ->filter()
            ->unique()
            ->values()
            ->all();

        foreach ($allowedTokens as $token) {
            if (in_array($token, $capTokens, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<int, string>
     */
    protected static function tokenize(?string $value): array
    {
        if (! $value) {
            return [];
        }

        $normalized = strtolower($value);
        $normalized = str_replace(['/', '|'], ',', $normalized);
        $parts = array_map('trim', explode(',', $normalized));

        return array_values(array_filter($parts, fn ($token) => $token !== '' && $token !== 'no access'));
    }
}
