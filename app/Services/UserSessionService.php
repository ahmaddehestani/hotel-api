<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class UserSessionService
{
    public function login(array $credentials): ?array
    {
        return DB::transaction(function () use ($credentials): ?array {
            $user = User::query()->where('email', $credentials['email'])->lockForUpdate()->first();

            if (! $user || ! $user->isPrimaryAdmin() || ! Hash::check($credentials['password'], $user->password)) {
                return null;
            }

            $expiresAt = now()->addMinutes((int) config('sanctum.expiration', 43200));
            $token = $user->createToken($credentials['device_name'] ?? 'admin-dashboard', ['*'], $expiresAt)->plainTextToken;

            return ['user' => $user, 'token' => $token];
        });
    }

    public function changePassword(User $authenticated, array $credentials): void
    {
        DB::transaction(function () use ($authenticated, $credentials): void {
            $user = User::query()->lockForUpdate()->findOrFail($authenticated->getKey());
            abort_unless($user->isPrimaryAdmin(), 403);

            // A concurrent password change may have revoked the token after authentication.
            $token = $authenticated->currentAccessToken();
            abort_unless($token instanceof PersonalAccessToken && $user->tokens()->whereKey($token->getKey())->exists(), 401);

            if (! Hash::check($credentials['current_password'], $user->password)) {
                throw ValidationException::withMessages(['current_password' => 'The current password is incorrect.']);
            }

            if (Hash::check($credentials['password'], $user->password)) {
                throw ValidationException::withMessages(['password' => 'The new password must differ from the current password.']);
            }

            // Hash explicitly so even a hash-shaped plaintext is treated as a password.
            // User's hashed cast recognizes the resulting configured hash.
            $user->password = Hash::make($credentials['password']);
            $user->save();
            $user->tokens()->delete();
        });
    }

    public function sessionsFor(User $user): LengthAwarePaginator
    {
        return $user->tokens()->latest('id')->paginate(20);
    }

    public function revokeSession(User $user, string $sessionId): void
    {
        $user->tokens()->whereKey($sessionId)->firstOrFail()->delete();
    }

    public function revokeAll(User $user): void
    {
        $user->tokens()->delete();
    }
}
