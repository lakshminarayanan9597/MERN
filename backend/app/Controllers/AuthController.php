<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\TokenModel;
use App\Models\UserModel;

final class AuthController extends Controller
{
    public function register(): void
    {
        $payload = $this->body();

        foreach (['email', 'first_name', 'last_name', 'password'] as $field) {
            if (empty($payload[$field])) {
                $this->json(['message' => "{$field} is required"], 422);
                return;
            }
        }

        $users = new UserModel();
        if ($users->findByEmail($payload['email']) !== null) {
            $this->json(['message' => 'Email already exists'], 409);
            return;
        }

        $id = $users->create($payload);
        $token = (new TokenModel())->issue($id);

        $this->json(['message' => 'Registered', 'token' => $token, 'user_id' => $id], 201);
    }

    public function login(): void
    {
        $payload = $this->body();

        $user = (new UserModel())->findByEmail($payload['email'] ?? '');
        if ($user === null || !password_verify($payload['password'] ?? '', $user['password'])) {
            $this->json(['message' => 'Invalid credentials'], 401);
            return;
        }

        $token = (new TokenModel())->issue((int) $user['id']);
        $this->json(['message' => 'Logged in', 'token' => $token]);
    }
}
