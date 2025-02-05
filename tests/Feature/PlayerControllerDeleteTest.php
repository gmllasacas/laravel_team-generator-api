<?php

// /////////////////////////////////////////////////////////////////////////////
// TESTING AREA
// THIS IS AN AREA WHERE YOU CAN TEST YOUR WORK AND WRITE YOUR TESTS
// /////////////////////////////////////////////////////////////////////////////

namespace Tests\Feature;

class PlayerControllerDeleteTest extends PlayerControllerBaseTest
{
    public $player;

    public function testSuccessOnCorrectParameters()
    {
        $this->player = $this->createPlayerAndPlayerSkills()[0];
        $response = $this->withHeaders([
            'Authorization' => 'Bearer SkFabTZibXE1aE14ckpQUUxHc2dnQ2RzdlFRTTM2NFE2cGI4d3RQNjZmdEFITmdBQkE=',
        ])->delete(self::REQ_URI . $this->player->id);
        $response->assertStatus(200);

        $this->assertDatabaseMissing('players', [
            "name" => $this->player->name,
            "position" => $this->player->position
        ]);

        $this->assertDatabaseCount('player_skills', 0);
    }

    public function testFailOnInvalidAuthorization()
    {
        $this->player = $this->createPlayerAndPlayerSkills()[0];
        $response = $this->withHeaders([
            'Authorization' => 'Bearer invalidtoken',
        ])->delete(self::REQ_URI . $this->player->id);
        $response->assertStatus(401);

        $this->assertDatabaseHas('players', [
            "name" => $this->player->name,
            "position" => $this->player->position
        ]);
    }

    public function testFailOnInvalidParametersOnUrl()
    {
        $this->player = $this->createPlayerAndPlayerSkills()[0];
        $response = $this->withHeaders([
            'Authorization' => 'Bearer SkFabTZibXE1aE14ckpQUUxHc2dnQ2RzdlFRTTM2NFE2cGI4d3RQNjZmdEFITmdBQkE=',
        ])->delete(self::REQ_URI . 999999);
        $response->assertNotFound();

        $this->assertDatabaseHas('players', [
            "name" => $this->player->name,
            "position" => $this->player->position
        ]);
    }
}
