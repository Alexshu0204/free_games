<?php
// src/Controller/GameSessionsController.php
declare(strict_types=1);

namespace App\Controller;

class GameSessionsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('RequestHandler');
    }

    /**
     * Liste toutes les sessions de jeu
     */
    public function index()
    {
        $this->viewBuilder()->disableAutoLayout();
        $sessions = $this->GameSessions->find('all', [
            'contain' => ['Games', 'SessionPlayers.Users']
        ]);
        $this->set(compact('sessions'));
        $this->viewBuilder()->setOption('serialize', ['sessions']);
    }

    /**
     * Affiche une session de jeu spécifique
     */
    public function view($id)
    {
        $this->viewBuilder()->disableAutoLayout();
        $session = $this->GameSessions->get($id, [
            'contain' => ['Games', 'SessionPlayers.Users']
        ]);
        $this->set(compact('session'));
        $this->viewBuilder()->setOption('serialize', ['session']);
    }

    /**
     * Crée une nouvelle session de jeu
     */
    public function add()
    {
        $this->viewBuilder()->disableAutoLayout();
        $session = $this->GameSessions->newEmptyEntity();
        if ($this->request->is('post')) {
            $session = $this->GameSessions->patchEntity($session, $this->request->getData());
            if ($this->GameSessions->save($session)) {
                $this->set(compact('session'));
                $this->viewBuilder()->setOption('serialize', ['session']);
                return;
            }
        }
        $this->response = $this->response->withStatus(400, 'Bad Request');
        $this->set('error', 'Impossible de créer la session de jeu.');
        $this->viewBuilder()->setOption('serialize', ['error']);
    }

    /**
     * Met à jour une session de jeu
     */
    public function edit($id)
    {
        $this->viewBuilder()->disableAutoLayout();
        $session = $this->GameSessions->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $session = $this->GameSessions->patchEntity($session, $this->request->getData());
            if ($this->GameSessions->save($session)) {
                $this->set(compact('session'));
                $this->viewBuilder()->setOption('serialize', ['session']);
                return;
            }
        }
        $this->response = $this->response->withStatus(400, 'Bad Request');
        $this->set('error', 'Impossible de mettre à jour la session de jeu.');
        $this->viewBuilder()->setOption('serialize', ['error']);
    }

    /**
     * Supprime une session de jeu
     */
    public function delete($id)
    {
        $this->viewBuilder()->disableAutoLayout();
        $session = $this->GameSessions->get($id);
        if ($this->GameSessions->delete($session)) {
            $this->set('success', 'Session de jeu supprimée avec succès.');
            $this->viewBuilder()->setOption('serialize', ['success']);
            return;
        }
        $this->response = $this->response->withStatus(400, 'Bad Request');
        $this->set('error', 'Impossible de supprimer la session de jeu.');
        $this->viewBuilder()->setOption('serialize', ['error']);
    }
}