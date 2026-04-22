<?php
// src/Controller/GamesController.php
declare(strict_types=1);

namespace App\Controller;

use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\UnauthorizedException;
use Cake\I18n\FrozenTime;

class GamesController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        // CakePHP 5 n'utilise plus RequestHandlerComponent, 
        // L'API est gérée nativement via viewClasses() et l'Event de rendu.
    }

    /**
     * Page du jeu complet: MASTERMIND
     */
    public function mastermind()
    {
        // On n'utilise pas getOption('serialize') ici car c'est une vue HTML pour le navigateur
        // CakePHP va automatiquement chercher templates/Games/mastermind.php !
        $this->set('title', 'Mastermind');
    }

    /**
     * Reçoit le résultat de la partie Mastermind en AJAX et persiste:
     * - game_sessions
     * - mastermind_sessions
     * - session_players
     * - profiles.total_score
     */
    public function saveMastermindScore()
    {
        $this->request->allowMethod(['post']);
        $this->viewBuilder()->disableAutoLayout();

        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            throw new UnauthorizedException('Utilisateur non authentifie.');
        }

        $userId = (int)$identity->getIdentifier();
        $data = $this->request->getData();

        $won = (bool)($data['won'] ?? false);
        $moves = (int)($data['moves'] ?? 0);
        $moves = max(0, $moves);

        $maxAttempts = (int)($data['maxAttempts'] ?? 10);
        $maxAttempts = max(1, $maxAttempts);

        $secretCode = trim((string)($data['secretCode'] ?? ''));
        if ($secretCode === '') {
            throw new BadRequestException('Code secret manquant.');
        }

        // Score simple: victoire rapide = plus de points, defaite = 0.
        $score = $won ? max(10, 110 - ($moves * 10)) : 0;

        $gamesTable = $this->fetchTable('Games');
        $gameSessionsTable = $this->fetchTable('GameSessions');
        $mastermindSessionsTable = $this->fetchTable('MastermindSessions');
        $sessionPlayersTable = $this->fetchTable('SessionPlayers');
        $profilesTable = $this->fetchTable('Profiles');

        try {
            $game = $gamesTable->find()
                ->select(['id'])
                ->where(['slug' => 'mastermind'])
                ->firstOrFail();

            $connection = $gameSessionsTable->getConnection();
            $result = $connection->transactional(function () use (
                $game,
                $gameSessionsTable,
                $mastermindSessionsTable,
                $sessionPlayersTable,
                $profilesTable,
                $userId,
                $won,
                $moves,
                $maxAttempts,
                $secretCode,
                $score
            ) {
                $now = FrozenTime::now();

                $gameSession = $gameSessionsTable->newEntity([
                    'game_id' => (int)$game->id,
                    'status' => 'finished',
                    'started_at' => $now,
                    'ended_at' => $now,
                ]);
                $gameSessionsTable->saveOrFail($gameSession);

                $mastermindSession = $mastermindSessionsTable->newEntity([
                    'session_id' => (int)$gameSession->id,
                    'user_id' => $userId,
                    'secret_code' => $secretCode,
                    'max_attempts' => $maxAttempts,
                    'is_completed' => $won,
                ]);
                $mastermindSessionsTable->saveOrFail($mastermindSession);

                $sessionPlayer = $sessionPlayersTable->newEntity([
                    'session_id' => (int)$gameSession->id,
                    'user_id' => $userId,
                    'is_winner' => $won,
                    'score_value' => $score,
                    'moves_count' => $moves,
                ]);
                $sessionPlayersTable->saveOrFail($sessionPlayer);

                $profile = $profilesTable->find()
                    ->where(['user_id' => $userId])
                    ->first();

                if (!$profile) {
                    $profile = $profilesTable->newEntity([
                        'user_id' => $userId,
                        'total_score' => 0,
                    ]);
                }

                $profile->total_score = ((int)$profile->total_score) + $score;
                $profilesTable->saveOrFail($profile);

                return [
                    'session_id' => (int)$gameSession->id,
                    'score' => $score,
                    'total_score' => (int)$profile->total_score,
                ];
            });

            $this->set([
                'success' => true,
                'sessionId' => $result['session_id'],
                'score' => $result['score'],
                'totalScore' => $result['total_score'],
            ]);
            $this->viewBuilder()->setOption('serialize', ['success', 'sessionId', 'score', 'totalScore']);
        } catch (RecordNotFoundException) {
            $this->response = $this->response->withStatus(500);
            $this->set([
                'success' => false,
                'message' => 'Le jeu mastermind est introuvable dans la table games.',
            ]);
            $this->viewBuilder()->setOption('serialize', ['success', 'message']);
        } catch (\Throwable $e) {
            $this->response = $this->response->withStatus(400);
            $this->set([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
            $this->viewBuilder()->setOption('serialize', ['success', 'message']);
        }
    }

    /**
     * Page du jeu complet: FILLER
     */
    public function filler()
    {
        $this->set('title', 'Filler');
    }

    /**
     * Page du jeu complet: LABYRINTHE
     */
    public function labyrinth()
    {
        $this->set('title', 'Labyrinthe');
    }

    /**
     * Liste tous les jeux (API)
     */
    public function index()
    {
        $this->viewBuilder()->disableAutoLayout();
        $games = $this->Games->find('all');
        $this->set(compact('games'));
        $this->viewBuilder()->setOption('serialize', ['games']);
    }

    /**
     * Affiche un jeu spécifique
     */
    public function view($id)
    {
        $this->viewBuilder()->disableAutoLayout();
        $game = $this->Games->get($id);
        $this->set(compact('game'));
        $this->viewBuilder()->setOption('serialize', ['game']);
    }

    /**
     * Crée un nouveau jeu
     */
    public function add()
    {
        $this->viewBuilder()->disableAutoLayout();
        $game = $this->Games->newEmptyEntity();
        if ($this->request->is('post')) {
            $game = $this->Games->patchEntity($game, $this->request->getData());
            if ($this->Games->save($game)) {
                $this->set(compact('game'));
                $this->viewBuilder()->setOption('serialize', ['game']);
                return;
            }
        }
        $this->response = $this->response->withStatus(400, 'Bad Request');
        $this->set('error', 'Impossible de créer le jeu.');
        $this->viewBuilder()->setOption('serialize', ['error']);
    }

    /**
     * Met à jour un jeu
     */
    public function edit($id)
    {
        $this->viewBuilder()->disableAutoLayout();
        $game = $this->Games->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $game = $this->Games->patchEntity($game, $this->request->getData());
            if ($this->Games->save($game)) {
                $this->set(compact('game'));
                $this->viewBuilder()->setOption('serialize', ['game']);
                return;
            }
        }
        $this->response = $this->response->withStatus(400, 'Bad Request');
        $this->set('error', 'Impossible de mettre à jour le jeu.');
        $this->viewBuilder()->setOption('serialize', ['error']);
    }

    /**
     * Supprime un jeu
     */
    public function delete($id)
    {
        $this->viewBuilder()->disableAutoLayout();
        $game = $this->Games->get($id);
        if ($this->Games->delete($game)) {
            $this->set('success', 'Jeu supprimé avec succès.');
            $this->viewBuilder()->setOption('serialize', ['success']);
            return;
        }
        $this->response = $this->response->withStatus(400, 'Bad Request');
        $this->set('error', 'Impossible de supprimer le jeu.');
        $this->viewBuilder()->setOption('serialize', ['error']);
    }
}