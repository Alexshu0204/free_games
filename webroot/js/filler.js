document.addEventListener('DOMContentLoaded', () => {
    const ROWS = 14;
    const COLS = 14;
    const COLORS = ['c0', 'c1', 'c2', 'c3', 'c4', 'c5'];

    const boardEl = document.getElementById('filler-board');
    const paletteEl = document.getElementById('filler-palette');
    const turnEl = document.getElementById('filler-turn');
    const scoreP1El = document.getElementById('filler-score-p1');
    const scoreP2El = document.getElementById('filler-score-p2');
    const resultEl = document.getElementById('filler-result');
    const restartBtn = document.getElementById('filler-restart');

    let grid = [];
    let owner = [];
    let currentPlayer = 1;
    let playerColor = { 1: 'c0', 2: 'c1' };
    let finished = false;

    const inBounds = (r, c) => r >= 0 && r < ROWS && c >= 0 && c < COLS;
    const neighbors = (r, c) => [
        [r - 1, c],
        [r + 1, c],
        [r, c - 1],
        [r, c + 1],
    ].filter(([nr, nc]) => inBounds(nr, nc));

    function randomColor() {
        return COLORS[Math.floor(Math.random() * COLORS.length)];
    }

    function countScore(player) {
        let count = 0;
        for (let r = 0; r < ROWS; r++) {
            for (let c = 0; c < COLS; c++) {
                if (owner[r][c] === player) {
                    count++;
                }
            }
        }

        return count;
    }

    function paintTerritory(player, color) {
        for (let r = 0; r < ROWS; r++) {
            for (let c = 0; c < COLS; c++) {
                if (owner[r][c] === player) {
                    grid[r][c] = color;
                }
            }
        }
    }

    function expandTerritoryOn(stateOwner, stateGrid, player, color) {
        const queue = [];
        const visited = new Set();

        for (let r = 0; r < ROWS; r++) {
            for (let c = 0; c < COLS; c++) {
                if (stateOwner[r][c] === player) {
                    queue.push([r, c]);
                    visited.add(r + ':' + c);
                }
            }
        }

        let gained = 0;

        while (queue.length > 0) {
            const [r, c] = queue.shift();

            for (const [nr, nc] of neighbors(r, c)) {
                const key = nr + ':' + nc;
                if (visited.has(key)) {
                    continue;
                }

                if (stateOwner[nr][nc] === player) {
                    visited.add(key);
                    queue.push([nr, nc]);
                    continue;
                }

                if (stateOwner[nr][nc] === 0 && stateGrid[nr][nc] === color) {
                    stateOwner[nr][nc] = player;
                    gained++;
                    visited.add(key);
                    queue.push([nr, nc]);
                }
            }
        }

        for (let r = 0; r < ROWS; r++) {
            for (let c = 0; c < COLS; c++) {
                if (stateOwner[r][c] === player) {
                    stateGrid[r][c] = color;
                }
            }
        }

        return gained;
    }

    function expandTerritory(player, color) {
        return expandTerritoryOn(owner, grid, player, color);
    }

    function legalColorsFor(player) {
        const opponent = player === 1 ? 2 : 1;
        const borderColors = new Set();

        for (let r = 0; r < ROWS; r++) {
            for (let c = 0; c < COLS; c++) {
                if (owner[r][c] !== player) {
                    continue;
                }

                for (const [nr, nc] of neighbors(r, c)) {
                    if (owner[nr][nc] !== 0) {
                        continue;
                    }

                    const color = grid[nr][nc];
                    if (color !== playerColor[player] && color !== playerColor[opponent]) {
                        borderColors.add(color);
                    }
                }
            }
        }

        return COLORS.filter((color) => borderColors.has(color));
    }

    function renderBoard() {
        boardEl.innerHTML = '';

        for (let r = 0; r < ROWS; r++) {
            for (let c = 0; c < COLS; c++) {
                const cell = document.createElement('div');
                cell.className = 'filler-cell ' + grid[r][c];

                if (owner[r][c] === 1) {
                    cell.classList.add('owner-1');
                } else if (owner[r][c] === 2) {
                    cell.classList.add('owner-2');
                }

                boardEl.appendChild(cell);
            }
        }

        scoreP1El.textContent = String(countScore(1));
        scoreP2El.textContent = String(countScore(2));
    }

    function setTurnLabel() {
        turnEl.textContent = 'Tour: Joueur ' + currentPlayer;
    }

    function renderPalette() {
        const legal = legalColorsFor(currentPlayer);
        paletteEl.innerHTML = '';

        COLORS.forEach((color) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'filler-color-btn ' + color;
            btn.setAttribute('aria-label', 'Choisir la couleur ' + color);

            const isLegal = legal.includes(color);
            btn.disabled = !isLegal || finished;

            btn.addEventListener('click', () => {
                if (finished || !isLegal) {
                    return;
                }

                playerColor[currentPlayer] = color;
                const gain = expandTerritory(currentPlayer, color);

                if (gain <= 0) {
                    renderBoard();
                    renderPalette();
                    return;
                }

                currentPlayer = currentPlayer === 1 ? 2 : 1;
                renderGame();
                checkEndState();
            });

            paletteEl.appendChild(btn);
        });
    }

    function checkEndState() {
        const hasNeutral = owner.some((row) => row.some((v) => v === 0));
        const legalP1 = legalColorsFor(1).length;
        const legalP2 = legalColorsFor(2).length;

        if (!hasNeutral || (legalP1 === 0 && legalP2 === 0)) {
            finished = true;
            const s1 = countScore(1);
            const s2 = countScore(2);

            if (s1 === s2) {
                resultEl.textContent = 'Fin de partie: egalite (' + s1 + ' / ' + s2 + ').';
            } else {
                const winner = s1 > s2 ? 1 : 2;
                resultEl.textContent = 'Fin de partie: Joueur ' + winner + ' gagne (' + s1 + ' / ' + s2 + ').';
            }

            renderPalette();
            return;
        }

        // Si le joueur courant ne peut pas jouer, on passe automatiquement le tour.
        if (legalColorsFor(currentPlayer).length === 0) {
            currentPlayer = currentPlayer === 1 ? 2 : 1;
            setTurnLabel();
            renderPalette();
        }
    }

    function renderGame() {
        renderBoard();
        setTurnLabel();
        renderPalette();
    }

    function initGame() {
        finished = false;
        resultEl.textContent = '';
        currentPlayer = 1;

        grid = Array.from({ length: ROWS }, () =>
            Array.from({ length: COLS }, () => randomColor())
        );
        owner = Array.from({ length: ROWS }, () =>
            Array.from({ length: COLS }, () => 0)
        );

        owner[0][0] = 1;
        owner[ROWS - 1][COLS - 1] = 2;

        playerColor[1] = grid[0][0];
        playerColor[2] = grid[ROWS - 1][COLS - 1];

        // Assurer des couleurs initiales distinctes pour les deux joueurs.
        if (playerColor[1] === playerColor[2]) {
            const candidate = COLORS.find((c) => c !== playerColor[1]);
            grid[ROWS - 1][COLS - 1] = candidate;
            playerColor[2] = candidate;
        }

        expandTerritory(1, playerColor[1]);
        expandTerritory(2, playerColor[2]);

        renderGame();
        checkEndState();
    }

    restartBtn.addEventListener('click', initGame);
    initGame();
});
