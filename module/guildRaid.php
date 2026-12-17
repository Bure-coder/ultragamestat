<?php
  /* Guild raid (included by module/header.php before any output).

     Every action is worked out on the server and is safe against double clicks and parallel requests:
       - Bomb: a plain form post (sentAddRaid) -> the cooldown is claimed with one conditional UPDATE, the damage is applied
         with GREATEST(currentHP - dmg, 0), then the page is redirected (PRG) with a toast.
       - Fight: JSON (raidAction=fight), costs 1 Raid token (refills 1 every 10 hours, max 3). The player picks heroes, the server plays HERO_TEAM_SIZE heroes against the boss for
         RAID_FIGHT_TURNS turns with the UnderStation engine (underStrike / underEnemyPhase), then the boss retreats. The
         player gets XP and credits scaled to their level; every point of damage dealt is removed from the boss HP.
       - Defeat: the request that brings the HP to 0 claims guildjctraid.rewarded and hands out the rewards once:
         everyone who damaged the boss gets credits/XP by damage share, and whoever threw a bomb in the last 24 hours
         gets a base reward too. Each reward is logged in guildraidreward (shown once as a toast).
     Guild XP: a defeated boss gives the guild RAID_GUILD_XP x tier XP. Level N needs 100 x N XP. Each guild level makes the
     bomb stronger (raidBombRange) and every member gets an alert on the guild page (table guildnotice).
     Tables: sql/guild_raid.sql. Next boss: RAID_NEXT_BOSS_HOURS after a boss is defeated, the guild gets the next (stronger) boss of RAID_NEXT_BOSS (raidSpawnNext). */

  const RAID_BOMB_BASE = [5, 8];       // bomb damage range of a level 1 guild...
  const RAID_BOMB_PER_LEVEL = [2, 3];  // ...plus this per guild level above 1 (level 2: 7-11, level 3: 9-14...)
  const RAID_GUILD_XP = 100;           // guild XP for a defeated boss, x boss tier
  const RAID_BOMB_HOURS = 12;          // x boss tier
  const RAID_TOKEN_HOURS = 10;         // 1 Raid token every 10 hours...
  const RAID_TOKEN_MAX = 3;            // ...up to 3; a fight costs 1
  const RAID_FIRST_BOSS = 1;           // galaxyraid_ID of the boss a guild raid starts with (Rogue Crusher)
  const RAID_NEXT_BOSS = [1 => 101];   // defeated boss => the Tier 2 version that follows it (galaxyraid ids, see sql/guild_raid.sql)
  const RAID_NEXT_BOSS_HOURS = 48;     // the next boss arrives this many hours after the defeat
  const RAID_FIGHT_TURNS = 3;
  const RAID_FIGHT_CREDITS = [30, 15]; // credits = 30 + 15 x player level
  const RAID_FIGHT_XP = [5, 2];        // player XP = 5 + 2 x player level
  const RAID_FIGHT_HERO_XP = [8, 3];   // XP of each hero = 8 + 3 x player level
  const RAID_BASE_CREDITS = 100;       // x tier, for the players who threw a bomb in the last 24 hours
  const RAID_BASE_XP = 10;             // x tier
  const RAID_POOL_CREDITS = 1;         // x max HP x tier, shared by damage (1000 HP boss = 1000 credits)
  const RAID_POOL_XP = 40;             // x tier, shared by damage
  const RAID_MIN_CREDITS = 25;         // everyone who damaged the boss

  function raidTokenInfo($connect, $managerId) {
    return regenTokens($connect, $managerId, TOKEN_RAID, RAID_TOKEN_HOURS, RAID_TOKEN_MAX);
  }

  function guildXpNeeded($level) { return 100 * max(1, (int)$level); }

  // [min, max] damage of a bomb for a guild level
  function raidBombRange($guildLevel) {
    $up = max(0, (int)$guildLevel - 1);
    return [RAID_BOMB_BASE[0] + RAID_BOMB_PER_LEVEL[0] * $up, RAID_BOMB_BASE[1] + RAID_BOMB_PER_LEVEL[1] * $up];
  }

  // Adds guild XP (only called by the request that claimed the defeat rewards). A level up is announced to every member.
  function raidGuildXp($connect, $guildId, $xp) {
    $guildId = (int)$guildId;
    $result = mysqli_query($connect, "SELECT guildLvl, guildExp FROM guild WHERE guild_ID = $guildId");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    if (!$row) { return; }
    $level = max(1, (int)$row['guildLvl']);
    $exp = (int)$row['guildExp'] + (int)$xp;
    $before = $level;
    while ($exp >= guildXpNeeded($level)) { $exp -= guildXpNeeded($level); $level++; }
    mysqli_query($connect, "UPDATE guild SET guildLvl = $level, guildExp = $exp WHERE guild_ID = $guildId");
    if ($level > $before) {
      mysqli_query($connect, "INSERT INTO guildnotice (guild_ID, spiritmanager_ID, kind, value)
                              SELECT $guildId, spiritmanager_ID, 'levelup', $level FROM guildjctmanager WHERE guild_ID = $guildId");
    }
  }

  function raidReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $a = mysqli_query($connect, "SHOW COLUMNS FROM guildjctraid LIKE 'rewarded'");
      $b = mysqli_query($connect, "SHOW TABLES LIKE 'guildraidreward'");
      $c = mysqli_query($connect, "SHOW TABLES LIKE 'guildnotice'");
      $ready = ($a && mysqli_num_rows($a) > 0 && $b && mysqli_num_rows($b) > 0 && $c && mysqli_num_rows($c) > 0);
    }
    return $ready;
  }

  // Gives the guild the next boss once RAID_NEXT_BOSS_HOURS have passed since the defeat. One conditional INSERT per boss: safe
  // against parallel requests. Returns [defeated boss id => seconds left] for the bosses that are still waiting.
  function raidSpawnNext($connect, $guildId) {
    $guildId = (int)$guildId;
    $waiting = [];
    foreach (RAID_NEXT_BOSS as $from => $to) {
      $from = (int)$from; $to = (int)$to;
      mysqli_query($connect, "INSERT INTO guildjctraid (guild_ID, galaxyraid_ID, currentHP)
                              SELECT $guildId, gr.galaxyraid_ID, gr.maxHP FROM galaxyraid gr
                              INNER JOIN guildjctraid d ON d.guild_ID = $guildId AND d.galaxyraid_ID = $from AND d.currentHP <= 0
                                    AND d.DateDefeated IS NOT NULL AND d.DateDefeated <= DATE_SUB(NOW(), INTERVAL ".RAID_NEXT_BOSS_HOURS." HOUR)
                              WHERE gr.galaxyraid_ID = $to AND gr.Active = 1
                              AND NOT EXISTS (SELECT 1 FROM guildjctraid x WHERE x.guild_ID = $guildId AND x.galaxyraid_ID = $to)");
      $result = mysqli_query($connect, "SELECT TIMESTAMPDIFF(SECOND, NOW(), DATE_ADD(d.DateDefeated, INTERVAL ".RAID_NEXT_BOSS_HOURS." HOUR)) AS remain
                                        FROM guildjctraid d WHERE d.guild_ID = $guildId AND d.galaxyraid_ID = $from AND d.currentHP <= 0 AND d.DateDefeated IS NOT NULL
                                        AND NOT EXISTS (SELECT 1 FROM guildjctraid x WHERE x.guild_ID = $guildId AND x.galaxyraid_ID = $to)");
      $row = $result ? mysqli_fetch_assoc($result) : null;
      if ($row) { $waiting[$from] = max(0, (int)$row['remain']); }
    }
    return $waiting;
  }

  // The guild boss of a member (null when the player is not in that guild or the boss is not assigned)
  function raidBoss($connect, $managerId, $raidId) {
    $managerId = (int)$managerId; $raidId = (int)$raidId;
    $result = mysqli_query($connect, "SELECT gr.*, gjr.guild_ID, gjr.currentHP, g.guildLvl
                                      FROM guildjctmanager gjm
                                      INNER JOIN guildjctraid gjr ON gjr.guild_ID = gjm.guild_ID AND gjr.galaxyraid_ID = $raidId
                                      INNER JOIN galaxyraid gr ON gr.galaxyraid_ID = gjr.galaxyraid_ID AND gr.Active = 1
                                      INNER JOIN guild g ON g.guild_ID = gjr.guild_ID
                                      WHERE gjm.spiritmanager_ID = $managerId LIMIT 1");
    return $result ? mysqli_fetch_assoc($result) : null;
  }

  // Seconds left on a cooldown column of the player's raid row (0 = ready)
  function raidCooldown($connect, $managerId, $raidId, $column) {
    $result = mysqli_query($connect, "SELECT GREATEST(0, TIMESTAMPDIFF(SECOND, NOW(), $column)) AS remain
                                      FROM graidjctmanager WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyraid_ID = ".(int)$raidId." LIMIT 1");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    return $row ? (int)$row['remain'] : 0;
  }

  function raidEnsureRow($connect, $managerId, $guildId, $raidId) {
    $result = mysqli_query($connect, "SELECT 1 FROM graidjctmanager WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyraid_ID = ".(int)$raidId." LIMIT 1");
    if (!$result || mysqli_num_rows($result) == 0) {
      mysqli_query($connect, "INSERT IGNORE INTO graidjctmanager (galaxyraid_ID, spiritmanager_ID, guild_ID, Qty, totalClaim, totalDamage, DateLastClaim, DateNextClaim)
                              VALUES (".(int)$raidId.", ".(int)$managerId.", ".(int)$guildId.", 0, 0, 0, '2000-01-01 00:00:00', '2000-01-01 00:00:00')");
    }
  }

  // Claims the bomb cooldown with one conditional UPDATE: only one of two parallel requests gets true
  function raidClaim($connect, $managerId, $guildId, $raidId, $hours) {
    raidEnsureRow($connect, $managerId, $guildId, $raidId);
    mysqli_query($connect, "UPDATE graidjctmanager SET DateLastClaim = NOW(), DateNextClaim = DATE_ADD(NOW(), INTERVAL ".(int)$hours." HOUR),
                                   totalClaim = totalClaim + 1, guild_ID = ".(int)$guildId."
                            WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyraid_ID = ".(int)$raidId." AND DateNextClaim <= NOW()");
    return mysqli_affected_rows($connect) > 0;
  }

  function raidReleaseClaim($connect, $managerId, $raidId) {
    mysqli_query($connect, "UPDATE graidjctmanager SET DateNextClaim = NOW() WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyraid_ID = ".(int)$raidId);
  }

  // Removes up to $dmg HP, never below 0. Returns what was really removed (0 = the boss was already defeated) and
  // whether this request defeated it.
  function raidApplyDamage($connect, $managerId, $guildId, $raidId, $dmg) {
    $dmg = max(1, (int)$dmg);
    mysqli_query($connect, "SET @raidBefore = 0");
    mysqli_query($connect, "UPDATE guildjctraid SET currentHP = GREATEST((@raidBefore := currentHP) - $dmg, 0), DateEdit = NOW()
                            WHERE guild_ID = ".(int)$guildId." AND galaxyraid_ID = ".(int)$raidId." AND currentHP > 0");
    if (mysqli_affected_rows($connect) < 1) { return ['applied' => 0, 'defeated' => false]; }
    $result = mysqli_query($connect, "SELECT @raidBefore AS b");
    $before = (int)mysqli_fetch_assoc($result)['b'];
    $applied = min($dmg, $before);

    mysqli_query($connect, "UPDATE graidjctmanager SET totalDamage = totalDamage + $applied
                            WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyraid_ID = ".(int)$raidId);
    return ['applied' => $applied, 'defeated' => ($before - $dmg <= 0)];
  }

  // Hands out the defeat rewards once (the request that claims `rewarded` does it)
  function raidRewards($connect, $guildId, $raidId, $tier, $maxHp) {
    $guildId = (int)$guildId; $raidId = (int)$raidId; $tier = max(1, (int)$tier);
    mysqli_query($connect, "UPDATE guildjctraid SET rewarded = 1, DateDefeated = NOW()
                            WHERE guild_ID = $guildId AND galaxyraid_ID = $raidId AND currentHP <= 0 AND rewarded = 0");
    if (mysqli_affected_rows($connect) < 1) { return; }

    $players = [];
    $totalDamage = 0;
    $result = mysqli_query($connect, "SELECT spiritmanager_ID, totalDamage, (DateLastClaim >= DATE_SUB(NOW(), INTERVAL 24 HOUR) AND totalClaim > 0) AS active
                                      FROM graidjctmanager WHERE guild_ID = $guildId AND galaxyraid_ID = $raidId");
    while ($result && ($row = mysqli_fetch_assoc($result))) {
      if ((int)$row['totalDamage'] > 0 || (int)$row['active']) { $players[] = $row; $totalDamage += (int)$row['totalDamage']; }
    }

    foreach ($players as $p) {
      $id = (int)$p['spiritmanager_ID'];
      $damage = (int)$p['totalDamage'];
      $share = $totalDamage > 0 ? $damage / $totalDamage : 0;
      $credits = 0; $exp = 0;
      if ($damage > 0) {
        $credits += max(RAID_MIN_CREDITS, (int)round($share * RAID_POOL_CREDITS * $maxHp * $tier));
        $exp += (int)round($share * RAID_POOL_XP * $tier);
      }
      if ((int)$p['active']) { $credits += RAID_BASE_CREDITS * $tier; $exp += RAID_BASE_XP * $tier; }

      mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, nbExp = nbExp + $exp, DateUpdated = NOW() WHERE SpiritManager_ID = $id");
      mysqli_query($connect, "INSERT INTO guildraidreward (guild_ID, galaxyraid_ID, spiritmanager_ID, damage, credits, exp, activeBonus)
                              VALUES ($guildId, $raidId, $id, $damage, $credits, $exp, ".((int)$p['active'] ? 1 : 0).")");
    }

    raidGuildXp($connect, $guildId, RAID_GUILD_XP * $tier);
  }

  // The raid log (guildactivity) is the guild's own log: its rows have a kind (sql/raid_log_kind.sql), not a story activity id.
  // Without the kind column the old ids are used (16 bomb, 17 fight).
  define('RAID_LOG_BOMB', 1);
  define('RAID_LOG_FIGHT', 2);

  function raidLogKindReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $r = mysqli_query($connect, "SHOW COLUMNS FROM guildactivity LIKE 'kind'");
      $ready = ($r && mysqli_num_rows($r) > 0);
    }
    return $ready;
  }

  function raidLog($connect, $managerId, $guildId, $raidId, $damage, $kind) {
    if (raidLogKindReady($connect)) {
      mysqli_query($connect, "INSERT INTO guildactivity (galaxyactivity_ID, kind, activityItem_ID, spiritmanager_ID, guild_ID, totalDamage)
                              VALUES (0, ".(int)$kind.", ".(int)$raidId.", ".(int)$managerId.", ".(int)$guildId.", ".(int)$damage.")");
    } else {
      mysqli_query($connect, "INSERT INTO guildactivity (galaxyactivity_ID, activityItem_ID, spiritmanager_ID, guild_ID, totalDamage)
                              VALUES (".($kind == RAID_LOG_FIGHT ? 17 : 16).", ".(int)$raidId.", ".(int)$managerId.", ".(int)$guildId.", ".(int)$damage.")");
    }
  }

  // The boss as a fight unit: the stats of the galaxyraid row, with a floor so the guild boss always hits and is tough.
  // Its HP is not used (it retreats after RAID_FIGHT_TURNS turns).
  function raidFightBoss($boss) {
    $tier = max(1, (int)$boss['tierLevel']);
    return ['key' => 'e0', 'raidId' => (int)$boss['galaxyraid_ID'], 'name' => $boss['Name'], 'level' => $tier,
            'hp' => 1000000, 'maxHp' => 1000000, 'armor' => max(8, (int)($boss['armor'] ?? 0)),
            'dmg' => max(28, (int)$boss['damage']) * $tier, 'mHits' => max(3, (int)($boss['m_hits'] ?? 0)), 'mPierce' => 0,
            'rHits' => 0, 'rPierce' => 0, 'spread' => 1, 'expGain' => 0];
  }

  function raidReply($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
  }

  /* Start the raid of a guild that has none yet (form post, then redirect) ---------------------------------- */
  if ( isset($_POST["sentStartRaid"]) && isset($_SESSION["ManagerId"]) ){
    $raidManagerId = (int)$_SESSION["ManagerId"];
    $msg = "You can't do this right now.";
    $resultMyGuild = raidReady($connect) ? mysqli_query($connect, "SELECT guild_ID FROM guildjctmanager WHERE spiritmanager_ID = $raidManagerId LIMIT 1") : null;
    $myGuild = $resultMyGuild ? mysqli_fetch_assoc($resultMyGuild) : null;
    if ( $myGuild ) {
      $guildId = (int)$myGuild['guild_ID'];
      $firstBoss = RAID_FIRST_BOSS;
      // one conditional INSERT: a double click or two members at once create the raid only once
      mysqli_query($connect, "INSERT INTO guildjctraid (guild_ID, galaxyraid_ID, currentHP)
                              SELECT $guildId, gr.galaxyraid_ID, gr.maxHP FROM galaxyraid gr
                              WHERE gr.galaxyraid_ID = $firstBoss AND gr.Active = 1
                              AND NOT EXISTS (SELECT 1 FROM guildjctraid x WHERE x.guild_ID = $guildId AND x.galaxyraid_ID = $firstBoss)");
      $msg = mysqli_affected_rows($connect) == 1 ? "The guild raid has started!" : "Your guild already has this raid.";
    }
    $_SESSION["toast"] = $msg;
    header("Location: guild.php");
    exit;
  }

  /* Bomb (form post, then redirect) ----------------------------------------------------------------------- */
  if ( isset($_POST["sentAddRaid"]) && isset($_SESSION["ManagerId"]) ){
    $raidManagerId = (int)$_SESSION["ManagerId"];
    $raidId = (int)($_POST["addRaidId"] ?? 0);
    $msg = "You can't do this right now.";

    $boss = raidReady($connect) ? raidBoss($connect, $raidManagerId, $raidId) : null;
    if ( !$boss ) {
      $msg = "This boss is not available.";
    } else if ( (int)$boss['currentHP'] <= 0 ) {
      $msg = $boss['Name']." is already defeated.";
    } else if ( !raidClaim($connect, $raidManagerId, $boss['guild_ID'], $raidId, RAID_BOMB_HOURS * max(1, (int)$boss['tierLevel'])) ) {
      $msg = "Your bomb is not ready yet.";
    } else {
      $range = raidBombRange($boss['guildLvl']);
      $dmg = rand($range[0], $range[1]);
      $res = raidApplyDamage($connect, $raidManagerId, $boss['guild_ID'], $raidId, $dmg);
      if ( $res['applied'] < 1 ) {
        raidReleaseClaim($connect, $raidManagerId, $raidId);
        $msg = $boss['Name']." is already defeated.";
      } else {
        raidLog($connect, $raidManagerId, $boss['guild_ID'], $raidId, $res['applied'], RAID_LOG_BOMB);
        $msg = "You threw a bomb for ".$res['applied']." damage!";
        $skill = addSkillExp($raidManagerId, 13, "Raid", $connect);
        if ( $skill ) { $msg .= " ".$skill; }
        if ( $res['defeated'] ) {
          raidRewards($connect, $boss['guild_ID'], $raidId, $boss['tierLevel'], $boss['maxHP']);
          $msg = $boss['Name']." has been defeated! ".$msg;
        }
      }
    }
    $_SESSION["toast"] = $msg;
    header("Location: guild.php");
    exit;
  }

  /* Fight (JSON) ------------------------------------------------------------------------------------------ */
  if ( isset($_POST["raidAction"]) && isset($_SESSION["ManagerId"]) ){
    $raidManagerId = (int)$_SESSION["ManagerId"];
    $raidId = (int)($_POST["raidId"] ?? 0);

    if ( !raidReady($connect) || !heroTableReady($connect) ) { raidReply(['ok' => false, 'error' => 'The guild raid is not set up yet.']); }
    $boss = raidBoss($connect, $raidManagerId, $raidId);
    if ( !$boss ) { raidReply(['ok' => false, 'error' => 'This boss is not available.']); }
    if ( (int)$boss['currentHP'] <= 0 ) { raidReply(['ok' => false, 'error' => $boss['Name'].' is already defeated.']); }

    $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $_POST["heroIds"] ?? '')))));
    $owned = heroPlayerHeroes($connect, $raidManagerId);
    $teamSize = min(HERO_TEAM_SIZE, count($owned));
    $chosen = heroPlayerHeroes($connect, $raidManagerId, array_slice($ids, 0, HERO_TEAM_SIZE));
    if ( count($owned) < GUILD_RAID_MIN_HEROES ) { raidReply(['ok' => false, 'error' => 'You need at least '.GUILD_RAID_MIN_HEROES.' character to fight the raid boss.']); }
    if ( $teamSize == 0 || count($chosen) != $teamSize ) { raidReply(['ok' => false, 'error' => "Choose $teamSize heroes."]); }
    raidTokenInfo($connect, $raidManagerId);
    if ( !spendToken($connect, $raidManagerId, TOKEN_RAID) ) { raidReply(['ok' => false, 'error' => 'Not enough Raid tokens.']); }
    // a fight is a played raid (a bomb is not): counted on the player's row for this boss (stats page, missions, guild page)
    raidEnsureRow($connect, $raidManagerId, (int)$boss['guild_ID'], $raidId);
    mysqli_query($connect, "UPDATE graidjctmanager SET totalFights = totalFights + 1 WHERE spiritmanager_ID = $raidManagerId AND galaxyraid_ID = $raidId");
    // heroes are not hurt for good: nothing about the fight is kept except the rewards and the damage

    $heroes = [];
    foreach ($chosen as $row) { $unit = heroUnit($connect, $row); $heroes[] = $unit + ['key' => 'h'.$unit['heroId'], 'maxHp' => $unit['hp']]; }
    $start = $heroes;
    $st = ['turn' => 1, 'phase' => 'player', 'acted' => [], 'heroes' => $heroes, 'enemies' => [raidFightBoss($boss)]];

    $turns = [];
    $dealt = 0;
    for ($t = 1; $t <= RAID_FIGHT_TURNS && $st['phase'] != 'lost'; $t++) {
      $events = [];
      foreach (array_column($st['heroes'], 'key') as $key) { // front hero first, each hero acts once
        $res = underPlayerAttack($st, $key);
        if ( isset($res['events']) ) { $events = array_merge($events, $res['events']); }
      }
      foreach ($events as $ev) { foreach ($ev['targets'] as $tg) { $dealt += $tg['dmg']; } }
      $events = array_merge($events, underEnemyPhase($st));
      $turns[] = ['turn' => $t, 'events' => $events, 'heroes' => array_map(function($h) { return ['key' => $h['key'], 'hp' => $h['hp']]; }, $st['heroes'])];
    }

    $playerRow = mysqli_fetch_assoc(mysqli_query($connect, "SELECT nbExp FROM spiritmanager WHERE SpiritManager_ID = $raidManagerId"));
    $level = playerLevelInfo($playerRow['nbExp'] ?? 0)['level'];
    // the whole team knocked out ends the fight early: the damage is kept, the rewards are partial (turns played / turns)
    $knockedOut = ($st['phase'] == 'lost');
    $factor = $knockedOut ? count($turns) / RAID_FIGHT_TURNS : 1;
    $credits = (int)round((RAID_FIGHT_CREDITS[0] + RAID_FIGHT_CREDITS[1] * $level) * $factor);
    $playerXp = (int)round((RAID_FIGHT_XP[0] + RAID_FIGHT_XP[1] * $level) * $factor);
    $heroXp = (int)round((RAID_FIGHT_HERO_XP[0] + RAID_FIGHT_HERO_XP[1] * $level) * $factor);

    mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, nbExp = nbExp + $playerXp, DateUpdated = NOW() WHERE SpiritManager_ID = $raidManagerId");
    $heroRewards = [];
    foreach ($start as $h) {
      $res = underGrantHeroXp($connect, $raidManagerId, $h['heroId'], $heroXp);
      if ($res) { $heroRewards[] = ['key' => $h['key'], 'name' => $h['name'], 'img' => $h['img'], 'xp' => $heroXp] + $res; }
    }

    $bossDmg = $dealt;
    $removed = 0; $defeated = false;
    if ( $bossDmg > 0 ) {
      $res = raidApplyDamage($connect, $raidManagerId, $boss['guild_ID'], $raidId, $bossDmg);
      $removed = $res['applied'];
      if ( $removed > 0 ) { raidLog($connect, $raidManagerId, $boss['guild_ID'], $raidId, $removed, RAID_LOG_FIGHT); }
      if ( $res['defeated'] ) { raidRewards($connect, $boss['guild_ID'], $raidId, $boss['tierLevel'], $boss['maxHP']); $defeated = true; }
    }
    $skill = addSkillExp($raidManagerId, 13, "Raid", $connect);

    raidReply(['ok' => true, 'boss' => ['name' => $boss['Name'], 'key' => 'e0'], 'heroes' => $start, 'turns' => $turns,
               'bossHp' => (int)$boss['currentHP'], 'bossMax' => (int)$boss['maxHP'], 'dealt' => $dealt, 'removed' => $removed, 'defeated' => $defeated, 'knockedOut' => $knockedOut, 'token' => raidTokenInfo($connect, $raidManagerId),
               'rewards' => ['credits' => $credits, 'playerXp' => $playerXp, 'heroes' => $heroRewards, 'skill' => $skill]]);
  }

  /* Rewards waiting to be announced: shown once as a toast on the guild page */
  if ( isset($_SESSION["ManagerId"]) && basename($_SERVER['SCRIPT_NAME'] ?? '') == 'guild.php' && raidReady($connect) ){
    $raidManagerId = (int)$_SESSION["ManagerId"];
    $result = mysqli_query($connect, "SELECT guildraidreward_ID, credits, exp FROM guildraidreward WHERE spiritmanager_ID = $raidManagerId AND seen = 0");
    $ids = []; $credits = 0; $exp = 0;
    while ($result && ($row = mysqli_fetch_assoc($result))) { $ids[] = (int)$row['guildraidreward_ID']; $credits += (int)$row['credits']; $exp += (int)$row['exp']; }
    if ( count($ids) ){
      mysqli_query($connect, "UPDATE guildraidreward SET seen = 1 WHERE guildraidreward_ID IN (".implode(',', $ids).")");
      $note = "The guild boss was defeated! Your reward: ".number_format($credits)." credits and ".number_format($exp)." XP.";
      playerToast($connect, $raidManagerId, 'raid', $note);
    }
  }

  /* Guild level ups waiting to be announced (alert on the guild page, shown once) */
  $raidLevelUp = null;
  if ( isset($_SESSION["ManagerId"]) && basename($_SERVER['SCRIPT_NAME'] ?? '') == 'guild.php' && raidReady($connect) ){
    $noticeManagerId = (int)$_SESSION["ManagerId"];
    $result = mysqli_query($connect, "SELECT n.guildnotice_ID, n.value, g.Name FROM guildnotice n INNER JOIN guild g ON g.guild_ID = n.guild_ID
                                      WHERE n.spiritmanager_ID = $noticeManagerId AND n.kind = 'levelup' AND n.seen = 0 ORDER BY n.guildnotice_ID");
    $ids = []; $top = null;
    while ($result && ($row = mysqli_fetch_assoc($result))) { $ids[] = (int)$row['guildnotice_ID']; $top = $row; }
    if ( count($ids) ){
      mysqli_query($connect, "UPDATE guildnotice SET seen = 1 WHERE guildnotice_ID IN (".implode(',', $ids).")");
      $range = raidBombRange((int)$top['value']);
      $raidLevelUp = ['guild' => $top['Name'], 'level' => (int)$top['value'], 'min' => $range[0], 'max' => $range[1]];
      playerNoticeAdd($connect, $noticeManagerId, 'guild', $top['Name'].' reached level '.(int)$top['value'].': bombs do '.$range[0].'-'.$range[1].' damage now.', 1);
    }
  }
