<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class EditUserAction
{
    /**
     * Update an existing user in the database.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data, string $userId, User $currentUser): User
    {
        $existingUser = User::find($userId);

        if (! $existingUser) {
            throw ValidationException::withMessages([
                'server' => 'Pengguna tidak ditemukan!',
            ]);
        }

        // Tidak boleh mengedit akun sendiri dari panel manajemen user
        if ($userId === $currentUser->id) {
            throw ValidationException::withMessages([
                'server' => 'Anda dapat mengubah data akun Anda di halaman profil!',
            ]);
        }

        // Validasi keunikan email jika email diganti
        if (isset($data['email']) && $data['email'] !== $existingUser->email) {
            $emailTaken = User::where('email', $data['email'])
                ->where('id', '!=', $userId)
                ->exists();

            if ($emailTaken) {
                throw ValidationException::withMessages([
                    'email' => 'Email ini sudah digunakan oleh pengguna lain!',
                ]);
            }
        }

        $payload = [
            'name' => $data['name'] ?? $existingUser->name,
            'email' => $data['email'] ?? $existingUser->email,
            'role' => $data['role'] ?? 'admin',
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $existingUser->update($payload);

        return $existingUser;
    }

    /**
     * Invokable alias for execute.
     *
     * @param  array<string, mixed>  $data
     */
    public function __invoke(array $data, string $userId, User $currentUser): User
    {
        return $this->execute($data, $userId, $currentUser);
    }
}
