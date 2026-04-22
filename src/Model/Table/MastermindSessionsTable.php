<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class MastermindSessionsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('mastermind_sessions');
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
            ->scalar('secret_code')
            ->maxLength('secret_code', 20)
            ->notEmptyString('secret_code');

        $validator
            ->integer('max_attempts')
            ->greaterThan('max_attempts', 0)
            ->notEmptyString('max_attempts');

        $validator
            ->boolean('is_completed')
            ->notEmptyString('is_completed');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['session_id'], 'GameSessions'), ['errorField' => 'session_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->isUnique(['session_id']), ['errorField' => 'session_id']);

        return $rules;
    }
}
