    <nav class="navbar">
        <div class="logo">
            <a href="<?= $this->Url->build('/') ?>">FreeGames</a>
        </div>
        <div class="nav-links">
            <a href="<?= $this->Url->build('/') ?>">Accueil</a>
            
            <?php $identity = $this->request->getAttribute('identity'); ?>
            <?php if ($identity): ?>
                <span class="user-greeting">Bonjour <?= h($identity->username) ?> !</span>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>" class="btn">Mon Profil</a>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>" class="btn btn-outline">Déconnexion</a>
            <?php else: ?>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="btn">Se connecter</a>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>" class="btn btn-action">S'inscrire</a>
            <?php endif; ?>
        </div>
    </nav>
