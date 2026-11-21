<?php

namespace App\Service;

final class Jwt
{
    public function __construct(private readonly string $secret) {}

    public function issue(string $email, string $role): string
    {
        $encode = static fn (string $value): string => rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
        $header = $encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256'], JSON_THROW_ON_ERROR));
        $payload = $encode(json_encode(['sub' => $email, 'role' => $role, 'exp' => time() + 3600], JSON_THROW_ON_ERROR));
        $signature = $encode(hash_hmac('sha256', "$header.$payload", $this->secret, true));
        return "$header.$payload.$signature";
    }

    public function decode(string $token): ?array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) return null;
        [$header, $payload, $signature] = $parts;
        $expected = rtrim(strtr(base64_encode(hash_hmac('sha256', "$header.$payload", $this->secret, true)), '+/', '-_'), '=');
        if (!hash_equals($expected, $signature)) return null;
        $decoded = json_decode(base64_decode(strtr($payload, '-_', '+/')), true);
        return is_array($decoded) && ($decoded['exp'] ?? 0) > time() ? $decoded : null;
    }
}
