<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class CreateUserAction
{
    /**
     * Create a new user instance in the database.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): User
    {
        $emailExists = User::where('email', $data['email'])->exists();

        if ($emailExists) {
            throw ValidationException::withMessages([
                'server' => 'Email sudah digunakan oleh pengguna lain',
            ]);
        }

        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'] ?? 'admin',
            'avatar' => config('app.ui_avatar').$data['name'],
        ]);
    }

    /**
     * Invokable alias for execute.
     *
     * @param  array<string, mixed>  $data
     */
    public function __invoke(array $data): User
    {
        return $this->execute($data);
    }
}
