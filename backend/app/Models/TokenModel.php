<?php

namespace App\Models;

use App\Config\Database;
use PDO;

final class TokenModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function issue(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $ttl = (int) ($_ENV['JWT_TTL'] ?? 86400);
        $expiresAt = date('Y-m-d H:i:s', time() + $ttl);

        $stmt = $this->db->prepare('INSERT INTO auth_tokens(user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)');
        $stmt->execute(['user_id' => $userId, 'token' => $token, 'expires_at' => $expiresAt]);

        return $token;
    }

    public function resolve(string $token): ?int
    {
        $stmt = $this->db->prepare('SELECT user_id FROM auth_tokens WHERE token = :token AND expires_at > NOW() LIMIT 1');
        $stmt->execute(['token' => $token]);
        $row = $stmt->fetch();

        return $row ? (int) $row['user_id'] : null;
    }
}
