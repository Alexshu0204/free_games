<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * GameSessionsFixture
 */
class GameSessionsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'game_id' => 1,
                'status' => 'Lorem ipsum dolor sit amet',
                'started_at' => '2026-04-15 10:27:34',
                'ended_at' => '2026-04-15 10:27:34',
                'created' => '2026-04-15 10:27:34',
                'modified' => '2026-04-15 10:27:34',
            ],
        ];
        parent::init();
    }
}
