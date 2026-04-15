<div class="users form content">
    <?= $this->Form->create(null, ['url' => ['action' => 'login']]) ?>
    <fieldset>
        <legend><?= __('Veuillez vous connecter à FreeGames') ?></legend>
        <?php
            // On s'attend à avoir un champ 'username' ou 'email' et un 'password'
            echo $this->Form->control('username', ['label' => "Nom d'utilisateur"]);
            echo $this->Form->control('password', ['label' => 'Mot de passe']);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Connexion')) ?>
    <?= $this->Form->end() ?>
    
    <div style="margin-top:20px;">
        <p>Pas encore inscrit ? <?= $this->Html->link('Créer un compte', ['controller' => 'Users', 'action' => 'register']) ?></p>
    </div>
</div>
