<?php

// /////////////////////////////////////////////////////////////////////////////
// PLEASE DO NOT RENAME OR REMOVE ANY OF THE CODE BELOW.
// YOU CAN ADD YOUR CODE TO THIS FILE TO EXTEND THE FEATURES TO USE THEM IN YOUR WORK.
// /////////////////////////////////////////////////////////////////////////////

namespace App\Http\Controllers;

use App\Http\Requests\PlayerStoreRequest;
use App\Http\Requests\PlayerUpdateRequest;
use App\Models\Player;
use App\Models\PlayerSkill;
use App\Http\Resources\PlayerResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Enums\PlayerPosition;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $players = Player::with(['skills'])->get();

        return PlayerResource::collection($players);
    }

    /**
     * Display a specific player
     *
     * @param  Player  $player
     * @return \Illuminate\Http\Response
     */
    public function show(Player $player)
    {
        return new PlayerResource($player);
    }

    /**
     * Store a new player
     *
     * @param  \App\Http\Requests\PlayerStoreRequest  $request
     * @return Illuminate\Http\Response
     */
    public function store(PlayerStoreRequest $request)
    {
        $validated = $request->validated();

        $player = new Player();
        $player->name = $validated['name'];
        $player->position = $validated['position'];
        $player->save();
        $player->skills()->createMany($validated['playerSkills']);
        $player->load('skills');

        return (new PlayerResource($player))->response()->setStatusCode(200);
    }

    /**
     * Update a player
     *
     * @param  \App\Http\Requests\PlayerUpdateRequest  $request
     * @param  Player  $player
     * @return Illuminate\Http\Response
     */
    public function update(PlayerUpdateRequest $request, Player $player)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($player, $validated) {
            $player->name = $validated['name'];
            $player->position = $validated['position'];
            $player->save();
            $player->skills()->delete();
            $player->skills()->createMany($validated['playerSkills']);
        });

        $player->refresh();

        return new PlayerResource($player);
    }

    /**
     * Delete a player
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Player  $player
     * @return Illuminate\Http\Response
     */
    public function destroy(Request $request, $player)
    {
        $token = "Bearer SkFabTZibXE1aE14ckpQUUxHc2dnQ2RzdlFRTTM2NFE2cGI4d3RQNjZmdEFITmdBQkE=";
        if ($request->header('Authorization') !== $token) {
            return response()->json([
                'message' => 'Invalid token, unauthorized '
            ], 401);
        }

        Player::findOrfail($player)->delete();

        return response()->json(null, 200);
    }
}
