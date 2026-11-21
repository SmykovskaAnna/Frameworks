<?php

namespace App\Support;

use App\Models\User;

final class Jwt
{
    public static function issue(User $user): string
    {
        $secret = (string) config('app.key');
        if ($secret === '') {
            throw new \RuntimeException('Set APP_KEY before issuing tokens.');
        }
        $encode = static fn (string $value): string => rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
        $header = $encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256'], JSON_THROW_ON_ERROR));
        $payload = $encode(json_encode(['sub' => $user->id, 'role' => $user->role, 'exp' => time() + 3600], JSON_THROW_ON_ERROR));
        $signature = $encode(hash_hmac('sha256', "$header.$payload", $secret, true));

        return "$header.$payload.$signature";
    }

    public static function user(string $token): ?User
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;
        [$header, $payload, $signature] = $parts;
        $expected = rtrim(strtr(base64_encode(hash_hmac('sha256', "$header.$payload", (string) config('app.key'), true)), '+/', '-_'), '=');
        if (!hash_equals($expected, $signature)) return null;
        $data = json_decode(base64_decode(strtr($payload, '-_', '+/')), true);
        if (!is_array($data) || ($data['exp'] ?? 0) < time()) return null;

        return User::find($data['sub'] ?? 0);
    }
}
