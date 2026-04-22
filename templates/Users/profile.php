<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var \App\Model\Entity\Profile $profile
 * @var iterable<\App\Model\Entity\SessionPlayer> $mastermindActivities
 */
$this->assign('title', 'Mon Profil');
?>

<section class="profile-page">
    <header class="profile-header">
        <h1>Mon Profil</h1>
        <p>Consultez vos informations, votre score total et votre historique de parties.</p>
    </header>

    <div class="profile-grid">
        <article class="profile-card">
            <h2>Informations personnelles</h2>
            <?= $this->Form->create($user, ['url' => ['controller' => 'Users', 'action' => 'profile']]) ?>
            <div class="profile-form-grid">
                <?= $this->Form->control('username', [
                    'label' => "Nom d'utilisateur",
                    'required' => true,
                ]) ?>

                <?= $this->Form->control('email', [
                    'label' => 'Adresse email',
                    'required' => true,
                ]) ?>

                <?= $this->Form->control('display_name', [
                    'label' => 'Nom affiche',
                    'value' => $profile->display_name,
                    'required' => false,
                    'templates' => ['inputContainer' => '<div class="input profile-input">{{content}}</div>'],
                ]) ?>
            </div>

            <div class="profile-static-info">
                <p><strong>Compte cree le :</strong> <?= h($user->created?->format('d/m/Y H:i')) ?></p>
                <p><strong>Statut :</strong> <?= $user->is_active ? 'Actif' : 'Inactif' ?></p>
                <p><strong>Score total :</strong> <?= (int)$profile->total_score ?></p>
            </div>

            <div class="profile-form-grid">
                <?= $this->Form->control('current_password', [
                    'type' => 'password',
                    'label' => 'Mot de passe actuel',
                    'required' => false,
                    'value' => '',
                    'autocomplete' => 'current-password',
                ]) ?>

                <?= $this->Form->control('new_password', [
                    'type' => 'password',
                    'label' => 'Nouveau mot de passe',
                    'required' => false,
                    'value' => '',
                    'autocomplete' => 'new-password',
                ]) ?>

                <?= $this->Form->control('confirm_password', [
                    'type' => 'password',
                    'label' => 'Confirmer le nouveau mot de passe',
                    'required' => false,
                    'value' => '',
                    'autocomplete' => 'new-password',
                ]) ?>
            </div>

            <?= $this->Form->button('Enregistrer les modifications', ['class' => 'btn btn-action']) ?>
            <?= $this->Form->end() ?>
        </article>

        <article class="profile-card">
            <h2>Activite Mastermind</h2>
            <?php if ($mastermindActivities->count() === 0): ?>
                <p>Aucune partie enregistree pour le moment.</p>
            <?php else: ?>
                <div class="profile-table-wrap">
                    <table class="profile-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Resultat</th>
                                <th>Coups</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($mastermindActivities as $activity): ?>
                            <?php
                                $endedAt = $activity->game_session?->ended_at;
                                $isWinner = (bool)$activity->is_winner;
                            ?>
                            <tr>
                                <td><?= h($endedAt ? $endedAt->format('d/m/Y H:i') : '-') ?></td>
                                <td>
                                    <span class="badge <?= $isWinner ? 'badge-win' : 'badge-lose' ?>">
                                        <?= $isWinner ? 'Victoire' : 'Defaite' ?>
                                    </span>
                                </td>
                                <td><?= h((string)($activity->moves_count ?? '-')) ?></td>
                                <td><?= (int)$activity->score_value ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </article>
    </div>
</section>
