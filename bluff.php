<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trivia Game</title>
    <style>
        :root {
            --bg-color: #1a0826;
            --surface-color: #2d1242;
            --accent-color: #ffcc00;
            --text-color: #ffffff;
            --card-hover: #3d1b54;
            --success-color: #2ec4b6;
            --danger-color: #e71d36;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-color); display: flex; flex-direction: column; align-items: center; padding: 20px; }
        main { width: 100%; max-width: 600px; background-color: var(--surface-color); border-radius: 16px; padding: 30px; margin-top: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .category { font-size: 12px; text-transform: uppercase; color: #a270ff; margin-bottom: 10px; font-weight: bold; text-align: center; }
        .question { font-size: 22px; line-height: 1.5; text-align: center; margin-bottom: 30px; }
        
        .input-phase { display: flex; flex-direction: column; gap: 15px; }
        input[type="text"] { width: 100%; padding: 15px; border-radius: 8px; border: 2px solid #5a247a; background-color: #1a0826; color: white; font-size: 18px; text-align: center; outline: none; }
        
        .choices-phase { display: grid; grid-template-columns: 1fr; gap: 12px; }
        .choice-btn { background-color: #240b36; border: 2px solid #4a156d; border-radius: 8px; padding: 18px; color: white; font-size: 16px; text-align: left; cursor: pointer; text-transform: uppercase; font-weight: bold; width: 100%; }
        .choice-btn:hover { background-color: var(--card-hover); }
        
        .reveal-card { background-color: #1d0b2b; border-radius: 8px; padding: 15px; border-left: 5px solid #5a247a; margin-bottom: 10px; text-align: left; }
        .reveal-card.truth { border-left-color: var(--success-color); background-color: #132d30; }
        .reveal-card.lie { border-left-color: var(--danger-color); }
        .reveal-answer { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .reveal-meta { font-size: 12px; color: #b3a1c2; margin-top: 5px; }
        
        .score-phase { text-align: center; display: flex; flex-direction: column; gap: 15px; }
        .action-btn { background-color: var(--accent-color); color: #000; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; text-transform: uppercase; }
        .action-btn:hover { background-color: #ffe066; }
        .hidden { display: none !important; }
    </style>
</head>
<body>

    <main>
        <div class="category">Strange History</div>
        <div class="question" id="questionDisplay">In 1987, a man insured his <span style="color: var(--accent-color);">_____</span> against alien abduction.</div>

        <!-- STEP 1: Submit your custom bluff -->
        <div id="lyingScreen" class="input-phase">
            <p style="text-align: center; color: #b3a1c2;">Write a believable lie to trick the bots!</p>
            <input type="text" id="lieInput" placeholder="Type your bluff here..." autofocus>
            <button class="action-btn" id="submitLieBtn">Submit Bluff</button>
        </div>

        <!-- STEP 2: The Multiple Choice Voting Board (Your custom text loads directly here) -->
        <div id="guessingScreen" class="choices-phase hidden">
            <p style="text-align: center; color: #b3a1c2; margin-bottom: 10px;">Step 2: Find the real truth hidden among the bluffs!</p>
            <button class="choice-btn" id="botChoice1">LEFT KIDNEY</button>
            <button class="choice-btn" id="botChoice2">COMIC COLLECTION</button>
            <button class="choice-btn" id="playerChoiceBtn">YOUR BLUFF REPLACES THIS TEXT</button>
            <button class="choice-btn" id="truthChoice">MOUSTACHE</button>
        </div>

        <!-- STEP 3: The Final Staggered Reveals -->
        <div id="scoreScreen" class="score-phase hidden">
            <h3 style="color: var(--accent-color); text-transform: uppercase; margin-bottom: 10px;">Answer Breakdown</h3>
            <div id="revealArea"></div>
            <p id="feedbackText" style="font-size: 18px; margin: 10px 0; font-weight: bold;"></p>
            <button class="action-btn" onclick="location.reload()">Play Again</button>
        </div>
    </main>

    <script>
        let savedPlayerLie = "";

        const submitLieBtn = document.getElementById('submitLieBtn');
        const lieInput = document.getElementById('lieInput');
        const lyingScreen = document.getElementById('lyingScreen');
        const guessingScreen = document.getElementById('guessingScreen');
        const scoreScreen = document.getElementById('scoreScreen');
        const questionDisplay = document.getElementById('questionDisplay');
        const revealArea = document.getElementById('revealArea');
        const feedbackText = document.getElementById('feedbackText');
        const playerChoiceBtn = document.getElementById('playerChoiceBtn');

        // ACTIONS FOR TRANSITIONING FROM STEP 1 TO STEP 2
        submitLieBtn.onclick = function() {
            const rawInput = lieInput.value.trim();
            savedPlayerLie = rawInput ? rawInput.toLowerCase() : "nothing";
            
            // Explicitly set the text of your choice button to match your entry
            playerChoiceBtn.textContent = savedPlayerLie;

            // Switch view layers directly to the choice pool screen
            lyingScreen.classList.add('hidden');
            guessingScreen.classList.remove('hidden');
        };

        // ACTIONS FOR TRANSITIONING FROM STEP 2 TO STEP 3
        document.getElementById('botChoice1').onclick = function() { processVote('bot1', 'left kidney'); };
        document.getElementById('botChoice2').onclick = function() { processVote('bot2', 'comic collection'); };
        playerChoiceBtn.onclick = function() { processVote('self', savedPlayerLie); };
        document.getElementById('truthChoice').onclick = function() { processVote('truth', 'moustache'); };

        function processVote(pickedType, pickedText) {
            guessingScreen.classList.add('hidden');
            scoreScreen.classList.remove('hidden');

            // Staggered presentation cards setup
            // Reveal 1: Bot Lie 1
            setTimeout(function() {
                renderCard("left kidney", "BLUFF BY BOT_PLAYER1", false);
            }, 1000);

            // Reveal 2: Bot Lie 2
            setTimeout(function() {
                renderCard("comic collection", "BLUFF BY BOT_PLAYER2", false);
            }, 2500);

            // Reveal 3: Your Custom Lie
            setTimeout(function() {
                renderCard(savedPlayerLie, "BLUFF BY YOU", false);
            }, 4000);

            // Reveal 4: The Ultimate Truth
            setTimeout(function() {
                renderCard("moustache", "THE DEFINITIVE TRUTH", true);
                
                // Final layout inline updates
                questionDisplay.innerHTML = "In 1987, a man successfully insured his <b style='color: var(--success-color)'>MOUSTACHE</b> against alien abduction.";
                
                if (pickedType === 'truth') {
                    feedbackText.textContent = "You found the truth!";
                    feedbackText.style.color = "var(--success-color)";
                } else if (pickedType === 'self') {
                    feedbackText.textContent = "You picked your own bluff! No points.";
                    feedbackText.style.color = "var(--danger-color)";
                } else {
                    feedbackText.textContent = "Fooled! You picked a bot's lie.";
                    feedbackText.style.color = "var(--danger-color)";
                }
            }, 5500);
        }

        function renderCard(answerText, metaText, isTruthCard) {
            const card = document.createElement('div');
            card.className = isTruthCard ? "reveal-card truth" : "reveal-card lie";

            const title = document.createElement('div');
            title.className = "reveal-answer";
            title.textContent = answerText;

            const meta = document.createElement('div');
            meta.className = "reveal-meta";
            meta.textContent = metaText;

            card.appendChild(title);
            card.appendChild(meta);
            revealArea.appendChild(card);
        }
    </script>
</body>
</html>
