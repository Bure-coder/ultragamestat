<?php
  /* Hero Battle ---------------------------------------------------------------------------------------
     Included by module/header.php (deploy it next to header.php and drawer.php).

     Teams of up to 3 heroes (gherojctmanager + ghero) fight in a line: the front hero of each side attacks the
     enemy front hero in melee (m_hits), the heroes behind it shoot the enemy front hero if they have ranged hits
     (r_hits). Each hit deals max(damage - armor, damage x pierce %) (pierce % from damagetype, as in Tacticus),
     so a low damage hero with a high pierce ratio still hurts armored targets. Everything in a turn happens at
     once; a defeated hero goes to the discard pile and the next one moves to the front. A side with no hero
     left loses.

     The teams' stats are saved in the battle row (JSON) when it is created / when the team is chosen, so the
     replay and the result never change if a hero levels up later.

     Table: gherobattle (sql/hero_battle.sql). battleStatus 1 = choose your team, 2 = ready to fight, 3 = done.
     result: 1 won, 2 lost, 3 draw (from the challenger's side). spiritmanager_ID 0 = Station Defenders (NPC).
  */

  define('HERO_TEAM_SIZE', 3);
  define('HERO_DEFENDER_RATIO', 0.7);        // NPC defenders: 70% of the average hero stats
  define('HERO_DEFENDER_DAMAGETYPE', 3);     // Bolt
  define('HERO_DEFENDER_NAME', 'Station Defender');

  function heroTableReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $result = mysqli_query($connect, "SHOW TABLES LIKE 'gherobattle'");
      $ready = ($result && mysqli_num_rows($result) > 0);
    }
    return $ready;
  }

  // damagetype_ID => pierce %
  function heroPierceRatios($connect) {
    static $ratios = null;
    if ($ratios === null) {
      $ratios = [];
      $result = mysqli_query($connect, "SELECT damagetype_ID, pierceRatio FROM damagetype");
      while ($result && ($row = mysqli_fetch_assoc($result))) { $ratios[(int)$row['damagetype_ID']] = (int)$row['pierceRatio']; }
    }
    return $ratios;
  }

  // A player's unlocked heroes, strongest first (or only $ids, in that order)
  function heroPlayerHeroes($connect, $managerId, $ids = null) {
    $managerId = (int)$managerId;
    $filter = '';
    if (is_array($ids)) {
      if (count($ids) == 0) { return []; }
      $filter = 'AND hjm.gherojctmanager_ID IN ('.implode(',', array_map('intval', $ids)).')';
    }

    $result = mysqli_query($connect, "SELECT hjm.gherojctmanager_ID, hjm.galaxycard_ID, hjm.heroLevel, hjm.basePower, hjm.health, hjm.armor, hjm.damage,
                                             COALESCE(NULLIF(gh.name, ''), gc.cardName, gh.note) AS heroName,
                                             gh.m_hits, gh.m_damagetype_ID, gh.r_hits, gh.r_damagetype_ID
                                      FROM gherojctmanager hjm
                                      INNER JOIN ghero gh ON gh.ghero_ID = hjm.ghero_ID
                                      LEFT JOIN galaxycard gc ON gc.galaxycard_ID = hjm.galaxycard_ID
                                      WHERE hjm.spiritmanager_ID = $managerId $filter
                                      ORDER BY hjm.basePower DESC, hjm.gherojctmanager_ID");
    $heroes = [];
    while ($result && ($row = mysqli_fetch_assoc($result))) { $heroes[(int)$row['gherojctmanager_ID']] = $row; }

    if (is_array($ids)) { // keep the order the player chose
      $ordered = [];
      foreach ($ids as $id) { if (isset($heroes[(int)$id])) { $ordered[(int)$id] = $heroes[(int)$id]; } }
      return $ordered;
    }
    return $heroes;
  }

  // Battle stats of a hero row (snapshot saved in the battle)
  function heroUnit($connect, $row) {
    $pierce = heroPierceRatios($connect);
    return [
      'name'    => $row['heroName'],
      'img'     => (int)$row['galaxycard_ID'],
      'power'   => (int)$row['basePower'],
      'hp'      => max(1, (int)$row['health']),
      'armor'   => (int)$row['armor'],
      'dmg'     => (int)$row['damage'],
      'mHits'   => max(1, (int)$row['m_hits']),
      'mPierce' => $pierce[(int)$row['m_damagetype_ID']] ?? 0,
      'rHits'   => (int)$row['r_hits'],
      'rPierce' => $pierce[(int)$row['r_damagetype_ID']] ?? 0,
    ];
  }

  // NPC defender: lower than average stats, 2 melee hits, no ranged attack
  function heroDefenderUnit($connect) {
    static $unit = null;
    if ($unit === null) {
      $result = mysqli_query($connect, "SELECT AVG(health) AS hp, AVG(armor) AS armor, AVG(damage) AS dmg, AVG(basePower) AS power
                                        FROM ghero WHERE active = 1 AND health > 0");
      $avg = $result ? mysqli_fetch_assoc($result) : null;
      $pierce = heroPierceRatios($connect);
      $r = HERO_DEFENDER_RATIO;

      $unit = [
        'name'    => HERO_DEFENDER_NAME,
        'img'     => 0,
        'power'   => (int)round(($avg['power'] ?? 100) * $r),
        'hp'      => max(1, (int)round(($avg['hp'] ?? 100) * $r)),
        'armor'   => (int)round(($avg['armor'] ?? 20) * $r),
        'dmg'     => max(1, (int)round(($avg['dmg'] ?? 30) * $r)),
        'mHits'   => 2,
        'mPierce' => $pierce[HERO_DEFENDER_DAMAGETYPE] ?? 20,
        'rHits'   => 0,
        'rPierce' => 0,
      ];
    }
    return $unit;
  }

  // Opponent team: their strongest heroes, completed with defenders (0 = only defenders)
  function heroOpponentTeam($connect, $opponentId) {
    $team = [];
    if ($opponentId > 0) {
      foreach (array_slice(heroPlayerHeroes($connect, $opponentId), 0, HERO_TEAM_SIZE) as $row) { $team[] = heroUnit($connect, $row); }
    }
    while (count($team) < HERO_TEAM_SIZE) { $team[] = heroDefenderUnit($connect); }
    return $team;
  }

  // Damage of one hit: max(damage - armor, damage x pierce %), at least 1
  function heroHitDamage($dmg, $armor, $pierce) {
    return max(1, $dmg - $armor, (int)round($dmg * $pierce / 100));
  }

  // Plays the whole battle. Same output shape as arenaBuildBattle(), so battle.php replays both with the same code.
  function heroBuildBattle($myTeam, $oppTeam) {
    $cards = [];
    $sides = ['my' => $myTeam, 'opp' => $oppTeam];
    $state = [];

    foreach ($sides as $side => $team) {
      $state[$side] = ['field' => [], 'discard' => []];
      foreach (array_values($team) as $i => $unit) {
        $id = $side.$i;
        $cards[$id] = $unit + ['id' => $id];
        $state[$side]['field'][] = ['id' => $id, 'hp' => (int)$unit['hp']];
      }
    }

    if (count($state['my']['field']) == 0 || count($state['opp']['field']) == 0) { return null; }

    $start = ['my' => $state['my'], 'opp' => $state['opp']];
    $turns = [];
    $winner = 'draw';

    for ($n = 1; $n <= 100; $n++) {
      $turn = ['n' => $n];

      // attacks of each side on the enemy front hero (computed before any damage is applied: simultaneous)
      $damage = ['my' => 0, 'opp' => 0];
      foreach (['my' => 'opp', 'opp' => 'my'] as $side => $enemy) {
        $target = $cards[$state[$enemy]['field'][0]['id']];
        $attacks = [];
        $total = 0;

        foreach ($state[$side]['field'] as $pos => $slot) {
          $unit = $cards[$slot['id']];
          if ($pos == 0) {
            $hit = heroHitDamage($unit['dmg'], $target['armor'], $unit['mPierce']);
            $sum = $hit * $unit['mHits'];
            $attacks[] = ['name' => $unit['name'], 'kind' => 'melee', 'hits' => $unit['mHits'], 'dmg' => $hit, 'pierce' => $unit['mPierce']];
          } else if ($unit['rHits'] > 0) {
            $hit = heroHitDamage($unit['dmg'], $target['armor'], $unit['rPierce']);
            $sum = $hit * $unit['rHits'];
            $attacks[] = ['name' => $unit['name'], 'kind' => 'ranged', 'hits' => $unit['rHits'], 'dmg' => $hit, 'pierce' => $unit['rPierce']];
          } else {
            continue;
          }
          $total += $sum;
        }

        $damage[$enemy] = $total;
        $turn[$side]['attacks'] = $attacks;   // for the battle log
        $turn[$side]['total'] = $total;
      }

      foreach (['my', 'opp'] as $side) {
        $front = &$state[$side]['field'][0];
        $turn[$side]['id'] = $front['id'];
        $turn[$side]['hpBefore'] = $front['hp'];
        $front['hp'] -= $damage[$side];
        $turn[$side]['hpAfter'] = max(0, $front['hp']);
        $turn[$side]['defeated'] = ($front['hp'] <= 0);
        $turn[$side]['draw'] = 0;
        unset($front);

        if ($turn[$side]['defeated']) {
          $state[$side]['discard'][] = $state[$side]['field'][0]['id'];
          array_shift($state[$side]['field']);
        }
        $turn[$side]['after'] = ['field' => $state[$side]['field'], 'discard' => $state[$side]['discard']];
      }
      $turns[] = $turn;

      $myOut = (count($state['my']['field']) == 0);
      $oppOut = (count($state['opp']['field']) == 0);
      if ($myOut || $oppOut) {
        $winner = ($myOut && $oppOut) ? 'draw' : ($myOut ? 'opp' : 'my');
        break;
      }
    }

    return ['cards' => array_values($cards), 'start' => $start, 'turns' => $turns, 'winner' => $winner];
  }


  /* Handlers ------------------------------------------------------------------------------------------ */
  if ( isset($_SESSION["ManagerId"]) && heroTableReady($connect) ){
    $heroManagerId = (int)$_SESSION["ManagerId"];

    // 1. Pick an opponent (0 = Station Defenders): spends 1 Arena token, saves the opponent team
    if ( isset($_POST["sentHeroBattle"]) ){
      $opponentId = (int)$_POST["sentHeroBattle"];

      $resultOpen = mysqli_query($connect, "SELECT gherobattle_ID FROM gherobattle
                                            WHERE active = 1 AND battleStatus IN (1,2) AND challenger_ID = $heroManagerId");
      $resultOpp = mysqli_query($connect, "SELECT sm.SpiritManager_ID FROM spiritmanager sm
                                           INNER JOIN gherojctmanager hjm ON hjm.spiritmanager_ID = sm.SpiritManager_ID
                                           WHERE sm.SpiritManager_ID = $opponentId AND sm.SpiritManager_ID != $heroManagerId AND sm.Active = 1
                                           LIMIT 1");

      if ( mysqli_num_rows($resultOpen) > 0 ){
        $_SESSION["toast"] = "Finish your current battle first.";
      } else if ( count(heroPlayerHeroes($connect, $heroManagerId)) == 0 ){
        $_SESSION["toast"] = "Unlock a hero in My Characters first.";
      } else if ( $opponentId > 0 && mysqli_num_rows($resultOpp) < 1 ){
        $_SESSION["toast"] = "This opponent is not available.";
      } else if ( !spendToken($connect, $heroManagerId, 2) ){
        $_SESSION["toast"] = "Not enough Arena tokens.";
      } else {
        $oppTeam = mysqli_real_escape_string($connect, json_encode(heroOpponentTeam($connect, $opponentId)));
        mysqli_query($connect, "INSERT INTO gherobattle (challenger_ID, spiritmanager_ID, oppTeam, battleStatus)
                                VALUES ($heroManagerId, $opponentId, '$oppTeam', 1)");
      }

      header("Location: battle.php?mode=hero");
      exit;
    }

    // 2. Choose your team (ordered ids, front first): saves the team stats
    if ( isset($_POST["sentHeroTeam"]) ){
      $battleId = (int)$_POST["sentHeroTeam"];
      $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $_POST["heroIds"] ?? '')))));
      $ids = array_slice($ids, 0, HERO_TEAM_SIZE);

      $owned = heroPlayerHeroes($connect, $heroManagerId);
      $teamSize = min(HERO_TEAM_SIZE, count($owned));
      $chosen = heroPlayerHeroes($connect, $heroManagerId, $ids);

      if ( $teamSize > 0 && count($chosen) == $teamSize ){
        $team = [];
        foreach ($chosen as $row) { $team[] = heroUnit($connect, $row); }
        $myTeam = mysqli_real_escape_string($connect, json_encode($team));

        mysqli_query($connect, "UPDATE gherobattle SET myTeam = '$myTeam', battleStatus = 2, DateEdit = NOW()
                                WHERE gherobattle_ID = $battleId AND challenger_ID = $heroManagerId AND battleStatus = 1 AND active = 1");
      } else {
        $_SESSION["toast"] = "Choose $teamSize heroes.";
      }

      header("Location: battle.php?mode=hero");
      exit;
    }

    // 3. Fight: the result comes from the saved teams, nothing the page posts decides it
    if ( isset($_POST["sentHeroFight"]) ){
      $battleId = (int)$_POST["sentHeroFight"];

      $resultBattle = mysqli_query($connect, "SELECT myTeam, oppTeam FROM gherobattle
                                              WHERE gherobattle_ID = $battleId AND challenger_ID = $heroManagerId AND battleStatus = 2 AND active = 1");
      $rowBattle = mysqli_fetch_assoc($resultBattle);

      if ( $rowBattle ){
        $battle = heroBuildBattle(json_decode($rowBattle['myTeam'], true) ?: [], json_decode($rowBattle['oppTeam'], true) ?: []);

        if ( $battle ){
          $result = ['my' => 1, 'opp' => 2, 'draw' => 3][$battle['winner']];
          mysqli_query($connect, "UPDATE gherobattle SET result = $result, battleStatus = 3, DateEdit = NOW()
                                  WHERE gherobattle_ID = $battleId AND challenger_ID = $heroManagerId AND battleStatus = 2");
        }
      }

      header("Location: battle.php?mode=hero");
      exit;
    }
  }
