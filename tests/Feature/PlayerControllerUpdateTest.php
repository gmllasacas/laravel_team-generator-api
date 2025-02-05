<?php

// /////////////////////////////////////////////////////////////////////////////
// TESTING AREA
// THIS IS AN AREA WHERE YOU CAN TEST YOUR WORK AND WRITE YOUR TESTS
// /////////////////////////////////////////////////////////////////////////////

namespace Tests\Feature;

use Illuminate\Support\Arr;

class PlayerControllerUpdateTest extends PlayerControllerBaseTest
{
    public $player;

    protected function setUp() : void
    {
        parent::setUp();
        $this->player = $this->createPlayerAndPlayerSkills()[0];
    }

    public function testSuccessOnCorrectParameters()
    {
        $response = $this->putJson(self::REQ_URI . $this->player->id, $this->updateData);
        $response->assertStatus(200);
        $response->assertJsonStructure([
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
        ]);

        $this->assertDatabaseHas('players', [
            "name" => "test update",
            "position" => "forward"
        ]);

        $this->assertDatabaseCount('player_skills', 3);
    }

    public function testFailOnIncorrectParametersOnPlayer()
    {
        $data = $this->updateData;
        $data["position"] = "defender00";

        $response = $this->putJson(self::REQ_URI . $this->player->id, $data);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for position field: defender00');
    }

    public function testFailOnIncorrectParametersOnPlayerSkills()
    {
        $data = $this->updateData;
        $data["playerSkills"][0]["skill"] = "attack00";

        $response = $this->putJson(self::REQ_URI . $this->player->id, $data);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for playerSkill skill field: attack00');
    }
    public function testFailOnMissingParameters()
    {
        $data = $this->updateData;
        Arr::forget($data, 'playerSkills');

        $response = $this->putJson(self::REQ_URI . $this->player->id, $data);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for playerSkills field: empty');
    }

    public function testFailOnInvalidParametersOnUrl()
    {
        $data = $this->updateData;

        $response = $this->putJson(self::REQ_URI . 9999999, $data);
        $response->assertNotFound();

        $this->assertEquals($response['message'], 'Invalid model requested, not found model');
    }
}
