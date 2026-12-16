<?php
/* Bibbage (galaxyactivity 12, tables in sql/bibbage.sql).
   Bluffing trivia, asynchronous, no timer. A round has two phases:
     2  everyone writes a believable fake answer (a "lie") to a question that has survey.trueAnswer
     3  everyone picks which answer is the true one (own lie is not offered)
   When every player has answered a phase the game moves on by itself: lies -> picks -> next round (or the end).
   Two modes share all of this:
     mode 1  guild room: a guild member hosts a lobby (1-3 rounds), 3+ ready players start it, it ends when every player answered.
     mode 2  public weekly question for every player: one round, a week to write lies, a few days to pick, closed by the deadline.
   Status of a game: 1 lobby, 2 writing lies, 3 picking the truth, 4 finished. */

const BIBBAGE_ACTIVITY_ID = 12;
const BIBBAGE_LOBBY = 1;
const BIBBAGE_LIES = 2;
const BIBBAGE_PICK = 3;
const BIBBAGE_DONE = 4;
const BIBBAGE_MODE_GUILD = 1;
const BIBBAGE_MODE_PUBLIC = 2;
const BIBBAGE_MIN_PLAYERS = 3;      // ready players needed to start (and to count a public question)
const BIBBAGE_MAX_PLAYERS = 8;
const BIBBAGE_MAX_ROUNDS = 3;
const BIBBAGE_MAX_PLAYER_ROUNDS = 3;   // player questions added to a game, before its final round
const BIBBAGE_QUESTION_MAX = 160;
const BIBBAGE_ANSWER_MAX = 60;
const BIBBAGE_PUBLIC_LIE_DAYS = 7;  // public question: time to write a lie
const BIBBAGE_PUBLIC_PICK_DAYS = 3; // then time to pick the truth
const BIBBAGE_HISTORY_KEEP = 10;    // finished games kept in the history of a guild (and of the public question)
// Scoring: points for finding the truth and for every player fooled by your lie
const BIBBAGE_POINTS_TRUTH = 100;
const BIBBAGE_POINTS_FOOL = 50;
// Rewards (once per player at the end of the game)
const BIBBAGE_CREDITS_BASE = 20;
const BIBBAGE_CREDITS_PER_5_POINTS = 1;
const BIBBAGE_CREDITS_WIN = 30;
const BIBBAGE_XP_BASE = 3;
const BIBBAGE_XP_PER_50_POINTS = 1;
const BIBBAGE_XP_WIN = 5;

function bibbageReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $ready = true;
    foreach (['gplayerpick', 'gplayerresult', 'gplayerstat'] as $t) {
      $r = @mysqli_query($connect, "SHOW TABLES LIKE '$t'");
      if (!$r || mysqli_num_rows($r) == 0) { $ready = false; }
    }
    $r = @mysqli_query($connect, "SHOW COLUMNS FROM gplayergame LIKE 'maxRounds'");
    if (!$r || mysqli_num_rows($r) == 0) { $ready = false; }
  }
  return $ready;
}

// Player questions (sql/bibbage_questions.sql): columns of the round and the table exist
function bibbageQuestionsReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = @mysqli_query($connect, "SHOW COLUMNS FROM gplayergameround LIKE 'author_ID'");
    $t = @mysqli_query($connect, "SHOW TABLES LIKE 'gplayerquestion'");
    $ready = ($r && mysqli_num_rows($r) > 0 && $t && mysqli_num_rows($t) > 0);
  }
  return $ready;
}

// The question columns of a round ($gr = alias of gplayergameround, $s = alias of survey): a player question wins over the survey
function bibbageRoundCols($connect, $gr = 'gr', $s = 's') {
  return bibbageQuestionsReady($connect)
    ? "COALESCE(NULLIF($gr.question, ''), $s.Question) AS Question, COALESCE(NULLIF($gr.trueAnswer, ''), $s.trueAnswer) AS trueAnswer, $gr.author_ID"
    : "$s.Question, $s.trueAnswer, 0 AS author_ID";
}

