<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class Initial extends BaseMigration
{
    public bool $autoId = false;

    /**
     * Up Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/en/migrations.html#the-up-method
     *
     * @return void
     */
    public function up(): void
    {
        $this->table('action_histories')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('session_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('action_type', 'string', [
                'default' => null,
                'limit' => 80,
                'null' => false,
            ])
            ->addColumn('details_json', 'text', [
                'default' => null,
                'limit' => 2147483647,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('session_id')
                    ->setName('idx_action_histories_session')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_action_histories_user')
            )
            ->addIndex(
                $this->index('created')
                    ->setName('idx_action_histories_created')
            )
            ->create();

        $this->table('bonuses')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 80,
                'null' => false,
            ])
            ->addColumn('type', 'string', [
                'default' => 'other',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('name')
                    ->setName('uk_bonuses_name')
                    ->setType('unique')
            )
            ->create();

        $this->table('filler_boards')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('rows_count', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('cols_count', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('initial_grid', 'text', [
                'default' => null,
                'limit' => 2147483647,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('filler_sessions')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('session_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('board_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('session_id')
                    ->setName('uk_filler_session')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('board_id')
                    ->setName('idx_filler_board')
            )
            ->create();

        $this->table('game_sessions')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('game_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('status', 'string', [
                'default' => 'created',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('started_at', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('ended_at', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('game_id')
                    ->setName('idx_game_sessions_game')
            )
            ->addIndex(
                $this->index('status')
                    ->setName('idx_game_sessions_status')
            )
            ->addIndex(
                $this->index([
                        'started_at',
                        'ended_at',
                    ])
                    ->setName('idx_game_sessions_dates')
            )
            ->create();

        $this->table('games')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('slug', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 80,
                'null' => false,
            ])
            ->addColumn('mode', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('slug')
                    ->setName('uk_games_slug')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('name')
                    ->setName('uk_games_name')
                    ->setType('unique')
            )
            ->create();

        $this->table('labyrinth_maps')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 80,
                'null' => false,
            ])
            ->addColumn('txt_file', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('rows_count', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('cols_count', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('name')
                    ->setName('uk_labyrinth_maps_name')
                    ->setType('unique')
            )
            ->create();

        $this->table('labyrinth_players')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('labyrinth_session_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('position_x', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('position_y', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('action_points', 'integer', [
                'default' => '5',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('max_action_points', 'integer', [
                'default' => '15',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index([
                        'labyrinth_session_id',
                        'user_id',
                    ])
                    ->setName('uk_labyrinth_players_session_user')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_labyrinth_players_user')
            )
            ->create();

        $this->table('labyrinth_sessions')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('session_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('map_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('treasure_x', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('treasure_y', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('session_id')
                    ->setName('uk_labyrinth_session')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('map_id')
                    ->setName('idx_labyrinth_map')
            )
            ->create();

        $this->table('map_bonuses')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('map_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('bonus_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('position_x', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('position_y', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index([
                        'map_id',
                        'position_x',
                        'position_y',
                    ])
                    ->setName('uk_map_bonuses_position')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('bonus_id')
                    ->setName('idx_map_bonuses_bonus')
            )
            ->create();

        $this->table('mastermind_sessions')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('session_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('secret_code', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('max_attempts', 'integer', [
                'default' => '10',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('is_completed', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('session_id')
                    ->setName('uk_mastermind_session')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_mastermind_user')
            )
            ->create();

        $this->table('player_inventories')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('labyrinth_player_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('bonus_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('quantity', 'integer', [
                'default' => '1',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('acquired_at', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index([
                        'labyrinth_player_id',
                        'bonus_id',
                    ])
                    ->setName('uk_player_inventory_unique')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('bonus_id')
                    ->setName('idx_player_inventory_bonus')
            )
            ->create();

        $this->table('profiles')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('display_name', 'string', [
                'default' => null,
                'limit' => 80,
                'null' => true,
            ])
            ->addColumn('total_score', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('uk_profiles_user')
                    ->setType('unique')
            )
            ->create();

        $this->table('session_players')
            ->addColumn('id', 'biginteger', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('session_id', 'biginteger', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('is_winner', 'boolean', [
                'default' => false,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('score_value', 'integer', [
                'default' => '0',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('moves_count', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('action_points_spent', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index([
                        'session_id',
                        'user_id',
                    ])
                    ->setName('uk_session_players_session_user')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('user_id')
                    ->setName('idx_session_players_user')
            )
            ->addIndex(
                $this->index('score_value')
                    ->setName('idx_session_players_score')
            )
            ->create();

        $this->table('users')
            ->addColumn('id', 'integer', [
                'autoIncrement' => true,
                'default' => null,
                'limit' => null,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey(['id'])
            ->addColumn('username', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 120,
                'null' => false,
            ])
            ->addColumn('password', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('is_active', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('username')
                    ->setName('uk_users_username')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('email')
                    ->setName('uk_users_email')
                    ->setType('unique')
            )
            ->create();

        $this->table('action_histories')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_action_histories_user')
            )
            ->addForeignKey(
                $this->foreignKey('session_id')
                    ->setReferencedTable('game_sessions')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_action_histories_session')
            )
            ->update();

        $this->table('filler_sessions')
            ->addForeignKey(
                $this->foreignKey('session_id')
                    ->setReferencedTable('game_sessions')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_filler_session')
            )
            ->addForeignKey(
                $this->foreignKey('board_id')
                    ->setReferencedTable('filler_boards')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('CASCADE')
                    ->setName('fk_filler_board')
            )
            ->update();

        $this->table('game_sessions')
            ->addForeignKey(
                $this->foreignKey('game_id')
                    ->setReferencedTable('games')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('CASCADE')
                    ->setName('fk_game_sessions_game')
            )
            ->update();

        $this->table('labyrinth_players')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_labyrinth_players_user')
            )
            ->addForeignKey(
                $this->foreignKey('labyrinth_session_id')
                    ->setReferencedTable('labyrinth_sessions')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_labyrinth_players_session')
            )
            ->update();

        $this->table('labyrinth_sessions')
            ->addForeignKey(
                $this->foreignKey('session_id')
                    ->setReferencedTable('game_sessions')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_labyrinth_session')
            )
            ->addForeignKey(
                $this->foreignKey('map_id')
                    ->setReferencedTable('labyrinth_maps')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('CASCADE')
                    ->setName('fk_labyrinth_map')
            )
            ->update();

        $this->table('map_bonuses')
            ->addForeignKey(
                $this->foreignKey('map_id')
                    ->setReferencedTable('labyrinth_maps')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_map_bonuses_map')
            )
            ->addForeignKey(
                $this->foreignKey('bonus_id')
                    ->setReferencedTable('bonuses')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_map_bonuses_bonus')
            )
            ->update();

        $this->table('mastermind_sessions')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_mastermind_user')
            )
            ->addForeignKey(
                $this->foreignKey('session_id')
                    ->setReferencedTable('game_sessions')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_mastermind_session')
            )
            ->update();

        $this->table('player_inventories')
            ->addForeignKey(
                $this->foreignKey('labyrinth_player_id')
                    ->setReferencedTable('labyrinth_players')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_player_inventory_player')
            )
            ->addForeignKey(
                $this->foreignKey('bonus_id')
                    ->setReferencedTable('bonuses')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('CASCADE')
                    ->setName('fk_player_inventory_bonus')
            )
            ->update();

        $this->table('profiles')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_profiles_user')
            )
            ->update();

        $this->table('session_players')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_session_players_user')
            )
            ->addForeignKey(
                $this->foreignKey('session_id')
                    ->setReferencedTable('game_sessions')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('CASCADE')
                    ->setName('fk_session_players_session')
            )
            ->update();
    }

    /**
     * Down Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/en/migrations.html#the-down-method
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('action_histories')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'session_id'
            )->save();

        $this->table('filler_sessions')
            ->dropForeignKey(
                'session_id'
            )
            ->dropForeignKey(
                'board_id'
            )->save();

        $this->table('game_sessions')
            ->dropForeignKey(
                'game_id'
            )->save();

        $this->table('labyrinth_players')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'labyrinth_session_id'
            )->save();

        $this->table('labyrinth_sessions')
            ->dropForeignKey(
                'session_id'
            )
            ->dropForeignKey(
                'map_id'
            )->save();

        $this->table('map_bonuses')
            ->dropForeignKey(
                'map_id'
            )
            ->dropForeignKey(
                'bonus_id'
            )->save();

        $this->table('mastermind_sessions')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'session_id'
            )->save();

        $this->table('player_inventories')
            ->dropForeignKey(
                'labyrinth_player_id'
            )
            ->dropForeignKey(
                'bonus_id'
            )->save();

        $this->table('profiles')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('session_players')
            ->dropForeignKey(
                'user_id'
            )
            ->dropForeignKey(
                'session_id'
            )->save();

        $this->table('action_histories')->drop()->save();
        $this->table('bonuses')->drop()->save();
        $this->table('filler_boards')->drop()->save();
        $this->table('filler_sessions')->drop()->save();
        $this->table('game_sessions')->drop()->save();
        $this->table('games')->drop()->save();
        $this->table('labyrinth_maps')->drop()->save();
        $this->table('labyrinth_players')->drop()->save();
        $this->table('labyrinth_sessions')->drop()->save();
        $this->table('map_bonuses')->drop()->save();
        $this->table('mastermind_sessions')->drop()->save();
        $this->table('player_inventories')->drop()->save();
        $this->table('profiles')->drop()->save();
        $this->table('session_players')->drop()->save();
        $this->table('users')->drop()->save();
    }
}
