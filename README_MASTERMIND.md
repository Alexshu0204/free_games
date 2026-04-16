# Guide : Création du jeu Mastermind (JavaScript + SASS + CakePHP)

Ce guide détaille pas à pas comment intégrer le jeu Mastermind dans notre projet CakePHP en respectant les consignes du TP :
- Front-end en SASS.
- Logique du jeu en JavaScript (Solo).
- Code couleur aléatoire à deviner.
- Score basé sur le nombre de coups.

---

## Faut-il un Contrôleur spécifique ?
**Non !** Nous avons déjà créé le `GamesController` avec la méthode `mastermind()`. 
C'est suffisant pour afficher la page. Plus tard, nous ajouterons juste une méthode `saveScore()` dans ce même contrôleur pour y envoyer le score final en AJAX.

**Attention :** Le fichier de vue doit être `templates/Games/mastermind.php` (et non dans `Pages`) pour que CakePHP le trouve automatiquement depuis `GamesController`.

---

## Étape 1 : Le Front-end en SASS

Puisque ton projet compile déjà le SASS vers `webroot/css/style.css`, nous allons créer une feuille de style spécifique pour le jeu et l'importer.

**Fichier : `resources/scss/mastermind.scss`**
```scss
// Variables
$couleurs-mastermind: (
  "rouge": #e74c3c,
  "bleu": #3498db,
  "vert": #2ecc71,
  "jaune": #f1c40f,
  "orange": #e67e22,
  "violet": #9b59b6,
  "vide": #ecf0f1
);

.mastermind-container {
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);

  .info-panneau {
    display: flex;
    justify-content: space-between;
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 20px;
  }

  // Le plateau des anciens essais
  .plateau {
    .ligne-essai {
      display: flex;
      align-items: center;
      margin-bottom: 10px;

      .pions-joueur, .pions-indices {
        display: flex;
        gap: 10px;
        margin-right: 20px;
      }

      .pion {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: map-get($couleurs-mastermind, "vide");
        border: 2px solid #bdc3c7;
        
        @each $nom, $code in $couleurs-mastermind {
          &.bg-#{$nom} { background-color: $code; border-color: darken($code, 10%); }
        }
      }

      .indice {
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background-color: #7f8c8d; // Gris par défaut
        &.bien-place { background-color: #2c3e50; } // Noir
        &.mal-place { background-color: #ecf0f1; border: 1px solid #bdc3c7; } // Blanc
      }
    }
  }

  // L'interface de sélection
  .controles {
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px dashed #eee;

    .selecteur-couleurs {
      display: flex;
      gap: 15px;
      justify-content: center;
      margin-bottom: 20px;

      .bouton-couleur {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        border: none;
        transition: transform 0.2s;

        &:hover { transform: scale(1.1); }
        @each $nom, $code in $couleurs-mastermind {
          &.btn-#{$nom} { background-color: $code; }
        }
      }
    }
  }
}
```
*📌 N'oublie pas d'importer ce fichier dans ton fichier SASS principal (ex: `style.scss` avec `@import 'mastermind';`) et de lancer `npm run build:css` !*

---

## Étape 2 : La Vue CakePHP (HTML)

**Fichier : `templates/Games/mastermind.php`**
C'est ici qu'on charge notre structure et notre script JS.

```php
<?php $this->assign('title', 'Jouer au Mastermind'); ?>

<div class="mastermind-container">
    <h2>🎯 Mastermind</h2>
    
    <div class="info-panneau">
        <span>Coups joués : <strong id="score-coups">0</strong></span>
        <button id="btn-rejouer" class="btn" style="display:none;">Rejouer</button>
    </div>

    <!-- Historique des essais -->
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

        <!-- Palette pour choisir -->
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

<!-- On charge le script du jeu -->
<?= $this->Html->script('mastermind.js', ['block' => true]) ?>
```

---

## Étape 3 : Le Script JavaScript (La logique)

**Fichier à créer : `webroot/js/mastermind.js`**
Ce script génère le code, gère les clics et calcule les bonnes/mauvaises réponses.

