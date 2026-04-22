<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class SessionPlayer extends Entity
{
    protected array $_accessible = [
        'session_id' => true,
        'user_id' => true,
        'is_winner' => true,
        'score_value' => true,
        'moves_count' => true,
        'action_points_spent' => true,
        'created' => true,
        'modified' => true,
        'game_session' => true,
        'user' => true,
    ];
}
