<?php

// /////////////////////////////////////////////////////////////////////////////
// PLEASE DO NOT RENAME OR REMOVE ANY OF THE CODE BELOW.
// YOU CAN ADD YOUR CODE TO THIS FILE TO EXTEND THE FEATURES TO USE THEM IN YOUR WORK.
// /////////////////////////////////////////////////////////////////////////////

namespace App\Http\Controllers;

use App\Http\Requests\TeamRequest;
use App\Models\Player;
use App\Models\PlayerSkill;
use App\Http\Resources\PlayerTeamResource;
use App\Enums\PlayerPosition;

class TeamController extends Controller
{
    /**
     * Process the request for a new team
     *
     * @param  \App\Http\Requests\PlayerRequest  $request
     * @return Illuminate\Http\Response
     */
    public function process(TeamRequest $request)
    {
        $validated = $request->validated();
        $playersSelected = [];

        foreach ($validated as $requirement) {
            $numberOfPlayers = (int) $requirement['numberOfPlayers'];
            $mainSkill = $requirement['mainSkill'];
            $position = $requirement['position'];

            $playersReq = Player::whereNotIn('id', $playersSelected)->where('position', $position)->get();
            if ($playersReq->count() < $numberOfPlayers) {
                return response()->json(['message' => 'Invalid value for numberOfPlayers field: ' . $numberOfPlayers .', there are no available players in the required position: '. $position], 422);
            }

            $playerIds = $playersReq->pluck('id');

            // Prefer players with the requested mainSkill, highest skill value first.
            $matchedIds = PlayerSkill::whereIn('player_id', $playerIds)
                ->where('skill', $mainSkill)
                ->orderByDesc('value')
                ->take($numberOfPlayers)
                ->pluck('player_id')
                ->all();

            $remainingNeeded = $numberOfPlayers - count($matchedIds);
            if ($remainingNeeded > 0) {
                $remainingIds = $playerIds->diff($matchedIds)->values();
                $fallbackIds = PlayerSkill::whereIn('player_id', $remainingIds)
                    ->orderByDesc('value')
                    ->pluck('player_id')
                    ->unique()
                    ->take($remainingNeeded)
                    ->all();

                $matchedIds = array_merge($matchedIds, $fallbackIds);
            }

            $playersSelected = array_merge($playersSelected, $matchedIds);
        }

        $players = Player::whereIn('id', $playersSelected)->get();
        return (PlayerTeamResource::collection($players))->response()->setStatusCode(200);
    }
}
