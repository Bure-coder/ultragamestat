<?php
/* Shared functions, constants and lookup tables of the game.
   Required once by module/header.php (global scope, so the lookup arrays stay plain globals).
   Covers: roles, levels and power, tokens, player exp / credits / skills, story, codex, rankings and NPC upgrades. */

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

// Small coloured note for a part of a page that only admins see (outside the Admin page), so it is clear it is not for players yet
function adminTag() { return ' <span class="adminOnlyTag">(Admin only)</span>'; }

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

define('TOKEN_SURVEY', 3);       // Survey activities, refills over time
define('TOKEN_BATTLESPIRIT', 6); // Battle Spirits ranking category, refills over time
define('TOKEN_CTOKEN', 7);       // Classified ranking category, refills over time
define('TOKEN_REQUEST', 8);      // Request ranking category, refills over time

define('TOKEN_BATTLECARD', 9);   // BattleCard battles, refills over time
define('TOKEN_UNDERSTATION', 10); // UnderStation runs, refills over time (module/underDungeon.php)
define('TOKEN_RAID', 11);         // Guild raid fights, refills over time (module/guildRaid.php)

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

// Summon types (sql/summon_types.sql): rows of galaxysummontype, or the old single summon when the table is missing
function summonTypes($connect, $onlyId = 0) {
  $types = [];
  $r = @mysqli_query($connect, "SELECT * FROM galaxysummontype
                                WHERE active = 1".($onlyId > 0 ? " AND galaxySummonType_ID = ".(int)$onlyId : "")." ORDER BY lstOrder, galaxySummonType_ID");
  while ($r && ($t = mysqli_fetch_assoc($r))) { $t['tokenCost'] = max(1, (int)$t['tokenCost']); $types[] = $t; }
  if (!$r && ($onlyId <= 1)) { $types[] = ['galaxySummonType_ID' => 1, 'Name' => 'Battle Cards', 'galaxytokentype_ID' => 5, 'tokenCost' => 1]; }
  return $types;
}

// The cards a summon type can give: active cards, limited to the type's faction and class when it has them
function summonPoolWhere($connect, $type) {
  $w = "gc.Active = 1";
  if ((int)($type['galaxyFaction_ID'] ?? 0) > 0) { $w .= " AND gc.galaxyFaction_ID = ".(int)$type['galaxyFaction_ID']; }
  $class = trim((string)($type['className'] ?? ''));
  if ($class !== '') { $w .= " AND gc.className = '".mysqli_real_escape_string($connect, $class)."'"; }
  return $w;
}

// Rarity odds of a summon type: [rarity => percent], from its own weights ("5=3,4=10,3=20,2=30,1=37", empty = the default
// weights), only for the rarities that exist in its card pool, so every summon gives a card
function summonOdds($connect, $type) {
  $weights = [];
  foreach (explode(',', (string)($type['rarityWeights'] ?? '')) as $part) {
    $kv = explode('=', $part);
    if (count($kv) == 2 && (int)$kv[1] > 0 && isset(RARITY_WEIGHTS[(string)(int)$kv[0]])) { $weights[(int)$kv[0]] = (int)$kv[1]; }
  }
  if (!$weights) { foreach (RARITY_WEIGHTS as $r => $w) { $weights[(int)$r] = $w; } }
  $have = [];
  $res = mysqli_query($connect, "SELECT DISTINCT gc.tierLevel FROM galaxycard gc WHERE ".summonPoolWhere($connect, $type));
  while ($res && ($t = mysqli_fetch_assoc($res))) { $have[(int)$t['tierLevel']] = true; }
  $weights = array_intersect_key($weights, $have);
  $total = array_sum($weights);
  $odds = [];
  foreach ($weights as $r => $w) { $odds[$r] = round(100 * $w / $total, 1); }
  krsort($odds);
  return $odds;
}

// Picks the card of a summon: [galaxycard_ID, cardName, tierLevel], or null when the pool is empty
function summonPick($connect, $type) {
  $odds = summonOdds($connect, $type);
  if (!$odds) { return null; }
  $roll = mt_rand(1, 1000) / 10; $cum = 0; $rarity = array_key_first($odds);
  foreach ($odds as $r => $p) { $cum += $p; if ($roll <= $cum) { $rarity = $r; break; } }
  $res = mysqli_query($connect, "SELECT gc.galaxycard_ID, gc.cardName, gc.tierLevel FROM galaxycard gc WHERE ".summonPoolWhere($connect, $type)." AND gc.tierLevel = ".(int)$rarity." ORDER BY RAND() LIMIT 1");
  return $res ? (mysqli_fetch_assoc($res) ?: null) : null;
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
    10 => ['UnderStation Tokens', 'tArena'],
    11 => ['Raid Tokens',         'tArena'],
  ];
  return $styles[(int)$tokenTypeId] ?? ['Tokens', ''];
}