```javascript
document.addEventListener('DOMContentLoaded', () => {
    const COULEURS = ['rouge', 'bleu', 'vert', 'jaune', 'orange', 'violet'];
    const TAILLE_CODE = 4;
    
    let codeSecret = [];
    let essaiActuel = [];
    let nombreCoups = 0;
    
    // Éléments du DOM
    const plateau = document.getElementById('plateau');
    const pionsEssai = document.querySelectorAll('#essai-actuel .pion');
    const boutonsCouleur = document.querySelectorAll('.bouton-couleur');
    const btnValider = document.getElementById('btn-valider');
    const spanScore = document.getElementById('score-coups');
    const zoneControles = document.getElementById('zone-controles');
    const btnRejouer = document.getElementById('btn-rejouer');

    // 1. Initialiser la partie
    function initPartie() {
        // Générer le code secret aléatoire !
        codeSecret = [];
        for (let i = 0; i < TAILLE_CODE; i++) {
            const couleurAleatoire = COULEURS[Math.floor(Math.random() * COULEURS.length)];
            codeSecret.push(couleurAleatoire);
        }
        
        // Console log pour tricher pendant le développement ;)
        console.log('Code secret pour dev:', codeSecret);

        essaiActuel = [];
        nombreCoups = 0;
        spanScore.textContent = nombreCoups;
        plateau.innerHTML = '';
        zoneControles.style.display = 'block';
        btnRejouer.style.display = 'none';
        viderEssai();
    }

    // 2. Vider la sélection actuelle
    function viderEssai() {
        essaiActuel = [];
        pionsEssai.forEach(pion => {
            pion.className = 'pion'; // Réinitialise les classes (retire les bg-...)
        });
        btnValider.disabled = true;
    }

    // 3. Ajouter une couleur à l'essai
    boutonsCouleur.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const couleur = e.target.getAttribute('data-color');
            if (essaiActuel.length < TAILLE_CODE) {
                essaiActuel.push(couleur);
                const pion = pionsEssai[essaiActuel.length - 1];
                pion.classList.add(`bg-${couleur}`);
                
                if (essaiActuel.length === TAILLE_CODE) {
                    btnValider.disabled = false; // On peut valider
                }
            }
        });
    });

    // 4. Valider l'essai (Calculer les pions noirs et blancs)
    btnValider.addEventListener('click', () => {
        nombreCoups++;
        spanScore.textContent = nombreCoups;

        let bienPlaces = 0;
        let malPlaces = 0;

        // On fait des copies pour les hachurer sans modifier l'original
        let codeRestant = [...codeSecret];
        let essaiRestant = [...essaiActuel];

        // Vérifier les bien placés (Noir)
        for (let i = 0; i < TAILLE_CODE; i++) {
            if (essaiRestant[i] === codeRestant[i]) {
                bienPlaces++;
                codeRestant[i] = null; // Marqué comme vérifié
                essaiRestant[i] = 'checked'; // Marqué comme vérifié
            }
        }

        // Vérifier les mal placés (Blanc)
        for (let i = 0; i < TAILLE_CODE; i++) {
            if (essaiRestant[i] !== 'checked') {
                const indexDansCode = codeRestant.indexOf(essaiRestant[i]);
                if (indexDansCode !== -1) {
                    malPlaces++;
                    codeRestant[indexDansCode] = null; // Marqué
                }
            }
        }

        // Afficher le résultat sur le plateau
        dessinerLigneHistorique(essaiActuel, bienPlaces, malPlaces);

        if (bienPlaces === TAILLE_CODE) {
            finDePartie(true);
        } else {
            viderEssai();
        }
    });

    // 5. Ajouter à l'historique visuel
    function dessinerLigneHistorique(essai, bienPlaces, malPlaces) {
        let htmlPions = essai.map(c => `<div class="pion bg-${c}"></div>`).join('');
        
        let htmlIndices = '';
        for (let i = 0; i < bienPlaces; i++) htmlIndices += '<div class="indice bien-place"></div>';
        for (let i = 0; i < malPlaces; i++) htmlIndices += '<div class="indice mal-place"></div>';

        const ligne = document.createElement('div');
        ligne.className = 'ligne-essai';
        ligne.innerHTML = `
            <div class="pions-joueur">${htmlPions}</div>
            <div class="pions-indices">${htmlIndices}</div>
        `;
        plateau.appendChild(ligne);
    }

    // 6. Fin de la partie
    function finDePartie(gagne) {
        zoneControles.style.display = 'none';
        btnRejouer.style.display = 'inline-block';
        if (gagne) {
            alert(`🎉 Bravo ! Vous avez trouvé le code secret en ${nombreCoups} coups !`);
            // TODO: Plus tard, on enverra une requête AJAX vers CakePHP 
            // pour sauvegarder le score (nombreCoups) dans la base de données.
        }
    }

    btnRejouer.addEventListener('click', initPartie);

    // Lancer au démarrage
    initPartie();
});
```

---

## Étape 4 : La Sauvegarde du Score (Plus tard)

Une fois que la partie en JS fonctionne parfaitement, comment l'envoyer au serveur ?
Dans `GamesController.php` nous créerons une fonction `saveScore()`. Et dans JS (dans `finDePartie()`), nous ferons ceci (exemple simplifié) :

```javascript
fetch('/api/games/save-mastermind-score', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken // Obligatoire avec CakePHP
    },
    body: JSON.stringify({ score: nombreCoups })
})
```

*Fin du guide.*
