<?php

// /////////////////////////////////////////////////////////////////////////////
// TESTING AREA
// THIS IS AN AREA WHERE YOU CAN TEST YOUR WORK AND WRITE YOUR TESTS
// /////////////////////////////////////////////////////////////////////////////

namespace Tests\Feature;

class PlayerControllerListingTest extends PlayerControllerBaseTest
{
    public $players;

    public function testSuccessListOnCreatedPlayers()
    {
        $this->players = $this->createPlayerAndPlayerSkills(2);
        $response = $this->get(self::REQ_URI);
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'name',
                'position',
                'playerSkills' => [
                    '*' => [
                        'id',
                        'skill',
                        'value',
                        'playerId'
                    ]
                ]
            ]
        ]);

        $this->assertDatabaseCount('players', 2);
        $this->assertDatabaseCount('player_skills', 4);
    }

    public function testSuccessEmptyListOnEmptyPlayers()
    {
        $response = $this->get(self::REQ_URI);
        $response->assertStatus(200);

        $this->assertDatabaseCount('players', 0);
        $this->assertDatabaseCount('player_skills', 0);
    }
}
