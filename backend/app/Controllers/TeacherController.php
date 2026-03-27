<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\TeacherModel;
use App\Models\TokenModel;

final class TeacherController extends Controller
{
    private function authUserId(): ?int
    {
        $token = $this->bearerToken();
        if ($token === null) {
            return null;
        }

        return (new TokenModel())->resolve($token);
    }

    public function create(): void
    {
        if ($this->authUserId() === null) {
            $this->json(['message' => 'Unauthorized'], 401);
            return;
        }

        $payload = $this->body();
        foreach (['email', 'first_name', 'last_name', 'password', 'university_name', 'gender', 'year_joined'] as $field) {
            if (empty($payload[$field])) {
                $this->json(['message' => "{$field} is required"], 422);
                return;
            }
        }

        $userId = (new TeacherModel())->createWithUser($payload);
        $this->json(['message' => 'Teacher created', 'user_id' => $userId], 201);
    }

    public function index(): void
    {
        if ($this->authUserId() === null) {
            $this->json(['message' => 'Unauthorized'], 401);
            return;
        }

        $rows = (new TeacherModel())->all();
        $this->json(['data' => $rows]);
    }

    public function profile(): void
    {
        $userId = $this->authUserId();
        if ($userId === null) {
            $this->json(['message' => 'Unauthorized'], 401);
            return;
        }

        $row = (new TeacherModel())->byUserId($userId);
        $this->json(['data' => $row]);
    }
}
