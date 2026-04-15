<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProfilesFixture
 */
class ProfilesFixture extends TestFixture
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
                'user_id' => 1,
                'display_name' => 'Lorem ipsum dolor sit amet',
                'total_score' => 1,
                'created' => '2026-04-15 10:27:32',
                'modified' => '2026-04-15 10:27:32',
            ],
        ];
        parent::init();
    }
}
