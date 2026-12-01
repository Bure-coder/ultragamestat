<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bluff City Trivia</title>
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
        
        .header-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; width: 100%; }
        .category { font-size: 12px; text-transform: uppercase; color: #a270ff; font-weight: bold; }
        
        .timer-wrap { width: 100%; height: 6px; background-color: rgba(255, 255, 255, 0.1); border-radius: 3px; margin-bottom: 25px; overflow: hidden; }
        .timer-bar { width: 100%; height: 100%; background-color: #ff007f; transition: width 0.1s linear; }
        
        .question { font-size: 22px; line-height: 1.5; text-align: center; margin-bottom: 30px; }
        
        .input-phase { display: flex; flex-direction: column; gap: 15px; }
        input[type="text"] { width: 100%; padding: 15px; border-radius: 8px; border: 2px solid #5a247a; background-color: #1a0826; color: white; font-size: 18px; text-align: center; outline: none; }
        
        .choices-phase { display: grid; grid-template-columns: 1fr; gap: 12px; }
        .choice-btn { background-color: #240b36; border: 2px solid #4a156d; border-radius: 8px; padding: 18px; color: white; font-size: 16px; text-align: left; cursor: pointer; text-transform: uppercase; font-weight: bold; width: 100%; }
        .choice-btn:hover { background-color: var(--card-hover); }
        
        @keyframes cardPop {
            0% { transform: scale(0.85); opacity: 0; filter: brightness(2); }
            70% { transform: scale(1.03); opacity: 1; filter: brightness(1.2); }
            100% { transform: scale(1); opacity: 1; filter: brightness(1); }
        }
        
        .reveal-card { 
            background-color: #1d0b2b; 
            border-radius: 8px; 
            padding: 15px; 
            border-left: 5px solid #5a247a; 
            margin-bottom: 15px; 
            text-align: left;
            animation: cardPop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        }
        .reveal-card.truth { border-left-color: var(--success-color); background-color: #132d30; }
        .reveal-card.lie { border-left-color: var(--danger-color); }
        .reveal-answer { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .reveal-meta { font-size: 12px; color: #b3a1c2; margin-top: 5px; }
        
        .choosers-box { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; padding-top: 10px; border-top: 1px dashed rgba(255,255,255,0.1); }
        .chooser-chip { background-color: rgba(255,255,255,0.1); padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; text-transform: uppercase; color: #ffcc00; }
        .chooser-chip.you-chip { background-color: #ff007f; color: white; }
        
        .score-phase { text-align: center; display: flex; flex-direction: column; gap: 15px; }
        .score-table { width: 100%; border-collapse: collapse; margin-top: 15px; background: #1d0b2b; border-radius: 8px; overflow: hidden; }
        .score-table th, .score-table td { padding: 12px; text-align: left; border-bottom: 1px solid #4a156d; font-size: 14px; }
        .score-table th { background-color: #240b36; color: #a270ff; text-transform: uppercase; font-size: 12px; }
        
        .action-btn { background-color: var(--accent-color); color: #000; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; text-transform: uppercase; }
        .action-btn:hover:not(:disabled) { background-color: #ffe066; }
        .action-btn:disabled { background-color: #4a3b61; color: #8774a1; cursor: not-allowed; }
        .hidden { display: none !important; }
    </style>
</head>
<body>
    <main>
        <div class="header-bar">
            <div class="category" id="categoryDisplay">Category</div>
            <div id="countdownText" style="font-size: 13px; font-weight: bold; color: #b3a1c2;" class="hidden">15s</div>
        </div>
        
        <div class="timer-wrap hidden" id="timerWrapper">
            <div class="timer-bar" id="timerProgressBar"></div>
        </div>

        <div class="question" id="questionDisplay">Loading...</div>

        <!-- STEP 1: Input Page Frame -->
        <div id="lyingScreen" class="input-phase">
            <p style="text-align: center; color: #b3a1c2;">Write a believable lie to trick the bots!</p>
            <input type="text" id="lieInput" placeholder="Type your bluff here..." autofocus>
            <button class="action-btn" id="submitLieBtn" disabled>Submit Bluff</button>
        </div>

        <!-- STEP 2: Main Choices Voting Frame -->
        <div id="guessingScreen" class="choices-phase hidden">
            <p style="text-align: center; color: #b3a1c2; margin-bottom: 10px; width: 100%;">Step 2: Find the real truth hidden among the bot lies!</p>
            <button class="choice-btn" id="botChoice1"></button>
            <button class="choice-btn" id="botChoice2"></button>
            <button class="choice-btn" id="botChoice3"></button>
            <button class="choice-btn" id="truthChoice"></button>
        </div>

        <!-- STEP 3: Breakdown Reveal Structure -->
        <div id="scoreScreen" class="score-phase hidden">
            <h3 style="color: var(--accent-color); text-transform: uppercase; margin-bottom: 10px;">Answer Breakdown</h3>
            <div id="revealArea"></div>
            <p id="feedbackText" style="font-size: 18px; margin: 10px 0; font-weight: bold;"></p>
            
            <div id="breakdownContainer" class="hidden">
                <h4 style="color: #a270ff; text-transform: uppercase; text-align: left; margin-top: 10px; font-size: 14px;">Points Breakdown</h4>
                <table class="score-table">
                    <thead>
                        <tr><th>Player</th><th>Round Event</th><th>Total Points</th></tr>
                    </thead>
                    <tbody id="scoreTableBody"></tbody>
                </table>
                <button class="action-btn" onclick="location.reload()" style="margin-top: 25px; width: 100%;">Play Again</button>
            </div>
        </div>
    </main>
    
    <script>
        const database = [
            { category: "Strange History", sentence: "In 1987, a man insured his _____ against alien abduction.", truth: "moustache", lie1: "left kidney", lie2: "comic collection", lie3: "pet parrot" },
            { category: "Animal Facts", sentence: "In Georgia, it is illegal to carry a _____ in your back pocket on Sundays.", truth: "ice cream cone", lie1: "fried chicken", lie2: "live goldfish", lie3: "loaded slingshot" },
            { category: "Historical Oddities", sentence: "Before discovering electricity, Benjamin Franklin preferred to work while completely _____.", truth: "naked", lie1: "underwater", lie2: "drunk on cider", lie3: "singing opera" },
            { category: "Corporate Secrets", sentence: "In 2006, a worker tried to sell secret recipes from _____ to Pepsi for $1.5 million.", truth: "coca-cola", lie1: "mcdonalds", lie2: "kfc", lie3: "krispy kreme" }
        ];

        const activeQuestion = database[Math.floor(Math.random() * database.length)];

        let savedPlayerLie = "";
        let countdownInterval = null;
        let timeRemaining = 15;

        const submitLieBtn = document.getElementById('submitLieBtn');
        const lieInput = document.getElementById('lieInput');
        const lyingScreen = document.getElementById('lyingScreen');
        const guessingScreen = document.getElementById('guessingScreen');
        const scoreScreen = document.getElementById('scoreScreen');
        const questionDisplay = document.getElementById('questionDisplay');
        const revealArea = document.getElementById('revealArea');
        const feedbackText = document.getElementById('feedbackText');
        const breakdownContainer = document.getElementById('breakdownContainer');
        const scoreTableBody = document.getElementById('scoreTableBody');
        const categoryDisplay = document.getElementById('categoryDisplay');
        const timerWrapper = document.getElementById('timerWrapper');
        const timerProgressBar = document.getElementById('timerProgressBar');
        const countdownText = document.getElementById('countdownText');

        function setupInitialView() {
            categoryDisplay.textContent = activeQuestion.category;
            questionDisplay.textContent = activeQuestion.sentence;
            
            document.getElementById('botChoice1').textContent = activeQuestion.lie1;
            document.getElementById('botChoice2').textContent = activeQuestion.lie2;
            document.getElementById('botChoice3').textContent = activeQuestion.lie3;
            document.getElementById('truthChoice').textContent = activeQuestion.truth;
        }

        lieInput.oninput = function() {
            submitLieBtn.disabled = (lieInput.value.trim().length === 0);
        };

        submitLieBtn.onclick = function() {
            savedPlayerLie = lieInput.value.trim().toLowerCase() || "nothing";
            lyingScreen.classList.add('hidden');
            guessingScreen.classList.remove('hidden');
            startCountdownTimer();
        };

        function startCountdownTimer() {
            timeRemaining = 15;
            timerWrapper.classList.remove('hidden');
            countdownText.classList.remove('hidden');
            countdownText.textContent = timeRemaining + "s";
            timerProgressBar.style.width = "100%";

            countdownInterval = setInterval(function() {
                timeRemaining--;
                countdownText.textContent = timeRemaining + "s";
                
                let percentage = (timeRemaining / 15) * 100;
                timerProgressBar.style.width = percentage + "%";

                if (timeRemaining <= 0) {
                    clearInterval(countdownInterval);
                    processVote('timeout');
                }
            }, 1000);
        }
        document.getElementById('botChoice1').onclick = function() { processVote('bot1'); };
        document.getElementById('botChoice2').onclick = function() { processVote('bot2'); };
        document.getElementById('botChoice3').onclick = function() { processVote('bot3'); };
        document.getElementById('truthChoice').onclick = function() { processVote('truth'); };

        function processVote(userPickedKey) {
            clearInterval(countdownInterval);
            timerWrapper.classList.add('hidden');
            countdownText.classList.add('hidden');
            guessingScreen.classList.add('hidden');
            scoreScreen.classList.remove('hidden');

            const optionsPool = [
                { key: 'bot1', text: activeQuestion.lie1 },
                { key: 'bot2', text: activeQuestion.lie2 },
                { key: 'bot3', text: activeQuestion.lie3 }
            ];

            const bot1Selection = optionsPool.filter(o => o.key !== 'bot1')[Math.floor(Math.random() * 2)];
            const bot2Selection = optionsPool.filter(o => o.key !== 'bot2')[Math.floor(Math.random() * 2)];
            const bot3Selection = optionsPool.filter(o => o.key !== 'bot3')[Math.floor(Math.random() * 2)];

            function getChoosersFor(cardKey) {
                let currentChoosers = [];
                if (userPickedKey === cardKey) currentChoosers.push("You");
                if (bot1Selection.key === cardKey) currentChoosers.push("Bot_Player1");
                if (bot2Selection.key === cardKey) currentChoosers.push("Bot_Player2");
                if (bot3Selection.key === cardKey) currentChoosers.push("Bot_Player3");
                return currentChoosers;
            }

            setTimeout(function() { renderCard(activeQuestion.lie1, "BLUFF BY BOT_PLAYER1", false, getChoosersFor('bot1')); }, 1000);
            setTimeout(function() { renderCard(activeQuestion.lie2, "BLUFF BY BOT_PLAYER2", false, getChoosersFor('bot2')); }, 2300);
            setTimeout(function() { renderCard(activeQuestion.lie3, "BLUFF BY BOT_PLAYER3", false, getChoosersFor('bot3')); }, 3600);
            
            setTimeout(function() { 
                let playerLieChoosers = [];
                if (bot1Selection.text === savedPlayerLie) playerLieChoosers.push("Bot_Player1");
                if (bot2Selection.text === savedPlayerLie) playerLieChoosers.push("Bot_Player2");
                if (bot3Selection.text === savedPlayerLie) playerLieChoosers.push("Bot_Player3");
                renderCard(savedPlayerLie, "BLUFF BY YOU", false, playerLieChoosers); 
            }, 4900);

            setTimeout(function() {
                renderCard(activeQuestion.truth, "THE DEFINITIVE TRUTH", true, getChoosersFor('truth'));
                questionDisplay.innerHTML = activeQuestion.sentence.replace("_____", "<b style='color: var(--success-color)'>" + activeQuestion.truth.toUpperCase() + "</b>");
                
                let pYou = { name: "You", desc: "Fooled by a bot's lie", score: "0 pts" };
                let pBot1 = { name: "Bot_Player1", desc: "Wrote a bluff", score: "0 pts" };
                let pBot2 = { name: "Bot_Player2", desc: "Wrote a bluff", score: "0 pts" };
                let pBot3 = { name: "Bot_Player3", desc: "Wrote a bluff", score: "0 pts" };

                if (userPickedKey === 'truth') {
                    feedbackText.textContent = "You found the truth!";
                    feedbackText.style.color = "var(--success-color)";
                    pYou.desc = "Found the True Answer";
                    pYou.score = "+2,000 pts";
                } else if (userPickedKey === 'timeout') {
                    feedbackText.textContent = "Time expired! You failed to choose an answer.";
                    feedbackText.style.color = "var(--danger-color)";
                    pYou.desc = "Ran out of time";
                } else {
                    feedbackText.textContent = "Fooled! You picked a bot's lie.";
                    feedbackText.style.color = "var(--danger-color)";
                    
                    if (userPickedKey === 'bot1') { pBot1.desc = "Tricked YOU with their bluff"; pBot1.score = "+1,000 pts"; }
                    if (userPickedKey === 'bot2') { pBot2.desc = "Tricked YOU with their bluff"; pBot2.score = "+1,000 pts"; }
                    if (userPickedKey === 'bot3') { pBot3.desc = "Tricked YOU with their bluff"; pBot3.score = "+1,000 pts"; }
                }

                scoreTableBody.innerHTML = "";
                [pYou, pBot1, pBot2, pBot3].forEach(function(row) {
                    scoreTableBody.innerHTML += "<tr><td><b>" + row.name + "</b></td><td>" + row.desc + "</td><td style='color: var(--accent-color); font-weight: bold;'>" + row.score + "</td></tr>";
                });

                breakdownContainer.classList.remove('hidden');
            }, 6200);
        }

        function renderCard(answerText, metaText, isTruthCard, choosersList) {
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

            if (choosersList && choosersList.length > 0) {
                const chipsContainer = document.createElement('div');
                chipsContainer.className = "choosers-box";
                choosersList.forEach(function(name) {
                    const chip = document.createElement('span');
                    chip.className = name === "You" ? "chooser-chip you-chip" : "chooser-chip";
                    chip.textContent = name;
                    chipsContainer.appendChild(chip);
                });
                card.appendChild(chipsContainer);
            }
            revealArea.appendChild(card);
        }

        setupInitialView();
    </script>
</body>
</html>
