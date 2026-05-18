<?php

namespace App\Services\User;

use App\Repositories\User\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function register(array $data)
    {
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'company_id' => $data['company_id'] ?? null,
            'type' => false,
        ];

        return $this->userRepository->create($payload);
    }
}

?>