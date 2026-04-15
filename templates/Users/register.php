<div class="users form content">
    <?= $this->Form->create($user) ?>
    <fieldset>
        <legend><?= __('Créer un nouveau profil FreeGames') ?></legend>
        <?php
            // La table users demande un email obligatoirement !
            echo $this->Form->control('username', ['label' => "Nom d'utilisateur"]);
            echo $this->Form->control('email', ['label' => 'Adresse email']);
            echo $this->Form->control('password', ['label' => 'Mot de passe']);
        ?>
    </fieldset>
    <?= $this->Form->button(__('S\'inscrire')) ?>
    <?= $this->Form->end() ?>
    
    <div style="margin-top:20px;">
        <p>Tu as déjà un compte ? <?= $this->Html->link('Te connecter', ['controller' => 'Users', 'action' => 'login']) ?></p>
    </div>
</div>
