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

    // 4. Valider l'essai
    btnValider.addEventListener('click', () => {
        nombreCoups++;
        spanScore.textContent = nombreCoups;

        let bienPlaces = 0;
        let malPlaces = 0;

        // On fait des copies pour ne pas modifier les originaux
        let codeRestant = [...codeSecret];
        let essaiRestant = [...essaiActuel];

        // 4.1. Vérifier les bien placés
        for (let i = 0; i < TAILLE_CODE; i++) {
            if (essaiRestant[i] === codeRestant[i]) {
                bienPlaces++;
                codeRestant[i] = null; // Marque comme traité
                essaiRestant[i] = 'checked'; // Marque comme traité
            }
        }

        // 4.2. Vérifier les mal placés
        for (let i = 0; i < TAILLE_CODE; i++) {
            if (essaiRestant[i] !== 'checked') {
                const indexDansCode = codeRestant.indexOf(essaiRestant[i]);
                if (indexDansCode !== -1) {
                    malPlaces++;
                    codeRestant[indexDansCode] = null; // Marque comme traité
                }
            }
        }

        // 4.3. Afficher le résultat sur le plateau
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

    // 6. Fin de partie
    function finDePartie(gagne) {
        zoneControles.style.display = 'none';
        btnRejouer.style.display = 'inmline-block';
        if (gagne) {
            alert(`Félicitations ! Vous avez trouvé le code en ${nombreCoups} coups !`);
        }
    }

    btnRejouer.addEventListener('click', initPartie);

    // Démarrer la partie au chargement
    initPartie();
});