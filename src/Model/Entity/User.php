<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $password
 * @property bool $is_active
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Profile $profile
 * @property \App\Model\Entity\ActionHistory[] $action_histories
 * @property \App\Model\Entity\LabyrinthPlayer[] $labyrinth_players
 * @property \App\Model\Entity\MastermindSession[] $mastermind_sessions
 * @property \App\Model\Entity\SessionPlayer[] $session_players
 */
class User extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'username' => true,
        'email' => true,
        'password' => true,
        'is_active' => true,
        'created' => true,
        'modified' => true,
        'profile' => true,
        'action_histories' => true,
        'labyrinth_players' => true,
        'mastermind_sessions' => true,
        'session_players' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
    ];
    /**
     * Hash le mot de passe avant de l'enregistrer dans la base de données.
     */
    protected function _setPassword(string $password): ?string
    {
        if (strlen($password) > 0) {
            return password_hash($password, PASSWORD_DEFAULT);
        }
        
        return null;
    }}
