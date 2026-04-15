<div class="home-container">
    <div class="header-banner">
        <h1>Bienvenue sur FreeGames 🎮</h1>
        <p>Sélectionnez un jeu ci-dessous pour commencer à jouer.</p>
    </div>

    <div class="game-menu">
        <div class="game-card">
            <h3>Mastermind</h3>
            <p>Jeu Solo - Trouvez la combinaison secrète en le moins de coups possible.</p>
            <a href="<?= $this->Url->build(['controller' => 'Games', 'action' => 'mastermind']) ?>" class="btn-play">Jouer</a>
        </div>

        <div class="game-card">
            <h3>Filler</h3>
            <p>Multijoueur - Étendez votre territoire sans toucher à la couleur adverse.</p>
            <a href="<?= $this->Url->build(['controller' => 'Games', 'action' => 'filler']) ?>" class="btn-play">Jouer</a>
        </div>

        <div class="game-card">
            <h3>Labyrinthe</h3>
            <p>Multijoueur - Explorez la carte TXT pour trouver le trésor en premier.</p>
            <a href="<?= $this->Url->build(['controller' => 'Games', 'action' => 'labyrinth']) ?>" class="btn-play">Jouer</a>
        </div>
    </div>
</div>
