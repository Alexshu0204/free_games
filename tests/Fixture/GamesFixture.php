<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * GamesFixture
 */
class GamesFixture extends TestFixture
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
                'slug' => 'Lorem ipsum dolor sit amet',
                'name' => 'Lorem ipsum dolor sit amet',
                'mode' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-04-15 10:27:33',
                'modified' => '2026-04-15 10:27:33',
            ],
        ];
        parent::init();
    }
}
