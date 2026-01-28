<?php

namespace App\Services;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;
use Illuminate\Support\Str;

class UserService
{
    public function create(array $data): User
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => bcrypt(Str::random(12)),
        ]);

        SendWelcomeEmailJob::dispatch($user);

        return $user;
    }
}
