<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class MastermindSession extends Entity
{
    protected array $_accessible = [
        'session_id' => true,
        'user_id' => true,
        'secret_code' => true,
        'max_attempts' => true,
        'is_completed' => true,
        'created' => true,
        'modified' => true,
        'game_session' => true,
        'user' => true,
    ];
}
