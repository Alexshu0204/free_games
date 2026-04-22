<?php $this->assign('title', 'Jouer au Filler'); ?>

<section class="filler-container">
    <header class="filler-header">
        <h2>Filler</h2>
        <p>Multijoueur local: choisis une couleur autorisee pour etendre ton territoire.</p>
    </header>

    <div class="filler-stats">
        <div class="filler-player filler-player-1">
            <span class="filler-dot"></span>
            <strong>Joueur 1</strong>
            <span id="filler-score-p1">1</span>
        </div>
        <div class="filler-turn" id="filler-turn">Tour: Joueur 1</div>
        <div class="filler-player filler-player-2">
            <span class="filler-dot"></span>
            <strong>Joueur 2</strong>
            <span id="filler-score-p2">1</span>
        </div>
    </div>

    <div class="filler-board-wrap">
        <div id="filler-board" class="filler-board" aria-label="Plateau du jeu Filler"></div>
    </div>

    <div class="filler-controls">
        <h3>Choix de couleur</h3>
        <div id="filler-palette" class="filler-palette"></div>
        <p class="filler-note">Regle: tu ne peux pas choisir ta couleur actuelle ni la couleur actuelle de l'adversaire.</p>
        <button id="filler-restart" class="btn btn-action" type="button">Nouvelle partie</button>
    </div>

    <div id="filler-result" class="filler-result" aria-live="polite"></div>
</section>

<?= $this->Html->script('filler.js', ['block' => true]) ?>