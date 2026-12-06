<?php 
	//session_start(); 
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
  }

  // Buffer the whole page so pages can still redirect with header("Location: ...") after the menu has been printed.
  // Always start our own buffer: a php.ini output_buffering=4096 buffer would flush as soon as 4 KB were printed.
  ob_start();

  // Show PHP errors on the local machine only, never to visitors in production.
  $showErrors = (($_SERVER['HTTP_HOST'] ?? '') === 'localhost') ? 1 : 0;
  ini_set('display_errors', $showErrors);
  ini_set('display_startup_errors', $showErrors);
  error_reporting(E_ALL);
  date_default_timezone_set('America/New_York');

  if ($httpHost == "localhost"){
    $liveSetting = 0;
  }else{
    $liveSetting = 1;
  }

  // DB connection info
  if ( $liveSetting == 0 ){
    $host_name = "127.0.0.1";
    $database = "ultragamestat";
    $user_name = "root";
    $password = "";

    $indexPage = "indexLive.php";
  }else{
    $host_name = 'db5018219768.hosting-data.io';
    $database = 'dbs14433334';
    $user_name = 'dbu230721';
    $password = 'burezaazerub!0093db';

    $indexPage = "index.php";
  }

  $connect = new mysqli($host_name, $user_name, $password, $database);


  const RARITY_WEIGHTS = [
    '5' => 1,
    '4' => 5,
    '3' => 11,
    '2' => 23,
    '1' => 60,
  ];

  // Roles: players with special access to content are admins; id 7 is the super admin (and also an admin)
  const SUPER_ADMIN_ID = 7;
  const ADMIN_IDS = [1, 2, 3, SUPER_ADMIN_ID];
  function isSuperAdmin() { return isset($_SESSION["ManagerId"]) && (int)$_SESSION["ManagerId"] === SUPER_ADMIN_ID; }
  function isAdmin() { return isset($_SESSION["ManagerId"]) && in_array((int)$_SESSION["ManagerId"], ADMIN_IDS, true); }

  const STAT_FIELDS = ['surveyAnswerCount', 'RankingCount', 'surveyRankAnswerCount'];

  $RarityArray = [
    5 => 'Legendary',
    4 => 'Epic',
    3 => 'Rare',
    2 => 'Uncommon',
    1 => 'Common',
  ];

  // Hero XP needed to go from $level to $level + 1: easy at first, then longer and longer
  function heroXpNeeded($level) {
    $l = max(1, (int)$level) - 1;
    return 25 + 15 * $l + 2 * $l * $l;   // 25, 42, 63, 88, 117 ... 322 (Lv 10) ... 1032 (Lv 20)
  }

  // Player level from nbExp: Lv 1 at 0 exp, each level needs a bit more than the one before
  //   exp for Lv n -> n + 1 = 10 + 5 x (n - 1) + (n - 1)^2   (10, 16, 24, 34, 46 ...)
  function playerXpNeeded($level) {
    $l = max(1, (int)$level) - 1;
    return 10 + 5 * $l + $l * $l;
  }
  // Returns ['level' => n, 'exp' => exp into the level, 'need' => exp needed for the next level]
  function playerLevelInfo($totalExp) {
    $level = 1;
    $exp = max(0, (int)$totalExp);
    while ($exp >= playerXpNeeded($level)) { $exp -= playerXpNeeded($level); $level++; }
    return ['level' => $level, 'exp' => $exp, 'need' => playerXpNeeded($level)];
  }

  // Hero power level: the base power plus what the main stats are worth, scaled by tier, star rank and rarity
  //   stats  = health / 2 + armor x 2 + damage x 3
  //   power  = (base + stats) x (1 + 0.10 per tier above 1) x (1 + 0.20 per star above 1) x rarity multiplier
  const HERO_RARITY_POWER = [1 => 1.0, 2 => 1.1, 3 => 1.25, 4 => 1.5, 5 => 2.0];
  function heroPowerLevel($basePower, $health, $armor, $damage, $tier, $star, $rarity) {
    $stats = $health / 2 + $armor * 2 + $damage * 3;
    $tierMult = 1 + 0.10 * (max(1, (int)$tier) - 1);
    $starMult = 1 + 0.20 * (max(1, (int)$star) - 1);
    $rarityMult = HERO_RARITY_POWER[max(1, min(5, (int)$rarity))];
    return (int)round(((int)$basePower + $stats) * $tierMult * $starMult * $rarityMult);
  }

  $HeroLvlExpArray = [];
  for ($lvl = 1; $lvl <= 100; $lvl++) { $HeroLvlExpArray[$lvl] = heroXpNeeded($lvl); }

  $StarLvlArray = [
    0 => '',
    1 => '★',
    2 => '★★',
    3 => '★★★',
    4 => '★★★★',
    5 => '★★★★★',
  ];

  $StarLvlNextShardArray = [
    0 => '10',
    1 => '15',
    2 => '15',
    3 => '15',
    4 => '15',
    5 => '20',
    6 => '30',
    7 => '40',
    8 => '50',
    9 => '65',
    10 => '85',
    11 => '100',
    12 => '150',
    13 => '250',
    14 => '500',
  ];

  $TierUnlockShardArray = [
    1 => '10',
    2 => '50',
    3 => '120',
    4 => '250',
    5 => '500',
  ];


  $CStarLvlShardArray = [
    0 => '3',
    1 => '9',
    2 => '27',
    3 => '81',
    4 => '243',
    5 => '729',
    6 => '2187',
    7 => '6561',
    8 => '19683',
    9 => '59049',
    10 => '177147',
  ];



  /* Login by unique id: from the login popup (POST) or the old ?uuid= link (GET) */
  function loginWithUuid($connect, $uuid) {
    $uuid = mysqli_real_escape_string($connect, trim((string)$uuid));
    if ($uuid === '') { return false; }

    $getUsername = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.droneDir, sm.uuid, sm.galaxycard_ID
          FROM spiritmanager sm
          WHERE sm.uuid = '$uuid'
          ";
    $resultUsername = mysqli_query($connect, $getUsername);
    $rowUsername = mysqli_fetch_array($resultUsername);

    if (!$rowUsername) { return false; } // unknown id: change nothing

    if (session_status() === PHP_SESSION_ACTIVE) { session_regenerate_id(true); }

    $_SESSION["ManagerId"] = $rowUsername["SpiritManager_ID"];
    $_SESSION["ManagerUuid"] = $rowUsername["uuid"];
    $_SESSION["PlayerName"] = $rowUsername["ManagerName"];
    $_SESSION["ExploreDir"] = $rowUsername["droneDir"];
    $_SESSION["MainCardId"] = $rowUsername["galaxycard_ID"];

    $managerId = (int)$rowUsername["SpiritManager_ID"];
    $queryUpdateLogin = "UPDATE spiritmanager SET DateLogin = now() WHERE SpiritManager_ID = $managerId;";
    mysqli_query($connect, $queryUpdateLogin);

    return true;
  }

  if ( isset($_GET["uuid"]) ){
    if ( loginWithUuid($connect, $_GET["uuid"]) ){
      $managerId = $_SESSION["ManagerId"];
    }
  }

  // Login popup form. Wrong ids are limited to 5 tries per 15 minutes per session.
  if ( isset($_POST["sentLogin"]) ){
    $now = time();
    $fails = array_filter($_SESSION["loginFails"] ?? [], function($t) use ($now){ return $t > $now - 900; });

    if ( count($fails) >= 5 ){
      $_SESSION["loginError"] = "Too many tries. Please wait a few minutes.";
    }else if ( loginWithUuid($connect, $_POST["loginUuid"] ?? '') ){
      $fails = [];
      unset($_SESSION["loginError"]);
    }else{
      $fails[] = $now;
      $_SESSION["loginError"] = "Unknown ID. Check it and try again.";
    }

    $_SESSION["loginFails"] = $fails;
    header("Location: /".ltrim($_SERVER["REQUEST_URI"], "/")); // same page, always a relative path
    exit;
  }

  // Guests can only log in: ignore every other form so no handler runs without a player.
  if ( !isset($_SESSION["ManagerId"]) ){
    $_POST = array_intersect_key($_POST, ["sentLogin" => 1, "loginUuid" => 1]);
  }



  function pickRarity(): string {
    $total = array_sum(RARITY_WEIGHTS);
    $roll  = mt_rand(1, $total);
    $cumulative = 0;

    foreach (RARITY_WEIGHTS as $rarity => $weight) {
      $cumulative += $weight;
      if ($roll <= $cumulative) {
        return $rarity;
      }
    }
    return 1; // fallback
  }


  // Functions ///////////////////////
  // Special token types added by sql/special_tokens.sql (galaxytokentype_ID)
  define('TOKEN_ARENA', 2);        // Hero Battle
  define('TOKEN_REQUEST', 8);      // Request ranking category
  define('TOKEN_BATTLECARD', 9);   // BattleCard battles, refills over time

  // Codex (codex.php) ////////
  define('CODEX_STORY_PROGRESS', 1);   // story progress that unlocks the Codex

  // Intel shards needed to unlock a lore entry: tier 1 = 1, tier 2 = 2, tier 3 = 4 ... (doubles each tier)
  function loreShardsNeeded($tier) {
    return 1 << (max(1, (int)$tier) - 1);
  }

  // Codex is open once the story unlocked it and the player has at least one entry: a card or an unlocked lore entry
  function codexUnlocked($connect, $managerId, $storyProgress) {
    $managerId = (int)$managerId;
    if ($managerId <= 0 || (int)$storyProgress < CODEX_STORY_PROGRESS) { return false; }

    $result = mysqli_query($connect, "SELECT 1 FROM gsummon WHERE spiritmanager_ID = $managerId AND Qty > 0 LIMIT 1");
    if ($result && mysqli_num_rows($result) > 0) { return true; }

    $result = mysqli_query($connect, "SELECT gl.galaxylore_ID
                                      FROM glorejctmanager gjm
                                      INNER JOIN galaxylore gl ON gl.galaxylore_ID = gjm.galaxylore_ID AND gl.Active = 1
                                      WHERE gjm.spiritmanager_ID = $managerId
                                      GROUP BY gl.galaxylore_ID
                                      HAVING SUM(gjm.NbShard) >= POW(2, GREATEST(MAX(gl.Tier), 1) - 1)
                                      LIMIT 1");
    return ($result && mysqli_num_rows($result) > 0);
  }

  // Ranking categories that use a special token instead of the general ones: surveyCat_ID => galaxytokentype_ID
  function rankingTokenType($surveyCatId) {
    $map = [7 => 6,  // Battle Spirits -> BattleSpirit token
            8 => 7,  // Classified    -> C-Token
            2 => TOKEN_REQUEST]; // Request -> Request token
    return $map[(int)$surveyCatId] ?? 1;
  }


  // Arena battle ///////////////////////
  // Each side opens with one card, then draws one random owned card after turn 1 and one after turn 2 (3 cards max).
  // Only the front card of each side fights: both hit at once (Cost = HP, Dmg = damage), no damage carries over to the
  // card behind. A destroyed front card goes to the discard pile and the next card moves up. A side whose 3 cards
  // are all defeated loses. The draws are deterministic (derived from the battle), so the page replay and the
  // result saved by the server always come from this same function.
  function arenaOwnedCardIds($connect, $managerId) {
    $result = mysqli_query($connect, "SELECT galaxyshard_ID FROM gshardjctmanager
                                      WHERE spiritmanager_ID = ".(int)$managerId."
                                      GROUP BY galaxyshard_ID HAVING SUM(Qty) > 0");
    $ids = [];
    while ($row = mysqli_fetch_assoc($result)) { $ids[] = (int)$row['galaxyshard_ID']; }
    return $ids;
  }

  function arenaBuildBattle($connect, $battleId, $myId, $oppId, $myFirstCard, $oppFirstCard, $dateCreated) {
    $seed = $battleId.'|'.$myId.'|'.$oppId.'|'.$dateCreated;

    // draws: owned cards (not the opening one), ordered by a hash of the battle seed
    $draws = [];
    foreach (['my' => [$myId, $myFirstCard], 'opp' => [$oppId, $oppFirstCard]] as $side => $info) {
      $pool = array_values(array_diff(arenaOwnedCardIds($connect, $info[0]), [(int)$info[1]]));
      usort($pool, function($a, $b) use ($seed, $side) {
        return crc32("$seed|$side|$a") <=> crc32("$seed|$side|$b");
      });
      $draws[$side] = array_slice($pool, 0, 2);
    }

    // card stats
    $wanted = array_merge([(int)$myFirstCard, (int)$oppFirstCard], $draws['my'], $draws['opp']);
    $resultCards = mysqli_query($connect, "SELECT galaxycard_ID, cardName, Cost, Dmg FROM galaxycard
                                           WHERE galaxycard_ID IN (".implode(',', array_map('intval', $wanted)).")");
    $cards = [];
    while ($row = mysqli_fetch_assoc($resultCards)) {
      $cards[(int)$row['galaxycard_ID']] = ['id' => (int)$row['galaxycard_ID'], 'name' => $row['cardName'],
                                           'hp' => (int)$row['Cost'], 'dmg' => (int)$row['Dmg']];
    }

    if (!isset($cards[(int)$myFirstCard]) || !isset($cards[(int)$oppFirstCard])) { return null; }

    $draws['my'] = array_values(array_filter($draws['my'], function($id) use ($cards) { return isset($cards[$id]); }));
    $draws['opp'] = array_values(array_filter($draws['opp'], function($id) use ($cards) { return isset($cards[$id]); }));

    $state = [
      'my'  => ['field' => [['id' => (int)$myFirstCard,  'hp' => $cards[(int)$myFirstCard]['hp']]],  'discard' => []],
      'opp' => ['field' => [['id' => (int)$oppFirstCard, 'hp' => $cards[(int)$oppFirstCard]['hp']]], 'discard' => []],
    ];
    $snap = function($st) { return ['field' => $st['field'], 'discard' => $st['discard']]; };

    $turns = [];
    $winner = 'draw';

    for ($n = 1; $n <= 50; $n++) {
      $fm = &$state['my']['field'][0];
      $fo = &$state['opp']['field'][0];
      $turn = ['n' => $n,
               'my'  => ['id' => $fm['id'], 'hpBefore' => $fm['hp']],
               'opp' => ['id' => $fo['id'], 'hpBefore' => $fo['hp']]];

      $fm['hp'] -= $cards[$fo['id']]['dmg'];
      $fo['hp'] -= $cards[$fm['id']]['dmg'];
      $turn['my']['hpAfter']  = max(0, $fm['hp']);
      $turn['opp']['hpAfter'] = max(0, $fo['hp']);
      $turn['my']['defeated']  = ($fm['hp'] <= 0);
      $turn['opp']['defeated'] = ($fo['hp'] <= 0);
      unset($fm, $fo);

      foreach (['my', 'opp'] as $side) {
        if ($turn[$side]['defeated']) {
          $state[$side]['discard'][] = $state[$side]['field'][0]['id'];
          array_shift($state[$side]['field']);
        }
        $turn[$side]['draw'] = 0;
        if ($n <= 2 && isset($draws[$side][$n - 1])) {   // draw after turn 1 and after turn 2
          $drawId = $draws[$side][$n - 1];
          $state[$side]['field'][] = ['id' => $drawId, 'hp' => $cards[$drawId]['hp']];
          $turn[$side]['draw'] = $drawId;
        }
        $turn[$side]['after'] = $snap($state[$side]);
      }
      $turns[] = $turn;

      $myOut = (count($state['my']['field']) == 0);
      $oppOut = (count($state['opp']['field']) == 0);
      if ($myOut || $oppOut) {
        $winner = ($myOut && $oppOut) ? 'draw' : ($myOut ? 'opp' : 'my');
        break;
      }
    }

    return ['cards' => array_values($cards), 'start' => ['my' => $snap(['field' => [['id' => (int)$myFirstCard, 'hp' => $cards[(int)$myFirstCard]['hp']]], 'discard' => []]),
                                                        'opp' => $snap(['field' => [['id' => (int)$oppFirstCard, 'hp' => $cards[(int)$oppFirstCard]['hp']]], 'discard' => []])],
            'turns' => $turns, 'winner' => $winner];
  }

  // Label and CSS class of the token counter for a token type (add a line here for each new special token)
  function tokenTypeStyle($tokenTypeId) {
    $styles = [
      2 => ['Arena Tokens',         'tArena'],
      5 => ['Card Summon Tokens',   'tSummon'],
      3 => ['Survey Tokens',        'tSurvey'],
      6 => ['Battle Spirit Tokens', 'tBSpirit'],
      7 => ['C-Tokens',             'tCRank'],
      8 => ['Request Tokens',       'tRequest'],
      9 => ['BattleCard Tokens',    'tBCard'],
    ];
    return $styles[(int)$tokenTypeId] ?? ['Tokens', ''];
  }

  // Token type an activity step is played with: galaxyactivity.galaxytokentype_ID (1 = general tokens).
  // Falls back to 1 when the column does not exist yet.
  function activityTokenType($connect, $activityStepId) {
    static $hasColumn = null;

    if ($hasColumn === null) {
      $resultCol = mysqli_query($connect, "SHOW COLUMNS FROM galaxyactivity LIKE 'galaxytokentype_ID'");
      $hasColumn = ($resultCol && mysqli_num_rows($resultCol) > 0);
    }
    if (!$hasColumn) { return 1; }

    $resultType = mysqli_query($connect, "SELECT ga.galaxytokentype_ID
      FROM galaxyactivitystep gas
      LEFT JOIN galaxyactivity ga ON ga.galaxyactivity_ID = gas.galaxyactivity_ID
      WHERE gas.galaxyactivitystep_ID = ".(int)$activityStepId);
    $rowType = mysqli_fetch_array($resultType);

    return ($rowType && (int)$rowType['galaxytokentype_ID'] > 0) ? (int)$rowType['galaxytokentype_ID'] : 1;
  }

  // Tokens that refill by themselves (Arena, BattleCard): 1 token every nbHour hours, read from the token's (hidden) loot box row
  function tokenRefillHours($connect, $tokenTypeId) {
    static $hours = [];
    $tokenTypeId = (int)$tokenTypeId;
    if (!isset($hours[$tokenTypeId])) {
      $result = mysqli_query($connect, "SELECT nbHour FROM galaxylootbox WHERE galaxytokentype_ID = $tokenTypeId ORDER BY hidden DESC, galaxylootbox_ID LIMIT 1");
      $row = $result ? mysqli_fetch_assoc($result) : null;
      $hours[$tokenTypeId] = ($row && (int)$row['nbHour'] > 0) ? (int)$row['nbHour'] : 6;
    }
    return $hours[$tokenTypeId];
  }
  function arenaTokenHours($connect) { return tokenRefillHours($connect, TOKEN_ARENA); }

  // Adds the tokens earned since the last refill (up to qtyMax) and returns ['qty', 'max', 'next' => seconds to the next token].
  // While the player is full the clock waits: it restarts when a token is spent (see spendToken()).
  function regenTokens($connect, $managerId, $tokenTypeId, $hours) {
    $managerId = (int)$managerId;
    $tokenTypeId = (int)$tokenTypeId;
    $period = max(1, (int)$hours) * 3600;

    $result = mysqli_query($connect, "SELECT Qty, qtyMax, TIMESTAMPDIFF(SECOND, DateLastClaim, NOW()) AS elapsed
                                      FROM gtokenjctmanager
                                      WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId LIMIT 1");
    $row = $result ? mysqli_fetch_assoc($result) : null;

    if (!$row) { // first time: start full
      mysqli_query($connect, "INSERT INTO gtokenjctmanager (galaxytokentype_ID, spiritmanager_ID, Qty, qtyMax, totalNb, DateLastClaim)
                              VALUES ($tokenTypeId, $managerId, 10, 10, 0, NOW())");
      return ['qty' => 10, 'max' => 10, 'next' => 0];
    }

    $qty = (int)$row['Qty'];
    $max = (int)$row['qtyMax'];
    $elapsed = max(0, (int)$row['elapsed']);

    if ($qty >= $max) {
      return ['qty' => $qty, 'max' => $max, 'next' => 0];
    }

    $ticks = intdiv($elapsed, $period);
    if ($ticks > 0) {
      $newQty = min($max, $qty + $ticks);
      $dateSql = ($newQty >= $max) ? "NOW()" : "DATE_ADD(DateLastClaim, INTERVAL ".($ticks * $period)." SECOND)";
      mysqli_query($connect, "UPDATE gtokenjctmanager SET Qty = $newQty, totalNb = totalNb + ".($newQty - $qty).", DateLastClaim = $dateSql
                              WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId");
      $qty = $newQty;
      $elapsed -= $ticks * $period;
    }

    return ['qty' => $qty, 'max' => $max, 'next' => ($qty >= $max) ? 0 : $period - $elapsed];
  }

  // Spends 1 special token in one query (only while Qty > 0). Spending from full restarts the refill clock.
  function spendToken($connect, $managerId, $tokenTypeId) {
    mysqli_query($connect, "UPDATE gtokenjctmanager
                            SET DateLastClaim = IF(Qty >= qtyMax, NOW(), DateLastClaim), Qty = Qty - 1
                            WHERE galaxytokentype_ID = ".(int)$tokenTypeId." AND SpiritManager_ID = ".(int)$managerId." AND Qty > 0");
    return mysqli_affected_rows($connect) > 0;
  }

  // How many tokens of this type the player owns (1 = general tokens kept on spiritmanager)
  function getTokenQty($connect, $managerId, $tokenTypeId) {
    $managerId = (int)$managerId;
    $tokenTypeId = (int)$tokenTypeId;

    if ($tokenTypeId == 1) {
      $result = mysqli_query($connect, "SELECT nbToken AS qty FROM spiritmanager WHERE SpiritManager_ID = $managerId");
    } else {
      $result = mysqli_query($connect, "SELECT Qty AS qty FROM gtokenjctmanager WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId");
    }
    $row = mysqli_fetch_array($result);

    return $row ? (int)$row['qty'] : 0;
  }

  function addPlayerExp($managerId, $addAmount, $tokenAmount, $tokenType, $connect) {
	  $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
	        FROM spiritmanager sm
	        WHERE sm.SpiritManager_ID = '$managerId'
	        ";
	  $resultUserExp = mysqli_query($connect, $getUserExp);
	  $rowUserExp = mysqli_fetch_array($resultUserExp);

	  $newExp = $rowUserExp["nbExp"]+$addAmount;
    $newToken = $rowUserExp["nbToken"];

    if ($tokenType == 1) {
      $newToken = $rowUserExp["nbToken"]-$tokenAmount;
    } else { // CRank
      $tokenTypeId = $tokenType;

      //Use special tokens
      $getTokenCheck = "SELECT gtokenjctmanager_ID, Qty
        FROM gtokenjctmanager
        WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId";
      $resultTokenCheck = mysqli_query($connect, $getTokenCheck);
      $rowTokenCheck = mysqli_fetch_array($resultTokenCheck);

      $newSToken = $rowTokenCheck['Qty']-$tokenAmount;


      $queryUpdateToken = "UPDATE gtokenjctmanager SET Qty = $newSToken
                           WHERE galaxytokentype_ID = $tokenTypeId AND SpiritManager_ID = $managerId;";
      $resultUpdateToken = mysqli_query($connect, $queryUpdateToken);
    }
	  
	  
	  $queryUpdateUser = "UPDATE spiritmanager 
	              				SET DateUpdated = now() 
	                          ,nbExp = $newExp
	                          ,nbToken = $newToken
	                      WHERE SpiritManager_ID = $managerId;";
	  $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);


	  $expResult = "You earned $managerId Exp";

	  return $expResult;
	}

  function updateCredit($managerId, $creditAmount, $connect) {
    $getUserCredit = "SELECT sm.SpiritManager_ID, sm.nbCredit
          FROM spiritmanager sm
          WHERE sm.SpiritManager_ID = '$managerId'
          ";
    $resultUserCredit = mysqli_query($connect, $getUserCredit);
    $rowUserCredit = mysqli_fetch_array($resultUserCredit);

    $newCredit = $rowUserCredit["nbCredit"]-$creditAmount;
    
    $queryUpdateUser = "UPDATE spiritmanager 
                        SET DateUpdated = now() 
                            ,nbCredit = $newCredit
                        WHERE SpiritManager_ID = $managerId;";
    $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);


    $creditResult = "You spent $creditAmount Credits";

    return $creditResult;
  }


  function addSkillExp($managerId, $skillId, $skillName, $connect) {

    $getSkillCheck = "SELECT galaxyskill_ID, nbExp
      FROM gskilljctmanager
      WHERE galaxyskill_ID = $skillId AND SpiritManager_ID = $managerId";
    $resultSkillCheck = mysqli_query($connect, $getSkillCheck);
    $rowSkillCheck = mysqli_fetch_array($resultSkillCheck);

    if ( isset($rowSkillCheck["galaxyskill_ID"]) == 0 ){

      $queryAddSkill = "INSERT INTO gskilljctmanager (`galaxyskill_ID`, `spiritmanager_ID`, `nbExp`) 
                VALUES ('$skillId', '$managerId', '1');";
      $resultAddSkill = mysqli_query($connect, $queryAddSkill);

      $skillResult = "$skillName skill unlocked! +1 Exp";
    }else{

      $NbExp = $rowSkillCheck['nbExp']+1;

      $queryUpdateSkill = "UPDATE gskilljctmanager SET nbExp = $NbExp 
                          WHERE galaxyskill_ID = $skillId AND SpiritManager_ID = $managerId;";
      $resultUpdateSkill = mysqli_query($connect, $queryUpdateSkill);

      $skillResult = "$skillName skill +1 Exp";
    }

    return $skillResult;

  }

  // The player's current story step (handlers run before the page variables are loaded)
  function currentStoryProgress($connect, $managerId) {
    $result = mysqli_query($connect, "SELECT storyProgress FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
    $row = mysqli_fetch_assoc($result);
    return (int)($row['storyProgress'] ?? 0);
  }

  // Give a card to the player (same bookkeeping as the summons: first copy = new row, then Qty + 1, shown in the drawer popup)
  function grantStoryCard($connect, $managerId, $cardId) {
    $managerId = (int)$managerId;
    $cardId = (int)$cardId;

    $resultCheck = mysqli_query($connect, "SELECT Qty, totalClaim FROM gsummon WHERE spiritmanager_ID = $managerId AND galaxycard_ID = $cardId");
    $rowCheck = mysqli_fetch_assoc($resultCheck);

    if ($rowCheck) {
      mysqli_query($connect, "UPDATE gsummon SET Qty = Qty + 1, totalClaim = totalClaim + 1, pending = 1, DateLastClaim = NOW()
                              WHERE spiritmanager_ID = $managerId AND galaxycard_ID = $cardId");
    } else {
      $resultAll = mysqli_query($connect, "SELECT SUM(totalClaim) AS allTotalClaim FROM gsummon WHERE galaxycard_ID = $cardId");
      $rowAll = mysqli_fetch_assoc($resultAll);
      $nbSummoned = (int)($rowAll['allTotalClaim'] ?? 0) + 1;

      mysqli_query($connect, "INSERT INTO gsummon (`galaxycard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `nbSummoned`)
                              VALUES ($cardId, $managerId, 1, 1, $nbSummoned)");
    }
  }

  function timeAgo($date) {
    $timestamp = strtotime($date);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return "just now";
    
    $units = [
        " year"   => 31536000,
        " month"  => 2592000,
        "d"    => 86400,
        "h"   => 3600,
        "m" => 60
    ];

    foreach ($units as $label => $value) {
        if ($diff >= $value) {
            $count = round($diff / $value);
            return $count . $label . ($count > 1 && ($label == " month" || $label == " year") ? "s" : "") . " ago";
        }
    }
  }


  function getLevelUpCost($targetLevel) {
    return 25 * (4 ** ($targetLevel - 1)); //base cost 25
  }


  // Ranking choice upgrade: a choice goes from tier 1 to 3. Tier 1 -> 2 needs 3 support, tier 2 -> 3 needs 10 (same numbers as the rankings page).
  define('RANK_TIER_MAX', 3);
  function rankUpgradeSupportNeeded($currentTier) {
    return ((int)$currentTier <= 1) ? 3 : 10;
  }

  // NPC shards: adds them to the player's NPC (gnpcjctmanager), creating the NPC the first time
  function giveNpcShards($connect, $managerId, $npc, $nbShard) {
    $managerId = (int)$managerId;
    $npcId = (int)$npc['galaxynpc_ID'];
    $nbShard = (int)$nbShard;

    mysqli_query($connect, "UPDATE gnpcjctmanager SET shardQty = shardQty + $nbShard
                            WHERE galaxynpc_ID = $npcId AND spiritmanager_ID = $managerId");
    if ( mysqli_affected_rows($connect) < 1 ){
      mysqli_query($connect, "INSERT INTO gnpcjctmanager (`galaxynpc_ID`, `spiritmanager_ID`, `shardQty`, `tierLevel`, `damage`, `health`)
                              VALUES ($npcId, $managerId, $nbShard, ".(int)$npc['tierLevel'].", ".(int)$npc['Dmg'].", ".(int)$npc['Stamina'].")");
    }
  }

  // NPC star upgrade: the shards pay the next star (CStarLvlShardArray), stats don't change.
  // Returns ['error' => text] or ['name', 'before', 'after', 'shards'] for the result window.
  define('NPC_STAR_MAX', 5);
  function upgradeNpcStar($connect, $managerId, $npcId) {
    global $CStarLvlShardArray;
    $managerId = (int)$managerId;
    $npcId = (int)$npcId;

    $result = mysqli_query($connect, "SELECT njm.shardQty, njm.starLevel, gn.npcName
                                      FROM gnpcjctmanager njm
                                      LEFT JOIN galaxynpc gn ON gn.galaxynpc_ID = njm.galaxynpc_ID
                                      WHERE njm.galaxynpc_ID = $npcId AND njm.spiritmanager_ID = $managerId");
    $npc = mysqli_fetch_assoc($result);

    if ( !$npc ){ return ['error' => "You don't have this character."]; }

    $star = (int)$npc['starLevel'];
    if ( $star >= NPC_STAR_MAX ){ return ['error' => "This character is already at the maximum stars."]; }

    $cost = (int)$CStarLvlShardArray[$star];
    if ( (int)$npc['shardQty'] < $cost ){ return ['error' => "Not enough shards."]; }

    // only succeeds while the star level and the shards are still what we checked (a double click can't upgrade twice)
    mysqli_query($connect, "UPDATE gnpcjctmanager SET shardQty = shardQty - $cost, starLevel = starLevel + 1
                            WHERE galaxynpc_ID = $npcId AND spiritmanager_ID = $managerId
                              AND starLevel = $star AND shardQty >= $cost");
    if ( mysqli_affected_rows($connect) < 1 ){ return ['error' => "This character can't be upgraded."]; }

    return ['name' => $npc['npcName'], 'before' => $star, 'after' => $star + 1, 'shards' => $cost];
  }

  // Upgrades the player's support of a choice to the next tier. Everything is checked here, not in the page:
  // the choice must be supported by the player, at the tier just below, with enough support and credits.
  // Returns an error text, or '' when it worked.
  function upgradeRankChoice($connect, $managerId, $surveyChoiceId, $upgradeRank) {
    $managerId = (int)$managerId;
    $surveyChoiceId = (int)$surveyChoiceId;
    $upgradeRank = (int)$upgradeRank;

    $result = mysqli_query($connect, "SELECT supportNb, tierLevel FROM galaxysurveysupport
                                      WHERE surveychoice_ID = $surveyChoiceId AND SpiritManager_ID = $managerId");
    $support = mysqli_fetch_assoc($result);

    if ( !$support ){ return "Support this choice first."; }

    $currentTier = (int)$support['tierLevel'];
    $supportNeeded = rankUpgradeSupportNeeded($currentTier);

    if ( $currentTier >= RANK_TIER_MAX || $upgradeRank != $currentTier + 1 ){ return "This choice can't be upgraded to that tier."; }
    if ( (int)$support['supportNb'] < $supportNeeded ){ return "You need $supportNeeded support on this choice to upgrade it."; }

    $upgradeCost = getLevelUpCost($currentTier);

    // 1. move the tier up: only succeeds if the tier is still the one we checked (a double click can't upgrade twice)
    mysqli_query($connect, "UPDATE galaxysurveysupport SET tierLevel = $upgradeRank, alertMsg = 1, DateEdit = NOW()
                            WHERE surveychoice_ID = $surveyChoiceId AND SpiritManager_ID = $managerId
                              AND tierLevel = $currentTier AND supportNb >= $supportNeeded");
    if ( mysqli_affected_rows($connect) < 1 ){ return "This choice can't be upgraded to that tier."; }

    // 2. pay: only succeeds while the player has the credits, otherwise the tier goes back
    mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit - $upgradeCost, DateUpdated = NOW()
                            WHERE SpiritManager_ID = $managerId AND nbCredit >= $upgradeCost");
    if ( mysqli_affected_rows($connect) < 1 ){
      mysqli_query($connect, "UPDATE galaxysurveysupport SET tierLevel = $currentTier, alertMsg = 0
                              WHERE surveychoice_ID = $surveyChoiceId AND SpiritManager_ID = $managerId AND tierLevel = $upgradeRank");
      return "Not enough credits.";
    }

    addSkillExp($managerId, 14, "Ranking", $connect);

    // A choice about an NPC gives that NPC's shards: 1 for the first upgrade (tier 2), 2 for the second (tier 3)
    $resultNpc = mysqli_query($connect, "SELECT gn.galaxynpc_ID, gn.tierLevel, gn.Dmg, gn.Stamina
                                         FROM surveychoice sc
                                         INNER JOIN galaxynpc gn ON gn.galaxynpc_ID = sc.npcImg_ID
                                         WHERE sc.surveyChoice_ID = $surveyChoiceId");
    $npc = mysqli_fetch_assoc($resultNpc);
    if ( $npc ){ giveNpcShards($connect, $managerId, $npc, $upgradeRank - 1); }

    return '';
  }

	// Rankings Action

  // Arena tokens (Hero Battle) and BattleCard tokens refill over time
  $arenaTokenInfo = ['qty' => 0, 'max' => 0, 'next' => 0];
  $battleCardTokenInfo = $arenaTokenInfo;
  if ( isset($_SESSION["ManagerId"]) ){
    $arenaTokenInfo = regenTokens($connect, $_SESSION["ManagerId"], TOKEN_ARENA, tokenRefillHours($connect, TOKEN_ARENA));
    $battleCardTokenInfo = regenTokens($connect, $_SESSION["ManagerId"], TOKEN_BATTLECARD, tokenRefillHours($connect, TOKEN_BATTLECARD));
  }

  // Sent Survey /////////
  if ( isset($_POST["sentSurvey"]) ){
    $surveyId = (int)$_POST["sentSurvey"];
    $surveyAnswer = mysqli_real_escape_string($connect, $_POST["surveyAnswer"]);
    $managerId = $_SESSION["ManagerId"];
    $isFeud = (int)$_POST["isFeud"];

    if ( isset($_GET["surveyCat"]) ){
      $filterSurveyCat = (int)$_GET["surveyCat"];
    }else{
      $filterSurveyCat = 4; //default: Game
    }

    // survey activities use their own token type, ranking categories may use a special token
    $surveyTokenType = isset($_GET["surveyAct"]) ? activityTokenType($connect, (int)$_GET["surveyAct"]) : rankingTokenType($filterSurveyCat);

    if ( getTokenQty($connect, $managerId, $surveyTokenType) < 1 ){
      $_SESSION["toast"] = "Not enough tokens.";
      header("Location: ".(isset($_GET["surveyAct"]) ? "rankings.php?surveyAct=".(int)$_GET["surveyAct"] : "rankings.php?surveyCat=$filterSurveyCat"));
      exit;
    }

    
    $getSurveyInfo = "SELECT s.survey_ID, s.surveyCat_ID, s.surveyType_ID, s.tierLevel
          FROM survey s
          WHERE s.survey_ID = '$surveyId'
          ";
    $resultSurveyInfo = mysqli_query($connect, $getSurveyInfo);
    $rowSurveyInfo = mysqli_fetch_array($resultSurveyInfo);

    $queryAddSurveyAnswer = "INSERT INTO surveyanswer (`survey_ID`, `spiritmanager_ID`, `textAnswer`, `isFeud`) 
            VALUES ('$surveyId', '$managerId', '$surveyAnswer', '$isFeud');";
    $resultAddSurveyAnswer = mysqli_query($connect, $queryAddSurveyAnswer);
    
    
    //Add $managerId, $addAmount, $tokenAmount, $tokenType, $connect
    $addExpResult = addPlayerExp($managerId, 1, 1, $surveyTokenType, $connect);

    if ( isset($_GET["surveyAct"]) ){
      $surveyActId = (int)$_GET["surveyAct"];
      header("Location: rankings.php?surveyAct=$surveyActId");

    }else{
      header("Location: rankings.php?surveyCat=$filterSurveyCat");
    }

    
  }


  // Sent Survey GameRoom /////////
  if ( isset($_POST["sentSurveyGame"]) ){
    $surveyId = (int)$_POST["sentSurveyGame"];
    $surveyAnswer = mysqli_real_escape_string($connect, $_POST["surveyAnswer"]);
    $gameRoomId = (int)$_POST["gameRoom"];
    $managerId = $_SESSION["ManagerId"];
    

    $queryAddSurveyAnswer = "INSERT INTO gplayeranswer (`gplayergameround_ID`, `spiritmanager_ID`, `textAnswer`) 
            VALUES ('$gameRoomId', '$managerId', '$surveyAnswer');";
    $resultAddSurveyAnswer = mysqli_query($connect, $queryAddSurveyAnswer);
    

    header("Location: gameLobby.php?roomId=$gameRoomId");
    
  }


	// Sent Survey Ranking /////////
  if ( isset($_GET["surveyCat"]) ){
    $filterSurveyCat = (int)$_GET["surveyCat"];
  }else{
    $filterSurveyCat = 4; //default: Game
  }

  if ( isset($_POST["sentSurveyRank"]) ){
    $surveyAnswerId = (int)$_POST["sentSurveyRank"];
    $managerId = $_SESSION["ManagerId"];
    $tokenNb = 1;
    $supportNb = 1;

    $tokenTypeId = rankingTokenType($filterSurveyCat);

    if ( getTokenQty($connect, $managerId, $tokenTypeId) < $tokenNb ){
      $_SESSION["toast"] = "Not enough tokens.";
      header("Location: rankings.php?surveyCat=$filterSurveyCat");
      exit;
    }


    $getSupportCheck = "SELECT galaxySurveySupport_ID, SpiritManager_ID, surveychoice_ID, tokenNb, supportNb
      FROM galaxysurveysupport
      WHERE SpiritManager_ID = $managerId AND surveychoice_ID = $surveyAnswerId";
    $resultSupportCheck = mysqli_query($connect, $getSupportCheck);
    $rowSupportCheck = mysqli_fetch_array($resultSupportCheck);
    

    if ( isset($rowSupportCheck["galaxySurveySupport_ID"]) == 0 ){
      $queryAddSurveySupport = "INSERT INTO galaxysurveysupport (`surveychoice_ID`, `spiritmanager_ID`, `tokenNb`, `supportNb`) 
            VALUES ('$surveyAnswerId', '$managerId', '$tokenNb', '$supportNb');";
      $resultAddSurveySupport = mysqli_query($connect, $queryAddSurveySupport);

    }else{
      $NbToken = $rowSupportCheck['tokenNb']+1;
      $NbSupport = $rowSupportCheck['supportNb']+1;

      $queryUpdateSupport = "UPDATE galaxysurveysupport SET tokenNb = $NbToken, supportNb = $NbSupport, DateEdit = NOW()
                          WHERE surveychoice_ID = $surveyAnswerId AND SpiritManager_ID = $managerId;";
      $resultUpdateSupport = mysqli_query($connect, $queryUpdateSupport);

    }

    //Add $managerId, $addAmount, $tokenAmount, $tokenType, $connect
    $addExpResult = addPlayerExp($managerId, 1, 1, $tokenTypeId, $connect);

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
  }


  if ( isset($_POST["sentSurveyUpgrade"]) ){
    $upgradeError = upgradeRankChoice($connect, $_SESSION["ManagerId"], $_POST["surveyChoice"] ?? 0, $_POST["upgradeRank"] ?? 0);
    if ( $upgradeError != '' ){ $_SESSION["toast"] = $upgradeError; }

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
    exit;
  }

  // NPC star upgrade: the result window is shown once on the next rankings page
  if ( isset($_POST["sentUpgradeNpc"]) ){
    $upgradeNpc = upgradeNpcStar($connect, $_SESSION["ManagerId"], $_POST["sentUpgradeNpc"]);

    if ( isset($upgradeNpc['error']) ){
      $_SESSION["toast"] = $upgradeNpc['error'];
    }else{
      $_SESSION["npcStarResult"] = $upgradeNpc + ['npcId' => (int)$_POST["sentUpgradeNpc"]];
    }

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
    exit;
  }

  // Confirm
  if ( isset($_POST["sentUpradeConfirm"]) ){
    $surveyChoiceId = (int)$_POST["upradeConfirmId"];
    $managerId = $_SESSION["ManagerId"];

    $queryUpdateSupport = "UPDATE galaxysurveysupport SET alertMsg = 0, DateEdit = NOW()
                          WHERE surveychoice_ID = $surveyChoiceId AND SpiritManager_ID = $managerId;";
    $resultUpdateSupport = mysqli_query($connect, $queryUpdateSupport);

    header("Location: rankings.php?surveyCat=$filterSurveyCat");
  }



  // Add ArenaBattle /////////
  if ( isset($_POST["sentArenaBattle"]) ){
    $managerId = $_SESSION["ManagerId"];
    $battleId = (int)$_POST["sentArenaBattle"];
    

    // The opponent must be a real, eligible player, and the player can't have an unfinished battle
    $resultOpp = mysqli_query($connect, "SELECT SpiritManager_ID FROM spiritmanager
                                         WHERE SpiritManager_ID = $battleId AND SpiritManager_ID != ".(int)$managerId."
                                         AND Active = 1 AND galaxycard_ID != 0");
    $resultOpen = mysqli_query($connect, "SELECT galaxycardbattle_ID FROM galaxycardbattle
                                          WHERE active = 1 AND battleStatus IN (1,2) AND challenger_ID = ".(int)$managerId);

    if ( mysqli_num_rows($resultOpen) > 0 ){
      $_SESSION["toast"] = "Finish your current battle first.";
      header("Location: battle.php");
      exit;
    }

    if ( mysqli_num_rows($resultOpp) < 1 ){
      $_SESSION["toast"] = "This opponent is not available.";
      header("Location: battle.php");
      exit;
    }

    // Spend 1 BattleCard token first (atomic: only succeeds while Qty > 0), no token = no battle
    if ( !spendToken($connect, $managerId, TOKEN_BATTLECARD) ){
      $_SESSION["toast"] = "Not enough BattleCard tokens.";
      header("Location: battle.php");
      exit;
    }

    $queryAddBattle = "INSERT INTO galaxycardbattle (`challenger_ID`, `spiritmanager_ID`) 
            VALUES ('$managerId', '$battleId');";
    $resultAddBattle = mysqli_query($connect, $queryAddBattle);


    //Add exp
    $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
          FROM spiritmanager sm
          WHERE sm.SpiritManager_ID = '$managerId'
          ";
    $resultUserExp = mysqli_query($connect, $getUserExp);
    $rowUserExp = mysqli_fetch_array($resultUserExp);

    $newExp = $rowUserExp["nbExp"]+1;


    $queryUpdateUser = "UPDATE spiritmanager 
                        SET DateUpdated = now() 
                            ,nbExp = $newExp
                        WHERE SpiritManager_ID = $managerId;";
    $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

    header("Location: battle.php");
  }

  // ArenaBattle Step 2 /////////
  if ( isset($_POST["sentArenaBattleStep2"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $battleId = (int)$_POST["sentArenaBattleStep2"];
    $charId = (int)$_POST["sentChar"];

    // the card must belong to the player (at least 1 shard of it)
    $resultOwn = mysqli_query($connect, "SELECT SUM(Qty) AS qty FROM gshardjctmanager
                                         WHERE spiritmanager_ID = $managerId AND galaxyshard_ID = $charId");
    $rowOwn = mysqli_fetch_assoc($resultOwn);

    if ( $charId > 0 && $rowOwn && (int)$rowOwn['qty'] > 0 ){
      // only your own battle, and only while it is waiting for a fighter (status 1)
      $queryUpdateBattle = "UPDATE galaxycardbattle 
                  SET DateEdit = now() 
                              ,galaxycard_ID = $charId
                              ,battleStatus = 2
                          WHERE galaxycardbattle_ID = $battleId AND challenger_ID = $managerId
                          AND battleStatus = 1 AND active = 1;";
      $resultUpdateBattle = mysqli_query($connect, $queryUpdateBattle);
    }

    header("Location: battle.php");
    exit;
  }


  // ArenaBattle Step 3 /////////
  if ( isset($_POST["sentArenaBattleStep3"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $battleId = (int)$_POST["sentArenaBattleStep3"];

    // Only your own battle waiting for its fight (status 2). The result is computed here with the same rules
    // as the page replay (arenaBuildBattle): nothing the page posts decides the winner.
    $resultBattle = mysqli_query($connect, "SELECT gcb.spiritmanager_ID, gcb.galaxycard_ID AS myCardId, gcb.DateCreated,
                                                   sm.galaxycard_ID AS oppCardId
                                            FROM galaxycardbattle gcb
                                            INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = gcb.spiritmanager_ID
                                            WHERE gcb.galaxycardbattle_ID = $battleId AND gcb.challenger_ID = $managerId
                                            AND gcb.battleStatus = 2 AND gcb.active = 1");
    $rowBattle = mysqli_fetch_assoc($resultBattle);

    if ( $rowBattle ){
      $battle = arenaBuildBattle($connect, $battleId, $managerId, (int)$rowBattle['spiritmanager_ID'],
                                 (int)$rowBattle['myCardId'], (int)$rowBattle['oppCardId'], $rowBattle['DateCreated']);

      if ( $battle ){
        $winnerId = 0; // draw
        if ($battle['winner'] == 'my') { $winnerId = $managerId; }
        if ($battle['winner'] == 'opp') { $winnerId = (int)$rowBattle['spiritmanager_ID']; }

        $queryUpdateBattle = "UPDATE galaxycardbattle 
                    SET DateEdit = now() 
                                ,winningManager_ID = $winnerId
                                ,battleStatus = 3
                            WHERE galaxycardbattle_ID = $battleId AND challenger_ID = $managerId AND battleStatus = 2;";
        $resultUpdateBattle = mysqli_query($connect, $queryUpdateBattle);
      }
    }

    header("Location: battle.php");
    exit;
  }


  // Hero Battle (engine + handlers)
  require __DIR__.'/heroBattle.php';

  // Summon /////////
  if ( isset($_POST["sentSummonCard"]) ){
    $managerId = $_SESSION["ManagerId"];

    $rarity = pickRarity();
    $rarityName = $RarityArray[$rarity];

    $getSummonCard = "SELECT gc.galaxycard_ID, gc.cardName, gc.tierLevel
        FROM galaxycard gc
        WHERE Active = 1 AND gc.tierLevel = $rarity
        ORDER BY RAND()
        ";
    $resultSummonCard = mysqli_query($connect, $getSummonCard);
    $rowSummonCard = mysqli_fetch_assoc($resultSummonCard);

    $itemCardId = $rowSummonCard['galaxycard_ID'];
    $itemCardName = $rowSummonCard['cardName'];

    $getSummonCheck = "SELECT g.SpiritManager_ID, g.Qty, g.totalClaim
        FROM gsummon g
        WHERE SpiritManager_ID = $managerId AND galaxycard_ID = $itemCardId";
    $resultSummonCheck = mysqli_query($connect, $getSummonCheck);
    $rowSummonCheck = mysqli_fetch_assoc($resultSummonCheck);


    $getAllSummonCheck = "SELECT g.gsummon_ID, g.Qty, g.totalClaim, SUM(g.totalClaim) as allTotalClaim
        FROM gsummon g
        WHERE galaxycard_ID = $itemCardId";
    $resultAllSummonCheck = mysqli_query($connect, $getAllSummonCheck);
    $rowAllSummonCheck = mysqli_fetch_assoc($resultAllSummonCheck);


    if ($resultSummonCheck->num_rows > 0) {
      $itemTotalClaim = $rowSummonCheck['totalClaim'];
    }else{
      $itemTotalClaim = 1;
    }

    if (isset($rowAllSummonCheck['allTotalClaim'])) {
      $itemAllTotalClaim = $rowAllSummonCheck['allTotalClaim'];
    }else{
      $itemAllTotalClaim = 0;
    }

    $itemAllTotalClaim++;


    $tokenTypeId = 5;
    $getToken = "SELECT gjm.Qty, gjm.qtyMax
      FROM gtokenjctmanager gjm
      WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = $tokenTypeId";
    $resultToken = mysqli_query($connect, $getToken);
    $rowToken = mysqli_fetch_assoc($resultToken);

    $newToken = $rowToken["Qty"]-1;

    if ($rowToken["Qty"] > 0) {
      if ( isset($rowSummonCheck["SpiritManager_ID"]) == 0 ){
        $NbSummonPrev = 0;
        $NbSummon = 1;

        $queryCardSummon = "INSERT INTO gsummon (`galaxycard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`, `nbSummoned`) 
                    VALUES ('$itemCardId', '$managerId', '$NbSummon', 1, $itemAllTotalClaim);";
        $resultCardSummon = mysqli_query($connect, $queryCardSummon);

        $resultCardTxt = "You got your first $rarityName $itemCardName !<br>$itemCardName Card #$itemTotalClaim out of $itemAllTotalClaim!";
      }else{
        $NbSummonPrev = $rowSummonCheck['Qty'];
        $NbSummon = $rowSummonCheck['Qty']+1;
        $NbTotalClaim = $rowSummonCheck['totalClaim']+1;

        $queryCardSummon = "UPDATE gsummon SET Qty = $NbSummon, totalClaim = $NbTotalClaim, pending = 1, DateLastClaim = NOW() 
                            WHERE galaxycard_ID = $itemCardId AND SpiritManager_ID = $managerId;";
        $resultCardSummon = mysqli_query($connect, $queryCardSummon);

        $resultCardTxt = "You got a $rarityName $itemCardName !<br>$itemCardName Card #$itemTotalClaim out of $itemAllTotalClaim!";
      }

      /*Update Token*/
      $queryUpdateToken = "UPDATE gtokenjctmanager SET Qty = $newToken 
                         WHERE galaxytokentype_ID = $tokenTypeId AND SpiritManager_ID = $managerId;";
      $resultUpdateToken = mysqli_query($connect, $queryUpdateToken);
    }

    /*print_r($rowSummonCard);
    print_r($rowSummonCheck);
    print_r($resultCardTxt);*/
    
    
    //header("Location: index.php");
  }

  if ( isset($_POST["sentSummonClaim"]) ){
    $managerId = $_SESSION["ManagerId"];
    $summonClaimId = (int)$_POST["addSummonClaimId"];

    $querySummonClaim = "UPDATE gsummon SET pending = 0, DateLastClaim = NOW() 
                          WHERE galaxycard_ID = $summonClaimId AND SpiritManager_ID = $managerId;";
    $resultSummonClaim = mysqli_query($connect, $querySummonClaim);
  }
  // /Summon


  //Story Select Origin ------------------------------------------------------------------
  /* Loot boxes (drawer): claim / open.
     Handled here, before any output, then redirected (Post/Redirect/Get): the page reloads with the new
     credits/tokens, and refreshing can't repeat the action. The result popup waits in the session
     and is shown by module/drawer.php. */
  if ( isset($_SESSION["ManagerId"]) && ( isset($_POST["sentAddLootBox"]) || isset($_POST["sentOpenLootBox"]) ) ){
    $managerId = $_SESSION["ManagerId"];
    $lootPopup = '';

    if ( isset($_POST["sentAddLootBox"]) ){
      $itemId = (int)$_POST["addLootBoxId"];

      $getLootBoxCheck = "SELECT lbjm.gLootboxJctManager_ID, lbjm.Qty, lbjm.totalClaim, lbjm.DateNextClaim, 
                                 glb.tierLevel, glb.Name, glb.galaxytokentype_ID
        FROM glootboxjctmanager lbjm
        LEFT JOIN galaxylootbox glb ON glb.galaxylootbox_ID = lbjm.galaxylootbox_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxylootbox_ID = $itemId";
      $resultLootBoxCheck = mysqli_query($connect, $getLootBoxCheck);
      $rowLootBoxCheck = mysqli_fetch_array($resultLootBoxCheck);

      $getLootBoxInfo = "SELECT glb.tierLevel, glb.Name, glb.galaxylootboxCat_ID, glb.nbHour, glb.lootAmount, glb.minCredit, glb.maxCredit, glb.galaxytokentype_ID
        FROM galaxylootbox glb
        WHERE glb.galaxylootbox_ID = $itemId";
      $resultLootBoxInfo = mysqli_query($connect, $getLootBoxInfo);
      $rowLootBoxInfo = mysqli_fetch_array($resultLootBoxInfo);

      $itemCatId = $rowLootBoxInfo["galaxylootboxCat_ID"];
      $boxName = $rowLootBoxInfo['Name'];
      $boxTier = $rowLootBoxInfo['tierLevel'];
      $NbHourNextClain = $rowLootBoxInfo['nbHour']*$boxTier;

      $boxLootAmount = $rowLootBoxInfo['lootAmount'];
      $boxMinCredit = $rowLootBoxInfo['minCredit'];
      $boxMaxCredit = $rowLootBoxInfo['maxCredit'];
      $boxTokenTypeId = $rowLootBoxInfo['galaxytokentype_ID'];


      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) ){
        $remClaim = strtotime($rowLootBoxCheck['DateNextClaim']) - time();
      }

      
      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) == 0 ){
        $queryAddLootBox = "INSERT INTO glootboxjctmanager (`galaxylootbox_ID`, `spiritmanager_ID`, `DateNextClaim`, `Qty`, `totalClaim`) 
                    VALUES ('$itemId', '$managerId', DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR), '1', '1');";
        $resultAddLootBox = mysqli_query($connect, $queryAddLootBox);

        $resultAddText = "You claimed $boxName!";

      }else{
        $NbItem = $rowLootBoxCheck['Qty']+1;
        $NbItemTotal = $rowLootBoxCheck['totalClaim']+1;

        if($remClaim <= 0){
          $queryUpdateLootBox = "UPDATE glootboxjctmanager 
                              SET Qty = $NbItem, totalClaim = $NbItemTotal, 
                                  DateLastClaim = NOW(), DateNextClaim = DATE_ADD(NOW(), INTERVAL $NbHourNextClain HOUR)
                              WHERE galaxylootbox_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpdateLootBox = mysqli_query($connect, $queryUpdateLootBox);

          $resultAddText = "You claimed $boxName";
        }else{
          $resultAddText = "You can't claim this box right now.";
        }

      }

      //Ressource box
      if ( isset($rowLootBoxCheck["gLootboxJctManager_ID"]) == 0 || (isset($rowLootBoxCheck["gLootboxJctManager_ID"]) && $remClaim <= 0) ){

        if($itemCatId == 2){

          //Add exp / token
          $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
                FROM spiritmanager sm
                WHERE sm.SpiritManager_ID = '$managerId'
                ";
          $resultUserExp = mysqli_query($connect, $getUserExp);
          $rowUserExp = mysqli_fetch_array($resultUserExp);

          $newExp = $rowUserExp["nbExp"] + 1;
          $newToken = $rowUserExp["nbToken"] + $boxLootAmount;
          

          $queryUpdateUser = "UPDATE spiritmanager 
                              SET DateUpdated = now() 
                                  ,nbExp = $newExp
                                  ,nbToken = $newToken
                              WHERE SpiritManager_ID = $managerId;";
          $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
          

          $resultAddText = "You received 3 Tokens!";
        }

        if($itemCatId == 3){

          //Add credits
          $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbCredit
                FROM spiritmanager sm
                WHERE sm.SpiritManager_ID = '$managerId'
                ";
          $resultUserExp = mysqli_query($connect, $getUserExp);
          $rowUserExp = mysqli_fetch_array($resultUserExp);

          $addCredit = rand($boxMinCredit,$boxMaxCredit);

          $newExp = $rowUserExp["nbExp"]+1;
          $newRessource = $rowUserExp["nbCredit"]+$addCredit;
          

          $queryUpdateUser = "UPDATE spiritmanager 
                              SET DateUpdated = now() 
                                  ,nbExp = $newExp
                                  ,nbCredit = $newRessource
                              WHERE SpiritManager_ID = $managerId;";
          $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);
          

          $resultAddText = "You received $addCredit Credits!";
        }

        if($itemCatId == 4){

          $tokenTypeId = $boxTokenTypeId;
          $tokenQtyMax = 10;

          //Add special tokens
          $getTokenCheck = "SELECT gtokenjctmanager_ID, Qty, qtyMax, totalNb
            FROM gtokenjctmanager
            WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId";
          $resultTokenCheck = mysqli_query($connect, $getTokenCheck);
          $rowTokenCheck = mysqli_fetch_array($resultTokenCheck);
          

          if ( isset($rowTokenCheck["gtokenjctmanager_ID"]) == 0 ){
            $NbToken = $boxLootAmount;

            $queryAddToken = "INSERT INTO gtokenjctmanager (`galaxytokentype_ID`, `spiritmanager_ID`, `Qty`, `qtyMax`, `totalNb`) 
                        VALUES ('$tokenTypeId', '$managerId', '$NbToken', '$tokenQtyMax', '$NbToken');";
            $resultAddToken = mysqli_query($connect, $queryAddToken);
          }else{
            $NbToken = $rowTokenCheck['Qty']+$boxLootAmount;
            $NbTotalClaim = $rowTokenCheck['totalNb']+$boxLootAmount;

            if ($NbToken > $rowTokenCheck['qtyMax']) {
              $NbToken = $rowTokenCheck['qtyMax'];
            }

            $queryUpdateToken = "UPDATE gtokenjctmanager SET Qty = $NbToken, totalNb = $NbTotalClaim, DateLastClaim = NOW() 
                                WHERE galaxytokentype_ID = $tokenTypeId AND SpiritManager_ID = $managerId;";
            $resultUpdateToken = mysqli_query($connect, $queryUpdateToken);
          }


        }

      }else{
        $resultAddText = "You can't claim this box right now.";
      }

      $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
              <div class="ctnCardDetail boxAlert">
                <button class="close-btn">&times;</button>
                <h3>'.$resultAddText.'</h3>
              </div>
            </div>';

    }

    if ( isset($_POST["sentOpenLootBox"]) ){
      $itemId = (int)$_POST["openLootBoxId"];

      $getLootBoxCheck = "SELECT lbjm.gLootboxJctManager_ID, lbjm.Qty, lbjm.totalOpen, glb.tierLevel, glb.Name
        FROM glootboxjctmanager lbjm
        LEFT JOIN galaxylootbox glb ON glb.galaxylootbox_ID = lbjm.galaxylootbox_ID
        WHERE lbjm.SpiritManager_ID = $managerId AND lbjm.galaxylootbox_ID = $itemId";

      $resultLootBoxCheck = mysqli_query($connect, $getLootBoxCheck);
      $rowLootBoxCheck = mysqli_fetch_array($resultLootBoxCheck);

      $lootBoxQty = $rowLootBoxCheck["Qty"];
      $lootBoxTotalOpen = $rowLootBoxCheck["totalOpen"];
      $lootBoxTier = $rowLootBoxCheck["tierLevel"];
      $lootBoxName = $rowLootBoxCheck["Name"];


      if ( $lootBoxQty > 0 ){
        $getCardLootBoxContent = "SELECT gc.galaxyCard_ID, gc.cardName
          FROM galaxycard gc
          WHERE gc.Active = 1 AND tierLevel = $lootBoxTier
          ORDER BY RAND()
          LIMIT 1
          ";

        $resultCardLootBoxContent = mysqli_query($connect, $getCardLootBoxContent);
        $rowCardLootBoxContent = mysqli_fetch_array($resultCardLootBoxContent);

        $itemCardId = $rowCardLootBoxContent['galaxyCard_ID'];
        $itemCardName = $rowCardLootBoxContent['cardName'];

        $getShardCheck = "SELECT gShardJctManager_ID, Qty, totalClaim
          FROM gshardjctmanager
          WHERE SpiritManager_ID = $managerId AND galaxyshard_ID = $itemCardId";
        $resultShardCheck = mysqli_query($connect, $getShardCheck);
        $rowShardCheck = mysqli_fetch_array($resultShardCheck);

        //print_r($getShardCheck);
        // echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";

        $resultOpenLootBoxTxt = "You opened a $lootBoxName !";

        if ( isset($rowShardCheck["gShardJctManager_ID"]) == 0 ){
          $NbShardPrev = 0;
          $NbShard = 2;

          $queryOpenLootBox = "INSERT INTO gshardjctmanager (`galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`) 
                      VALUES ('$itemCardId', '$managerId', '$NbShard', 1);";
          $resultOpenLootBox = mysqli_query($connect, $queryOpenLootBox);

          $resultCardTxt = "You got your first $itemCardName Shard!";
        }else{
          $NbShardPrev = $rowShardCheck['Qty'];
          $NbShard = $rowShardCheck['Qty']+2;
          $NbTotalClaim = $rowShardCheck['totalClaim']+1;

          $queryUpdateShard = "UPDATE gshardjctmanager SET Qty = $NbShard, totalClaim = $NbTotalClaim, DateLastClaim = NOW() 
                              WHERE galaxyshard_ID = $itemCardId AND SpiritManager_ID = $managerId;";
          $resultUpdateShard = mysqli_query($connect, $queryUpdateShard);

          $resultCardTxt = "You got $itemCardName Shards!";
        }

        $lootBoxQty = $lootBoxQty-1;
        $lootBoxTotalOpen = $lootBoxQty+1;

        $queryUpdateLootBox = "UPDATE glootboxjctmanager SET Qty = $lootBoxQty, totalOpen = $lootBoxTotalOpen, DateLastOpen = NOW() 
                            WHERE galaxylootbox_ID = $itemId AND SpiritManager_ID = $managerId;";
        $resultUpdateLootBox = mysqli_query($connect, $queryUpdateLootBox);
        
        
        //Add exp
  		  $getUserExp = "SELECT sm.SpiritManager_ID, sm.nbExp, sm.nbToken
  				FROM spiritmanager sm
  				WHERE sm.SpiritManager_ID = '$managerId'
				";
        $resultUserExp = mysqli_query($connect, $getUserExp);
        $rowUserExp = mysqli_fetch_array($resultUserExp);

        $newExp = $rowUserExp["nbExp"]+1;

        $queryUpdateUser = "UPDATE spiritmanager 
                            SET DateUpdated = now() ,nbExp = $newExp
                            WHERE SpiritManager_ID = $managerId;";
        $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);


        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <button class="close-btn">&times;</button>

                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                  <h4>'.$resultCardTxt.'</h4>
                  
                  <div class="cardItem cardSmall cardShard" style="background-image: url(DATA/CARD/'.$itemCardId.'_tn.jpg);">
                    <div class="cardName">'.$itemCardName.'</div>
                    <div class="cardPerk shardQty">'.$NbShardPrev.' → '.$NbShard.'</div>
                  </div>
                </div>
              </div>';
    
      }else{
        $resultOpenLootBoxTxt = "You don't have any boxes left.";

        $lootPopup .= '<div class="ctnFxdWindow alertX" id="ctnFxd">
                <div class="ctnCardDetail boxAlert">
                  <button class="close-btn">&times;</button>
                  <h3>'.$resultOpenLootBoxTxt.'</h3>
                </div>
              </div>';
      }



    }

    $_SESSION["lootPopup"] = $lootPopup;
    header("Location: /".ltrim($_SERVER["REQUEST_URI"], "/")); // same page, always a relative path
    exit;
  }


  if ( isset($_POST["selectOriginId"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["selectOriginId"];
    $characterName = mysqli_real_escape_string($connect, trim($_POST["characterName"]));
    
    $queryUpdateUser = "UPDATE spiritmanager 
                        SET DateUpdated = now() 
                            ,galaxyOrigin_ID = $itemId
                            ,ManagerName = '$characterName'
                            ,storyProgress = GREATEST(storyProgress, 1)
                        WHERE SpiritManager_ID = $managerId;";
    $resultUpdateUser = mysqli_query($connect, $queryUpdateUser);

    header("Location: story.php");
  }


  /* Story choice. The pick is saved (gstorychoicejctmanager), its rewards are given once, and storyProgress
     only moves on when the chapter has nothing left to show (no reply to this choice and no main block after it). */
  if ( isset($_POST["selectStoryChoiceId"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $itemId = (int)$_POST["selectStoryChoiceId"];

    $resultStoryChoice = mysqli_query($connect, "SELECT gsc.galaxystorychoice_ID, gsc.galaxystory_ID, gsc.galaxyskill_ID, gsc.galaxycard_ID,
            gs.galaxystoryCat_ID, gs.Tier
      FROM galaxystorychoice gsc
      INNER JOIN galaxystory gs ON gs.galaxystory_ID = gsc.galaxystory_ID
      WHERE gsc.Active = 1 AND gs.Active = 1 AND gsc.galaxystorychoice_ID = $itemId");
    $rowStoryChoice = mysqli_fetch_assoc($resultStoryChoice);

    // only for the chapter the player is really in (a replayed or forged choice does nothing)
    if ($rowStoryChoice && (int)$rowStoryChoice['Tier'] == currentStoryProgress($connect, $managerId)) {
      $choiceStoryId = (int)$rowStoryChoice['galaxystory_ID'];
      $skillId = (int)$rowStoryChoice['galaxyskill_ID'];
      $cardId = (int)$rowStoryChoice['galaxycard_ID'];
      $choiceCat = (int)$rowStoryChoice['galaxystoryCat_ID'];
      $choiceTier = (int)$rowStoryChoice['Tier'];

      // Remember the pick (table: sql/gstorychoicejctmanager.sql). Rewards only when it is a new pick.
      $isNewChoice = false;
      try {
        mysqli_query($connect, "INSERT IGNORE INTO gstorychoicejctmanager (`galaxystory_ID`, `galaxystorychoice_ID`, `SpiritManager_ID`)
                                VALUES ($choiceStoryId, $itemId, $managerId);");
        $isNewChoice = (mysqli_affected_rows($connect) == 1);
      } catch (mysqli_sql_exception $e) {
        // table missing: the story still works, the pick just is not remembered
        $isNewChoice = true;
      }

      if ($isNewChoice) {
        //Skill exp+
        if ($skillId != 0){
          $resultSkillName = mysqli_query($connect, "SELECT Name FROM galaxyskill WHERE galaxyskill_ID = $skillId");
          $rowSkillName = mysqli_fetch_assoc($resultSkillName);
          $skillLabel = $rowSkillName['Name'] ?? 'Skill';

          $_SESSION["toast"] = addSkillExp($managerId, $skillId, $skillLabel, $connect); // shown once as a toast
        }

        //Card (shows up in the drawer's summon popup)
        if ($cardId != 0){
          grantStoryCard($connect, $managerId, $cardId);
        }
      }

      // Is there more to play in this chapter? A reply to this pick, or a main block after the block of this choice.
      $resultMore = mysqli_query($connect, "SELECT COUNT(*) AS n
        FROM galaxystory gs
        WHERE gs.Active = 1 AND gs.galaxystoryCat_ID = $choiceCat AND gs.Tier = $choiceTier
          AND ( gs.replyToChoice_ID = $itemId OR (gs.replyToChoice_ID = 0 AND gs.galaxystory_ID > $choiceStoryId) )");
      $rowMore = mysqli_fetch_assoc($resultMore);

      if ($rowMore['n'] == 0) {
        mysqli_query($connect, "UPDATE spiritmanager SET DateUpdated = now(), storyProgress = GREATEST(storyProgress, ".($choiceTier + 1).")
                                WHERE SpiritManager_ID = $managerId;");
      }
    }

    header("Location: story.php");
  }

  /* Replay: record a pick that was never saved (older choices, or made before the table existed).
     Only for a chapter the player already finished, no rewards, nothing else changes. */
  if ( isset($_POST["sentRecordChoice"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $itemId = (int)$_POST["recordChoiceId"];

    $resultRecord = mysqli_query($connect, "SELECT gsc.galaxystory_ID, gs.galaxystoryCat_ID, gs.Tier
      FROM galaxystorychoice gsc
      INNER JOIN galaxystory gs ON gs.galaxystory_ID = gsc.galaxystory_ID
      WHERE gsc.Active = 1 AND gs.Active = 1 AND gsc.galaxystorychoice_ID = $itemId");
    $rowRecord = mysqli_fetch_assoc($resultRecord);
    $recordCat = 0;

    if ($rowRecord && (int)$rowRecord['Tier'] < currentStoryProgress($connect, $managerId)) {
      $recordCat = (int)$rowRecord['galaxystoryCat_ID'];

      try {
        // the unique key (player, scene) keeps an existing pick untouched
        mysqli_query($connect, "INSERT IGNORE INTO gstorychoicejctmanager (`galaxystory_ID`, `galaxystorychoice_ID`, `SpiritManager_ID`)
                                VALUES (".(int)$rowRecord['galaxystory_ID'].", $itemId, $managerId);");
      } catch (mysqli_sql_exception $e) { }
    }

    header("Location: story.php".($recordCat ? "?cat=$recordCat" : ""));
  }

  // End of a chapter that has no choice on its last block: the player confirms and storyProgress moves on
  if ( isset($_POST["sentStoryFinish"]) ){
    $managerId = (int)$_SESSION["ManagerId"];
    $finishCat = (int)$_POST["storyCat"];

    $resultFinish = mysqli_query($connect, "SELECT MAX(Tier) AS tier FROM galaxystory WHERE Active = 1 AND galaxystoryCat_ID = $finishCat");
    $rowFinish = mysqli_fetch_assoc($resultFinish);

    if ($rowFinish && $rowFinish['tier'] !== null && (int)$rowFinish['tier'] == currentStoryProgress($connect, $managerId)) {
      mysqli_query($connect, "UPDATE spiritmanager SET DateUpdated = now(), storyProgress = GREATEST(storyProgress, ".((int)$rowFinish['tier'] + 1).")
                              WHERE SpiritManager_ID = $managerId;");
    }

    header("Location: story.php");
  }



  // Activity /////////
  if ( isset($_POST["sentActivityStep"]) ){
    $managerId = $_SESSION["ManagerId"];
    $activityStepId = (int)$_POST["sentActivityStep"];
    $activityId = (int)$_POST["activityId"];
    $progressLvl = 1;

    $getActivityCheck = "SELECT gam.galaxyactivitystep_ID, gam.spiritmanager_ID
        FROM  gactivityjctmanager gam
        WHERE SpiritManager_ID = $managerId AND galaxyactivitystep_ID = $activityStepId";
    $resultActivityCheck = mysqli_query($connect, $getActivityCheck);
    $rowActivityCheck = mysqli_fetch_assoc($resultActivityCheck);

    //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";


    if ($resultActivityCheck->num_rows == 0) {

      $queryActivity = "INSERT INTO gactivityjctmanager (`galaxyactivity_ID`, `galaxyactivitystep_ID`, `spiritmanager_ID`) 
                    VALUES ('$activityId', '$activityStepId', '$managerId');";
      $resultActivity = mysqli_query($connect, $queryActivity);

      //echo "new $managerId activty step $activityStepId";

    }else{

      $queryActivity = "UPDATE gactivityjctmanager SET progressLvl = $progressLvl, DateEdit = NOW() 
                        WHERE galaxyactivitystep_ID = $activityStepId AND SpiritManager_ID = $managerId;";
      //$resultActivity = mysqli_query($connect, $queryActivity);

      //echo "update $managerId activty step $activityStepId";
    }

  }


  if ( isset($_POST["sentCheckAct"]) ){
    $managerId = $_SESSION["ManagerId"];
    $activityStepId = (int)$_POST["activityStepId"];

    $getActivityInfo = "SELECT gas.galaxyactivity_ID, gas.surveyCat_ID, gas.surveyType_ID, gas.tierLevel, gas.minProgress, gas.maxProgress, gas.title, gas.descr

                        ,(SELECT COUNT(sa.surveyanswer_ID) 
                          FROM surveyanswer sa 
                          LEFT JOIN survey s ON s.survey_ID = sa.survey_ID
                          WHERE sa.spiritmanager_ID = '$managerId' 
                          AND s.surveyCat_ID = gas.surveyCat_ID AND s.surveyType_ID = gas.surveyType_ID AND s.tierLevel = gas.tierLevel
                        ) as SurveyProgress

      FROM  galaxyactivitystep gas
      WHERE galaxyactivitystep_ID = $activityStepId";
    $resultActivityInfo = mysqli_query($connect, $getActivityInfo);
    $rowActivityInfo = mysqli_fetch_assoc($resultActivityInfo);

    $surveyProgress = $rowActivityInfo['SurveyProgress'];
    $maxProgress = $rowActivityInfo['maxProgress'];
    $minProgress = $rowActivityInfo['minProgress'];

    $activityId = $rowActivityInfo['galaxyactivity_ID'];
    $newTierLevel = $rowActivityInfo['tierLevel']+1;

    if ($surveyProgress == $maxProgress) {
      echo '<span>You completed all objectives!</span>';

      $queryActivity = "UPDATE gactivityjctmanager SET progressLvl = $surveyProgress, complete = 1, DateEdit = NOW(), DateCompleted = NOW() 
                        WHERE galaxyactivitystep_ID = $activityStepId AND SpiritManager_ID = $managerId;";
      $resultActivity = mysqli_query($connect, $queryActivity);

      /*$queryActivityTier = "UPDATE gactivityjctmanager SET tierLevel = $newTierLevel 
                        WHERE galaxyactivity_ID = $activityId AND SpiritManager_ID = $managerId;";
      $resultActivityTier = mysqli_query($connect, $queryActivityTier);*/

      //echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
    }

    if (isset($_POST["sentCheckActTier"]) && ($surveyProgress >= $minProgress)) {
      echo '<span>Next Tier Unlocked!</span>';

      $activityNextStepId = (int)$_POST["sentCheckActTier"];

      $queryActivity = "INSERT INTO gactivityjctmanager (`galaxyactivity_ID`, `galaxyactivitystep_ID`, `spiritmanager_ID`) 
                        VALUES ('$activityId', '$activityNextStepId', '$managerId');";
      $resultActivity = mysqli_query($connect, $queryActivity);

      echo mysqli_errno($connect) . ": " . mysqli_error($connect). "\n <br/>";
    }

  }




  /* Updrade Hero: unlock a character (first time) or raise its star level (already unlocked) */
  if ( isset($_POST["sentUpdradeHero"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["sentUpdradeHero"];

    $getShardCheck = "SELECT gShardJctManager_ID, Qty, totalClaim
      FROM gshardjctmanager
      WHERE SpiritManager_ID = $managerId AND galaxyshard_ID = $itemId";
    $resultShardCheck = mysqli_query($connect, $getShardCheck);
    $rowShardCheck = mysqli_fetch_array($resultShardCheck);

    // Does the player already own this character?
    $getHeroOwned = "SELECT starLevel
      FROM gherojctmanager
      WHERE galaxycard_ID = $itemId AND SpiritManager_ID = $managerId";
    $resultHeroOwned = mysqli_query($connect, $getHeroOwned);
    $rowHeroOwned = mysqli_fetch_array($resultHeroOwned);

    if ($rowShardCheck && $rowHeroOwned) {
      /* Already unlocked: upgrade the star level, never create a second character */
      $starLevel = (int)$rowHeroOwned['starLevel'];

      if ($starLevel < 5) {
        $shardCost = (int)$StarLvlNextShardArray[$starLevel];

        if ($rowShardCheck['Qty'] >= $shardCost) {
          $NbShardNew = $rowShardCheck['Qty'] - $shardCost;

          $queryUpdateShard = "UPDATE gshardjctmanager SET Qty = $NbShardNew
                              WHERE galaxyshard_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpdateShard = mysqli_query($connect, $queryUpdateShard);

          $queryUpgradeStar = "UPDATE gherojctmanager SET starLevel = starLevel + 1
                              WHERE galaxycard_ID = $itemId AND SpiritManager_ID = $managerId;";
          $resultUpgradeStar = mysqli_query($connect, $queryUpgradeStar);
        }
      }

    } else if ($rowShardCheck) {
      /* Not unlocked yet: unlock cost depends on the card's tier */
      $getCardTier = "SELECT tierLevel FROM galaxycard WHERE galaxycard_ID = $itemId";
      $resultCardTier = mysqli_query($connect, $getCardTier);
      $rowCardTier = mysqli_fetch_array($resultCardTier);

      $shardCost = (int)$TierUnlockShardArray[$rowCardTier['tierLevel']];

      if ($shardCost > 0 && $rowShardCheck['Qty'] >= $shardCost) {
        $NbShardNew = $rowShardCheck['Qty'] - $shardCost;

        $queryUpdateShard = "UPDATE gshardjctmanager SET Qty = $NbShardNew
                            WHERE galaxyshard_ID = $itemId AND SpiritManager_ID = $managerId;";
        $resultUpdateShard = mysqli_query($connect, $queryUpdateShard);

        $getHeroInfo = "SELECT h.ghero_ID, h.galaxycard_ID, h.tierLevel, h.basePower, h.health, h.armor, h.damage
              FROM ghero h
              WHERE h.galaxycard_ID = $itemId
              ";
        $resultHeroInfo = mysqli_query($connect, $getHeroInfo);
        $rowHeroInfo = mysqli_fetch_assoc($resultHeroInfo);

        $ghero_ID = $rowHeroInfo['ghero_ID'];
        $galaxycard_ID = $rowHeroInfo['galaxycard_ID'];
        $tierLevel = $rowHeroInfo['tierLevel'];
        $basePower = $rowHeroInfo['basePower'];
        $health = $rowHeroInfo['health'];
        $armor = $rowHeroInfo['armor'];
        $damage = $rowHeroInfo['damage'];

        $queryUnlockHero = "INSERT INTO gherojctmanager (`ghero_ID`, `galaxycard_ID`, `spiritmanager_ID`, `tierLevel`, `basePower`, `health`, `armor`, `damage`) 
                            VALUES ('$ghero_ID', '$galaxycard_ID', '$managerId', '$tierLevel', '$basePower', '$health', '$armor', '$damage');";
        $resultUnlockHero = mysqli_query($connect, $queryUnlockHero);
      }
    }

  }


  if ( isset($_POST["sentUpdateHero"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["sentUpdateHero"];

    $queryUpdateHero = "UPDATE gherojctmanager SET alertMsg = 0
                        WHERE galaxycard_ID = $itemId AND SpiritManager_ID = $managerId;";
    $resultUpdateHero = mysqli_query($connect, $queryUpdateHero);
  }





  /* Guild ------------------------------ */
  /* Guild activities Join ------------------------------ */
  if ( isset($_POST["sentAddGuildAct"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["addGuildActId"];
    
    $getGuildActCheck = "SELECT gplayergame_ID
      FROM gplayerjctmanager
      WHERE spiritmanager_ID = $managerId AND gplayergame_ID = $itemId";
    $resultGuildActCheck = mysqli_query($connect, $getGuildActCheck);
    $rowGuildActCheck = mysqli_fetch_array($resultGuildActCheck);


    if ($resultGuildActCheck->num_rows == 0) {
      $queryGuildActJoin = "INSERT INTO gplayerjctmanager (`gplayergame_ID`, `spiritmanager_ID`) 
                    VALUES ('$itemId', '$managerId');";
      $resultGuildActJoin = mysqli_query($connect, $queryGuildActJoin);

      header("Location: guild.php");
    }

  }

  /* Guild activities Ready ------------------------------ */
  if ( isset($_POST["sentPlayerStatus"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["gameId"];
    $statusId = 2; // Ready status

    $queryUpdateStatus = "UPDATE gplayerjctmanager SET playerStatus = $statusId
                          WHERE gplayergame_ID = $itemId AND SpiritManager_ID = $managerId;";
    $resultUpdateStatus = mysqli_query($connect, $queryUpdateStatus);

    header("Location: gameLobby.php?roomId=".$itemId);
  }

  if ( isset($_POST["sentStartGame"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_POST["startGameId"];
    $statusId = 2; // Started status

    $queryUpdateGame = "UPDATE gplayergame SET gameStatus_ID = $statusId, DateEdit = NOW()
                          WHERE gplayergame_ID = $itemId;";
    $resultUpdateGame = mysqli_query($connect, $queryUpdateGame);

    header("Location: gameLobby.php?roomId=".$itemId);
  }

  if ( isset($_POST["sentGameStatus"]) ){
    $managerId = $_SESSION["ManagerId"];
    $itemId = (int)$_GET["roomId"];
    $statusId = (int)$_POST["gameStatusId"];
    $statusIdNext = $statusId+1;

    $queryUpdateGame = "UPDATE gplayergame SET gameStatus_ID = $statusIdNext, DateEdit = NOW()
                          WHERE gplayergame_ID = $itemId;";
    $resultUpdateGame = mysqli_query($connect, $queryUpdateGame);

    header("Location: gameLobby.php?roomId=".$itemId);
  }



  /* Probe launch */
  if ( isset($_POST["sentProbeLauch"]) ){
    $managerId = $_SESSION["ManagerId"];
    $sponsorId = (int)$_POST["sponsorId"];
    $diceNb = random_int(1, 6);

    echo $diceNb = random_int(1, 6);
  }

?>

<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <title>Burarria Galaxy - Battle Station Alpha</title>

  <script src="//ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="module/header.css">

  <link rel="icon" href="img/favicon.png" type="image/png">

</head>
<body>

<?php ///////////////////////////////////////////////////////////////////////// 

if ( isset($_SESSION["ManagerId"]) ){
	$managerId = $_SESSION["ManagerId"];

  $getPlayerInfo = "SELECT sm.SpiritManager_ID, sm.ManagerName, sm.nbCredit, sm.nbEnergy, 
      		      sm.nbCredit, sm.nbEnergy, sm.nbToken, sm.nbExp,
  				      go.Name as originName, gop.Name as originNameParent, sm.storyProgress
        FROM spiritmanager sm
        LEFT JOIN galaxyorigin go ON go.galaxyOrigin_ID = sm.galaxyOrigin_ID
        LEFT JOIN galaxyorigin gop ON gop.galaxyOrigin_ID = go.parent_ID

        WHERE sm.SpiritManager_ID = '$managerId'
        ";
  $resultPlayerInfo = mysqli_query($connect, $getPlayerInfo);
  $rowPlayerInfo = mysqli_fetch_array($resultPlayerInfo);


  $getSkillList = "SELECT gjm.galaxyskill_ID, gjm.nbExp, gjm.tierLevel, gs.Name as skillName
    FROM gskilljctmanager gjm
    LEFT JOIN galaxyskill gs ON gs.galaxyskill_ID = gjm.galaxyskill_ID
    WHERE SpiritManager_ID = $managerId";
  $resultSkillList = mysqli_query($connect, $getSkillList);


  $getTokenList = "SELECT gjm.gtokenjctmanager_ID, gjm.galaxytokentype_ID, gjm.Qty, gtt.Name as tokenName
    FROM gtokenjctmanager gjm
    LEFT JOIN galaxytokentype gtt ON gtt.galaxytokentype_ID = gjm.galaxytokentype_ID
    WHERE gjm.SpiritManager_ID = $managerId";
  $resultTokenList = mysqli_query($connect, $getTokenList);

  $getSpecialToken = "SELECT gjm.gtokenjctmanager_ID, gjm.galaxytokentype_ID, gjm.Qty
    FROM gtokenjctmanager gjm
    WHERE gjm.SpiritManager_ID = $managerId AND gjm.galaxytokentype_ID = 1";
  $resultSpecialToken = mysqli_query($connect, $getSpecialToken);
  $rowSpecialToken = mysqli_fetch_array($resultSpecialToken);
  

  $loginUsername = $rowPlayerInfo['ManagerName'];
  $nbCredit = $rowPlayerInfo['nbCredit'];
  $nbToken = $rowPlayerInfo['nbToken'];
  $nbExp = $rowPlayerInfo['nbExp'];

  $storyProgress = $rowPlayerInfo['storyProgress'];

  if ($rowSpecialToken !== null && is_array($rowSpecialToken)) {
    $nbSummonToken = $rowSpecialToken['Qty'];
  } else {
    $nbSummonToken = 0;
  }
  
}else{
  $managerId = 0;
  $loginUsername = "";
  $nbCredit = 100;
  $nbToken = 0;
  $nbExp = 0;
  $nbSummonToken = 0;

  $storyProgress = 0;
}


$currentPage = basename($_SERVER['PHP_SELF'], ".php");

/*$connect = mysql_connect($host,$user,$passwd);
mysql_connect($host,$user,$passwd) or die("erreur de connexion au serveur $host");
mysql_select_db($bdd) or die("erreur de connexion a la base de donnees");*/

$getGuildCheck = "SELECT g.guild_ID, g.Name, g.Descr, g.guildLvl, g.guildExp, g.guildLeader_ID
          FROM guild g
          LEFT JOIN guildjctmanager gjm ON gjm.guild_ID = g.guild_ID
          WHERE g.active = 1 AND gjm.spiritmanager_ID = '$managerId' 
          ";
$resultGuildCheck = mysqli_query($connect, $getGuildCheck);

?>

<script>
  // Click outside any popup (on its dark backdrop) closes it. "alert" popups need an action (e.g. Continue), so they stay.
  document.addEventListener("click", function(e){
    var w = e.target;
    if (w.classList && w.classList.contains("ctnFxdWindow") && !w.classList.contains("alert")) w.style.display = "none";
  });
</script>

<!-- Secondary menu ------------- -->
<?php $playerLv = playerLevelInfo($nbExp); $playerLvPct = (int)round(100 * $playerLv['exp'] / max(1, $playerLv['need'])); ?>
<div class="subMenu" id="subMenu">
  <?php if ($managerId > 0){ ?>
    <span class="subMenuUser">
      <?php if (!empty($_SESSION["MainCardId"]) && $_SESSION["MainCardId"] > 0){ ?>
        <div class="cardItem cardAvatar mini" style="background-image: url(DATA/CARD/<?= (int)$_SESSION["MainCardId"]; ?>_tn.jpg);"></div>
      <?php } ?>
      <span class="playerName"><?= htmlspecialchars($loginUsername); ?></span>
      <span class="playerLv" title="Player level">LV <b id="playerLvNum"><?= (int)$playerLv['level']; ?></b></span>
      <span class="playerXp" title="Exp <?= (int)$playerLv['exp']; ?> / <?= (int)$playerLv['need']; ?> to next level">
        <span class="playerXpFill" id="playerXpFill" style="width: <?= $playerLvPct; ?>%"></span>
      </span>
    </span>
    <script>
      /* The XP bar starts where it was on the last page and slides to the current exp (full, then reset, on a level up) */
      (function(){
        var fill = document.getElementById("playerXpFill"), now = {lv: <?= (int)$playerLv['level']; ?>, pct: <?= $playerLvPct; ?>, id: <?= (int)$managerId; ?>}, old = null;
        try { old = JSON.parse(localStorage.getItem("ugsXp")); } catch (e) {}
        try { localStorage.setItem("ugsXp", JSON.stringify(now)); } catch (e) {}
        if (!fill || !old || old.id !== now.id || (old.lv === now.lv && old.pct === now.pct) || old.lv > now.lv) return;
        var levelUp = old.lv < now.lv;
        fill.style.transition = "none";
        fill.style.width = old.pct + "%";
        fill.offsetWidth;
        fill.style.transition = "";
        setTimeout(function(){
          fill.classList.add("gain");
          fill.style.width = (levelUp ? 100 : now.pct) + "%";
          if (levelUp) {
            setTimeout(function(){
              fill.style.transition = "none"; fill.style.width = "0%"; fill.offsetWidth; fill.style.transition = "";
              fill.style.width = now.pct + "%";
              document.getElementById("subMenu").classList.add("levelUp");
              setTimeout(function(){ document.getElementById("subMenu").classList.remove("levelUp"); }, 1800);
            }, 700);
          }
          setTimeout(function(){ fill.classList.remove("gain"); }, 1400);
        }, 350);
      })();
    </script>
  <?php }else{ ?>
    <a href="javascript:;" id="btLogin">Log in</a>
    <a href="javascript:;">Sign up</a>
  <?php } ?>
</div>
<script>
  /* Compact secondary menu once the page is scrolled */
  (function(){
    var bar = document.getElementById("subMenu");
    function check(){ bar.classList.toggle("compact", window.scrollY > 40); }
    window.addEventListener("scroll", check, {passive: true}); check();
  })();
</script>

<?php if ($managerId <= 0){
  $loginError = $_SESSION["loginError"] ?? '';
  unset($_SESSION["loginError"]);
?>
<!-- Login popup (guests) -->
<div class="ctnFxdWindow <?= ($loginError != '') ? 'alertX' : ''; ?>" id="ctnLogin">
  <div class="ctnCardDetail boxAlert">
    <button type="button" class="close-btn">&times;</button>
    <h3 class="popupTitle">Log in</h3>

    <form action="" method="post" class="formStyle loginForm">
      <input type="hidden" name="sentLogin" value="1">
      <input type="text" name="loginUuid" id="loginUuid" placeholder="Your unique ID" maxlength="64" autocomplete="off" spellcheck="false" required>
      <?php if ($loginError != ''){ ?><p class="loginError"><?= htmlspecialchars($loginError); ?></p><?php } ?>
      <button type="submit" class="button1 small">Log in</button>
    </form>
  </div>
</div>

<script>
  (function(){
    var win = document.getElementById("ctnLogin"), bt = document.getElementById("btLogin");
    if (!win || !bt) return;
    function openLogin(){ win.style.display = "block"; document.getElementById("loginUuid").focus(); }
    function closeLogin(){ win.style.display = "none"; }
    bt.addEventListener("click", openLogin);
    win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn")) closeLogin(); });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") closeLogin(); });
  })();
</script>
<?php } ?>

<?php $codexOpen = codexUnlocked($connect, $managerId ?? 0, $storyProgress); ?>
<!-- Menu ------------- -->
<div class="mainMenu">
  <?php if ($storyProgress >= 1){ ?>
    <a href="<?= ($liveSetting == 0) ? 'indexLive.php' : 'https://burarriagalaxy.ca'; ?>" class="button1 <?= ($currentPage == 'index' || $currentPage == 'indexLive') ? 'active' : ''; ?>">Home</a>
  <?php } ?>
  <a href="story.php" class="button1 <?= ($storyProgress == 0) ? 'notif' : ''; ?> <?= ($currentPage == 'story') ? 'active' : ''; ?>">Story</a>

  <?php if ($storyProgress >= 1){ ?>
    <a href="battle.php" class="button1 <?= ($currentPage == 'battle') ? 'active' : ''; ?>">Battle</a>
    <a href="rankings.php" class="button1 <?= ($currentPage == 'rankings') ? 'active' : ''; ?> <?= ($nbToken > 0) ? 'notif' : ' ttt'; ?>">Rankings</a>
    <a href="spiritGmap.php" class="button1 <?= ($currentPage == 'spiritGmap') ? 'active' : ''; ?>">Galaxy Map</a>
  <?php } ?>

  <?php if ($codexOpen){ ?>
    <a href="codex.php" class="button1 <?= ($currentPage == 'codex') ? 'active' : ''; ?>">Codex</a>
  <?php } ?>

  <?php if (isset($resultGuildCheck) && $resultGuildCheck->num_rows > 0){ ?>
    <a href="guild.php" class="button1 <?= ($currentPage == 'guild') ? 'active' : ''; ?>">Guild</a>
  <?php } ?>
  <!--<a href="javascript:;" class="button1">Characters</a> -->

  <div class="datetime-seg">
    <div class="dt-time" id="dtTime">00:00</div>
    <div class="dt-date" id="dtDate">53-3-03-01</div>
  </div>
</div>

<?php
  /* Drawer (Summon + Loot boxes) on every page. Own scope so its variables never leak into the page. */
  if ($managerId > 0 && $storyProgress >= 1){
    (function() use ($connect, $managerId, $RarityArray) {
      require __DIR__.'/drawer.php';
    })();
  }
?>

<?php
  /* Small toast (e.g. skill exp gained): set $_SESSION["toast"] before a redirect, it is shown once on the next page */
  if (!empty($_SESSION["toast"])){
    echo '<div id="toast" class="toast" role="status">'.htmlspecialchars($_SESSION["toast"]).'</div>
          <script>
            (function(){
              var t = document.getElementById("toast");
              requestAnimationFrame(function(){ t.classList.add("show"); });
              setTimeout(function(){ t.classList.remove("show"); }, 4000);
              t.addEventListener("click", function(){ t.classList.remove("show"); });
            })();
          </script>';
    unset($_SESSION["toast"]);
  }
?>
