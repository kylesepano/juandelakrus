<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Player;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create($request->validated());
            $location = Location::firstOrFail();
            $player = Player::create([
                'user_id' => $user->id,
                'current_location_id' => $location->id,
                'name' => $user->name,
                'gold' => 120,
            ]);
            Equipment::create(['player_id' => $player->id]);

            return $user->load('player');
        });

        return response()->json(['token' => $user->createToken('game')->plainTextToken, 'user' => $user], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        abort_unless(Auth::attempt($request->validated()), 422, 'Invalid credentials.');
        $user = $request->user()->load('player');

        return response()->json(['token' => $user->createToken('game')->plainTextToken, 'user' => $user]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Logged out.']);
    }
}
