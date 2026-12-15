<?php

namespace App\Actions\Auth;

use App\Models\User;
use Illuminate\Validation\ValidationException;

class DeleteUserAction
{
    public function execute(string $userId, User $currentUser): void
    {
        $existingUser = User::find($userId);

        if ($existingUser === null) {
            throw ValidationException::withMessages([
                'server' => 'Pengguna tidak ditemukan!',
            ]);
        }

        if ($currentUser->id === $userId) {
            throw ValidationException::withMessages([
                'server' => 'Anda tidak bisa menghapus akun anda sendiri!',
            ]);
        }

        $existingUser->delete();
    }

    public function __invoke(string $userId, User $currentUser): void
    {
        $this->execute($userId, $currentUser);
    }
}
