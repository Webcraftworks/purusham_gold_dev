<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register
    |--------------------------------------------------------------------------
    */

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'mobile' => [
                'required',
                'string',
                'max:20',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'mobile' => $validated['mobile'],
            'password' => $validated['password'],
            'status' => true,
        ]);

        Auth::login($user, true);

        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully.',
            'redirect' => route('account.dashboard'),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
                'string',
            ],
        ]);

        $remember = $request->boolean('remember');

        $user = User::where(
            'email',
            $validated['email']
        )->first();

        if (!$user || !$user->status) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 422);
        }

        if (!Hash::check(
            $validated['password'],
            $user->password
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 422);
        }

        Auth::login($user, $remember);

        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'redirect' => route('account.dashboard'),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->redirect();
    }


    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')
            ->user();

        $user = User::where(
            'google_id',
            $googleUser->getId()
        )->first();

        if (!$user) {

            $user = User::where(
                'email',
                $googleUser->getEmail()
            )->first();

            if ($user) {

                $user->update([
                    'google_id' => $googleUser->getId(),
                    'profile_image' => $googleUser->getAvatar(),
                ]);

            } else {

                $user = User::create([
                    'name' => $googleUser->getName()
                        ?: 'Google User',

                    'email' => $googleUser->getEmail(),

                    'google_id' => $googleUser->getId(),

                    'profile_image' => $googleUser->getAvatar(),

                    'password' => Str::random(32),

                    'status' => true,
                ]);
            }
        }

        if (!$user->status) {
            return redirect()
                ->route('login')
                ->with('error', 'Your account is inactive.');
        }

        Auth::login($user, true);

        request()->session()->regenerate();

        return redirect()->route('account.dashboard');
    }
}