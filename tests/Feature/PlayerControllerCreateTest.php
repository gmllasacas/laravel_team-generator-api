<?php

// /////////////////////////////////////////////////////////////////////////////
// TESTING AREA
// THIS IS AN AREA WHERE YOU CAN TEST YOUR WORK AND WRITE YOUR TESTS
// /////////////////////////////////////////////////////////////////////////////

namespace Tests\Feature;

use Illuminate\Support\Arr;

class PlayerControllerCreateTest extends PlayerControllerBaseTest
{
    public function testSuccessOnCorrectParameters()
    {
        $response = $this->postJson(self::REQ_URI, $this->createData);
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
            "name" => "test",
            "position" => "defender"
        ]);

        $this->assertDatabaseCount('player_skills', 2);
    }

    public function testFailOnIncorrectParametersOnPlayer()
    {
        $data = $this->createData;
        $data["position"] = "defender00";

        $response = $this->postJson(self::REQ_URI, $data);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for position field: defender00');
    }

    public function testFailOnIncorrectParametersOnPlayerSkills()
    {
        $data = $this->createData;
        $data["playerSkills"][0]["skill"] = "attack00";

        $response = $this->postJson(self::REQ_URI, $data);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for playerSkill skill field: attack00');
    }
    public function testFailOnMissingParameters()
    {
        $data = $this->createData;
        Arr::forget($data, 'playerSkills');

        $response = $this->postJson(self::REQ_URI, $data);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for playerSkills field: empty');
    }
}
