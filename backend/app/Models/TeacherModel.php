<?php

namespace App\Models;

use App\Config\Database;
use PDO;

final class TeacherModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function createWithUser(array $payload): int
    {
        $this->db->beginTransaction();

        try {
            $userStmt = $this->db->prepare('INSERT INTO auth_user(email, first_name, last_name, password) VALUES (:email, :first_name, :last_name, :password)');
            $userStmt->execute([
                'email' => $payload['email'],
                'first_name' => $payload['first_name'],
                'last_name' => $payload['last_name'],
                'password' => password_hash($payload['password'], PASSWORD_BCRYPT),
            ]);

            $userId = (int) $this->db->lastInsertId();

            $teacherStmt = $this->db->prepare('INSERT INTO teachers(user_id, university_name, gender, year_joined) VALUES (:user_id, :university_name, :gender, :year_joined)');
            $teacherStmt->execute([
                'user_id' => $userId,
                'university_name' => $payload['university_name'],
                'gender' => $payload['gender'],
                'year_joined' => $payload['year_joined'],
            ]);

            $this->db->commit();
            return $userId;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT a.id, a.email, a.first_name, a.last_name, t.university_name, t.gender, t.year_joined
            FROM auth_user a JOIN teachers t ON t.user_id = a.id ORDER BY a.id DESC');

        return $stmt->fetchAll();
    }

    public function byUserId(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT a.id, a.email, a.first_name, a.last_name, t.university_name, t.gender, t.year_joined
            FROM auth_user a LEFT JOIN teachers t ON t.user_id = a.id WHERE a.id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
