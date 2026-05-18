<?php

namespace App\Actions\User;

use App\Services\User\UserService;

class RegisterUserAction
{
    public function __construct(
        private UserService $userService
    ) {}

    public function execute(array $data)
    {
        return $this->userService->register($data);
    }
}

?>