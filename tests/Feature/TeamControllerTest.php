<?php

// /////////////////////////////////////////////////////////////////////////////
// TESTING AREA
// THIS IS AN AREA WHERE YOU CAN TEST YOUR WORK AND WRITE YOUR TESTS
// /////////////////////////////////////////////////////////////////////////////

namespace Tests\Feature;

class TeamControllerTest extends PlayerControllerBaseTest
{
    public $players;

    public function testSuccessOnCorrectParameters()
    {
        $this->createPlayerAndPlayerSkills(2, [
            "name" => "defender name test",
            "position" => "defender",
        ]);

        $response = $this->postJson(self::REQ_TEAM_URI, $this->requirements);
        $response->assertSuccessful();
        $response->assertJsonStructure([
            '*' => [
                'name',
                'position',
                'playerSkills' => [
                    '*' => [
                        'skill',
                        'value'
                    ]
                ]
            ]
        ]);

        $this->assertDatabaseCount('players', 2);
    }

    public function testFailOnIncorrectNumberOnPlayers()
    {
        $this->createPlayerAndPlayerSkills(1, [
            "name" => "defender name test 2",
            "position" => "defender",
        ]);

        $response = $this->postJson(self::REQ_TEAM_URI, $this->requirements);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for numberOfPlayers field: ' . $this->requirements[0]['numberOfPlayers'] .', there are no available players in the required position: ' . $this->requirements[0]['position']);
    }

    public function testFailOnIncorrectParametersOnPosition()
    {
        $requirements = $this->requirements;
        $requirements[0]["position"] = "defender00";

        $response = $this->postJson(self::REQ_TEAM_URI, $requirements);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for 0.position field: ' . $requirements[0]['position']);
    }

    public function testFailOnIncorrectParametersOnMainSkill()
    {
        $requirements = $this->requirements;
        $requirements[0]["mainSkill"] = "speed00";

        $response = $this->postJson(self::REQ_TEAM_URI, $requirements);
        $response->assertUnprocessable();

        $this->assertEquals($response['message'], 'Invalid value for 0.mainSkill field: ' . $requirements[0]['mainSkill']);
    }
}