function bibbageGame($connect, $gameId) {
  $r = mysqli_query($connect, "SELECT * FROM gplayergame WHERE gplayergame_ID = ".(int)$gameId." AND active = 1");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

function bibbageGuildOf($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT guild_ID FROM guildjctmanager WHERE spiritmanager_ID = ".(int)$managerId." LIMIT 1");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return $row ? (int)$row['guild_ID'] : 0;
}

// Round (gplayergameround row) being played
function bibbageRound($connect, $game) {
  $r = mysqli_query($connect, "SELECT gr.gplayergameround_ID, gr.survey_ID, gr.roundNb, ".bibbageRoundCols($connect)."
                               FROM gplayergameround gr LEFT JOIN survey s ON s.survey_ID = gr.survey_ID
                               WHERE gr.gplayergame_ID = ".(int)$game['gplayergame_ID']." AND gr.roundNb = ".(int)$game['currentRound']);
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

// Players of a game, with their lobby status. Public question: whoever wrote a lie.
function bibbagePlayers($connect, $game) {
  $id = (int)$game['gplayergame_ID'];
  if ((int)$game['mode'] == BIBBAGE_MODE_PUBLIC) {
    $sql = "SELECT DISTINCT sm.SpiritManager_ID AS id, sm.ManagerName AS name, sm.galaxycard_ID AS card, 2 AS playerStatus
            FROM gplayeranswer a INNER JOIN gplayergameround gr ON gr.gplayergameround_ID = a.gplayergameround_ID
            INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = a.spiritmanager_ID
            WHERE gr.gplayergame_ID = $id ORDER BY sm.ManagerName";
  } else {
    $sql = "SELECT sm.SpiritManager_ID AS id, sm.ManagerName AS name, sm.galaxycard_ID AS card, j.playerStatus
            FROM gplayerjctmanager j INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = j.spiritmanager_ID
            WHERE j.gplayergame_ID = $id ORDER BY j.gplayerjctmanager_ID";
  }
  $r = mysqli_query($connect, $sql);
  $list = [];
  while ($r && ($row = mysqli_fetch_assoc($r))) { $list[] = $row; }
  return $list;
}

function bibbageInviteReady($connect) {
  static $ready = null;
  if ($ready === null) { $r = mysqli_query($connect, "SHOW TABLES LIKE 'gplayerinvite'"); $ready = ($r && mysqli_num_rows($r) > 0); }
  return $ready;
}

// Guild members invited to a game in its lobby that did not join yet (sql/bibbage_invite.sql)
function bibbageInvited($connect, $game) {
  if (!bibbageInviteReady($connect) || (int)$game['mode'] != BIBBAGE_MODE_GUILD) { return []; }
  $id = (int)$game['gplayergame_ID'];
  $r = mysqli_query($connect, "SELECT sm.SpiritManager_ID AS id, sm.ManagerName AS name, sm.galaxycard_ID AS card FROM gplayerinvite i
                               INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = i.spiritmanager_ID
                               WHERE i.gplayergame_ID = $id AND i.spiritmanager_ID NOT IN (SELECT spiritmanager_ID FROM gplayerjctmanager WHERE gplayergame_ID = $id)
                               ORDER BY i.gplayerinvite_ID");
  $list = [];
  while ($r && ($row = mysqli_fetch_assoc($r))) { $list[] = $row; }
  return $list;
}

function bibbageIsPlayer($connect, $game, $managerId) {
  foreach (bibbagePlayers($connect, $game) as $p) { if ((int)$p['id'] == (int)$managerId) { return true; } }
  return false;
}

// Number of players that gave an answer (lies) / a pick in the current round
function bibbageCount($connect, $game, $round, $what) {
  $table = ($what == 'pick') ? 'gplayerpick' : 'gplayeranswer';
  $r = mysqli_query($connect, "SELECT COUNT(DISTINCT spiritmanager_ID) FROM $table WHERE gplayergameround_ID = ".(int)$round['gplayergameround_ID']);
  $row = $r ? mysqli_fetch_row($r) : null;
  return $row ? (int)$row[0] : 0;
}

function bibbageMyLie($connect, $round, $managerId) {
  $r = mysqli_query($connect, "SELECT gplayeranswer_ID, textAnswer FROM gplayeranswer WHERE gplayergameround_ID = ".(int)$round['gplayergameround_ID']." AND spiritmanager_ID = ".(int)$managerId);
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

function bibbageMyPick($connect, $round, $managerId) {
  $r = mysqli_query($connect, "SELECT pickAnswer_ID FROM gplayerpick WHERE gplayergameround_ID = ".(int)$round['gplayergameround_ID']." AND spiritmanager_ID = ".(int)$managerId);
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

// Answers to choose from for this player: the true answer (id 0) and the lies of the others, in an order that is stable for the player
function bibbageOptions($connect, $round, $managerId) {
  $options = [['id' => 0, 'text' => trim($round['trueAnswer'])]];
  $r = mysqli_query($connect, "SELECT gplayeranswer_ID, textAnswer FROM gplayeranswer
                               WHERE gplayergameround_ID = ".(int)$round['gplayergameround_ID']." AND spiritmanager_ID <> ".(int)$managerId);
  while ($r && ($row = mysqli_fetch_assoc($r))) { $options[] = ['id' => (int)$row['gplayeranswer_ID'], 'text' => $row['textAnswer']]; }
  $seed = $round['gplayergameround_ID'].'|'.$managerId;
  usort($options, fn($a, $b) => strcmp(md5($seed.'|'.$a['id']), md5($seed.'|'.$b['id'])));
  return $options;
}

// Players who answer the round: the author of a player question sits it out (they know the truth)
function bibbageAnswerers($connect, $game, $round) {
  $n = count(bibbagePlayers($connect, $game));
  $author = (int)($round['author_ID'] ?? 0);
  return ($author > 0 && bibbageIsPlayer($connect, $game, $author)) ? $n - 1 : $n;
}

function bibbageSameText($a, $b) {
  return mb_strtolower(trim(preg_replace('/\s+/', ' ', $a))) === mb_strtolower(trim(preg_replace('/\s+/', ' ', $b)));
}

/* --- Lobby ---------------------------------------------------------------------------------------------------------- */

// A guild member hosts one game at a time. Returns the new game id, or ['error' => text]
function bibbageCreate($connect, $managerId) {
  $managerId = (int)$managerId;
  $guildId = bibbageGuildOf($connect, $managerId);
  if (!$guildId) { return ['error' => 'Join a guild first.']; }
  $r = mysqli_query($connect, "SELECT gplayergame_ID FROM gplayergame WHERE spiritmanager_ID = $managerId AND mode = ".BIBBAGE_MODE_GUILD." AND active = 1 AND gameStatus_ID < ".BIBBAGE_DONE." LIMIT 1");
  if ($r && mysqli_num_rows($r) > 0) { return ['error' => 'You already host a game. Finish or cancel it first.']; }
  $r = mysqli_query($connect, "SELECT ManagerName FROM spiritmanager WHERE SpiritManager_ID = $managerId");
  $me = $r ? mysqli_fetch_assoc($r) : null;
  $title = mysqli_real_escape_string($connect, mb_substr(($me['ManagerName'] ?? 'Guild')."'s Bibbage", 0, 40));
  mysqli_query($connect, "INSERT INTO gplayergame (galaxyactivity_ID, spiritmanager_ID, guild_ID, title, gameStatus_ID, currentRound, maxRounds, mode)
                          VALUES (".BIBBAGE_ACTIVITY_ID.", $managerId, $guildId, '$title', ".BIBBAGE_LOBBY.", 1, 1, ".BIBBAGE_MODE_GUILD.")");
  $gameId = (int)mysqli_insert_id($connect);
  if (!$gameId) { return ['error' => 'The game could not be created.']; }
  mysqli_query($connect, "INSERT INTO gplayerjctmanager (gplayergame_ID, spiritmanager_ID, playerStatus) VALUES ($gameId, $managerId, 2)");
  return $gameId;
}

// Pick questions: has a true answer, preferably not used by this guild lately
function bibbagePickSurveys($connect, $guildId, $nb) {
  $r = mysqli_query($connect, "SELECT s.survey_ID FROM survey s
      WHERE s.active = 1 AND TRIM(s.trueAnswer) <> ''
      ORDER BY (s.survey_ID IN (SELECT gr.survey_ID FROM gplayergameround gr INNER JOIN gplayergame g ON g.gplayergame_ID = gr.gplayergame_ID
                                WHERE g.guild_ID = ".(int)$guildId.")) ASC, RAND() LIMIT ".(int)$nb);
  $ids = [];
  while ($r && ($row = mysqli_fetch_assoc($r))) { $ids[] = (int)$row['survey_ID']; }
  return $ids;
}

// Host starts the game: needs BIBBAGE_MIN_PLAYERS ready players; players that are not ready are left out. Returns '' or an error text.
function bibbageStart($connect, $game, $managerId) {
  if ((int)$game['mode'] != BIBBAGE_MODE_GUILD || (int)$game['spiritmanager_ID'] != (int)$managerId) { return 'Only the host can start the game.'; }
  if ((int)$game['gameStatus_ID'] != BIBBAGE_LOBBY) { return 'The game already started.'; }
  $gameId = (int)$game['gplayergame_ID'];
  $ready = 0;
  foreach (bibbagePlayers($connect, $game) as $p) { if ((int)$p['playerStatus'] == 2) { $ready++; } }
  if ($ready < BIBBAGE_MIN_PLAYERS) { return 'At least '.BIBBAGE_MIN_PLAYERS.' players must be ready.'; }
  $rounds = max(1, min(BIBBAGE_MAX_ROUNDS, (int)$game['maxRounds']));
  $surveys = bibbagePickSurveys($connect, (int)$game['guild_ID'], $rounds);
  if (count($surveys) < $rounds) { return 'Not enough Bibbage questions yet.'; }
  // questions written by the players that stay in the game: they come before the final round, which is always one of the game's own
  $playerQs = [];
  if (bibbageQuestionsReady($connect)) {
    $qr = mysqli_query($connect, "SELECT q.question, q.trueAnswer, q.spiritmanager_ID FROM gplayerquestion q
                                  INNER JOIN gplayerjctmanager j ON j.gplayergame_ID = q.gplayergame_ID AND j.spiritmanager_ID = q.spiritmanager_ID AND j.playerStatus = 2
                                  WHERE q.gplayergame_ID = $gameId");
    while ($qr && ($q = mysqli_fetch_assoc($qr))) { $playerQs[] = $q; }
    shuffle($playerQs);
    $playerQs = array_slice($playerQs, 0, BIBBAGE_MAX_PLAYER_ROUNDS);
  }
  $final = array_pop($surveys);
  $plan = [];
  foreach ($surveys as $sid) { $plan[] = ['survey' => $sid]; }
  foreach ($playerQs as $q) { $plan[] = ['q' => $q]; }
  shuffle($plan);
  $plan[] = ['survey' => $final];

  // claim the start first, so two clicks cannot create the rounds twice
  mysqli_query($connect, "UPDATE gplayergame SET gameStatus_ID = ".BIBBAGE_LIES.", currentRound = 1, DateEdit = NOW()
                          WHERE gplayergame_ID = $gameId AND gameStatus_ID = ".BIBBAGE_LOBBY);
  if (mysqli_affected_rows($connect) < 1) { return ''; }
  mysqli_query($connect, "DELETE FROM gplayerjctmanager WHERE gplayergame_ID = $gameId AND playerStatus <> 2");
  foreach ($plan as $i => $step) {
    if (isset($step['q'])) {
      mysqli_query($connect, "INSERT INTO gplayergameround (gplayergame_ID, survey_ID, roundNb, question, trueAnswer, author_ID)
                              VALUES ($gameId, 0, ".($i + 1).", '".mysqli_real_escape_string($connect, $step['q']['question'])."', '".mysqli_real_escape_string($connect, $step['q']['trueAnswer'])."', ".(int)$step['q']['spiritmanager_ID'].")");
    } else {
      mysqli_query($connect, "INSERT INTO gplayergameround (gplayergame_ID, survey_ID, roundNb) VALUES ($gameId, ".(int)$step['survey'].", ".($i + 1).")");
    }
  }
  mysqli_query($connect, "UPDATE gplayergame SET maxRounds = ".count($plan)." WHERE gplayergame_ID = $gameId");   // the player questions are extra rounds
  return '';
}

/* --- Answering ------------------------------------------------------------------------------------------------------ */

// A player writes a lie. Returns '' or an error text.
function bibbageSubmitLie($connect, $game, $managerId, $text) {
  if ((int)$game['gameStatus_ID'] != BIBBAGE_LIES) { return 'This game is not asking for answers right now.'; }
  $isPublic = ((int)$game['mode'] == BIBBAGE_MODE_PUBLIC);
  if (!$isPublic && !bibbageIsPlayer($connect, $game, $managerId)) { return 'You are not in this game.'; }
  $round = bibbageRound($connect, $game);
  if (!$round) { return 'No question found.'; }
  $text = trim(preg_replace('/\s+/', ' ', $text));
  if ($text === '') { return 'Write an answer first.'; }
  $text = mb_substr($text, 0, 60);
  if ((int)$round['author_ID'] == (int)$managerId) { return 'This is your question: wait for the others.'; }
  if (bibbageMyLie($connect, $round, $managerId)) { return 'You already answered.'; }
  if (bibbageSameText($text, $round['trueAnswer'])) { return 'That is too close to the real answer, write another lie.'; }
  $r = mysqli_query($connect, "SELECT textAnswer FROM gplayeranswer WHERE gplayergameround_ID = ".(int)$round['gplayergameround_ID']);
  while ($r && ($row = mysqli_fetch_assoc($r))) {
    if (bibbageSameText($text, $row['textAnswer'])) { return 'Someone already wrote that, try something else.'; }
  }
  $esc = mysqli_real_escape_string($connect, $text);
  mysqli_query($connect, "INSERT IGNORE INTO gplayeranswer (gplayergameround_ID, spiritmanager_ID, textAnswer)
                          VALUES (".(int)$round['gplayergameround_ID'].", ".(int)$managerId.", '$esc')");
  bibbageAdvance($connect, (int)$game['gplayergame_ID']);
  return '';
}

// A player picks the answer he thinks is true ($pickId 0 = the true answer, else the id of a lie). Returns '' or an error text.
function bibbageSubmitPick($connect, $game, $managerId, $pickId) {
  if ((int)$game['gameStatus_ID'] != BIBBAGE_PICK) { return 'This game is not asking for picks right now.'; }
  if (!bibbageIsPlayer($connect, $game, $managerId)) { return 'Only players who wrote an answer can pick.'; }
  $round = bibbageRound($connect, $game);
  if (!$round) { return 'No question found.'; }
  if ((int)$round['author_ID'] == (int)$managerId) { return 'This is your question: wait for the others.'; }
  if (bibbageMyPick($connect, $round, $managerId)) { return 'You already picked.'; }
  $valid = false;
  foreach (bibbageOptions($connect, $round, $managerId) as $o) { if ($o['id'] == (int)$pickId) { $valid = true; } }
  if (!$valid) { return 'That answer is not available.'; }
  mysqli_query($connect, "INSERT IGNORE INTO gplayerpick (gplayergameround_ID, spiritmanager_ID, pickAnswer_ID)
                          VALUES (".(int)$round['gplayergameround_ID'].", ".(int)$managerId.", ".(int)$pickId.")");
  bibbageAdvance($connect, (int)$game['gplayergame_ID']);
  return '';
}

// Moves a game on when everybody answered the phase (public questions also move on with their deadline, see bibbagePublicTick)
function bibbageAdvance($connect, $gameId) {
  $game = bibbageGame($connect, $gameId);
  if (!$game) { return; }
  $status = (int)$game['gameStatus_ID'];
  if ($status != BIBBAGE_LIES && $status != BIBBAGE_PICK) { return; }
  $round = bibbageRound($connect, $game);
  if (!$round) { return; }
  $players = bibbageAnswerers($connect, $game, $round);
  $roundNb = (int)$game['currentRound'];
  $id = (int)$gameId;

  if ($status == BIBBAGE_LIES && (int)$game['mode'] == BIBBAGE_MODE_GUILD && bibbageCount($connect, $game, $round, 'lie') >= $players) {
    mysqli_query($connect, "UPDATE gplayergame SET gameStatus_ID = ".BIBBAGE_PICK.", DateEdit = NOW() WHERE gplayergame_ID = $id AND gameStatus_ID = ".BIBBAGE_LIES." AND currentRound = $roundNb");
  } elseif ($status == BIBBAGE_PICK && bibbageCount($connect, $game, $round, 'pick') >= $players) {
    if ($roundNb < (int)$game['maxRounds']) {
      mysqli_query($connect, "UPDATE gplayergame SET gameStatus_ID = ".BIBBAGE_LIES.", currentRound = ".($roundNb + 1).", DateEdit = NOW()
                              WHERE gplayergame_ID = $id AND gameStatus_ID = ".BIBBAGE_PICK." AND currentRound = $roundNb");
    } else {
      bibbageFinish($connect, $id);
    }
  }
}

/* --- End of the game: scores, rewards, history ---------------------------------------------------------------------- */

// Scores of a game from the saved answers and picks: [managerId => ['score', 'truth', 'fooled']]
function bibbageScores($connect, $game) {
  $scores = [];
  foreach (bibbagePlayers($connect, $game) as $p) { $scores[(int)$p['id']] = ['score' => 0, 'truth' => 0, 'fooled' => 0]; }
  $r = mysqli_query($connect, "SELECT p.spiritmanager_ID AS picker, p.pickAnswer_ID, a.spiritmanager_ID AS liar
                               FROM gplayerpick p
                               INNER JOIN gplayergameround gr ON gr.gplayergameround_ID = p.gplayergameround_ID
                               LEFT JOIN gplayeranswer a ON a.gplayeranswer_ID = p.pickAnswer_ID
                               WHERE gr.gplayergame_ID = ".(int)$game['gplayergame_ID']);
  while ($r && ($row = mysqli_fetch_assoc($r))) {
    $picker = (int)$row['picker'];
    if ((int)$row['pickAnswer_ID'] == 0) {
      if (isset($scores[$picker])) { $scores[$picker]['truth']++; $scores[$picker]['score'] += BIBBAGE_POINTS_TRUTH; }
    } else {
      $liar = (int)$row['liar'];
      if ($liar && $liar != $picker && isset($scores[$liar])) { $scores[$liar]['fooled']++; $scores[$liar]['score'] += BIBBAGE_POINTS_FOOL; }
    }
  }
  return $scores;
}

// Closes the game once: saves the result of every player, pays the rewards, updates the lifetime stats, trims the history.
function bibbageFinish($connect, $gameId) {
  $id = (int)$gameId;
  mysqli_query($connect, "UPDATE gplayergame SET gameStatus_ID = ".BIBBAGE_DONE.", DateEdit = NOW(), finishedDate = NOW()
                          WHERE gplayergame_ID = $id AND gameStatus_ID IN (".BIBBAGE_LIES.", ".BIBBAGE_PICK.")");
  if (mysqli_affected_rows($connect) < 1) { return; }   // someone else closed it
  $game = bibbageGame($connect, $id);
  if (!$game) { return; }

  $scores = bibbageScores($connect, $game);
  $best = 0;
  foreach ($scores as $s) { $best = max($best, $s['score']); }
  // rank: players with the same score share the place
  $sorted = $scores; uasort($sorted, fn($a, $b) => $b['score'] <=> $a['score']);
  $rank = 0; $prev = null; $pos = 0;
  foreach ($sorted as $mid => $s) {
    $pos++;
    if ($prev === null || $s['score'] != $prev) { $rank = $pos; }
    $prev = $s['score'];
    $sorted[$mid]['rank'] = $rank;
  }

  foreach ($sorted as $mid => $s) {
    $won = ($s['rank'] == 1 && $best > 0);
    $credits = BIBBAGE_CREDITS_BASE + intdiv($s['score'], 5) * BIBBAGE_CREDITS_PER_5_POINTS + ($won ? BIBBAGE_CREDITS_WIN : 0);
    $xp = BIBBAGE_XP_BASE + intdiv($s['score'], 50) * BIBBAGE_XP_PER_50_POINTS + ($won ? BIBBAGE_XP_WIN : 0);
    mysqli_query($connect, "INSERT INTO gplayerresult (gplayergame_ID, spiritmanager_ID, score, truthFound, fooled, finalRank, rewardCredits, rewardXp)
                            VALUES ($id, ".(int)$mid.", ".(int)$s['score'].", ".(int)$s['truth'].", ".(int)$s['fooled'].", ".(int)$s['rank'].", $credits, $xp)");
    mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, nbExp = nbExp + $xp, DateUpdated = NOW() WHERE SpiritManager_ID = ".(int)$mid);
    mysqli_query($connect, "INSERT INTO gplayerstat (spiritmanager_ID, games, wins, points, truthFound, fooled)
                            VALUES (".(int)$mid.", 1, ".($won ? 1 : 0).", ".(int)$s['score'].", ".(int)$s['truth'].", ".(int)$s['fooled'].")
                            ON DUPLICATE KEY UPDATE games = games + 1, wins = wins + ".($won ? 1 : 0).", points = points + ".(int)$s['score'].",
                                                    truthFound = truthFound + ".(int)$s['truth'].", fooled = fooled + ".(int)$s['fooled']);
  }
  bibbagePrune($connect, $game);
}

// The detail of old games (answers, picks) is not worth keeping: the lifetime stats were already updated, so only the
// latest BIBBAGE_HISTORY_KEEP finished games of a guild (or of the public question) stay in the history.
function bibbagePrune($connect, $game) {
  $guildId = (int)$game['guild_ID']; $mode = (int)$game['mode'];
  $r = mysqli_query($connect, "SELECT gplayergame_ID FROM gplayergame WHERE guild_ID = $guildId AND mode = $mode AND gameStatus_ID = ".BIBBAGE_DONE."
                               ORDER BY finishedDate DESC, gplayergame_ID DESC LIMIT ".BIBBAGE_HISTORY_KEEP.", 1000");
  $old = [];
  while ($r && ($row = mysqli_fetch_row($r))) { $old[] = (int)$row[0]; }
  if (!$old) { return; }
  $list = implode(',', $old);
  mysqli_query($connect, "DELETE p FROM gplayerpick p INNER JOIN gplayergameround gr ON gr.gplayergameround_ID = p.gplayergameround_ID WHERE gr.gplayergame_ID IN ($list)");
  mysqli_query($connect, "DELETE a FROM gplayeranswer a INNER JOIN gplayergameround gr ON gr.gplayergameround_ID = a.gplayergameround_ID WHERE gr.gplayergame_ID IN ($list)");
  mysqli_query($connect, "DELETE FROM gplayergameround WHERE gplayergame_ID IN ($list)");
  if (bibbageQuestionsReady($connect)) { mysqli_query($connect, "DELETE FROM gplayerquestion WHERE gplayergame_ID IN ($list)"); }
  mysqli_query($connect, "DELETE FROM gplayerresult WHERE gplayergame_ID IN ($list)");
  mysqli_query($connect, "DELETE FROM gplayerjctmanager WHERE gplayergame_ID IN ($list)");
  mysqli_query($connect, "DELETE FROM gplayergame WHERE gplayergame_ID IN ($list)");
}

/* --- Public weekly question (story activity) ------------------------------------------------------------------------- */

// The question of the week: creates it when none is open, moves it to the picks / closes it when its deadline passed.
// Returns the game row (an open one), or null.
function bibbagePublicCurrent($connect) {
  if (!bibbageReady($connect)) { return null; }
  $lock = mysqli_query($connect, "SELECT GET_LOCK('bibbage_public', 5)");
  for ($i = 0; $i < 3; $i++) {
    $r = mysqli_query($connect, "SELECT * FROM gplayergame WHERE mode = ".BIBBAGE_MODE_PUBLIC." AND active = 1 ORDER BY gplayergame_ID DESC LIMIT 1");
    $game = $r ? mysqli_fetch_assoc($r) : null;

    if ($game && (int)$game['gameStatus_ID'] == BIBBAGE_LIES && strtotime($game['deadline']) <= time()) {
      $round = bibbageRound($connect, $game);
      if ($round && bibbageCount($connect, $game, $round, 'lie') >= BIBBAGE_MIN_PLAYERS) {
        mysqli_query($connect, "UPDATE gplayergame SET gameStatus_ID = ".BIBBAGE_PICK.", deadline = DATE_ADD(NOW(), INTERVAL ".BIBBAGE_PUBLIC_PICK_DAYS." DAY), DateEdit = NOW()
                                WHERE gplayergame_ID = ".(int)$game['gplayergame_ID']." AND gameStatus_ID = ".BIBBAGE_LIES);
      } else {   // too few players: nothing to play, start another question
        mysqli_query($connect, "UPDATE gplayergame SET active = 0, gameStatus_ID = ".BIBBAGE_DONE." WHERE gplayergame_ID = ".(int)$game['gplayergame_ID']);
      }
      continue;
    }
    if ($game && (int)$game['gameStatus_ID'] == BIBBAGE_PICK) {
      $round = bibbageRound($connect, $game);
      $all = $round ? (bibbageCount($connect, $game, $round, 'pick') >= count(bibbagePlayers($connect, $game))) : true;
      if ($all || strtotime($game['deadline']) <= time()) {
        bibbageFinish($connect, (int)$game['gplayergame_ID']);
        continue;
      }
    }
    if (!$game || (int)$game['gameStatus_ID'] == BIBBAGE_DONE) {
      $surveys = bibbagePickSurveys($connect, 0, 1);
      if (!$surveys) { break; }
      mysqli_query($connect, "INSERT INTO gplayergame (galaxyactivity_ID, spiritmanager_ID, guild_ID, title, gameStatus_ID, currentRound, maxRounds, mode, deadline)
                              VALUES (".BIBBAGE_ACTIVITY_ID.", 0, 0, 'Question of the week', ".BIBBAGE_LIES.", 1, 1, ".BIBBAGE_MODE_PUBLIC.", DATE_ADD(NOW(), INTERVAL ".BIBBAGE_PUBLIC_LIE_DAYS." DAY))");
      $newId = (int)mysqli_insert_id($connect);
      if ($newId) { mysqli_query($connect, "INSERT INTO gplayergameround (gplayergame_ID, survey_ID, roundNb) VALUES ($newId, ".(int)$surveys[0].", 1)"); }
      continue;
    }
    break;
  }
  if ($lock) { mysqli_query($connect, "SELECT RELEASE_LOCK('bibbage_public')"); }
  $r = mysqli_query($connect, "SELECT * FROM gplayergame WHERE mode = ".BIBBAGE_MODE_PUBLIC." AND active = 1 AND gameStatus_ID < ".BIBBAGE_DONE." ORDER BY gplayergame_ID DESC LIMIT 1");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

/* --- Requests ------------------------------------------------------------------------------------------------------- */

function bibbageBack($game) {
  if ($game && (int)$game['mode'] == BIBBAGE_MODE_PUBLIC) { return 'rankings.php?surveyAct='.(int)($_POST['stepId'] ?? 0); }
  return $game ? 'gameLobby.php?roomId='.(int)$game['gplayergame_ID'] : 'guild.php';
}

// Forms of guild.php, gameLobby.php and the story activity (every form posts bibbageAction)
function bibbageHandle($connect) {
  if (!isset($_POST['bibbageAction']) || !isset($_SESSION['ManagerId'])) { return; }
  $managerId = (int)$_SESSION['ManagerId'];
  $action = $_POST['bibbageAction'];
  $gameId = (int)($_POST['gameId'] ?? 0);
  $game = $gameId ? bibbageGame($connect, $gameId) : null;
  $err = ''; $back = bibbageBack($game);

  if (!bibbageReady($connect)) {
    $_SESSION['toast'] = 'Bibbage is not set up yet: run sql/bibbage.sql on the database.';
    header('Location: '.$back); exit;
  }

  if ($action == 'create') {
    $res = bibbageCreate($connect, $managerId);
    if (is_array($res)) { $_SESSION['toast'] = $res['error']; header('Location: guild.php'); exit; }
    header('Location: gameLobby.php?roomId='.$res); exit;
  }

  if (!$game) { $_SESSION['toast'] = 'This game does not exist anymore.'; header('Location: guild.php'); exit; }
  $isHost = ((int)$game['spiritmanager_ID'] == $managerId && (int)$game['mode'] == BIBBAGE_MODE_GUILD);
  $inLobby = ((int)$game['gameStatus_ID'] == BIBBAGE_LOBBY);
  $sameGuild = ((int)$game['mode'] == BIBBAGE_MODE_GUILD && bibbageGuildOf($connect, $managerId) == (int)$game['guild_ID']);

  if ($action == 'join') {
    if (!$sameGuild || !$inLobby) { $err = 'You cannot join this game.'; }
    elseif (count(bibbagePlayers($connect, $game)) >= BIBBAGE_MAX_PLAYERS) { $err = 'This game is full.'; }
    else {
      mysqli_query($connect, "INSERT INTO gplayerjctmanager (gplayergame_ID, spiritmanager_ID)
                              SELECT $gameId, $managerId FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM gplayerjctmanager WHERE gplayergame_ID = $gameId AND spiritmanager_ID = $managerId)");
    }
  } elseif ($action == 'invite') {
    $target = (int)($_POST['inviteId'] ?? 0);
    $res = mysqli_query($connect, "SELECT sm.ManagerName FROM spiritmanager sm WHERE sm.SpiritManager_ID = $target AND sm.Active = 1");
    $tRow = $res ? mysqli_fetch_assoc($res) : null;
    if (!$sameGuild || !$inLobby || !bibbageIsPlayer($connect, $game, $managerId)) { $err = 'You cannot invite anyone to this game.'; }
    elseif (!$tRow || $target == $managerId || bibbageGuildOf($connect, $target) != (int)$game['guild_ID']) { $err = 'You can only invite a member of your guild.'; }
    elseif (bibbageIsPlayer($connect, $game, $target)) { $err = $tRow['ManagerName'].' is already in this game.'; }
    elseif (count(bibbagePlayers($connect, $game)) >= BIBBAGE_MAX_PLAYERS) { $err = 'This game is full.'; }
    else {
      $link = 'gameLobby.php?roomId='.$gameId;
      $me = mysqli_fetch_assoc(mysqli_query($connect, "SELECT ManagerName FROM spiritmanager WHERE SpiritManager_ID = $managerId"));
      // one unread invite per game and player: inviting again does not pile up notices
      $newInvite = true;
      if (bibbageInviteReady($connect)) {
        mysqli_query($connect, "INSERT IGNORE INTO gplayerinvite (gplayergame_ID, spiritmanager_ID, invitedBy_ID) VALUES ($gameId, $target, $managerId)");
        $newInvite = (mysqli_affected_rows($connect) == 1);
      }
      $dup = (!$newInvite) ? true : ((!bibbageInviteReady($connect) && playerNoticeLinkReady($connect)) ? mysqli_query($connect, "SELECT 1 FROM playernotice WHERE spiritmanager_ID = $target AND kind = 'invite' AND seen = 0 AND link = '".mysqli_real_escape_string($connect, $link)."' LIMIT 1") : null);
      if ($dup === true || ($dup && mysqli_num_rows($dup) > 0)) { $err = $tRow['ManagerName'].' was already invited.'; }
      elseif (!playerNoticeAdd($connect, $target, 'invite', $me['ManagerName'].' invited you to the Bibbage game "'.$game['title'].'"', 0, null, $link)) { $err = 'Invites are not set up yet: run sql/player_notice.sql on the database.'; }
      else { $_SESSION['toast'] = 'Invite sent to '.$tRow['ManagerName'].'.'; }
    }
  } elseif ($action == 'ready' || $action == 'unready') {
    if ($inLobby) { mysqli_query($connect, "UPDATE gplayerjctmanager SET playerStatus = ".($action == 'ready' ? 2 : 1)." WHERE gplayergame_ID = $gameId AND spiritmanager_ID = $managerId"); }
  } elseif ($action == 'leave') {
    if ($inLobby && !$isHost) { mysqli_query($connect, "DELETE FROM gplayerjctmanager WHERE gplayergame_ID = $gameId AND spiritmanager_ID = $managerId"); $back = 'guild.php'; }
  } elseif ($action == 'settings') {
    if (!$isHost || !$inLobby) { $err = 'Only the host can change the settings before the start.'; }
    else {
      $rounds = max(1, min(BIBBAGE_MAX_ROUNDS, (int)($_POST['rounds'] ?? 1)));
      $title = trim(preg_replace('/\s+/', ' ', (string)($_POST['title'] ?? '')));
      $title = mysqli_real_escape_string($connect, mb_substr($title !== '' ? $title : $game['title'], 0, 40));
      mysqli_query($connect, "UPDATE gplayergame SET maxRounds = $rounds, title = '$title', DateEdit = NOW() WHERE gplayergame_ID = $gameId AND gameStatus_ID = ".BIBBAGE_LOBBY);
    }
  } elseif ($action == 'question' || $action == 'delquestion') {
    if (!$inLobby || !bibbageIsPlayer($connect, $game, $managerId)) { $err = 'Join the game to add a question.'; }
    elseif (!bibbageQuestionsReady($connect)) { $err = 'Player questions are not set up yet: run sql/bibbage_questions.sql on the database.'; }
    elseif ($action == 'delquestion') { mysqli_query($connect, "DELETE FROM gplayerquestion WHERE gplayergame_ID = $gameId AND spiritmanager_ID = $managerId"); }
    else {
      $q = trim(preg_replace('/\s+/', ' ', (string)($_POST['question'] ?? '')));
      $a = trim(preg_replace('/\s+/', ' ', (string)($_POST['trueAnswer'] ?? '')));
      if (mb_strlen($q) < 10) { $err = 'Write the whole question (at least 10 characters).'; }
      elseif ($a === '') { $err = 'Write the true answer.'; }
      else {
        $q = mb_substr($q, 0, BIBBAGE_QUESTION_MAX); $a = mb_substr($a, 0, BIBBAGE_ANSWER_MAX);
        mysqli_query($connect, "INSERT INTO gplayerquestion (gplayergame_ID, spiritmanager_ID, question, trueAnswer) VALUES ($gameId, $managerId, '".mysqli_real_escape_string($connect, $q)."', '".mysqli_real_escape_string($connect, $a)."')
                                ON DUPLICATE KEY UPDATE question = VALUES(question), trueAnswer = VALUES(trueAnswer), DateCreated = NOW()");
        $_SESSION['toast'] = 'Your question is in. It may come up during the game.';
      }
    }
  } elseif ($action == 'start') {
    $err = bibbageStart($connect, $game, $managerId);
  } elseif ($action == 'cancel') {
    if ($isHost && (int)$game['gameStatus_ID'] < BIBBAGE_DONE) { mysqli_query($connect, "UPDATE gplayergame SET active = 0, DateEdit = NOW() WHERE gplayergame_ID = $gameId"); $back = 'guild.php'; $_SESSION['toast'] = 'Game cancelled.'; }
  } elseif ($action == 'lie') {
    $err = bibbageSubmitLie($connect, $game, $managerId, (string)($_POST['textAnswer'] ?? ''));
  } elseif ($action == 'pick') {
    $err = bibbageSubmitPick($connect, $game, $managerId, (int)($_POST['pickId'] ?? -1));
  }

  if ($err !== '') { $_SESSION['toast'] = $err; }
  header('Location: '.$back); exit;
}

/* --- Display -------------------------------------------------------------------------------------------------------- */

function bibbagePlayerName($connect, $id) {
  $r = mysqli_query($connect, "SELECT ManagerName FROM spiritmanager WHERE SpiritManager_ID = ".(int)$id);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return $row['ManagerName'] ?? 'a player';
}

function bibbageForm($game, $action, $fields = '', $button = '', $class = 'button1 small', $extra = '') {
  return '<form method="post" action="" class="formStyle bibForm" '.$extra.'><input type="hidden" name="bibbageAction" value="'.$action.'">
          <input type="hidden" name="gameId" value="'.(int)$game['gplayergame_ID'].'">'.$fields.
          ($button !== '' ? '<button type="submit" class="'.$class.'">'.$button.'</button>' : '').'</form>';
}

// "3d 4h", "5h 20m"
function bibbageTimeLeft($deadline) {
  $left = max(0, strtotime($deadline) - time());
  $d = intdiv($left, 86400); $h = intdiv($left % 86400, 3600); $m = intdiv($left % 3600, 60);
  return $d > 0 ? $d.'d '.$h.'h' : ($h > 0 ? $h.'h '.$m.'m' : $m.'m');
}

// The question and the form of the current phase for this player; $extraFields go in every form (the public mode sends its step)
function bibbagePhaseHtml($connect, $game, $managerId, $extraFields = '') {
  $round = bibbageRound($connect, $game);
  if (!$round) { return '<p class="taskDescr">No question found.</p>'; }
  $status = (int)$game['gameStatus_ID'];
  $players = bibbagePlayers($connect, $game);
  $isPublic = ((int)$game['mode'] == BIBBAGE_MODE_PUBLIC);
  $isPlayer = bibbageIsPlayer($connect, $game, $managerId);
  $nbPlayers = bibbageAnswerers($connect, $game, $round);
  $isAuthor = ((int)$round['author_ID'] == (int)$managerId);
  $html = '<div class="bibQuestion"><span class="bibRound">'.($game['maxRounds'] > 1 ? 'Round '.(int)$game['currentRound'].' / '.(int)$game['maxRounds'] : 'Question').'</span>'.htmlspecialchars($round['Question'])
        . ((int)$round['author_ID'] > 0 ? '<span class="bibAuthor">Question by '.htmlspecialchars(bibbagePlayerName($connect, (int)$round['author_ID'])).'</span>' : '').'</div>';
  if ($isAuthor && ($status == BIBBAGE_LIES || $status == BIBBAGE_PICK)) {
    return $html.'<p class="taskDescr">This is your question: the true answer is <b>'.htmlspecialchars($round['trueAnswer']).'</b>. You sit this round out while the others '.($status == BIBBAGE_LIES ? 'write fake answers' : 'pick the truth').' ('.bibbageCount($connect, $game, $round, $status == BIBBAGE_LIES ? 'lie' : 'pick').' / '.$nbPlayers.').</p>';
  }

  if ($status == BIBBAGE_LIES) {
    $mine = bibbageMyLie($connect, $round, $managerId);
    $done = bibbageCount($connect, $game, $round, 'lie');
    if ($mine) {
      $html .= '<p class="taskDescr">Your fake answer: <b>'.htmlspecialchars($mine['textAnswer']).'</b>.</p>'
             . '<p class="taskDescr">'.($isPublic ? $done.' players answered. The picks open in '.bibbageTimeLeft($game['deadline']).'.' : 'Waiting for the other players ('.$done.' / '.$nbPlayers.').').'</p>';
    } elseif ($isPublic || $isPlayer) {
      $html .= '<p class="taskDescr">Write a believable fake answer. Every player that picks it instead of the truth earns you '.BIBBAGE_POINTS_FOOL.' points.</p>'
             . '<form method="post" action="" class="formStyle bibForm"><input type="hidden" name="bibbageAction" value="lie"><input type="hidden" name="gameId" value="'.(int)$game['gplayergame_ID'].'">'.$extraFields
             . '<input type="text" name="textAnswer" maxlength="60" autocomplete="off" required><button type="submit" class="button1 small">Send</button></form>';
    } else {
      $html .= '<p class="taskDescr">You are not in this game.</p>';
    }
  } elseif ($status == BIBBAGE_PICK) {
    $mine = $round ? bibbageMyPick($connect, $round, $managerId) : null;
    $done = bibbageCount($connect, $game, $round, 'pick');
    if (!$isPlayer) {
      $html .= '<p class="taskDescr">'.($isPublic ? 'Only players who wrote a fake answer can pick. Results in '.bibbageTimeLeft($game['deadline']).'.' : 'You are not in this game.').'</p>';
    } elseif ($mine) {
      $html .= '<p class="taskDescr">Your pick is in. '.($isPublic ? 'Results in '.bibbageTimeLeft($game['deadline']).' or when everyone picked' : 'Waiting for the other players').' ('.$done.' / '.$nbPlayers.').</p>';
    } else {
      $html .= '<p class="taskDescr">Which answer is the real one? A true answer earns you '.BIBBAGE_POINTS_TRUTH.' points.</p><div class="bibChoices">';
      foreach (bibbageOptions($connect, $round, $managerId) as $o) {
        $html .= '<form method="post" action="" class="formStyle"><input type="hidden" name="bibbageAction" value="pick"><input type="hidden" name="gameId" value="'.(int)$game['gplayergame_ID'].'">'.$extraFields
               . '<input type="hidden" name="pickId" value="'.(int)$o['id'].'"><button type="submit" class="bibChoice">'.htmlspecialchars($o['text']).'</button></form>';
      }
      $html .= '</div>';
    }
  }
  return $html;
}

// Players with their state in the current phase
function bibbagePlayersHtml($connect, $game) {
  $round = bibbageRound($connect, $game);
  $status = (int)$game['gameStatus_ID'];
  $html = '<div class="cList">';
  foreach (bibbagePlayers($connect, $game) as $p) {
    if ($status == BIBBAGE_LOBBY) { $state = ((int)$p['playerStatus'] == 2) ? '<span class="cStatus started">Ready</span>' : '<span class="cStatus waiting">Not ready</span>'; }
    elseif ($round && (int)$round['author_ID'] == (int)$p['id'] && ($status == BIBBAGE_LIES || $status == BIBBAGE_PICK)) { $state = '<span class="cStatus invited">Author</span>'; }
    elseif ($round && $status == BIBBAGE_LIES) { $state = bibbageMyLie($connect, $round, $p['id']) ? '<span class="cStatus started">Answered</span>' : '<span class="cStatus waiting">Writing</span>'; }
    elseif ($round && $status == BIBBAGE_PICK) { $state = bibbageMyPick($connect, $round, $p['id']) ? '<span class="cStatus started">Picked</span>' : '<span class="cStatus waiting">Choosing</span>'; }
    else { $state = ''; }
    $avatar = ((int)$p['card'] > 0)
      ? '<div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.(int)$p['card'].'_tn.jpg);"></div>'
      : '<div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div>';
    $host = ((int)$p['id'] == (int)$game['spiritmanager_ID'] && (int)$game['mode'] == BIBBAGE_MODE_GUILD) ? '<span class="cCat">Host</span>' : '';
    $html .= '<div class="cRow cMember">'.$avatar.'<span class="cMain"><span class="cMemName"><b>'.htmlspecialchars($p['name']).'</b>'.$host.'</span></span>'.$state.'</div>';
  }
  if ($status == BIBBAGE_LOBBY) {   // invited, not joined yet: inactive until they join
    foreach (bibbageInvited($connect, $game) as $p) {
      $avatar = ((int)$p['card'] > 0)
        ? '<div class="cardItem cardAvatar" style="background-image: url(DATA/CARD/'.(int)$p['card'].'_tn.jpg);"></div>'
        : '<div class="cardItem cardAvatar cardAvatarDefault" style="background:#000;"></div>';
      $html .= '<div class="cRow cMember cInvited">'.$avatar.'<span class="cMain"><span class="cMemName"><b>'.htmlspecialchars($p['name']).'</b></span></span><span class="cStatus invited">Invited</span></div>';
    }
  }
  return $html.'</div>';
}

// Result screen of a finished game: standings with rewards, then every round (truth, lies, who fell for what)
function bibbageResultHtml($connect, $game, $managerId, $compact = false) {
  $id = (int)$game['gplayergame_ID'];
  $r = mysqli_query($connect, "SELECT rs.*, sm.ManagerName FROM gplayerresult rs INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = rs.spiritmanager_ID
                               WHERE rs.gplayergame_ID = $id ORDER BY rs.finalRank, rs.score DESC, sm.ManagerName");
  $html = '<div class="bibResult"><div class="bibStand">';
  $mine = null; $n = 0;
  while ($r && ($row = mysqli_fetch_assoc($r))) {
    $n++;
    if ((int)$row['spiritmanager_ID'] == (int)$managerId) { $mine = $row; }
    if ($compact && $n > 5 && (int)$row['spiritmanager_ID'] != (int)$managerId) { continue; }
    $cls = ((int)$row['finalRank'] <= 3 && (int)$row['score'] > 0) ? ' podium p'.(int)$row['finalRank'] : '';
    $html .= '<div class="bibStandRow'.$cls.((int)$row['spiritmanager_ID'] == (int)$managerId ? ' me' : '').'">
                <span class="bibPlace">'.(int)$row['finalRank'].'</span>
                <span class="bibName">'.htmlspecialchars($row['ManagerName']).'</span>
                <span class="bibMeta">Truth found <b>'.(int)$row['truthFound'].'</b> &middot; Fooled <b>'.(int)$row['fooled'].'</b></span>
                <span class="bibScore"><b>'.number_format((int)$row['score']).'</b> pts</span>
              </div>';
  }
  if (!$n) { $html .= '<p class="taskDescr">No result saved.</p>'; }
  $html .= '</div>';
  if ($mine) {
    $html .= '<div class="bibReward">Your rewards: <b>+'.(int)$mine['rewardCredits'].'</b> credits &middot; <b>+'.(int)$mine['rewardXp'].'</b> XP</div>';
  }
  if (!$compact) {
    $rr = mysqli_query($connect, "SELECT gr.gplayergameround_ID, gr.roundNb, ".bibbageRoundCols($connect).", am.ManagerName AS authorName FROM gplayergameround gr
                                  LEFT JOIN survey s ON s.survey_ID = gr.survey_ID".(bibbageQuestionsReady($connect) ? " LEFT JOIN spiritmanager am ON am.SpiritManager_ID = gr.author_ID" : " LEFT JOIN spiritmanager am ON 1 = 0")." WHERE gr.gplayergame_ID = $id ORDER BY gr.roundNb");
    while ($rr && ($round = mysqli_fetch_assoc($rr))) {
      $rid = (int)$round['gplayergameround_ID'];
      $html .= '<div class="bibRoundBox"><div class="bibQuestion"><span class="bibRound">Round '.(int)$round['roundNb'].'</span>'.htmlspecialchars($round['Question']).((int)$round['author_ID'] > 0 ? '<span class="bibAuthor">Question by '.htmlspecialchars($round['authorName'] ?? 'a player').'</span>' : '').'</div>';
      // who picked the truth
      $t = mysqli_query($connect, "SELECT sm.ManagerName FROM gplayerpick p INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = p.spiritmanager_ID
                                   WHERE p.gplayergameround_ID = $rid AND p.pickAnswer_ID = 0 ORDER BY sm.ManagerName");
      $names = [];
      while ($t && ($x = mysqli_fetch_row($t))) { $names[] = htmlspecialchars($x[0]); }
      $html .= '<div class="bibAns truth"><b>'.htmlspecialchars($round['trueAnswer']).'</b><span>The truth &middot; found by '.($names ? implode(', ', $names) : 'nobody').'</span></div>';
      $l = mysqli_query($connect, "SELECT a.gplayeranswer_ID, a.textAnswer, sm.ManagerName FROM gplayeranswer a
                                   INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = a.spiritmanager_ID WHERE a.gplayergameround_ID = $rid ORDER BY a.gplayeranswer_ID");
      while ($l && ($a = mysqli_fetch_assoc($l))) {
        $f = mysqli_query($connect, "SELECT sm.ManagerName FROM gplayerpick p INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = p.spiritmanager_ID
                                     WHERE p.pickAnswer_ID = ".(int)$a['gplayeranswer_ID']." ORDER BY sm.ManagerName");
        $fooled = [];
        while ($f && ($x = mysqli_fetch_row($f))) { $fooled[] = htmlspecialchars($x[0]); }
        $html .= '<div class="bibAns"><b>'.htmlspecialchars($a['textAnswer']).'</b><span>by '.htmlspecialchars($a['ManagerName']).' &middot; '.($fooled ? 'fooled '.implode(', ', $fooled) : 'fooled nobody').'</span></div>';
      }
      $html .= '</div>';
    }
  }
  return $html.'</div>';
}

// Lifetime stats of a player: games won ratio, total points, players fooled
function bibbagePlayerStat($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT * FROM gplayerstat WHERE spiritmanager_ID = ".(int)$managerId);
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

function bibbageStatHtml($connect, $managerId) {
  $s = bibbagePlayerStat($connect, $managerId);
  if (!$s || !(int)$s['games']) { return ''; }
  return '<div class="feudSummary bibStats">
            <div class="feudStat"><span>Games</span><b>'.(int)$s['games'].'</b></div>
            <div class="feudStat"><span>Won</span><b>'.round($s['wins'] / $s['games'] * 100).'%</b></div>
            <div class="feudStat"><span>Points</span><b>'.number_format((int)$s['points']).'</b></div>
            <div class="feudStat"><span>Fooled</span><b>'.(int)$s['fooled'].'</b></div>
          </div>';
}

// Panel of the story activity (public weekly question)
function bibbagePublicPanelHtml($connect, $managerId, $stepId) {
  if (!bibbageReady($connect)) { return '<p class="taskDescr">Bibbage is not set up yet: run sql/bibbage.sql on the database.</p>'; }
  $game = bibbagePublicCurrent($connect);
  $extra = '<input type="hidden" name="stepId" value="'.(int)$stepId.'">';
  $html = bibbageStatHtml($connect, $managerId);
  $html .= '<h3>Question of the week</h3>';
  if ($game) {
    $html .= '<p class="taskDescr">'.((int)$game['gameStatus_ID'] == BIBBAGE_LIES ? 'Fool the other players with a fake answer. Time left to answer: ' : 'Find the truth. Time left to pick: ').'<b>'.bibbageTimeLeft($game['deadline']).'</b>.</p>';
    $html .= bibbagePhaseHtml($connect, $game, $managerId, $extra);
    if ((int)$game['gameStatus_ID'] == BIBBAGE_PICK) { $html .= '<h3>Players</h3>'.bibbagePlayersHtml($connect, $game); }
  } else {
    $html .= '<p class="taskDescr">No question available right now.</p>';
  }
  $r = mysqli_query($connect, "SELECT * FROM gplayergame WHERE mode = ".BIBBAGE_MODE_PUBLIC." AND active = 1 AND gameStatus_ID = ".BIBBAGE_DONE." ORDER BY finishedDate DESC, gplayergame_ID DESC LIMIT 1");
  $last = $r ? mysqli_fetch_assoc($r) : null;
  if ($last) { $html .= '<h3>Last question</h3>'.bibbageResultHtml($connect, $last, $managerId); }
  return $html;
}
