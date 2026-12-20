<?php

namespace Pterodactyl\Http\Controllers\Auth;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Rules\Username;
use Pterodactyl\Services\Users\UserCreationService;

class RegisterController extends Controller
{
    public function __construct(private UserCreationService $creationService)
    {
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:191|unique:users,email',
            'username' => ['required', 'string', 'min:3', 'max:191', new Username(), 'unique:users,username'],
            'name_first' => 'required|string|max:191',
            'name_last' => 'required|string|max:191',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $this->creationService->handle([
            'email' => $validated['email'],
            'username' => $validated['username'],
            'name_first' => $validated['name_first'],
            'name_last' => $validated['name_last'],
            'password' => $validated['password'],
            'root_admin' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'data' => [
                'complete' => true,
                'intended' => '/',
            ],
        ], 201);
    }
}
