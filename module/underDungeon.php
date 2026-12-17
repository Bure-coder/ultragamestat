<?php
  /* UnderStation dungeon (included by module/header.php after heroBattle.php, whose heroUnit / heroHitDamage it reuses).

     A run walks a column of 3 rooms of a 3x3 map, always forward: 0 entrance (1 enemy), 1 guard room (3 enemies),
     2 boss chamber (the raid boss). Enemies come from the galaxyraid table (UNDER_LAYOUT lists the ids, front first)
     and are multiplied by 2^(floor - 1) in HP and damage. Beating the boss opens the next floor.

     A fight is turn based. Player phase: the player picks which hero attacks next, each hero acts once per turn:
     the front hero hits the front enemy in melee, a hero behind it can shoot the front enemy if it has ranged hits.
     Enemy phase: the same rules for the enemies (the front enemy hits the front hero, shooters hit the front hero),
     except a "spread" enemy (boss) shares its melee hits between all the living heroes. Defeated units go to the back.

     The server plays every action (the page only posts "hero X attacks") and answers with the events to animate and the
     new state. Everything is saved in gunderrun.state, so a reload never changes the result (sql/understation.sql). */

  const UNDER_LAYOUT = [[3], [4, 4, 3], [6]];          // galaxyraid ids per room, front enemy first
  const UNDER_ROOM_NAMES = ['Entrance', 'Guard room', 'Boss chamber'];
  const UNDER_TOKEN_HOURS = 10;      // 1 UnderStation token every 10 hours...
  const UNDER_TOKEN_MAX = 3;         // ...up to 3
  const UNDER_BOSS_SHARDS = 2;       // shards of a random hero for the boss
  const UNDER_HERO_XP_UNIT = 3;      // hero XP per point of galaxyraid.expGain of a defeated enemy, times the floor

  function underReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $ready = false;
      if (heroTableReady($connect)) {
        $a = mysqli_query($connect, "SHOW TABLES LIKE 'gunderrun'");
        $b = mysqli_query($connect, "SHOW COLUMNS FROM galaxyraid LIKE 'spread'");
        $ready = ($a && mysqli_num_rows($a) > 0 && $b && mysqli_num_rows($b) > 0);
      }
    }
    return $ready;
  }

  function underTokenInfo($connect, $managerId) {
    return regenTokens($connect, $managerId, TOKEN_UNDERSTATION, UNDER_TOKEN_HOURS, UNDER_TOKEN_MAX);
  }

  function underMaxFloor($connect, $managerId) {
    $result = mysqli_query($connect, "SELECT maxFloor FROM gunderprogress WHERE spiritmanager_ID = ".(int)$managerId);
    $row = $result ? mysqli_fetch_assoc($result) : null;
    return $row ? max(1, (int)$row['maxFloor']) : 1;
  }

  // Enemies of a room, stats multiplied for the floor (HP and damage x2 per floor: x1, x2, x4...)
  function underEnemies($connect, $step, $floor) {
    $mult = 2 ** (max(1, (int)$floor) - 1);
    $pierce = heroPierceRatios($connect);
    $enemies = [];
    foreach (UNDER_LAYOUT[$step] as $n => $raidId) {
      $result = mysqli_query($connect, "SELECT * FROM galaxyraid WHERE galaxyraid_ID = ".(int)$raidId);
      $row = $result ? mysqli_fetch_assoc($result) : null;
      if (!$row) { continue; }
      $hp = max(1, (int)$row['maxHP'] * $mult);
      $enemies[] = [
        'key' => 'e'.$n, 'raidId' => (int)$raidId, 'name' => $row['Name'], 'level' => max(1, (int)$row['tierLevel']) * (int)$floor,
        'hp' => $hp, 'maxHp' => $hp, 'armor' => (int)$row['armor'], 'dmg' => max(1, (int)$row['damage'] * $mult),
        'mHits' => max(1, (int)$row['m_hits']), 'mPierce' => $pierce[(int)$row['m_damagetype_ID']] ?? 0,
        'rHits' => (int)$row['r_hits'], 'rPierce' => $pierce[(int)$row['r_damagetype_ID']] ?? 0,
        'spread' => (int)$row['spread'], 'expGain' => (int)$row['expGain'],
      ];
    }
    return $enemies;
  }

  function underSort(&$units) { // living first, defeated at the back (stable)
    usort($units, function($a, $b) { return ($b['hp'] > 0) <=> ($a['hp'] > 0); });
  }

  function underLiving($units) {
    $idx = [];
    foreach ($units as $i => $u) { if ($u['hp'] > 0) { $idx[] = $i; } }
    return $idx;
  }

  // One attack: $hits hits of $att on the front target, or one hit each on the living targets in turn (spread).
  // Returns the event the page animates.
  function underStrike($att, $kind, &$targets, $spread, $side) {
    $hits = ($kind == 'melee') ? $att['mHits'] : $att['rHits'];
    $pierce = ($kind == 'melee') ? $att['mPierce'] : $att['rPierce'];
    $living = underLiving($targets);
    $per = [];

    for ($h = 0; $h < $hits && count($living); $h++) {
      $t = $spread ? $living[$h % count($living)] : $living[0];
      if (!isset($per[$t])) {
        $per[$t] = ['key' => $targets[$t]['key'], 'name' => $targets[$t]['name'], 'hits' => 0, 'each' => [], 'blocked' => 0, 'dmg' => 0, 'hpBefore' => $targets[$t]['hp']];
      }
      $hit = heroHitDamage($att['dmg'], $targets[$t]['armor'], $pierce);
      $per[$t]['hits']++;
      $per[$t]['each'][] = $hit;
      $per[$t]['blocked'] += max(0, $att['dmg'] - $hit);
      $per[$t]['dmg'] += $hit;
    }

    foreach ($per as $t => &$info) {
      $targets[$t]['hp'] = max(0, $targets[$t]['hp'] - $info['dmg']);
      $info['hpAfter'] = $targets[$t]['hp'];
      $info['maxHp'] = $targets[$t]['maxHp'];
      $info['ko'] = ($targets[$t]['hp'] <= 0);
    }
    unset($info);

    return ['side' => $side, 'actor' => $att['key'], 'name' => $att['name'], 'kind' => $kind, 'hits' => $hits, 'raw' => $att['dmg'], 'pierce' => $pierce,
            'spread' => $spread ? 1 : 0, 'targets' => array_values($per)];
  }

  // Attack kind a hero can use right now: front hero melee, a hero behind it ranged if it has ranged hits
  function underHeroKind($st, $heroIdx) {
    $living = underLiving($st['heroes']);
    if (!count($living) || $st['heroes'][$heroIdx]['hp'] <= 0) { return null; }
    if ($living[0] == $heroIdx) { return 'melee'; }
    return $st['heroes'][$heroIdx]['rHits'] > 0 ? 'ranged' : null;
  }

  function underPlayerAttack(&$st, $heroKey) {
    if ($st['phase'] != 'player') { return ['error' => 'Not your turn.']; }

    $hi = null;
    foreach ($st['heroes'] as $i => $h) { if ($h['key'] === $heroKey) { $hi = $i; } }
    if ($hi === null || in_array($heroKey, $st['acted'], true)) { return ['error' => 'This hero cannot attack now.']; }
    $kind = underHeroKind($st, $hi);
    if (!$kind) { return ['error' => 'This hero cannot attack from this position.']; }

    $event = underStrike($st['heroes'][$hi], $kind, $st['enemies'], false, 'hero');
    $st['acted'][] = $heroKey;
    underSort($st['enemies']);
    if (!count(underLiving($st['enemies']))) { $st['phase'] = 'cleared'; }

    return ['events' => [$event]];
  }

  function underEnemyPhase(&$st) {
    $events = [];
    $pos = 0;
    foreach ($st['enemies'] as $enemy) {
      if ($enemy['hp'] <= 0) { continue; }
      if (!count(underLiving($st['heroes']))) { break; }

      if ($pos == 0) { $kind = 'melee'; }
      else if ($enemy['rHits'] > 0) { $kind = 'ranged'; }
      else { $pos++; continue; }

      $events[] = underStrike($enemy, $kind, $st['heroes'], ($pos == 0 && $enemy['spread']), 'enemy');
      underSort($st['heroes']);
      $pos++;
    }

    if (!count(underLiving($st['heroes']))) { $st['phase'] = 'lost'; }
    else { $st['turn']++; $st['acted'] = []; }

    return $events;
  }

  // Hero XP: levels follow heroXpNeeded() like Hero Battle
  function underGrantHeroXp($connect, $managerId, $heroId, $xp) {
    $result = mysqli_query($connect, "SELECT exp, heroLevel FROM gherojctmanager WHERE gherojctmanager_ID = ".(int)$heroId." AND spiritmanager_ID = ".(int)$managerId);
    $row = $result ? mysqli_fetch_assoc($result) : null;
    if (!$row) { return null; }

    $level = max(1, (int)$row['heroLevel']);
    $exp = max(0, (int)$row['exp']) + $xp;
    $before = $level;
    $expBefore = max(0, (int)$row['exp']);
    while ($exp >= heroXpNeeded($level)) { $exp -= heroXpNeeded($level); $level++; }

    mysqli_query($connect, "UPDATE gherojctmanager SET exp = $exp, heroLevel = $level WHERE gherojctmanager_ID = ".(int)$heroId." AND spiritmanager_ID = ".(int)$managerId);
    return ['levelBefore' => $before, 'levelAfter' => $level, 'expBefore' => $expBefore, 'needBefore' => heroXpNeeded($before), 'expAfter' => $exp, 'needAfter' => heroXpNeeded($level)];
  }

  // A room is cleared: XP for the heroes and the player, and for the boss the shards and the next floor. Runs once
  // (only the request that saved the "cleared" state gets here).
  function underClearRewards($connect, $managerId, &$st) {
    $managerId = (int)$managerId;
    $expPoints = 0;
    foreach ($st['enemies'] as $enemy) { $expPoints += max(1, (int)$enemy['expGain']); }

    $heroXp = $expPoints * UNDER_HERO_XP_UNIT * $st['floor'];
    $playerXp = max(1, (int)round($expPoints / 2));
    $rewards = ['heroes' => [], 'playerXp' => $playerXp, 'shard' => null, 'unlocked' => null];

    foreach ($st['heroes'] as $hero) {
      $res = underGrantHeroXp($connect, $managerId, $hero['heroId'], $heroXp);
      if ($res) { $rewards['heroes'][] = ['name' => $hero['name'], 'img' => $hero['img'], 'xp' => $heroXp] + $res; }
    }

    mysqli_query($connect, "UPDATE spiritmanager SET nbExp = nbExp + $playerXp, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId");

    if ($st['step'] == count(UNDER_LAYOUT) - 1) {
      $resultHero = mysqli_query($connect, "SELECT gh.galaxycard_ID, COALESCE(NULLIF(gh.name, ''), gc.cardName, gh.note) AS heroName
                                            FROM ghero gh LEFT JOIN galaxycard gc ON gc.galaxycard_ID = gh.galaxycard_ID
                                            WHERE gh.active = 1 AND gh.galaxycard_ID > 0 ORDER BY RAND() LIMIT 1");
      $rowHero = $resultHero ? mysqli_fetch_assoc($resultHero) : null;
      if ($rowHero) {
        $cardId = (int)$rowHero['galaxycard_ID'];
        $qty = UNDER_BOSS_SHARDS;
        $resultShard = mysqli_query($connect, "SELECT gShardJctManager_ID FROM gshardjctmanager WHERE galaxyshard_ID = $cardId AND spiritmanager_ID = $managerId");
        if ($resultShard && mysqli_num_rows($resultShard) > 0) {
          mysqli_query($connect, "UPDATE gshardjctmanager SET Qty = Qty + $qty, totalClaim = totalClaim + 1, DateLastClaim = NOW() WHERE galaxyshard_ID = $cardId AND spiritmanager_ID = $managerId");
        } else {
          mysqli_query($connect, "INSERT INTO gshardjctmanager (`galaxyshard_ID`, `spiritmanager_ID`, `Qty`, `totalClaim`) VALUES ('$cardId', '$managerId', '$qty', 1)");
        }
        $rewards['shard'] = ['name' => $rowHero['heroName'], 'img' => $cardId, 'qty' => $qty];
      }

      $next = (int)$st['floor'] + 1;
      mysqli_query($connect, "INSERT INTO gunderprogress (spiritmanager_ID, maxFloor) VALUES ($managerId, $next)
                              ON DUPLICATE KEY UPDATE maxFloor = GREATEST(maxFloor, $next)");
      $rewards['unlocked'] = $next;
      $st['phase'] = 'won';
    }

    $st['rewards'] = $rewards;
  }

  // The heroes were defeated: the XP of the enemies they defeated in this last fight is still earned (heroes and player). Runs once.
  function underLossRewards($connect, $managerId, &$st) {
    $managerId = (int)$managerId;
    $expPoints = 0;
    foreach ($st['enemies'] as $enemy) { if ($enemy['hp'] <= 0) { $expPoints += max(1, (int)$enemy['expGain']); } }

    $heroXp = $expPoints * UNDER_HERO_XP_UNIT * $st['floor'];
    $playerXp = (int)round($expPoints / 2);
    $rewards = ['heroes' => [], 'playerXp' => $playerXp, 'shard' => null, 'unlocked' => null, 'lost' => true];

    foreach ($st['heroes'] as $hero) {
      $res = underGrantHeroXp($connect, $managerId, $hero['heroId'], $heroXp);
      if ($res) { $rewards['heroes'][] = ['name' => $hero['name'], 'img' => $hero['img'], 'xp' => $heroXp] + $res; }
    }
    if ($playerXp > 0) { mysqli_query($connect, "UPDATE spiritmanager SET nbExp = nbExp + $playerXp, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId"); }

    $st['rewards'] = $rewards;
  }

  function underLoadRun($connect, $managerId) {
    $result = mysqli_query($connect, "SELECT gunderrun_ID, version, state FROM gunderrun WHERE spiritmanager_ID = ".(int)$managerId." AND status = 1 ORDER BY gunderrun_ID DESC LIMIT 1");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    if (!$row) { return null; }
    $st = json_decode($row['state'], true);
    return $st ? ['id' => (int)$row['gunderrun_ID'], 'version' => (int)$row['version'], 'state' => $st] : null;
  }

  // Saves the state if nobody played another action since it was loaded
  function underSave($connect, $runId, $version, $st) {
    $json = mysqli_real_escape_string($connect, json_encode($st));
    mysqli_query($connect, "UPDATE gunderrun SET state = '$json', version = version + 1, DateEdit = NOW()
                            WHERE gunderrun_ID = ".(int)$runId." AND version = ".(int)$version." AND status = 1");
    return mysqli_affected_rows($connect) > 0;
  }

  function underReply($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
  }

  /* JSON actions ---------------------------------------------------------------------------------------- */
  if ( isset($_POST["underAction"]) && isset($_SESSION["ManagerId"]) ){
    $underManagerId = (int)$_SESSION["ManagerId"];
    $action = $_POST["underAction"];

    if ( !underReady($connect) ) { underReply(['ok' => false, 'error' => 'UnderStation is not set up yet.']); }
    $run = underLoadRun($connect, $underManagerId);

    if ( $action == 'start' ){
      $floor = (int)($_POST["floor"] ?? 1);
      $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $_POST["heroIds"] ?? '')))));
      $owned = heroPlayerHeroes($connect, $underManagerId);
      $teamSize = min(HERO_TEAM_SIZE, count($owned));
      $chosen = heroPlayerHeroes($connect, $underManagerId, array_slice($ids, 0, HERO_TEAM_SIZE));

      if ( $run ) { underReply(['ok' => false, 'error' => 'Finish your current run first.']); }
      if ( $floor < 1 || $floor > underMaxFloor($connect, $underManagerId) ) { underReply(['ok' => false, 'error' => 'This floor is locked.']); }
      if ( count($owned) < HERO_BATTLE_MIN_HEROES ) { underReply(['ok' => false, 'error' => 'You need at least '.HERO_BATTLE_MIN_HEROES.' characters to enter the UnderStation.']); }
      if ( $teamSize == 0 || count($chosen) != $teamSize ) { underReply(['ok' => false, 'error' => "Choose $teamSize heroes."]); }
      underTokenInfo($connect, $underManagerId);
      if ( !spendToken($connect, $underManagerId, TOKEN_UNDERSTATION) ) { underReply(['ok' => false, 'error' => 'Not enough UnderStation tokens.']); }

      $heroes = [];
      foreach ($chosen as $row) {
        $unit = heroUnit($connect, $row);
        $heroes[] = $unit + ['key' => 'h'.$unit['heroId'], 'maxHp' => $unit['hp']];
      }
      $st = ['floor' => $floor, 'step' => 0, 'turn' => 1, 'phase' => 'player', 'acted' => [], 'heroes' => $heroes,
             'enemies' => underEnemies($connect, 0, $floor), 'rewards' => null];
      $json = mysqli_real_escape_string($connect, json_encode($st));
      mysqli_query($connect, "INSERT INTO gunderrun (spiritmanager_ID, floor, state) VALUES ($underManagerId, $floor, '$json')");
      underReply(['ok' => true, 'events' => [], 'state' => $st, 'token' => underTokenInfo($connect, $underManagerId)]);
    }

    if ( !$run ) { underReply(['ok' => false, 'error' => 'No run in progress.']); }
    $st = $run['state'];
    $events = [];

    if ( $action == 'leave' ){ // close the run (after the result, or to give up)
      mysqli_query($connect, "UPDATE gunderrun SET status = 2, DateEdit = NOW() WHERE gunderrun_ID = ".$run['id']);
      underReply(['ok' => true, 'state' => null, 'token' => underTokenInfo($connect, $underManagerId)]);
    }

    if ( $action == 'attack' ){
      $res = underPlayerAttack($st, (string)($_POST["hero"] ?? ''));
      if ( isset($res['error']) ) { underReply(['ok' => false, 'error' => $res['error']]); }
      $events = $res['events'];
    } else if ( $action == 'endturn' ){
      if ( $st['phase'] != 'player' ) { underReply(['ok' => false, 'error' => 'Not your turn.']); }
      $events = underEnemyPhase($st);
    } else if ( $action == 'forward' ){
      if ( $st['phase'] != 'cleared' || $st['step'] >= count(UNDER_LAYOUT) - 1 ) { underReply(['ok' => false, 'error' => 'You cannot move forward.']); }
      $st['step']++;
      $st['enemies'] = underEnemies($connect, $st['step'], $st['floor']);
      $st['turn'] = 1; $st['acted'] = []; $st['phase'] = 'player'; $st['rewards'] = null;
    } else {
      underReply(['ok' => false, 'error' => 'Unknown action.']);
    }

    $cleared = ($st['phase'] == 'cleared');
    $lost = ($st['phase'] == 'lost' && empty($st['rewards']));
    if ( !underSave($connect, $run['id'], $run['version'], $st) ){
      underReply(['ok' => false, 'error' => 'The run changed, reload the page.']);
    }
    if ( $cleared ){ // rewards only once: this request saved the cleared state
      underClearRewards($connect, $underManagerId, $st);
      underSave($connect, $run['id'], $run['version'] + 1, $st);
    }

    if ( $lost ){ // the XP of the last fight, once: this request saved the lost state
      underLossRewards($connect, $underManagerId, $st);
      underSave($connect, $run['id'], $run['version'] + 1, $st);
    }

    underReply(['ok' => true, 'events' => $events, 'state' => $st, 'token' => underTokenInfo($connect, $underManagerId)]);
  }
