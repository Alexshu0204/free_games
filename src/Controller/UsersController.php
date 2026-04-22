<?php
declare(strict_types=1);

namespace App\Controller;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Query\SelectQuery;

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
     * Page profil (HTML)
     * - Affiche infos personnelles (sans mot de passe)
     * - Permet de modifier username/email/display_name
     * - Affiche l'historique des scores Mastermind
     */
    public function profile()
    {
        $identity = $this->request->getAttribute('identity');
        $userId = (int)$identity->getIdentifier();

        $user = $this->Users->get($userId, contain: ['Profiles']);
        $profilesTable = $this->fetchTable('Profiles');
        $profile = $user->profile;

        if (!$profile) {
            $profile = $profilesTable->newEntity([
                'user_id' => $userId,
                'total_score' => 0,
            ]);
        }

        if ($this->request->is(['post', 'put', 'patch'])) {
            $userData = (array)$this->request->getData();

            $currentPassword = trim((string)($userData['current_password'] ?? ''));
            $newPassword = trim((string)($userData['new_password'] ?? ''));
            $confirmPassword = trim((string)($userData['confirm_password'] ?? ''));

            $wantsPasswordChange = $currentPassword !== '' || $newPassword !== '' || $confirmPassword !== '';
            $canSave = true;

            $userPatchData = [
                'username' => $userData['username'] ?? $user->username,
                'email' => $userData['email'] ?? $user->email,
            ];

            if ($wantsPasswordChange) {
                if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
                    $canSave = false;
                    $this->Flash->error('Pour changer le mot de passe, remplis les 3 champs mot de passe.');
                } elseif ($newPassword !== $confirmPassword) {
                    $canSave = false;
                    $this->Flash->error('La confirmation du nouveau mot de passe ne correspond pas.');
                } else {
                    $hasher = new DefaultPasswordHasher();
                    if (!$hasher->check($currentPassword, (string)$user->password)) {
                        $canSave = false;
                        $this->Flash->error('Le mot de passe actuel est incorrect.');
                    } else {
                        $userPatchData['password'] = $newPassword;
                    }
                }
            }

            $user = $this->Users->patchEntity($user, $userPatchData, [
                'fields' => ['username', 'email', 'password'],
                'validate' => 'default',
            ]);

            $profile = $profilesTable->patchEntity($profile, $userData, [
                'fields' => ['display_name'],
                'validate' => 'default',
            ]);

            if ($canSave && ($user->hasErrors() || $profile->hasErrors())) {
                $canSave = false;
                $this->Flash->error('Impossible de mettre a jour le profil. Verifie les champs saisis.');
            }

            if ($canSave) {
                $connection = $this->Users->getConnection();

                try {
                    $connection->transactional(function () use ($user, $profile, $profilesTable): void {
                        $this->Users->saveOrFail($user);
                        $profilesTable->saveOrFail($profile);
                    });

                    $this->Flash->success('Profil mis a jour avec succes.');

                    return $this->redirect(['action' => 'profile']);
                } catch (\Throwable) {
                    $this->Flash->error('Impossible de mettre a jour le profil. Verifie les champs saisis.');
                }
            }
        }

        $mastermindActivities = $this->fetchTable('SessionPlayers')
            ->find()
            ->where(['SessionPlayers.user_id' => $userId])
            ->matching('GameSessions.Games', function (SelectQuery $query): SelectQuery {
                return $query->where(['Games.slug' => 'mastermind']);
            })
            ->contain([
                'GameSessions' => ['Games', 'MastermindSessions'],
            ])
            ->orderBy([
                'GameSessions.ended_at' => 'DESC',
                'SessionPlayers.id' => 'DESC',
            ])
            ->all();

        $this->set('title', 'Mon Profil');
        $this->set(compact('user', 'profile', 'mastermindActivities'));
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
