<?php
// src/Controller/GamesController.php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\TableRegistry;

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