// One-line label of a token type (the list on the profile)
function tokenShortName($tokenTypeId, $fullName = '') {
  $short = [2 => 'Arena', 5 => 'Summon', 3 => 'Survey', 6 => 'Battle Spirits', 7 => 'C-Rank', 8 => 'Request', 9 => 'BattleCard', 10 => 'UnderStation', 11 => 'Raid'];
  if (isset($short[(int)$tokenTypeId])) { return $short[(int)$tokenTypeId]; }
  $name = trim(preg_replace('/\s+tokens?$/i', '', (string)$fullName));
  return $name !== '' ? $name : 'Tokens';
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

// Special tokens that refill by themselves (1 token every nbHour hours, up to qtyMax). The hours are the nbHour of the token's
// loot box row, which stays hidden in the drawer and is only the setting (see sql/auto_tokens.sql).
function autoTokenTypes() {
  return [TOKEN_ARENA, TOKEN_BATTLECARD, TOKEN_SURVEY, TOKEN_BATTLESPIRIT, TOKEN_CTOKEN, TOKEN_REQUEST];
}

// Refills every automatic token of the player; returns [tokenTypeId => ['qty', 'max', 'next']]
function regenAutoTokens($connect, $managerId) {
  $info = [];
  foreach (autoTokenTypes() as $typeId) {
    $info[$typeId] = regenTokens($connect, $managerId, $typeId, tokenRefillHours($connect, $typeId));
  }
  return $info;
}

function arenaTokenHours($connect) { return tokenRefillHours($connect, TOKEN_ARENA); }

// Adds the tokens earned since the last refill (up to qtyMax) and returns ['qty', 'max', 'next' => seconds to the next token].
// While the player is full the clock waits: it restarts when a token is spent (see spendToken()).
function regenTokens($connect, $managerId, $tokenTypeId, $hours, $startMax = 10) {
  $managerId = (int)$managerId;
  $tokenTypeId = (int)$tokenTypeId;
  $period = max(1, (int)$hours) * 3600;

  $result = mysqli_query($connect, "SELECT Qty, qtyMax, TIMESTAMPDIFF(SECOND, DateLastClaim, NOW()) AS elapsed
                                    FROM gtokenjctmanager
                                    WHERE SpiritManager_ID = $managerId AND galaxytokentype_ID = $tokenTypeId LIMIT 1");
  $row = $result ? mysqli_fetch_assoc($result) : null;

  if (!$row) { // first time: start full
    mysqli_query($connect, "INSERT INTO gtokenjctmanager (galaxytokentype_ID, spiritmanager_ID, Qty, qtyMax, totalNb, DateLastClaim)
                            VALUES ($tokenTypeId, $managerId, $startMax, $startMax, 0, NOW())");
    return ['qty' => (int)$startMax, 'max' => (int)$startMax, 'next' => 0];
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


    // spending from full restarts the refill clock (same rule as spendToken)
    $queryUpdateToken = "UPDATE gtokenjctmanager SET DateLastClaim = IF(Qty >= qtyMax, NOW(), DateLastClaim), Qty = $newSToken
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

// Codex sections the player has opened: Cards come with the Codex itself, Lore and Factions with their first shard
// (a lore entry of the Factions category, or one linked to a faction, is a faction shard; any other lore entry is a lore shard).
function codexShardKinds($connect, $managerId) {
  static $hasFactionCol = null;
  if ($hasFactionCol === null) {
    $r = mysqli_query($connect, "SHOW COLUMNS FROM galaxylore LIKE 'galaxyfaction_ID'");
    $hasFactionCol = ($r && mysqli_num_rows($r) > 0);
  }
  $factionCond = "gl.galaxylorecat_ID = 5".($hasFactionCol ? " OR gl.galaxyfaction_ID > 0" : "");
  $kinds = ['lore' => false, 'faction' => false];
  $result = mysqli_query($connect, "SELECT MAX(($factionCond)) AS isFaction
                                    FROM glorejctmanager gjm
                                    INNER JOIN galaxylore gl ON gl.galaxylore_ID = gjm.galaxylore_ID AND gl.Active = 1
                                    WHERE gjm.spiritmanager_ID = ".(int)$managerId." AND gjm.NbShard > 0
                                    GROUP BY (($factionCond))");
  while ($result && ($row = mysqli_fetch_assoc($result))) { $kinds[$row['isFaction'] ? 'faction' : 'lore'] = true; }
  return $kinds;
}

// Give lore shards to the player (the story does it for a choice). Returns ['title', 'kind' => 'Lore'|'Factions'] or null when the entry does not exist.
function giveLoreShards($connect, $managerId, $loreId, $nbShard = 1) {
  $managerId = (int)$managerId; $loreId = (int)$loreId; $nbShard = max(1, (int)$nbShard);
  $result = mysqli_query($connect, "SELECT galaxylore_ID, galaxylorecat_ID, Title FROM galaxylore WHERE galaxylore_ID = $loreId AND Active = 1");
  $lore = $result ? mysqli_fetch_assoc($result) : null;
  if (!$lore) { return null; }

  mysqli_query($connect, "UPDATE glorejctmanager SET NbShard = NbShard + $nbShard WHERE spiritmanager_ID = $managerId AND galaxylore_ID = $loreId");
  if (mysqli_affected_rows($connect) < 1) {
    mysqli_query($connect, "INSERT INTO glorejctmanager (`galaxylore_ID`, `spiritmanager_ID`, `NbShard`) VALUES ($loreId, $managerId, $nbShard)");
  }
  $isFaction = ((int)$lore['galaxylorecat_ID'] == 5);
  $r = mysqli_query($connect, "SHOW COLUMNS FROM galaxylore LIKE 'galaxyfaction_ID'");
  if (!$isFaction && $r && mysqli_num_rows($r) > 0) {
    $rf = mysqli_query($connect, "SELECT galaxyfaction_ID FROM galaxylore WHERE galaxylore_ID = $loreId");
    $rowF = $rf ? mysqli_fetch_assoc($rf) : null;
    $isFaction = ($rowF && (int)$rowF['galaxyfaction_ID'] > 0);
  }
  return ['title' => $lore['Title'], 'kind' => $isFaction ? 'Factions' : 'Lore'];
}

// Survey Quest rewards, by activity step (tier): credits, general tokens and random lore shards (never faction shards)
const SURVEY_QUEST_REWARDS = [1 => ['credits' => 100, 'tokens' => 5, 'lore' => 1], 2 => ['credits' => 200, 'tokens' => 8, 'lore' => 2]];

// Gives the reward of a step the player just completed; returns the lines of the result window [[label, value], ...] (empty when the step has no reward)
function surveyQuestReward($connect, $managerId, $stepId) {
  $managerId = (int)$managerId;
  if (!isset(SURVEY_QUEST_REWARDS[(int)$stepId])) { return []; }
  $rw = SURVEY_QUEST_REWARDS[(int)$stepId];
  mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + ".(int)$rw['credits'].", nbToken = nbToken + ".(int)$rw['tokens']." WHERE SpiritManager_ID = $managerId");
  $lines = [['Credits', '+'.$rw['credits']], ['Tokens', '+'.$rw['tokens']]];
  $r = mysqli_query($connect, "SHOW COLUMNS FROM galaxylore LIKE 'galaxyfaction_ID'");
  $noFaction = ($r && mysqli_num_rows($r) > 0) ? " AND galaxyfaction_ID = 0" : "";
  for ($i = 0; $i < (int)$rw['lore']; $i++) {
    $r = mysqli_query($connect, "SELECT galaxylore_ID FROM galaxylore WHERE Active = 1 AND galaxylorecat_ID <> 5$noFaction ORDER BY RAND() LIMIT 1");
    $row = $r ? mysqli_fetch_assoc($r) : null;
    $given = $row ? giveLoreShards($connect, $managerId, (int)$row['galaxylore_ID'], 1) : null;
    if ($given) { $lines[] = ['Lore shard', $given['title']]; }
  }
  return $lines;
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

// Dice (module/dice.js) /////////////////////////////////////////////////////////
// Server side roll: use this value for the outcome and show it with UgsDice.roll(element, value)
function rollDie($sides = 6) {
  return random_int(1, max(2, (int)$sides));
}

// Markup of a 3D D6 with its button and result text. Not used by any page yet.
//   echo diceRoller('doorDice', 'Roll D6');
//   then, once the server gave the value:  UgsDice.roll('doorDice', value, function(v){ ... });
// Pass $button = false for a die without button (roll it from your own code).
function diceRoller($id, $label = 'Roll D6', $button = true) {
  static $scriptPrinted = false;
  $id = htmlspecialchars($id, ENT_QUOTES);
  $cube = '<span class="diceScene"><span class="diceCube">'
        . '<span class="face f1"></span><span class="face f2"></span><span class="face f3"></span>'
        . '<span class="face f4"></span><span class="face f5"></span><span class="face f6"></span></span></span>';
  $html = '<div class="diceWrap" id="'.$id.'">'
        . ($button ? '<button type="button" class="diceBtn">'.$cube.htmlspecialchars($label).'</button>' : $cube)
        . '<span class="diceResult">&mdash;</span></div>';
  if (!$scriptPrinted) {
    $html .= '<script src="module/dice.js"></script>';
    $scriptPrinted = true;
  }
  return $html;
}

// The arrow between two values (e.g. 3 -> 4): an SVG that takes the text colour, instead of the tiny text arrow
function arrowSvg() {
  return '<svg class="arrowIco" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12h17M13 5.5l7 6.5-7 6.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="square" stroke-linejoin="miter"/></svg>';
}

// Site menu and footer ///////////////////////////////////////////////////////
const GAME_VERSION = 'Alpha 0.5';
const GUILD_STORY_PROGRESS = 3;   // story progress at which the Guild page opens for players that have no guild yet

// Story progress (spiritmanager.storyProgress) at which each page opens in the menu. Home opens with the origin (progress 1);
// the Codex opens with the first card or lore shard (see codexUnlocked()); Battle, Rankings and the Galaxy Map open in later chapters.
const HOME_STORY_PROGRESS = 1;
const BATTLE_STORY_PROGRESS = 3;
const RANKINGS_STORY_PROGRESS = 3;
const MAP_STORY_PROGRESS = 3;
const HERO_BATTLE_STORY_PROGRESS = 4;   // Hero Battle (a tab of Battle) stays dimmed until a later chapter

const HERO_BATTLE_MIN_HEROES = 3;   // heroes (My Characters) a player needs to play Hero Battle and the UnderStation
const GUILD_RAID_MIN_HEROES = 1;    // heroes a player needs to fight a guild raid boss

// Number of heroes a player owns (My Characters)
function heroCount($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM gherojctmanager hjm INNER JOIN ghero gh ON gh.ghero_ID = hjm.ghero_ID WHERE hjm.spiritmanager_ID = ".(int)$managerId);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return (int)($row['n'] ?? 0);
}

// Survey Quest Tier 1 completed: opens the other activities, the Guild page and Hero Battle
function surveyQuestDone($connect, $managerId) {
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM gactivityjctmanager WHERE SpiritManager_ID = ".(int)$managerId." AND galaxyactivitystep_ID = 1 AND complete = 1");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return (int)($row['n'] ?? 0) > 0;
}
const ACTIVITIES_STORY_PROGRESS = 3;   // the story Activities list (they are played in Rankings)

// Main Plaza areas (spiritmanager.stationAreas, sql/station_areas.sql): bits 1/2/4 = Arena / Archives / Drone Center visited,
// bits 8/16/32 = the tutorial popup of that area was shown. Without the column nothing is unlocked.
const AREA_ARENA = 1;
const AREA_ARCHIVES = 2;
const AREA_DRONE = 4;
const AREA_SURVEYQUEST = 1024;   // the Stats Master gave the Survey Quest (Story > Activities opens with it, tutorial bit 8192)
const AREA_RANKINGS = 512;   // set when the player picks a specialty with the Stats Master: opens Rankings (tutorial bit 4096, guide bit 32768)
const AREA_CLOCKDONE = 65536;   // the "Standard Time" chapter (galaxystorycat.unlockQuest = 1) was finished

// Chapters that open after the Survey Quest without moving storyProgress (galaxystorycat.unlockQuest = 1, 2, 3 ... = their order, sql/clock_chapter.sql).
// Chapter n opens when the Survey Quest is done and chapter n-1 is finished; finishing it sets bit (AREA_CLOCKDONE << (n - 1)) of stationAreas.
function questChapterList($connect) {
  static $list = null;
  if ($list === null) {
    $list = [];
    try {
      $r = mysqli_query($connect, "SELECT galaxystoryCat_ID, Title, unlockQuest FROM galaxystorycat WHERE active = 1 AND unlockQuest > 0 ORDER BY unlockQuest, galaxystoryCat_ID");
      while ($r && ($row = mysqli_fetch_assoc($r))) { $list[] = ['cat' => (int)$row['galaxystoryCat_ID'], 'title' => $row['Title'], 'order' => (int)$row['unlockQuest']]; }
    } catch (mysqli_sql_exception $e) { }
  }
  return $list;
}

function questChapterBit($connect, $catId) {
  foreach (questChapterList($connect) as $c) { if ($c['cat'] == (int)$catId) { return AREA_CLOCKDONE << ($c['order'] - 1); } }
  return 0;
}

// The chapter that ends the story content of this version (galaxystorycat.Title): finishing it moves the clock to 08:00 the next morning.
const STORY_END_TITLE = 'The End of Act 1';

// A quest chapter was finished: remember it (and apply what that chapter does when it ends).
function questChapterFinish($connect, $managerId, $catId) {
  stationAreaAdd($connect, $managerId, questChapterBit($connect, $catId));
  foreach (questChapterList($connect) as $c) {
    if ($c['cat'] == (int)$catId && $c['title'] === STORY_END_TITLE) { starNextMorning($connect, $managerId); }
  }
}

// Free Roam (story.php?roam=1): once the last chapter (STORY_END_TITLE) is finished, the player can walk the Main Plaza again.
function freeRoamOpen($connect, $managerId) {
  foreach (questChapters($connect, $managerId) as $c) { if ($c['title'] === STORY_END_TITLE && $c['done']) { return true; } }
  return false;
}

// For this player: the chapters above that are open, [cat => ['title' =>, 'order' =>, 'done' => bool]], in order.
function questChapters($connect, $managerId) {
  $out = [];
  if ((int)$managerId <= 0 || !questChapterList($connect) || !surveyQuestDone($connect, $managerId)) { return $out; }
  $areas = stationAreas($connect, $managerId);
  $prevDone = true;
  foreach (questChapterList($connect) as $c) {
    if (!$prevDone) { break; }
    $done = (bool)($areas & (AREA_CLOCKDONE << ($c['order'] - 1)));
    $out[$c['cat']] = ['title' => $c['title'], 'order' => $c['order'], 'done' => $done];
    $prevDone = $done;
  }
  return $out;
}

// The chapter above the player can play now (open, not finished yet), else 0.
function questChapterLive($connect, $managerId) {
  foreach (questChapters($connect, $managerId) as $cat => $c) { if (!$c['done']) { return $cat; } }
  return 0;
}

// Is there an unfinished story chapter to play (the main chapter of the player's step, or an open Survey Quest chapter)? Same rule as story.php ($hasLive): used for the dot on the Story button.
function storyHasLiveChapter($connect, $managerId, $progress) {
  if ((int)$managerId <= 0) { return false; }
  if (questChapterLive($connect, $managerId) > 0) { return true; }
  $questCatIds = array_map(function($c){ return (int)$c['cat']; }, questChapterList($connect));
  $notQuest = $questCatIds ? " AND galaxystoryCat_ID NOT IN (".implode(',', $questCatIds).")" : "";
  $r = mysqli_query($connect, "SELECT MAX(galaxystoryCat_ID) AS catId FROM galaxystory WHERE Active = 1 AND Tier = ".(int)$progress.$notQuest);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return !empty($row['catId']);
}

// Star Date (Standard Space Calendar): 25 hours of 60 minutes per day, 30 days per month, 12 months per year, 1000 years per millennium.
// spiritmanager.starDate = minutes since Star Date 00-0-01-01 00:00 (sql/clock_chapter.sql). New players start at STAR_START.
const STAR_DAY_MINUTES = 1500;
const STAR_START = 28621710000;   // 53-3-03-01 00:00

function starDateParts($minutes) {
  $minutes = max(0, (int)$minutes);
  $day = intdiv($minutes, STAR_DAY_MINUTES);
  $inDay = $minutes % STAR_DAY_MINUTES;
  $months = intdiv($day, 30);
  $years = intdiv($months, 12);
  return ['millennium' => intdiv($years, 1000), 'year' => $years % 1000, 'month' => $months % 12 + 1, 'day' => $day % 30 + 1,
          'hour' => intdiv($inDay, 60), 'minute' => $inDay % 60];
}

function starDateFormat($minutes) {
  $d = starDateParts($minutes);
  return ['time' => sprintf('%02d:%02d', $d['hour'], $d['minute']),
          'date' => $d['millennium'].'-'.$d['year'].'-'.sprintf('%02d', $d['month']).'-'.sprintf('%02d', $d['day'])];
}

// Star time between two star dates in words ("1 year 2 months 5 days"), "Today" when less than one day passed.
function starElapsedText($fromMinutes, $toMinutes) {
  $days = intdiv(max(0, (int)$toMinutes - (int)$fromMinutes), STAR_DAY_MINUTES);
  $months = intdiv($days, 30); $years = intdiv($months, 12);
  $parts = [];
  if ($years > 0) { $parts[] = $years.' year'.($years == 1 ? '' : 's'); }
  if ($months % 12 > 0) { $parts[] = ($months % 12).' month'.($months % 12 == 1 ? '' : 's'); }
  if ($days % 30 > 0 || !$parts) { $parts[] = ($days % 30).' day'.($days % 30 == 1 ? '' : 's'); }
  return $days == 0 ? 'Today' : implode(' ', $parts).' ago';
}

function starDate($connect, $managerId) {
  if ((int)$managerId <= 0) { return STAR_START; }
  try {
    $r = mysqli_query($connect, "SELECT starDate FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
    $row = $r ? mysqli_fetch_assoc($r) : null;
    return $row ? (int)$row['starDate'] : STAR_START;
  } catch (mysqli_sql_exception $e) { return STAR_START; }
}

// The clock jumps to 08:00 of the next day (the night passes).
function starNextMorning($connect, $managerId) {
  $now = starDate($connect, $managerId);
  $next = (intdiv($now, STAR_DAY_MINUTES) + 1) * STAR_DAY_MINUTES + 8 * 60;
  try { mysqli_query($connect, "UPDATE spiritmanager SET starDate = $next WHERE SpiritManager_ID = ".(int)$managerId); }
  catch (mysqli_sql_exception $e) { }
}

// Move the player's clock forward (actions that take time call this).
function starAdvance($connect, $managerId, $minutes) {
  if ((int)$minutes <= 0) { return; }
  try { mysqli_query($connect, "UPDATE spiritmanager SET starDate = starDate + ".(int)$minutes." WHERE SpiritManager_ID = ".(int)$managerId); }
  catch (mysqli_sql_exception $e) { }
}
const AREA_TUTORIAL_SHIFT = 8;   // tutorial bit = area bit * 8

function stationAreas($connect, $managerId) {
  try {
    $r = mysqli_query($connect, "SELECT stationAreas FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
    $row = $r ? mysqli_fetch_assoc($r) : null;
    return (int)($row['stationAreas'] ?? 0);
  } catch (mysqli_sql_exception $e) { return 0; }
}

function stationAreaAdd($connect, $managerId, $bits) {
  try { mysqli_query($connect, "UPDATE spiritmanager SET stationAreas = stationAreas | ".(int)$bits." WHERE SpiritManager_ID = ".(int)$managerId); }
  catch (mysqli_sql_exception $e) { }
}

// Stats Master (sql/stats_master.sql): the specialty picked in the Main Plaza: [specialty => [name, ranking category, title of the starter survey]]
const STATS_SPECIALTIES = [1 => ['Gaming', 4, 'Video Game Genres'], 2 => ['Vids', 12, 'Favorite Movie / TV Genre'], 3 => ['Music', 6, 'Best Synthwave Song']];

// Topics the Stats Master teaches: [id => [name, ranking category]]; the id is also the bit of spiritmanager.statsCats. 1-3 are the specialties.
const STATS_TOPICS = [1 => ['Gaming', 4], 2 => ['Vids', 12], 3 => ['Music', 6], 4 => ['Best of the Year', 5], 5 => ['Requests', 2], 6 => ['Battle Spirits', 7]];

function statsCatsMask($connect, $managerId) {
  try {
    $r = mysqli_query($connect, "SELECT statsCats FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
    $row = $r ? mysqli_fetch_assoc($r) : null;
    return (int)($row['statsCats'] ?? 0);
  } catch (mysqli_sql_exception $e) { return 0; }
}

function statsSpecialty($connect, $managerId) {
  try {
    $r = mysqli_query($connect, "SELECT statsSpecialty FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
    $row = $r ? mysqli_fetch_assoc($r) : null;
    return (int)($row['statsSpecialty'] ?? 0);
  } catch (mysqli_sql_exception $e) { return 0; }
}

// Rankings for a player that came in through the Stats Master (null = no restriction: admins, and players of the older story steps):
// ['cat' => the one category shown, 'survey' => the starter survey, 'open' => the starter survey was supported, so the whole category is shown]
// Did the player support a choice of their specialty's starter survey?
function statsStarterDone($connect, $managerId, $spec) {
  if (!isset(STATS_SPECIALTIES[(int)$spec])) { return false; }
  $title = mysqli_real_escape_string($connect, STATS_SPECIALTIES[(int)$spec][2]);
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM galaxysurveysupport gss INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                               INNER JOIN survey s ON s.survey_ID = sc.survey_ID
                               WHERE gss.spiritmanager_ID = ".(int)$managerId." AND s.surveyCat_ID = ".(int)STATS_SPECIALTIES[(int)$spec][1]." AND s.Title = '$title'");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return ((int)($row['n'] ?? 0) > 0);
}

function statsRankingsView($connect, $managerId, $storyProgress) {
  $spec = statsSpecialty($connect, $managerId);
  if ($spec <= 0 || isAdmin() || (int)$storyProgress >= RANKINGS_STORY_PROGRESS || !isset(STATS_SPECIALTIES[$spec])) { return null; }
  list($name, $cat, $title) = STATS_SPECIALTIES[$spec];
  $r = mysqli_query($connect, "SELECT survey_ID FROM survey WHERE active = 1 AND surveyCat_ID = $cat AND Title = '".mysqli_real_escape_string($connect, $title)."' ORDER BY survey_ID LIMIT 1");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  $survey = (int)($row['survey_ID'] ?? 0);
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM galaxysurveysupport gss INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                               WHERE gss.spiritmanager_ID = ".(int)$managerId." AND sc.survey_ID = $survey");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  $cats = [$cat];
  $mask = statsCatsMask($connect, $managerId);
  foreach (STATS_TOPICS as $bit => $topic) { if (($mask & (1 << ($bit - 1))) && !in_array($topic[1], $cats)) { $cats[] = $topic[1]; } }
  return ['cat' => $cat, 'cats' => $cats, 'survey' => $survey, 'open' => ((int)($row['n'] ?? 0) > 0), 'name' => $name];
}

// Guided tutorial of an area (module/guide.js): after the tutorial popup it highlights the next thing to press, step by step. The steps are worked
// out by the page from what is on screen. The "guide done" bit of an area is areaBit * AREA_GUIDE_SHIFT (64 / 128 / 256).
const AREA_GUIDE_SHIFT = 64;

function stationGuideActive($connect, $managerId, $areaBit) {
  $areas = stationAreas($connect, $managerId);
  if ((int)$managerId <= 0 || ($areas & ($areaBit * AREA_GUIDE_SHIFT))) { return false; }
  return (bool)($areas & $areaBit) || isAdmin();
}

// The guide is over (the player did the last step, or skipped it); $message is shown once as a toast on the next page
function stationGuideFinish($connect, $managerId, $areaBit, $message = '') {
  if (!stationGuideActive($connect, $managerId, $areaBit)) { return; }
  stationAreaAdd($connect, $managerId, $areaBit * AREA_GUIDE_SHIFT);
  if ($message !== '') { $_SESSION['toast'] = $message; }
}

// Prints the guide script of an area when its guide is still running. $stepsJs: the body of function($) { ... } returning
// {target: jQuery element, text: 'what to do'} for the next step (or {final: true} to end with a button), or null for nothing to show.
function stationGuide($connect, $managerId, $areaBit, $stepsJs) {
  if (!stationGuideActive($connect, $managerId, $areaBit)) { return; }
  echo '<script src="module/guide.js"></script><script>UGSGuide.start('.(int)$areaBit.', function($) {'.$stepsJs.'});</script>';
}

// First visit of an area: a short tutorial popup (steps = [[title, html], ...]). Shown once per player (the "seen" bit is saved
// when the popup is printed); admins see it until they have opened it once too. Call it where the page content is printed.
function stationTutorial($connect, $managerId, $areaBit, $title, $steps) {
  $areas = stationAreas($connect, $managerId);
  if ((int)$managerId <= 0 || ($areas & ($areaBit * AREA_TUTORIAL_SHIFT))) { return; }
  if (!($areas & $areaBit) && !isAdmin()) { return; }
  stationAreaAdd($connect, $managerId, $areaBit * AREA_TUTORIAL_SHIFT);
  $n = count($steps);
  echo '<div class="ctnFxdWindow" id="tutorialWin" style="display: block;"><div class="ctnCardDetail upgradeResult levelUpResult tutorialResult">'
     . '<button type="button" class="close-btn" aria-label="Close">&times;</button>'
     . '<div class="urLabel">'.htmlspecialchars($title).'</div>';
  foreach ($steps as $i => $st) {
    echo '<div class="tutStep" style="'.($i ? 'display:none;' : '').'"><b>'.htmlspecialchars($st[0]).'</b><p>'.$st[1].'</p></div>';
  }
  echo '<div class="tutDots">'.str_repeat('<i></i>', $n).'</div>'
     . '<div class="tutActions"><button type="button" class="button1 small tutBack" style="visibility:hidden;">Back</button>'
     . '<button type="button" class="button1 small tutNext">'.($n > 1 ? 'Next' : 'Got it').'</button></div></div></div>'
     . '<script>(function(){var w=document.getElementById("tutorialWin"),s=w.querySelectorAll(".tutStep"),d=w.querySelectorAll(".tutDots i"),n=s.length,i=0;'
     . 'function show(){for(var k=0;k<n;k++){s[k].style.display=k==i?"":"none";d[k].className=k==i?"on":"";}'
     . 'w.querySelector(".tutBack").style.visibility=i?"visible":"hidden";w.querySelector(".tutNext").textContent=(i==n-1)?"Got it":"Next";}'
     . 'function close(){w.style.display="none";}'
     . 'var mh=0;for(var k=0;k<n;k++){s[k].style.display="";mh=Math.max(mh,s[k].offsetHeight);}for(k=0;k<n;k++){s[k].style.minHeight=mh+"px";}show();'
     . 'w.addEventListener("click",function(e){if(e.target===w||e.target.closest(".close-btn")){close();}'
     . 'else if(e.target.closest(".tutNext")){if(i<n-1){i++;show();}else{close();}}else if(e.target.closest(".tutBack")&&i>0){i--;show();}});'
     . 'document.addEventListener("keydown",function(e){if(e.key==="Escape")close();});})();</script>';
}

// The page that is locked for the player is redirected to Home. $pageKey: the menu key of the page
function pageLocked($pageKey, $links) {
  if (!in_array($pageKey, ['battle', 'rankings', 'map', 'codex'])) { return false; }
  foreach ($links as $l) { if ($l[0] == $pageKey) { return false; } }
  return true;
}

// The main menu links, shared by the menu bar and the footer (module/header.php, module/footer.php): each link is
// [key, href, label, page names that make it the current page]. Only the links the player can use are returned
// ($showAll: admins see every page, so they can test the game at any story step).
function mainMenuLinks($storyProgress, $codexOpen, $hasGuild, $liveSetting, $showStats = false, $showAdmin = false, $showAll = false, $areas = 0) {   // $hasGuild: the Guild link is shown
  $p = (int)$storyProgress;
  $links = [];
  if ($showAll || $p >= HOME_STORY_PROGRESS) { $links[] = ['home', ($liveSetting == 0) ? 'indexLive.php' : 'https://burarriagalaxy.ca', 'Home', ['index', 'indexLive', 'galaxyProfile']]; }
  $links[] = ['story', 'story.php', 'Story', ['story']];
  if ($showAll || $p >= BATTLE_STORY_PROGRESS || ($areas & AREA_ARENA)) { $links[] = ['battle', 'battle.php', 'Battle', ['battle']]; }
  if ($showAll || $p >= RANKINGS_STORY_PROGRESS || ($areas & AREA_RANKINGS)) { $links[] = ['rankings', 'rankings.php', 'Rankings', ['rankings']]; }
  if ($showAll || $p >= MAP_STORY_PROGRESS || ($areas & AREA_DRONE)) { $links[] = ['map', 'galaxymap.php', 'Galaxy Map', ['galaxymap']]; }
  if ($codexOpen) { $links[] = ['codex', 'codex.php', 'Codex', ['codex']]; }
  if ($hasGuild) { $links[] = ['guild', 'guild.php', 'Guild', ['guild']]; }
  if ($showStats) { $links[] = ['stats', 'stats.php', 'Stats', ['stats']]; }   // super admin only
  if ($showAdmin) { $links[] = ['admin', 'admin.php', 'Admin', ['admin']]; }   // admins only, last
  return $links;
}

// Guilds /////////////////////////////////////////////////////////////////////
// Guilds matching the search words (each word must be in the name or the description), biggest first.
// Without words it lists the biggest guilds. Returns rows with guild_ID, Name, Descr, guildLvl, MemberCount.
function guildSearch($connect, $query, $limit = 20) {
  $where = '';
  $words = array_slice(array_filter(preg_split('/\s+/', trim((string)$query))), 0, 6);
  foreach ($words as $word) {
    $like = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $word);
    $like = mysqli_real_escape_string($connect, $like);
    $where .= " AND (g.Name LIKE '%$like%' OR g.Descr LIKE '%$like%')";
  }
  $rows = [];
  $result = mysqli_query($connect, "SELECT g.guild_ID, g.Name, g.Descr, g.guildLvl,
                                           (SELECT COUNT(*) FROM guildjctmanager gjm WHERE gjm.guild_ID = g.guild_ID) AS MemberCount
                                    FROM guild g WHERE g.active = 1 $where
                                    ORDER BY MemberCount DESC, g.Name LIMIT ".(int)$limit);
  while ($result && ($row = mysqli_fetch_assoc($result))) { $rows[] = $row; }
  return $rows;
}

// A player without guild joins a guild as a member (role 3). One query: a double click, or a player that is already in a
// guild, cannot create a second membership. Returns the guild name, or ['error' => text].
function guildJoin($connect, $managerId, $guildId) {
  $managerId = (int)$managerId; $guildId = (int)$guildId;
  $result = mysqli_query($connect, "SELECT Name FROM guild WHERE guild_ID = $guildId AND active = 1");
  $guild = $result ? mysqli_fetch_assoc($result) : null;
  if (!$guild) { return ['error' => 'This guild does not exist.']; }

  mysqli_query($connect, "INSERT INTO guildjctmanager (guild_ID, spiritmanager_ID, guildrole)
                          SELECT $guildId, $managerId, 3 FROM DUAL
                          WHERE NOT EXISTS (SELECT 1 FROM guildjctmanager WHERE spiritmanager_ID = $managerId)");
  if (mysqli_affected_rows($connect) < 1) { return ['error' => 'You are already in a guild.']; }
  return $guild['Name'];
}

/* Super admin tools of the guild page: choose the guild you look at, create a guild, invite a new player into it with a login link. */
function guildAdminCsrf() {
  if (empty($_SESSION['guildCsrf'])) { $_SESSION['guildCsrf'] = bin2hex(random_bytes(16)); }
  return $_SESSION['guildCsrf'];
}

// All active guilds: id, name, members
function guildAdminList($connect) {
  $list = [];
  $r = mysqli_query($connect, "SELECT g.guild_ID, g.Name, (SELECT COUNT(*) FROM guildjctmanager gj WHERE gj.guild_ID = g.guild_ID) AS members
                               FROM guild g WHERE g.active = 1 ORDER BY g.Name");
  while ($r && ($row = mysqli_fetch_assoc($r))) { $list[] = $row; }
  return $list;
}

// The guild id the super admin looks at (0 = their own guild)
function guildAdminView($connect) {
  if (!isSuperAdmin() || empty($_SESSION['guildView'])) { return 0; }
  $id = (int)$_SESSION['guildView'];
  $r = mysqli_query($connect, "SELECT 1 FROM guild WHERE guild_ID = $id AND active = 1");
  return ($r && mysqli_num_rows($r) > 0) ? $id : 0;
}

// Creates a guild. Returns the id, or ['error' => text]
function guildAdminCreate($connect, $name, $descr) {
  $name = trim(mb_substr(trim((string)$name), 0, 60)); $descr = trim(mb_substr((string)$descr, 0, 255));
  if ($name === '') { return ['error' => 'Give the guild a name.']; }
  $n = mysqli_real_escape_string($connect, $name); $d = mysqli_real_escape_string($connect, $descr);
  $r = mysqli_query($connect, "SELECT 1 FROM guild WHERE Name = '$n' AND active = 1");
  if ($r && mysqli_num_rows($r) > 0) { return ['error' => 'A guild with this name already exists.']; }
  mysqli_query($connect, "INSERT INTO guild (active, Name, Descr, guildLvl, guildExp, guildLeader_ID) VALUES (1, '$n', '$d', 1, 0, 0)");
  return mysqli_affected_rows($connect) > 0 ? (int)mysqli_insert_id($connect) : ['error' => 'Could not create the guild.'];
}

// A new player who is already in the guild. Returns ['id', 'uuid'] or ['error' => text]; the uuid is the login link
function guildAdminInvite($connect, $guildId, $playerName) {
  $guildId = (int)$guildId;
  $r = mysqli_query($connect, "SELECT 1 FROM guild WHERE guild_ID = $guildId AND active = 1");
  if (!$r || mysqli_num_rows($r) < 1) { return ['error' => 'This guild does not exist.']; }
  $name = mysqli_real_escape_string($connect, mb_substr(trim((string)$playerName), 0, 60) ?: 'New player');
  $uuid = bin2hex(random_bytes(8));
  $cols = [];
  $r = mysqli_query($connect, "SHOW COLUMNS FROM spiritmanager");
  while ($r && ($c = mysqli_fetch_assoc($r))) { $cols[strtolower($c['Field'])] = true; }
  $ins = ['ManagerName' => "'$name'", 'uuid' => "'$uuid'", 'mapColor' => "'".substr(bin2hex(random_bytes(3)), 0, 6)."'"];
  foreach (['PosX', 'PosY', 'DposX', 'DposY', 'droneDir'] as $c) { $ins[$c] = '0'; }
  foreach (array_keys($ins) as $c) { if (!isset($cols[strtolower($c)])) { unset($ins[$c]); } }
  mysqli_query($connect, "INSERT INTO spiritmanager (`".implode('`, `', array_keys($ins))."`) VALUES (".implode(', ', $ins).")");
  if (mysqli_affected_rows($connect) < 1) { return ['error' => 'Could not create the player.']; }
  $id = (int)mysqli_insert_id($connect);
  mysqli_query($connect, "INSERT INTO guildjctmanager (guild_ID, spiritmanager_ID, guildrole) VALUES ($guildId, $id, 3)");
  return ['id' => $id, 'uuid' => $uuid];
}

function guildInviteLink($uuid) {
  global $indexPage;
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
  return ($https ? 'https' : 'http').'://'.$host.$dir.'/'.($indexPage ?? 'index.php').'?uuid='.urlencode($uuid);
}

// Leaves the guild. A leader who leaves hands the guild to the member who joined first.
function guildLeave($connect, $managerId) {
  $managerId = (int)$managerId;
  $result = mysqli_query($connect, "SELECT gjm.guild_ID, gjm.guildrole, g.Name FROM guildjctmanager gjm
                                    LEFT JOIN guild g ON g.guild_ID = gjm.guild_ID WHERE gjm.spiritmanager_ID = $managerId LIMIT 1");
  $row = $result ? mysqli_fetch_assoc($result) : null;
  if (!$row) { return ['error' => 'You are not in a guild.']; }

  $guildId = (int)$row['guild_ID'];
  mysqli_query($connect, "DELETE FROM guildjctmanager WHERE spiritmanager_ID = $managerId AND guild_ID = $guildId");
  if (mysqli_affected_rows($connect) < 1) { return ['error' => 'You are not in a guild.']; }

  if ((int)$row['guildrole'] == 1) {
    mysqli_query($connect, "UPDATE guildjctmanager SET guildrole = 1 WHERE guild_ID = $guildId
                            AND NOT EXISTS (SELECT 1 FROM (SELECT guildjctmanager_ID FROM guildjctmanager WHERE guild_ID = $guildId AND guildrole = 1) x)
                            ORDER BY guildjctmanager_ID LIMIT 1");
  }
  return $row['Name'];
}

// Player energy ///////////////////////////////////////////////////////////////
// Energy refills 1 point every 5 minutes until full (spiritmanager.energyUpdated, sql/energy_regen.sql). It is only
// worked out when needed: regenEnergy() adds the points earned since the timer started and moves the timer forward by
// whole 5 minute steps. Call it before reading nbEnergy; spendEnergy() is the way to pay energy.
const ENERGY_MAX = 50;   // max energy of a player without his own maxEnergy (sql/energy_max.sql); players start with 50
const ENERGY_REGEN_SECONDS = 300;

function energyReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $result = mysqli_query($connect, "SHOW COLUMNS FROM spiritmanager LIKE 'energyUpdated'");
    $ready = ($result && mysqli_num_rows($result) > 0);
  }
  return $ready;
}

// The max energy of the player (spiritmanager.maxEnergy, sql/energy_max.sql), ENERGY_MAX before that column exists
function energyMaxReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $result = mysqli_query($connect, "SHOW COLUMNS FROM spiritmanager LIKE 'maxEnergy'");
    $ready = ($result && mysqli_num_rows($result) > 0);
  }
  return $ready;
}

function energyMax($connect, $managerId) {
  if (!energyMaxReady($connect)) { return ENERGY_MAX; }
  $result = mysqli_query($connect, "SELECT maxEnergy FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
  $row = $result ? mysqli_fetch_row($result) : null;
  return $row ? max(1, (int)$row[0]) : ENERGY_MAX;
}

// Max energy +1 per player level (spiritmanager.energyLevel, sql/energy_level.sql). The level comes from the total exp, so it is
// checked on every page view (before the energy is read): every level above the last paid one adds 1 to maxEnergy. A real level
// up also refills the energy and queues the level up popup. energyLevel NULL = never checked: the levels the player already has
// are paid silently (no popup), so only new level ups are announced.
function levelEnergySync($connect, $managerId) {
  static $ready = null;
  if ($ready === null) {
    $r = mysqli_query($connect, "SHOW COLUMNS FROM spiritmanager LIKE 'energyLevel'");
    $ready = ($r && mysqli_num_rows($r) > 0) && energyMaxReady($connect);
  }
  if (!$ready) { return; }
  $managerId = (int)$managerId;
  $r = mysqli_query($connect, "SELECT nbExp, energyLevel, maxEnergy, nbEnergy FROM spiritmanager WHERE SpiritManager_ID = $managerId");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  if (!$row) { return; }
  $level = playerLevelInfo((int)$row['nbExp'])['level'];
  $first = ($row['energyLevel'] === null);
  $old = $first ? 1 : (int)$row['energyLevel'];
  if ($level <= $old) {
    if ($first) { mysqli_query($connect, "UPDATE spiritmanager SET energyLevel = $level WHERE SpiritManager_ID = $managerId AND energyLevel IS NULL"); }
    return;
  }
  $gain = $level - $old;
  $newMax = (int)$row['maxEnergy'] + $gain;
  // the old level in the WHERE: two pages loading at once pay once. nbEnergy is listed first so it sees the old max.
  $oldTest = $first ? "energyLevel IS NULL" : "energyLevel = $old";
  if ($first) {
    mysqli_query($connect, "UPDATE spiritmanager SET maxEnergy = maxEnergy + $gain, energyLevel = $level WHERE SpiritManager_ID = $managerId AND $oldTest");
    return;
  }
  $timer = energyReady($connect) ? ", energyUpdated = NOW()" : "";
  mysqli_query($connect, "UPDATE spiritmanager SET nbEnergy = maxEnergy + $gain, maxEnergy = maxEnergy + $gain, energyLevel = $level $timer
                          WHERE SpiritManager_ID = $managerId AND $oldTest");
  if (mysqli_affected_rows($connect) > 0) {
    $_SESSION['levelUp'] = ['level' => $level, 'gain' => $gain, 'max' => $newMax, 'energyBefore' => min((int)$row['nbEnergy'], $newMax)];   // shown once by module/header.php
  }
}

// Brings the energy up to date. Returns ['energy' => points now, 'next' => seconds until the next point (0 when full), 'max' => max energy]
function regenEnergy($connect, $managerId) {
  $managerId = (int)$managerId;
  $max = energyMax($connect, $managerId);
  $result = mysqli_query($connect, "SELECT nbEnergy, energyUpdated, TIMESTAMPDIFF(SECOND, energyUpdated, NOW()) AS elapsed
                                    FROM spiritmanager WHERE SpiritManager_ID = $managerId");
  $row = $result ? mysqli_fetch_assoc($result) : null;
  if (!$row) { return ['energy' => 0, 'next' => 0, 'max' => $max]; }
  $energy = (int)$row['nbEnergy'];
  if (!energyReady($connect)) { return ['energy' => $energy, 'next' => 0, 'max' => $max]; }

  if ($energy >= $max) {
    // full: the timer stays parked at "now" so that it starts clean when energy is spent
    if ($row['energyUpdated'] === null || (int)$row['elapsed'] > ENERGY_REGEN_SECONDS) {
      mysqli_query($connect, "UPDATE spiritmanager SET energyUpdated = NOW() WHERE SpiritManager_ID = $managerId");
    }
    return ['energy' => $energy, 'next' => 0, 'max' => $max];
  }

  if ($row['energyUpdated'] === null) {   // first time: the timer starts now
    mysqli_query($connect, "UPDATE spiritmanager SET energyUpdated = NOW() WHERE SpiritManager_ID = $managerId AND energyUpdated IS NULL");
    return ['energy' => $energy, 'next' => ENERGY_REGEN_SECONDS, 'max' => $max];
  }

  $elapsed = max(0, (int)$row['elapsed']);
  $points = intdiv($elapsed, ENERGY_REGEN_SECONDS);
  if ($points > 0) {
    $gain = min($points, $max - $energy);
    $full = ($energy + $gain >= $max);
    $timer = $full ? "NOW()" : "DATE_ADD(energyUpdated, INTERVAL ".($gain * ENERGY_REGEN_SECONDS)." SECOND)";
    // only applies if nobody changed the energy meanwhile (two pages loading at once cannot add the points twice)
    mysqli_query($connect, "UPDATE spiritmanager SET energyUpdated = $timer, nbEnergy = nbEnergy + $gain
                            WHERE SpiritManager_ID = $managerId AND nbEnergy = $energy AND energyUpdated = '".mysqli_real_escape_string($connect, $row['energyUpdated'])."'");
    if (mysqli_affected_rows($connect) < 1) { return regenEnergy($connect, $managerId); }
    $energy += $gain;
    $elapsed -= $gain * ENERGY_REGEN_SECONDS;
    if ($energy >= $max) { return ['energy' => $energy, 'next' => 0, 'max' => $max]; }
  }
  return ['energy' => $energy, 'next' => ENERGY_REGEN_SECONDS - ($elapsed % ENERGY_REGEN_SECONDS), 'max' => $max];
}

// Pays energy. Returns true when the player had enough (the energy is up to date first, and the refill timer starts
// when the energy was full), false otherwise.
function spendEnergy($connect, $managerId, $cost) {
  $managerId = (int)$managerId;
  $cost = max(0, (int)$cost);
  regenEnergy($connect, $managerId);
  $timer = energyReady($connect) ? "energyUpdated = IF(nbEnergy >= ".(energyMaxReady($connect) ? "maxEnergy" : ENERGY_MAX).", NOW(), energyUpdated), " : "";   // listed first: it sees the energy before the payment
  mysqli_query($connect, "UPDATE spiritmanager SET $timer nbEnergy = nbEnergy - $cost
                          WHERE SpiritManager_ID = $managerId AND nbEnergy >= $cost");
  return (mysqli_affected_rows($connect) > 0);
}

// Total power level of all the heroes of a player (heroPowerLevel above), for the header
function playerTotalPower($connect, $managerId) {
  $result = mysqli_query($connect, "SELECT hjm.basePower, hjm.health, hjm.armor, hjm.damage, hjm.tierLevel, hjm.starLevel, gc.tierLevel AS rarity
                                    FROM gherojctmanager hjm
                                    LEFT JOIN galaxycard gc ON gc.galaxycard_ID = hjm.galaxycard_ID
                                    WHERE hjm.spiritmanager_ID = ".(int)$managerId);
  $total = 0;
  while ($result && ($row = mysqli_fetch_assoc($result))) {
    $total += heroPowerLevel($row['basePower'], $row['health'], $row['armor'], $row['damage'], $row['tierLevel'], $row['starLevel'], $row['rarity'] ?: 1);
  }
  return $total;
}

/* Upgrade result window (rank upgrade and NPC star upgrade): portrait, name, pips with the new one lighting up, stats.
   $confirmHtml is the button (a form submit for the rank alert, a plain close for the star window). */
function upgradeResultWindow($id, $label, $name, $sub, $imgUrl, $pipMax, $before, $after, $pipClass, $changeText, $stats, $confirmHtml, $showClose = true) {   // $showClose false: an alert that must be confirmed has no X
  $pips = '';
  for ($i = 1; $i <= $pipMax; $i++) {
    $pips .= '<span class="urPip '.($i <= $before ? 'on' : ($i <= $after ? 'on new' : '')).'"></span>';
  }

  $statHtml = '';
  foreach ($stats as $stat) { $statHtml .= '<div><span>'.$stat[0].'</span><b>'.$stat[1].'</b></div>'; }

  $portrait = ($imgUrl === '') ? '' : '<div class="urPortrait" style="background-image: url(\''.htmlspecialchars($imgUrl, ENT_QUOTES).'\');"></div>';

  return '<div class="ctnFxdWindow alertX" id="'.$id.'">
            <div class="ctnCardDetail upgradeResult">
              '.($showClose ? '<button class="close-btn">&times;</button>' : '').'
              <div class="urLabel">'.$label.'</div>
              '.$portrait.'
              <div class="urName">'.htmlspecialchars($name).'</div>
              <div class="urSub">'.htmlspecialchars($sub).'</div>
              <div class="urPips '.$pipClass.'">'.$pips.'</div>
              <div class="urChange">'.$changeText.'</div>
              <div class="codexStats urStats">'.$statHtml.'</div>
              '.$confirmHtml.'
            </div>
          </div>';
}

// Clan Feud ///////////////////////
// A game is a series of rounds. Each round: pick 1 of 3 random categories, pick 1 of 3 random ranking surveys in it,
// then guess an answer: the matching surveychoice.nbPoint is the score, no match is a miss. 3 misses or
// FEUD_MAX_ROUNDS rounds end the game. Rounds are stored in gfeudround; the 3 offered choices live in the session.
const FEUD_MAX_MISSES = 3;
const FEUD_MAX_ROUNDS = 5;
// Game-end reward (same formula as Bibbage): credits = base + 1 per 5 points (+ bonus for playing all the rounds), XP = base + 1 per 50 points (+ bonus)
const FEUD_CREDITS_BASE = 20;
const FEUD_CREDITS_PER_5_POINTS = 1;
const FEUD_CREDITS_FINISH = 30;
const FEUD_XP_BASE = 3;
const FEUD_XP_PER_50_POINTS = 1;
const FEUD_XP_FINISH = 5;
const FEUD_ACTIVITY_ID = 11;

// Pays the reward of a finished game once (the unique key of gfeudresult lets only one request insert the row).
// Returns the stored result row (credits, xp, score, finished) or null while the game is not over / the table is missing.
function feudReward($connect, $managerId, $stepId) {
  $managerId = (int)$managerId; $stepId = (int)$stepId;
  $r = mysqli_query($connect, "SHOW TABLES LIKE 'gfeudresult'");
  if (!$r || mysqli_num_rows($r) == 0) { return null; }
  $state = feudState($connect, $managerId, $stepId);
  if ($state['over'] === '') { return null; }
  $finished = ($state['over'] == 'rounds') ? 1 : 0;
  $credits = FEUD_CREDITS_BASE + intdiv($state['score'], 5) * FEUD_CREDITS_PER_5_POINTS + ($finished ? FEUD_CREDITS_FINISH : 0);
  $xp = FEUD_XP_BASE + intdiv($state['score'], 50) * FEUD_XP_PER_50_POINTS + ($finished ? FEUD_XP_FINISH : 0);
  mysqli_query($connect, "INSERT IGNORE INTO gfeudresult (spiritmanager_ID, galaxyactivitystep_ID, score, finished, rewardCredits, rewardXp)
                          VALUES ($managerId, $stepId, ".(int)$state['score'].", $finished, $credits, $xp)");
  if (mysqli_affected_rows($connect) == 1) {
    mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, nbExp = nbExp + $xp, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId");
  }
  $r = mysqli_query($connect, "SELECT * FROM gfeudresult WHERE spiritmanager_ID = $managerId AND galaxyactivitystep_ID = $stepId");
  return $r ? mysqli_fetch_assoc($r) : null;
}

function feudCategories() {
  return [4 => 'Gaming', 6 => 'Music', 12 => 'Vids', 7 => 'Battle Spirits'];
}

function feudState($connect, $managerId, $stepId) {
  $result = mysqli_query($connect, "SELECT COUNT(*) AS rounds, COALESCE(SUM(nbPoint),0) AS score, COALESCE(SUM(isMiss),0) AS misses
    FROM gfeudround WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyactivitystep_ID = ".(int)$stepId);
  $row = mysqli_fetch_array($result);
  $rounds = (int)$row['rounds'];
  $misses = (int)$row['misses'];
  $over = ($misses >= FEUD_MAX_MISSES) ? 'misses' : (($rounds >= FEUD_MAX_ROUNDS) ? 'rounds' : '');

  return ['rounds' => $rounds, 'score' => (int)$row['score'], 'misses' => $misses, 'over' => $over];
}

// Surveys the player can still be asked (never answered in a feud, at least one scoring answer), grouped by category
function feudPool($connect, $managerId) {
  $cats = implode(',', array_map('intval', array_keys(feudCategories())));
  $result = mysqli_query($connect, "SELECT s.survey_ID, s.surveyCat_ID
    FROM survey s
    WHERE s.active = 1 AND s.surveyType_ID = 2 AND s.surveyCat_ID IN ($cats)
      AND EXISTS (SELECT 1 FROM surveychoice sc WHERE sc.survey_ID = s.survey_ID AND sc.nbPoint > 0)
      AND NOT EXISTS (SELECT 1 FROM surveyanswer sa WHERE sa.survey_ID = s.survey_ID AND sa.spiritmanager_ID = ".(int)$managerId." AND sa.isFeud = 1)");
  $pool = [];
  while ($row = mysqli_fetch_array($result)) {
    $pool[(int)$row['surveyCat_ID']][] = (int)$row['survey_ID'];
  }

  return $pool;
}

// The choices offered for the current round, kept in the session so a refresh does not re-roll them.
// ['cats' => [catId...]] while choosing a category, ['cat' => id, 'surveys' => [surveyId...]] once chosen.
function feudChoices($connect, $managerId, $stepId) {
  $stepId = (int)$stepId;
  if (!isset($_SESSION['feud'][$stepId])) {
    $cats = array_keys(feudPool($connect, $managerId));
    shuffle($cats);
    $_SESSION['feud'][$stepId] = ['cats' => array_slice($cats, 0, 3)];
  }

  return $_SESSION['feud'][$stepId];
}

function feudPickCategory($connect, $managerId, $stepId, $catId) {
  $choices = feudChoices($connect, $managerId, $stepId);
  $catId = (int)$catId;
  if (!empty($choices['surveys']) || !in_array($catId, $choices['cats'] ?? [], true)) { return false; }
  if (feudState($connect, $managerId, $stepId)['over'] !== '') { return false; }

  $ids = feudPool($connect, $managerId)[$catId] ?? [];
  if (!$ids) { unset($_SESSION['feud'][(int)$stepId]); return false; }
  shuffle($ids);
  $_SESSION['feud'][(int)$stepId] = ['cat' => $catId, 'surveys' => array_slice($ids, 0, 3)];

  return true;
}

// Saves the answer and its score. Returns the toast text, or '' when the answer is not allowed.
function feudSubmit($connect, $managerId, $stepId, $surveyId, $answer) {
  $managerId = (int)$managerId; $stepId = (int)$stepId; $surveyId = (int)$surveyId;
  $state = feudState($connect, $managerId, $stepId);
  $offered = $_SESSION['feud'][$stepId]['surveys'] ?? [];
  if ($state['over'] !== '' || !in_array($surveyId, $offered, true)) { return ''; }

  $catId = (int)$_SESSION['feud'][$stepId]['cat'];
  $textAnswer = mysqli_real_escape_string($connect, trim($answer));
  mysqli_query($connect, "INSERT INTO surveyanswer (`survey_ID`, `spiritmanager_ID`, `textAnswer`, `isFeud`)
    VALUES ('$surveyId', '$managerId', '$textAnswer', '1')");
  $answerId = (int)mysqli_insert_id($connect);

  $resultChoice = mysqli_query($connect, "SELECT nbPoint FROM surveychoice
    WHERE survey_ID = $surveyId AND LOWER(TRIM(Title)) = LOWER('$textAnswer') ORDER BY nbPoint DESC LIMIT 1");
  $rowChoice = mysqli_fetch_array($resultChoice);
  $points = $rowChoice ? max(0, (int)$rowChoice['nbPoint']) : 0;
  $isMiss = ($points > 0) ? 0 : 1;
  $roundNo = $state['rounds'] + 1;

  mysqli_query($connect, "INSERT INTO gfeudround (`spiritmanager_ID`, `galaxyactivitystep_ID`, `roundNo`, `surveyCat_ID`, `survey_ID`, `surveyanswer_ID`, `textAnswer`, `nbPoint`, `isMiss`)
    VALUES ('$managerId', '$stepId', '$roundNo', '$catId', '$surveyId', '$answerId', '$textAnswer', '$points', '$isMiss')");

  unset($_SESSION['feud'][$stepId]); // next round: new categories

  $msg = $isMiss ? 'Miss! Not on the list.' : '+'.$points.' points!';
  $reward = feudReward($connect, $managerId, $stepId);   // the game just ended: pay it
  if ($reward) { $msg .= ' Game over: +'.(int)$reward['rewardCredits'].' credits, +'.(int)$reward['rewardXp'].' XP.'; }
  return $msg;
}
