<?php

namespace App\Modules\CentralModule\v1\Platform\Services;

use App\Modules\CentralModule\v1\Platform\Contracts\PlatformUserAuthServiceInterface;
use App\Modules\CentralModule\v1\Platform\Models\PlatformUser;
use Illuminate\Support\Facades\Auth;

class PlatformUserAuthService implements PlatformUserAuthServiceInterface
{
    public function login(array $credentials): array
    {
        // Implement the login logic here
        // For example, you can use Laravel's Auth facade to attempt login
        if (Auth::attempt($credentials)) {
            /** @var PlatformUser $user */
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ];
        }

        throw new \Exception('Invalid credentials');
    }

    public function register(array $data): array
    {
        // Implement the registration logic here
        // For example, create a new user and return the user data
        $user = PlatformUser::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        return [
            'message' => 'User registered successfully',
            'user' => $user,
        ];
    }
}
