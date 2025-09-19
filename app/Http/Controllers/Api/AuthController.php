<?php

namespace App\Http\Controllers\Api;

use App\Enums\ProfileStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $profilePath = null;
        if ($request->hasFile('profile_pic')) {
            $profilePath = $request->file('profile_pic')->store('profile_pics', 'public');
        }

        $user = User::create([
            'name'           => $data['name'],
            'vis_number'     => $data['vis_number'],
            'username'       => Str::lower($data['username']),
            'email'          => Str::lower($data['email']),
            'password'       => $data['password'], // سيتم تهشيشها عبر cast
            'profile_pic'    => $profilePath,
            'role'           => $data['role']           ?? UserRole::User,
            'profile_status' => $data['profile_status'] ?? ProfileStatus::Active,
        ]);

        // أنشئ توكين أولي
        $device = $request->string('device')->toString() ?: 'api';
        $token  = $user->createToken($device)->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $login = $request->input('login');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::where($field, Str::lower($login))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['The provided credentials are incorrect.'],
            ]);
        }

        // الحالة لازم تكون Active
        if ($user->profile_status !== ProfileStatus::Active) {
            return response()->json([
                'message' => 'Your account is not active or has been blocked.'
            ], 403);
        }

        $device = $request->string('device')->toString() ?: 'api';
        $token  = $user->createToken($device)->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        // امسح التوكين الحالي فقط
        $user->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out.']);
    }
}
