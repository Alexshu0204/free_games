document.addEventListener('DOMContentLoaded', () => {
    const COULEURS = ['rouge', 'bleu', 'vert', 'jaune', 'orange', 'violet'];
    const TAILLE_CODE = 4;
    const MAX_COUPS = 10;
    
    let codeSecret = [];
    let essaiActuel = [];
    let nombreCoups = 0;
    let scoreSaved = false;
    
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
        spanScore.textContent = `${nombreCoups} / ${MAX_COUPS}`;
        plateau.innerHTML = '';
        zoneControles.style.display = 'block';
        btnRejouer.style.display = 'none';
        scoreSaved = false;
        viderEssai();
    }

    // 2. Mettre à jour l'affichage de la sélection actuelle
    function mettreAJourAffichageEssai() {
        pionsEssai.forEach((pion, index) => {
            if (index < essaiActuel.length) {
                pion.className = `pion bg-${essaiActuel[index]}`;
            } else {
                pion.className = 'pion'; // Remet à vide
            }
        });
        
        // Activer / Désactiver le bouton Valider
        btnValider.disabled = (essaiActuel.length !== TAILLE_CODE);
    }

    // 2.1 Vider totalement la sélection actuelle
    function viderEssai() {
        essaiActuel = [];
        mettreAJourAffichageEssai();
    }

    // 3. Ajouter une couleur à l'essai au clic sur un bouton couleur
    boutonsCouleur.forEach(btn => {
        btn.addEventListener('click', (e) => {
            const couleur = e.target.getAttribute('data-color');
            if (essaiActuel.length < TAILLE_CODE) {
                essaiActuel.push(couleur);
                mettreAJourAffichageEssai();
            }
        });
    });

    // 3.1. Retirer une couleur au clic sur le pion de l'essai
    pionsEssai.forEach((pion, index) => {
        pion.style.cursor = 'pointer'; // Ajoute un curseur "main"
        pion.addEventListener('click', () => {
            if (index < essaiActuel.length) {
                // On retire la couleur à cette position spécifique (et ça décale les autres)
                essaiActuel.splice(index, 1);
                mettreAJourAffichageEssai();
            }
        });
    });

    // 4. Valider l'essai
    btnValider.addEventListener('click', () => {
        nombreCoups++;
        spanScore.textContent = `${nombreCoups} / ${MAX_COUPS}`;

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
        } else if (nombreCoups >= MAX_COUPS) {
            finDePartie(false);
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

        // Faire scroller automatiquement la page vers le bas jusqu'à la zone de contrôles
        zoneControles.scrollIntoView({ behavior: 'smooth', block: 'end' });
    }

    // 6. Fin de partie
    function finDePartie(gagne) {
        zoneControles.style.display = 'none';
        btnRejouer.style.display = 'inline-block';
        
        if (gagne) {
            alert(`🎉 Félicitations ! Vous avez trouvé le code en ${nombreCoups} coups !`);
        } else {
            alert(`❌ Perdu ! Vous avez dépassé la limite des ${MAX_COUPS} coups.\n\nLe code secret était : ${codeSecret.join(', ')}.`);
        }

        if (scoreSaved) {
            return;
        }

        // Sauvegarde AJAX (game_sessions, mastermind_sessions, session_players)
        if (window.saveScoreUrl && window.csrfToken) {
            scoreSaved = true;
            fetch(window.saveScoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': window.csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    won: gagne,
                    moves: nombreCoups,
                    maxAttempts: MAX_COUPS,
                    secretCode: codeSecret.join(',')
                })
            })
            .then(res => {
                if (!res.ok) {
                    throw new Error('HTTP ' + res.status);
                }

                return res.json();
            })
            .then(data => {
                if (data.success) {
                    console.log('Score enregistré avec succès ! Points obtenus : ' + data.score);
                } else {
                    console.error('Sauvegarde refusée :', data.message || 'erreur inconnue');
                }
            })
            .catch(err => console.error("Erreur AJAX sauvegarde :", err));
        }
    }

    btnRejouer.addEventListener('click', initPartie);

    initPartie();
});