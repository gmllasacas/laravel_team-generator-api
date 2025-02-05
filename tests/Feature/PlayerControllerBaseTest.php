<?php

// /////////////////////////////////////////////////////////////////////////////
// TESTING AREA
// THIS IS AN AREA WHERE YOU CAN TEST YOUR WORK AND WRITE YOUR TESTS
// /////////////////////////////////////////////////////////////////////////////

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Player;
use App\Models\PlayerSkill;

abstract class PlayerControllerBaseTest extends TestCase
{
    use RefreshDatabase;

    final const REQ_URI = '/api/player/';
    final const REQ_TEAM_URI = '/api/team/process';

    public $createData = [
        "name" => "test",
        "position" => "defender",
        "playerSkills" => [
            0 => [
                "skill" => "attack",
                "value" => 60
            ],
            1 => [
                "skill" => "speed",
                "value" => 80
            ]
        ]
    ];
 
    public $updateData = [
        "name" => "test update",
        "position" => "forward",
        "playerSkills" => [
            0 => [
                "skill" => "stamina",
                "value" => 50
            ],
            1 => [
                "skill" => "strength",
                "value" => 30
            ],
            2 => [
                "skill" => "defense",
                "value" => 40
            ]
        ]
    ];
 
    public $requirements = [
        [
            'position' => "defender",
            'mainSkill' => "speed",
            'numberOfPlayers' => 2
        ]
    ];

    protected function log($data)
    {
        fwrite(STDERR, print_r($data, true));
    }

    public function createPlayerAndPlayerSkills($count = 1, $data = [])
    {
        $player = [];
        for ($i=0; $i < $count; $i++) {
            $player[] = Player::factory()
                ->has(PlayerSkill::factory()->count(2), 'skills')
                ->create($data);
        }
        return $player;
    }
}
