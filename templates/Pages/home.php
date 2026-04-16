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

<?php
// Comment fonctionne les liens sur CakePHP ?
// En fait, tu n'as pas besoin de faire un lien HTML classique avec <a href="...">, tu peux utiliser la méthode $this->Url->build() pour générer des URLs vers tes actions CakePHP. Par exemple, $this->Url->build(['controller' => 'Games', 'action' => 'mastermind']) va générer une URL vers l'action mastermind du controller Games (ex: /games/mastermind). C'est plus pratique que de faire des liens statiques, car si tu changes les routes ou les paramètres de tes actions, les liens seront automatiquement mis à jour.
// Et tu peux aussi ajouter des classes CSS ou d'autres attributs à tes liens en les passant en deuxième argument de build, par exemple : $this->Url->build(['controller' => 'Games', 'action' => 'mastermind'], ['class' => 'btn-play']) va générer un lien avec la classe CSS btn-play. C'est très flexible et ça te permet de styliser tes liens facilement avec du CSS.

// J'ai créé mastermind.php mais je ne sais pas comment faire pour que ça affiche cette page quand je clique sur le lien "Jouer" du Mastermind ?
// C'est une bonne question ! En fait, pour que ça fonctionne, tu dois d'abord créer une action dans ton controller GamesController.php qui s'appelle mastermind() et qui va charger la vue mastermind.php. Par exemple : 