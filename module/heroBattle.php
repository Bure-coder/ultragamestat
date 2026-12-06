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

     XP (heroBattleRewards): every hero of the team gets base XP (win 10, draw 6, loss 4) x a level multiplier
     1 + 0.15 x (enemy team average level - hero level), kept between x0.25 and x2, plus 2 XP per enemy hero it
     knocked out as front hero. Levels follow heroXpNeeded() (module/header.php). Stats don't change with levels.
  */

  define('HERO_TEAM_SIZE', 3);
  define('HERO_DEFENDER_RATIO', 0.7);        // NPC defenders: 70% of the average hero stats
  define('HERO_DEFENDER_DAMAGETYPE', 3);     // Bolt
  define('HERO_DEFENDER_NAME', 'Station Defender');
  define('HERO_DEFENDER_LEVEL_GAP', 2);      // defenders are 2 levels below the player's heroes
  define('HERO_XP_BASE', serialize(['my' => 10, 'draw' => 6, 'opp' => 4]));
  define('HERO_XP_KO', 2);
  define('HERO_PLAYER_XP', serialize(['my' => 6, 'draw' => 4, 'opp' => 3]));   // player XP for finishing a hero battle

  function heroTableReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $result = mysqli_query($connect, "SHOW TABLES LIKE 'gherobattle'");
      $ready = ($result && mysqli_num_rows($result) > 0);
    }
    return $ready;
  }

  // the rewards column was added after the table (sql/hero_battle_xp.sql)
  function heroRewardsReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $result = mysqli_query($connect, "SHOW COLUMNS FROM gherobattle LIKE 'rewards'");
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

  // Power level of a hero row (see heroPowerLevel in header.php)
  function heroRowPower($row) {
    return heroPowerLevel($row['basePower'], $row['health'], $row['armor'], $row['damage'], $row['heroTier'] ?? 1, $row['starLevel'] ?? 1, ($row['rarity'] ?? 1) ?: 1);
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
                                             hjm.starLevel, hjm.tierLevel AS heroTier, gc.tierLevel AS rarity,
                                             COALESCE(NULLIF(gh.name, ''), gc.cardName, gh.note) AS heroName,
                                             gh.m_hits, gh.m_damagetype_ID, gh.r_hits, gh.r_damagetype_ID
                                      FROM gherojctmanager hjm
                                      INNER JOIN ghero gh ON gh.ghero_ID = hjm.ghero_ID
                                      LEFT JOIN galaxycard gc ON gc.galaxycard_ID = hjm.galaxycard_ID
                                      WHERE hjm.spiritmanager_ID = $managerId $filter
                                      ORDER BY hjm.basePower DESC, hjm.gherojctmanager_ID");
    $heroes = [];
    while ($result && ($row = mysqli_fetch_assoc($result))) { $row['power'] = heroRowPower($row); $heroes[(int)$row['gherojctmanager_ID']] = $row; }
    uasort($heroes, function($a, $b) { return $b['power'] <=> $a['power']; });   // strongest first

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
      'heroId'  => (int)$row['gherojctmanager_ID'],
      'level'   => max(1, (int)$row['heroLevel']),
      'name'    => $row['heroName'],
      'img'     => (int)$row['galaxycard_ID'],
      'power'   => heroRowPower($row),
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
  function heroDefenderUnit($connect, $level = 1) {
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
        'power'   => heroPowerLevel(($avg['power'] ?? 100) * $r, ($avg['hp'] ?? 100) * $r, ($avg['armor'] ?? 20) * $r, ($avg['dmg'] ?? 30) * $r, 1, 1, 1),
        'hp'      => max(1, (int)round(($avg['hp'] ?? 100) * $r)),
        'armor'   => (int)round(($avg['armor'] ?? 20) * $r),
        'dmg'     => max(1, (int)round(($avg['dmg'] ?? 30) * $r)),
        'mHits'   => 2,
        'mPierce' => $pierce[HERO_DEFENDER_DAMAGETYPE] ?? 20,
        'rHits'   => 0,
        'rPierce' => 0,
      ];
    }
    return $unit + ['heroId' => 0, 'level' => max(1, (int)$level)];
  }

  // Opponent team: their strongest heroes, completed with defenders (0 = only defenders)
  function heroOpponentTeam($connect, $opponentId, $defenderLevel = 1) {
    $team = [];
    if ($opponentId > 0) {
      foreach (array_slice(heroPlayerHeroes($connect, $opponentId), 0, HERO_TEAM_SIZE) as $row) { $team[] = heroUnit($connect, $row); }
    }
    while (count($team) < HERO_TEAM_SIZE) { $team[] = heroDefenderUnit($connect, $defenderLevel); }
    return $team;
  }

  // Defender level for a player: average level of their best heroes, minus the gap
  function heroDefenderLevel($connect, $managerId) {
    $levels = [];
    foreach (array_slice(heroPlayerHeroes($connect, $managerId), 0, HERO_TEAM_SIZE) as $row) { $levels[] = max(1, (int)$row['heroLevel']); }
    return count($levels) ? max(1, (int)round(array_sum($levels) / count($levels)) - HERO_DEFENDER_LEVEL_GAP) : 1;
  }

  // XP of each hero of the challenger's team, applied to gherojctmanager (exp + level ups). Returns what the result screen shows.
  function heroBattleRewards($connect, $managerId, $myTeam, $oppTeam, $battle) {
    $managerId = (int)$managerId;
    $base = unserialize(HERO_XP_BASE)[$battle['winner']];

    $oppLevels = array_map(function($u) { return max(1, (int)($u['level'] ?? 1)); }, $oppTeam);
    $enemyLevel = count($oppLevels) ? array_sum($oppLevels) / count($oppLevels) : 1;

    // knock-outs: the front hero of the turn when the enemy front hero falls
    // damage dealt: every hit of the hero, melee in front and ranged from behind
    $kos = [];
    $dealt = [];
    foreach ($battle['turns'] as $turn) {
      if ($turn['opp']['defeated']) { $kos[$turn['my']['id']] = ($kos[$turn['my']['id']] ?? 0) + 1; }
      foreach ($turn['my']['attacks'] ?? [] as $attack) {
        $dealt[$attack['id']] = ($dealt[$attack['id']] ?? 0) + ($attack['sum'] ?? $attack['hits'] * $attack['dmg']);
      }
    }

    $rewards = [];
    foreach (array_values($myTeam) as $i => $unit) {
      $heroId = (int)($unit['heroId'] ?? 0);
      if ($heroId <= 0) { continue; }

      $result = mysqli_query($connect, "SELECT exp, heroLevel FROM gherojctmanager WHERE gherojctmanager_ID = $heroId AND spiritmanager_ID = $managerId");
      $row = mysqli_fetch_assoc($result);
      if (!$row) { continue; }

      $level = max(1, (int)$row['heroLevel']);
      $exp = max(0, (int)$row['exp']);
      $mult = max(0.25, min(2, 1 + 0.15 * ($enemyLevel - $level)));
      $ko = $kos['my'.$i] ?? 0;
      $xp = max(1, (int)round($base * $mult)) + HERO_XP_KO * $ko;

      $reward = ['heroId' => $heroId, 'name' => $unit['name'], 'img' => (int)$unit['img'], 'xp' => $xp, 'ko' => $ko, 'dmg' => $dealt['my'.$i] ?? 0,
                 'levelBefore' => $level, 'expBefore' => $exp, 'needBefore' => heroXpNeeded($level)];

      $exp += $xp;
      while ($exp >= heroXpNeeded($level)) { $exp -= heroXpNeeded($level); $level++; }

      mysqli_query($connect, "UPDATE gherojctmanager SET exp = $exp, heroLevel = $level
                              WHERE gherojctmanager_ID = $heroId AND spiritmanager_ID = $managerId");

      $rewards[] = $reward + ['levelAfter' => $level, 'expAfter' => $exp, 'needAfter' => heroXpNeeded($level)];
    }
    return $rewards;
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

      // attacks of each side (computed before any damage is applied: simultaneous). Hits go to the enemy front hero,
      // except the melee hits of a "spread" unit (raid boss): one hit per enemy hero in line, front first, repeating.
      $dmgTo = ['my' => [], 'opp' => []];
      foreach (['my' => 'opp', 'opp' => 'my'] as $side => $enemy) {
        $targets = $state[$enemy]['field'];
        $attacks = [];
        $total = 0;

        foreach ($state[$side]['field'] as $pos => $slot) {
          $unit = $cards[$slot['id']];
          if ($pos == 0) {
            $kind = 'melee'; $hits = $unit['mHits']; $pierce = $unit['mPierce'];
          } else if ($unit['rHits'] > 0) {
            $kind = 'ranged'; $hits = $unit['rHits']; $pierce = $unit['rPierce'];
          } else {
            continue;
          }

          $spread = ($pos == 0 && !empty($unit['spread']));
          $sum = 0;
          for ($h = 0; $h < $hits; $h++) {
            $tpos = $spread ? $h % count($targets) : 0;
            $hit = heroHitDamage($unit['dmg'], $cards[$targets[$tpos]['id']]['armor'], $pierce);
            $dmgTo[$enemy][$tpos] = ($dmgTo[$enemy][$tpos] ?? 0) + $hit;
            $sum += $hit;
          }

          $attack = ['id' => $slot['id'], 'name' => $unit['name'], 'kind' => $kind, 'hits' => $hits, 'dmg' => (int)round($sum / $hits), 'sum' => $sum, 'pierce' => $pierce];
          if ($spread) { $attack['spread'] = 1; }
          $attacks[] = $attack;
          $total += $sum;
        }

        $turn[$side]['attacks'] = $attacks;   // for the battle log
        $turn[$side]['total'] = $total;
      }

      // apply the damage: the front hero is reported as before, other heroes hit by a spread attack go in "also"
      foreach (['my', 'opp'] as $side) {
        $survivors = [];
        $also = [];
        foreach ($state[$side]['field'] as $pos => $slot) {
          $hpAfter = $slot['hp'] - ($dmgTo[$side][$pos] ?? 0);
          $info = ['id' => $slot['id'], 'hpBefore' => $slot['hp'], 'hpAfter' => max(0, $hpAfter), 'defeated' => ($hpAfter <= 0)];

          if ($pos == 0) { $turn[$side] += $info + ['draw' => 0]; }
          else if ($info['hpBefore'] != $info['hpAfter']) { $also[] = $info; }

          if ($hpAfter <= 0) { $state[$side]['discard'][] = $slot['id']; }
          else { $slot['hp'] = $hpAfter; $survivors[] = $slot; }
        }
        $state[$side]['field'] = $survivors;
        $turn[$side]['also'] = $also;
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



  /* UnderStation: enemy groups and raid bosses fight with the same engine ------------------------------------------
     Tables: gunderenemy (enemy types), gunderencounter (groups, enemyIds in line order), gherobattle.encounter_ID
     (sql/understation.sql). An encounter battle is a normal gherobattle row whose opponent is the encounter. */
  function underReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $ready = false;
      if (heroTableReady($connect)) {
        $a = mysqli_query($connect, "SHOW TABLES LIKE 'gunderencounter'");
        $b = mysqli_query($connect, "SHOW COLUMNS FROM gherobattle LIKE 'encounter_ID'");
        $ready = ($a && mysqli_num_rows($a) > 0 && $b && mysqli_num_rows($b) > 0);
      }
    }
    return $ready;
  }

  function underEnemyUnit($connect, $enemy) {
    $pierce = heroPierceRatios($connect);
    return [
      'heroId'  => 0,
      'level'   => max(1, (int)$enemy['level']),
      'name'    => $enemy['name'],
      'img'     => 0,
      'power'   => heroPowerLevel(100, $enemy['hp'], $enemy['armor'], $enemy['dmg'], 1, 1, 1),
      'hp'      => max(1, (int)$enemy['hp']),
      'armor'   => (int)$enemy['armor'],
      'dmg'     => max(1, (int)$enemy['dmg']),
      'mHits'   => max(1, (int)$enemy['m_hits']),
      'mPierce' => $pierce[(int)$enemy['m_damagetype_ID']] ?? 0,
      'rHits'   => (int)$enemy['r_hits'],
      'rPierce' => $pierce[(int)$enemy['r_damagetype_ID']] ?? 0,
      'spread'  => (int)$enemy['spread'],
    ];
  }

  // Active encounters (or one by id), each with its team of enemy units
  function underEncounters($connect, $encounterId = 0) {
    $encounterId = (int)$encounterId;
    $where = $encounterId > 0 ? "AND gunderencounter_ID = $encounterId" : '';
    $result = mysqli_query($connect, "SELECT * FROM gunderencounter WHERE active = 1 $where ORDER BY listOrder, gunderencounter_ID");
    $encounters = [];
    while ($result && ($row = mysqli_fetch_assoc($result))) {
      $team = [];
      foreach (array_filter(array_map('intval', explode(',', $row['enemyIds']))) as $enemyId) {
        $resultEnemy = mysqli_query($connect, "SELECT * FROM gunderenemy WHERE gunderenemy_ID = $enemyId AND active = 1");
        $enemy = $resultEnemy ? mysqli_fetch_assoc($resultEnemy) : null;
        if ($enemy) { $team[] = underEnemyUnit($connect, $enemy); }
      }
      if (count($team)) { $encounters[] = $row + ['team' => $team]; }
    }
    return $encounters;
  }

  // Page of a battle: encounter battles are played on understation.php
  function heroPageUrl($connect, $battleId) {
    if (underReady($connect)) {
      $result = mysqli_query($connect, "SELECT encounter_ID FROM gherobattle WHERE gherobattle_ID = ".(int)$battleId);
      $row = $result ? mysqli_fetch_assoc($result) : null;
      if ($row && (int)$row['encounter_ID'] > 0) { return 'understation.php'; }
    }
    return 'battle.php?mode=hero';
  }

  function heroPageResultUrl($connect, $battleId) {
    $url = heroPageUrl($connect, $battleId);
    return $url.(strpos($url, '?') === false ? '?' : '&').'result='.(int)$battleId;
  }

  /* Handlers ------------------------------------------------------------------------------------------ */
  if ( isset($_SESSION["ManagerId"]) && heroTableReady($connect) ){
    $heroManagerId = (int)$_SESSION["ManagerId"];

    // 0. UnderStation: start a fight against an encounter (enemy group / raid boss): spends 1 Arena token
    if ( isset($_POST["sentUnderBattle"]) ){
      $encounterId = (int)$_POST["sentUnderBattle"];
      $encounters = underReady($connect) ? underEncounters($connect, $encounterId) : [];

      $resultOpen = mysqli_query($connect, "SELECT gherobattle_ID FROM gherobattle
                                            WHERE active = 1 AND battleStatus IN (1,2) AND challenger_ID = $heroManagerId");

      if ( mysqli_num_rows($resultOpen) > 0 ){
        $_SESSION["toast"] = "Finish your current battle first.";
      } else if ( count(heroPlayerHeroes($connect, $heroManagerId)) == 0 ){
        $_SESSION["toast"] = "Unlock a hero in My Characters first.";
      } else if ( count($encounters) == 0 ){
        $_SESSION["toast"] = "This encounter is not available.";
      } else if ( !spendToken($connect, $heroManagerId, TOKEN_ARENA) ){
        $_SESSION["toast"] = "Not enough Arena tokens.";
      } else {
        $oppTeam = mysqli_real_escape_string($connect, json_encode($encounters[0]['team']));
        mysqli_query($connect, "INSERT INTO gherobattle (challenger_ID, spiritmanager_ID, encounter_ID, oppTeam, battleStatus)
                                VALUES ($heroManagerId, 0, $encounterId, '$oppTeam', 1)");
      }

      header("Location: understation.php");
      exit;
    }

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
      } else if ( !spendToken($connect, $heroManagerId, TOKEN_ARENA) ){
        $_SESSION["toast"] = "Not enough Arena tokens.";
      } else {
        $oppTeam = mysqli_real_escape_string($connect, json_encode(heroOpponentTeam($connect, $opponentId, heroDefenderLevel($connect, $heroManagerId))));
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

      header("Location: ".heroPageUrl($connect, $battleId));
      exit;
    }

    // 3. Fight: the result comes from the saved teams, nothing the page posts decides it
    if ( isset($_POST["sentHeroFight"]) ){
      $battleId = (int)$_POST["sentHeroFight"];

      $resultBattle = mysqli_query($connect, "SELECT myTeam, oppTeam FROM gherobattle
                                              WHERE gherobattle_ID = $battleId AND challenger_ID = $heroManagerId AND battleStatus = 2 AND active = 1");
      $rowBattle = mysqli_fetch_assoc($resultBattle);

      if ( $rowBattle ){
        $myTeam = json_decode($rowBattle['myTeam'], true) ?: [];
        $oppTeam = json_decode($rowBattle['oppTeam'], true) ?: [];
        $battle = heroBuildBattle($myTeam, $oppTeam);

        if ( $battle ){
          $result = ['my' => 1, 'opp' => 2, 'draw' => 3][$battle['winner']];

          // close the battle first: only the request that closes it gives the XP (no double reward on a resubmit)
          mysqli_query($connect, "UPDATE gherobattle SET result = $result, battleStatus = 3, DateEdit = NOW()
                                  WHERE gherobattle_ID = $battleId AND challenger_ID = $heroManagerId AND battleStatus = 2");

          if ( mysqli_affected_rows($connect) > 0 ){
            $rewards = heroBattleRewards($connect, $heroManagerId, $myTeam, $oppTeam, $battle);

            // player XP: kept for the popup on the result screen (shown once). A level up is shown there, not by the header popup.
            $playerGain = unserialize(HERO_PLAYER_XP)[$battle['winner']];
            $resultExp = mysqli_query($connect, "SELECT nbExp FROM spiritmanager WHERE SpiritManager_ID = $heroManagerId");
            $rowExp = mysqli_fetch_assoc($resultExp);
            if ( $rowExp ){
              $expBefore = (int)$rowExp['nbExp'];
              mysqli_query($connect, "UPDATE spiritmanager SET nbExp = nbExp + $playerGain, DateUpdated = NOW() WHERE SpiritManager_ID = $heroManagerId");
              $_SESSION["battleXp"] = ['battleId' => $battleId, 'before' => $expBefore, 'gain' => $playerGain, 'result' => $result];
              $_SESSION["levelSeen"][$heroManagerId] = playerLevelInfo($expBefore + $playerGain)['level'];
            }

            if ( heroRewardsReady($connect) ){
              $rewardsSql = mysqli_real_escape_string($connect, json_encode($rewards));
              mysqli_query($connect, "UPDATE gherobattle SET rewards = '$rewardsSql' WHERE gherobattle_ID = $battleId");
            }
          }
        }
      }

      header("Location: ".heroPageResultUrl($connect, $battleId));
      exit;
    }
  }
