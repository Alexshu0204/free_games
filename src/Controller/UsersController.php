<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * @return void
     */
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // On permet aux utilisateurs non-connectés de voir 'login' et 'register'
        $this->Authentication->addUnauthenticatedActions(['login', 'register']);
    }

    /**
     * Méthode Login (Web / HTML pour l'instant)
     */
    public function login()
    {
        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult(); // Vérifie si le formulaire pass/user est bon

        if ($this->request->is('post')) {
            \Cake\Log\Log::debug('Login attempt data: ' . json_encode($this->request->getData()));
            if ($result) {
                \Cake\Log\Log::debug('Login result valid: ' . ($result->isValid() ? 'true' : 'false'));
                if (!$result->isValid()) {
                    \Cake\Log\Log::debug('Login result errors: ' . json_encode($result->getErrors()));
                    \Cake\Log\Log::debug('Login result messages: ' . json_encode($result->getMessages()));
                }
            } else {
                \Cake\Log\Log::debug('Login result is null');
            }
        }

        if ($result && $result->isValid()) {
            return $this->redirect($this->Authentication->getLoginRedirect() ?? '/');
        }

        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error("Nom d'utilisateur ou mot de passe invalide.");
        }
    }

    /**
     * Méthode Logout (Gère la déconnexion)
     */
    public function logout()
    {
        $result = $this->Authentication->getResult();
        
        if ($result && $result->isValid()) {
            $this->Authentication->logout();
        }
        
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    /**
     * Méthode Register (Web / HTML)
     */
    public function register()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            
            // On veut forcer is_active à true pour l'instant (facultatif selon ta BDD)
            $user->is_active = true;

            if ($this->Users->save($user)) {
                $this->Flash->success('Votre compte a été créé avec succès ! Connectez-vous.');
                return $this->redirect(['controller' => 'Users', 'action' => 'login']);
            }
            $this->Flash->error("Impossible de créer le compte. Veuillez vérifier vos informations.");
        }
        $this->set(compact('user'));
    }

    /**
     * Index method (GET /api/users.json)
     */
    public function index()
    {
        $query = $this->Users->find();
        $users = $this->paginate($query);

        $this->set(compact('users'));
        // On indique à CakePHP de transformer la variable 'users' en JSON
        $this->viewBuilder()->setOption('serialize', ['users']);
    }

    /**
     * View method (GET /api/users/1.json)
     */
    public function view($id = null)
    {
        // On peut inclure les profils si on veut (contain: ['Profiles'])
        $user = $this->Users->get($id, contain: ['Profiles']);
        
        $this->set(compact('user'));
        $this->viewBuilder()->setOption('serialize', ['user']);
    }

    /**
     * Add method (POST /api/users.json)
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            // Lecture des données reçues (en JSON ou formulaire classique)
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $message = 'Utilisateur créé avec succès';
            } else {
                $message = 'Erreur lors de la création';
                // Permet de renvoyer une erreur 400 Bad Request
                $this->response = $this->response->withStatus(400); 
            }
        }
        
        $this->set([
            'message' => $message ?? 'Méthode POST requise',
            'user' => $user,
        ]);
        $this->viewBuilder()->setOption('serialize', ['user', 'message']);
    }

    /**
     * Edit method (PUT ou PATCH /api/users/1.json)
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $message = 'Mise à jour réussie';
            } else {
                $message = 'Erreur lors de la mise à jour';
                $this->response = $this->response->withStatus(400);
            }
        }
        
        $this->set([
            'message' => $message ?? 'Méthode PUT/PATCH requise',
            'user' => $user,
        ]);
        $this->viewBuilder()->setOption('serialize', ['user', 'message']);
    }

    /**
     * Delete method (DELETE /api/users/1.json)
     */
    public function delete($id = null)
    {
        // On n'accepte que les requêtes DELETE (ou POST par tolérance)
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        
        if ($this->Users->delete($user)) {
            $message = 'Utilisateur supprimé';
            $success = true;
        } else {
            $message = 'Impossible de supprimer cet utilisateur';
            $success = false;
        }

        $this->set(compact('message', 'success'));
        $this->viewBuilder()->setOption('serialize', ['message', 'success']);
    }
}
