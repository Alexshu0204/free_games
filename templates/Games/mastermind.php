<?php
/**
 * @var \App\View\AppView $this
 */
// Titre injecté dans le <title> du head (via $this->fetch('title') dans default.php)
$this->assign('title', 'Jouer au Mastermind');
?>

<div class="mastermind-container">
    <h2>Le Mastermind 🧠</h2>
    
    <div class="info-panneau">
        <span>Coups joués : <strong id="score-coups">0 / 10</strong></span>
        <button id="btn-rejouer" class="btn" style="display:none;">Rejouer</button>
    </div>

    <!-- Historique des tentatives -->
    <div id="plateau" class="plateau"></div>

    <!-- Ligne active (en cours de sélection) -->
    <div class="controles" id="zone-controles">
        <h3>Votre essai (4 couleurs) :</h3>
        <div class="ligne-essai" id="essai-actuel">
            <div class="pions-joueur">
                <div class="pion" data-index="0"></div>
                <div class="pion" data-index="1"></div>
                <div class="pion" data-index="2"></div>
                <div class="pion" data-index="3"></div>
            </div>
            <button id="btn-valider" class="btn" disabled>Valider</button>
        </div>
        
        <!-- Palette de couleurs -->
        <div class="selecteur-couleurs">
            <button class="bouton-couleur btn-rouge" data-color="rouge"></button>
            <button class="bouton-couleur btn-bleu" data-color="bleu"></button>
            <button class="bouton-couleur btn-vert" data-color="vert"></button>
            <button class="bouton-couleur btn-jaune" data-color="jaune"></button>
            <button class="bouton-couleur btn-orange" data-color="orange"></button>
            <button class="bouton-couleur btn-violet" data-color="violet"></button>
        </div>
    </div>
</div>

<?= $this->Html->scriptBlock(sprintf(
    'window.saveScoreUrl = %s; window.csrfToken = %s;',
    json_encode($this->Url->build(['controller' => 'Games', 'action' => 'saveMastermindScore'])),
    json_encode((string)$this->request->getAttribute('csrfToken'))
), ['block' => true]) ?>

<!-- Inclusion du script JavaScript spécifique à ce jeu -->
<?= $this->Html->script('mastermind.js', ['block' => true]) ?>