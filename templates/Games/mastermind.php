<?php
/**
 * @var \App\View\AppView $this
 */
// Titre injecté dans le <title> du head (via $this->fetch('title') dans default.php)
$this->assign('title', 'Jouer au Mastermind');
?>

<div class="game-board mastermind">
    <h2>Le Mastermind 🧠</h2>
    <p>
        <strong>Règle :</strong> Vous devez deviner la combinaison de couleurs cachée en le moins de coups possible !
    </p>

    <!-- Pour l'instant, c'est juste de l'affichage HTML/CSS -->
    <div class="board-ui" style="margin-top:20px; padding:20px; background:white; border-radius:8px; box-shadow:0 4px 6px rgba(0,0,0,0.1);">
        <p><i>(Ici se trouvera le jeu interactif que l'on va coder bientôt)</i></p>
        
        <div style="display:flex; gap:10px; margin-bottom: 20px;">
            <div style="width:40px; height:40px; border-radius:50%; background: #e74c3c;"></div>
            <div style="width:40px; height:40px; border-radius:50%; background: #3498db;"></div>
            <div style="width:40px; height:40px; border-radius:50%; background: #2ecc71;"></div>
            <div style="width:40px; height:40px; border-radius:50%; background: #f1c40f;"></div>
        </div>

        <!-- Simulation d'un bouton de validation du score -->
        <button class="btn btn-action" disabled>Valider ma proposition</button>
    </div>
</div>
