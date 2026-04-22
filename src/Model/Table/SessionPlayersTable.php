<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class SessionPlayersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('session_players');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('GameSessions', [
            'foreignKey' => 'session_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonNegativeInteger('session_id')
            ->notEmptyString('session_id');

        $validator
            ->nonNegativeInteger('user_id')
            ->notEmptyString('user_id');

        $validator
            ->boolean('is_winner')
            ->notEmptyString('is_winner');

        $validator
            ->integer('score_value')
            ->notEmptyString('score_value');

        $validator
            ->integer('moves_count')
            ->allowEmptyString('moves_count');

        $validator
            ->integer('action_points_spent')
            ->allowEmptyString('action_points_spent');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['session_id'], 'GameSessions'), ['errorField' => 'session_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->isUnique(['session_id', 'user_id']), ['errorField' => 'session_id']);

        return $rules;
    }
}
