<?php
  /* Probe Launcher (included by module/header.php; the page is the Probe Launcher panel of indexLive.php).

     The player picks a direction (1 left, 2 up, 3 right) and a probe. The probe travels in that direction from the
     middle of a grid and scans the spaces on its way: every scanned space has a 25% chance to hold a space rock (5-25
     credits) and always gives 1 intel shard. The 3rd space is richer: 50% rock, 25% to hold a spatial anomaly (1 shard
     of the Codex entry "Spatial Anomaly") and 2 Deep Space Intel shards (the generic lore entry "Deep Space Intel" of the Codex).
       Basic probe:     free, once a day (recharges at midnight, server time), scans 1 space.
       Sponsored probe: spends nothing but needs one of the player's Tier 2+ survey choices as sponsor (chosen by the
                        player). A Tier 2 sponsor lets it scan 2 spaces, Tier 3 scans 3. Each sponsor can launch one probe
                        every 12 hours.
       Lucky probe:     no sponsor, scans 1 space and rolls a die (server side, played in the popup) that boosts it:
                        1 recharge +6h, 2 recharge +3h, 3 +1 space, 4 +1 space and -6h, 5 +1 space and -12h,
                        6 +2 spaces and -12h. Base recharge is 24 hours, kept per launch in `rechargeHours`.
     Deep Space Intel works like the other Codex lore: shards fill the tiers of the entry in order (tier 1 = 1 shard,
     tier 2 = 2, tier 3 = 4 ... see sql/probe_intel_tiers.sql). The shards can also be traded: PROBE_TRADE_COST of them
     (counted over the whole entry, minus what was already traded, see gprobeintelspent) give 1 shard of a random
     station location entry (Battle Station Alpha or (O)mega Station). The trade button is in the detail window of
     those entries in codex.php (POST probeAction=trade).
     The server rolls everything and saves the launch in gprobelaunch (sql/probe_launcher.sql), the page only plays it. */

  const PROBE_ROCK_CHANCE = 25;       // % per scanned space
  const PROBE_ROCK_MIN = 5;           // credits of a space rock
  const PROBE_ROCK_MAX = 25;
  const PROBE_SPONSOR_HOURS = 12;     // recharge of a sponsored probe, per sponsor
  const PROBE_LUCKY_HOURS = 24;       // base recharge of a lucky probe
  const PROBE_MAX_RANGE = 3;
  const PROBE_INTEL_TITLE = 'Deep Space Intel';
  const PROBE_ANOMALY_TITLE = 'Spatial Anomaly';
  const PROBE_FAR_SPACE = 3;          // the space this far from the probe has better loot
  const PROBE_FAR_ROCK_CHANCE = 50;   // %
  const PROBE_FAR_ANOMALY_CHANCE = 25;
  const PROBE_FAR_INTEL = 2;          // intel shards of that space
  const PROBE_TRADE_COST = 2;         // Deep Space Intel shards for 1 location intel shard
  const PROBE_TRADE_LOCATIONS = ['Battle Station Alpha', '(O)mega Station'];   // galaxylore titles (category Locations)

  function probeReady($connect) {
    static $ready = null;
    if ($ready === null) {
      $result = mysqli_query($connect, "SHOW TABLES LIKE 'gprobelaunch'");
      $ready = ($result && mysqli_num_rows($result) > 0);
      if ($ready) {
        $result = mysqli_query($connect, "SHOW COLUMNS FROM gprobelaunch LIKE 'rechargeHours'");
        $ready = ($result && mysqli_num_rows($result) > 0);
      }
      if ($ready) {
        $result = mysqli_query($connect, "SHOW TABLES LIKE 'gprobeintelspent'");
        $ready = ($result && mysqli_num_rows($result) > 0);
      }
    }
    return $ready;
  }

  // Grid side: 5, or 7 when a sponsor lets the probe go 3 spaces
  function probeGridSize($range) { return 2 * max(2, (int)$range) + 1; }

  // Dice boost of a lucky probe: [extra spaces, hours of recharge saved (negative: added)]
  function probeLuckyBoost($die) {
    $boosts = [1 => [0, -6], 2 => [0, -3], 3 => [1, 0], 4 => [1, 6], 5 => [1, 12], 6 => [2, 12]];
    return $boosts[max(1, min(6, (int)$die))];
  }

  // An intel entry of the Codex (category Intel, tier 1) found by title, created the first time it is needed
  function probeLoreIdByTitle($connect, $title, $descr) {
    $title = mysqli_real_escape_string($connect, $title);
    $result = mysqli_query($connect, "SELECT galaxylore_ID FROM galaxylore WHERE Title = '$title' LIMIT 1");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    if ($row) { return (int)$row['galaxylore_ID']; }

    $descr = mysqli_real_escape_string($connect, $descr);
    mysqli_query($connect, "INSERT INTO galaxylore (`Active`, `galaxylorecat_ID`, `Tier`, `Title`, `Descr`) VALUES (1, 1, 1, '$title', '$descr')");
    return (int)mysqli_insert_id($connect);
  }

  // The generic intel entry of the Codex
  function probeIntelLoreId($connect) {
    return probeLoreIdByTitle($connect, PROBE_INTEL_TITLE, 'Scans of the void between the stars, gathered by probes. Every scan adds a little to what we know about deep space.');
  }

  function probeAnomalyLoreId($connect) {
    return probeLoreIdByTitle($connect, PROBE_ANOMALY_TITLE, 'A reading that does not match anything charted: a bend in the dark where the instruments disagree. Probes keep finding them far from the stations.');
  }

  // A lore entry followed by its higher tier texts (galaxylore.parentLore_ID, sql/codex_lore_tiers.sql): [[id, tier], ...]
  function probeLoreChain($connect, $rootId) {
    $rootId = (int)$rootId;
    $chain = [];
    $result = mysqli_query($connect, "SELECT galaxylore_ID, Tier FROM galaxylore WHERE galaxylore_ID = $rootId");
    if ($result && ($row = mysqli_fetch_assoc($result))) { $chain[] = [(int)$row['galaxylore_ID'], (int)$row['Tier']]; }
    $col = mysqli_query($connect, "SHOW COLUMNS FROM galaxylore LIKE 'parentLore_ID'");
    if ($chain && $col && mysqli_num_rows($col) > 0) {
      $result = mysqli_query($connect, "SELECT galaxylore_ID, Tier FROM galaxylore WHERE parentLore_ID = $rootId AND Active = 1 ORDER BY Tier, galaxylore_ID");
      while ($result && ($row = mysqli_fetch_assoc($result))) { $chain[] = [(int)$row['galaxylore_ID'], (int)$row['Tier']]; }
    }
    return $chain;
  }

  // Gives intel shards of a lore subject: each shard goes to the first tier that is not full yet (tier 1 needs 1,
  // tier 2 needs 2, tier 3 needs 4 ...), the last tier keeps the extra ones.
  function probeGrantShards($connect, $managerId, $rootId, $count) {
    $managerId = (int)$managerId;
    $chain = probeLoreChain($connect, $rootId);
    if (!$chain) { return; }
    for ($i = 0; $i < (int)$count; $i++) {
      $target = end($chain)[0];
      foreach ($chain as $entry) {
        $result = mysqli_query($connect, "SELECT COALESCE(SUM(NbShard), 0) AS qty FROM glorejctmanager WHERE spiritmanager_ID = $managerId AND galaxylore_ID = {$entry[0]}");
        $row = $result ? mysqli_fetch_assoc($result) : ['qty' => 0];
        if ((int)$row['qty'] < loreShardsNeeded($entry[1])) { $target = $entry[0]; break; }
      }
      $result = mysqli_query($connect, "SELECT glorejctmanager_ID FROM glorejctmanager WHERE spiritmanager_ID = $managerId AND galaxylore_ID = $target LIMIT 1");
      if ($result && mysqli_num_rows($result) > 0) {
        mysqli_query($connect, "UPDATE glorejctmanager SET NbShard = NbShard + 1 WHERE spiritmanager_ID = $managerId AND galaxylore_ID = $target");
      } else {
        mysqli_query($connect, "INSERT INTO glorejctmanager (`galaxylore_ID`, `spiritmanager_ID`, `NbShard`) VALUES ($target, $managerId, 1)");
      }
    }
  }

  // SQL of the Deep Space Intel shards a player can still trade: all the shards of the entry and its tiers minus the traded ones
  function probeIntelBalanceSql($connect, $managerId) {
    $managerId = (int)$managerId;
    $ids = array_column(probeLoreChain($connect, probeIntelLoreId($connect)), 0);
    $ids = $ids ? implode(',', $ids) : '0';
    return "(SELECT COALESCE(SUM(NbShard), 0) FROM glorejctmanager WHERE spiritmanager_ID = $managerId AND galaxylore_ID IN ($ids))
            - (SELECT COALESCE(SUM(shards), 0) FROM gprobeintelspent WHERE spiritmanager_ID = $managerId)";
  }

  function probeIntelBalance($connect, $managerId) {
    $result = mysqli_query($connect, "SELECT ".probeIntelBalanceSql($connect, $managerId)." AS balance");
    $row = $result ? mysqli_fetch_assoc($result) : null;
    return $row ? max(0, (int)$row['balance']) : 0;
  }

  // Trades Deep Space Intel for 1 shard of a random station location. Returns ['location' => title, 'balance' => left] or ['error' => text].
  function probeTrade($connect, $managerId) {
    $managerId = (int)$managerId;
    $titles = implode(',', array_map(function($t) use ($connect) { return "'".mysqli_real_escape_string($connect, $t)."'"; }, PROBE_TRADE_LOCATIONS));
    $result = mysqli_query($connect, "SELECT galaxylore_ID, Title FROM galaxylore WHERE Active = 1 AND Title IN ($titles)");
    $places = [];
    while ($result && ($row = mysqli_fetch_assoc($result))) { $places[] = $row; }
    if (!$places) { return ['error' => 'No station intel to trade for yet.']; }
    $place = $places[random_int(0, count($places) - 1)];

    // spends the shards only if the balance still covers them (a double click cannot spend twice)
    $cost = PROBE_TRADE_COST;
    mysqli_query($connect, "INSERT INTO gprobeintelspent (spiritmanager_ID, shards, lore_ID)
                            SELECT $managerId, $cost, ".(int)$place['galaxylore_ID']." FROM DUAL WHERE ".probeIntelBalanceSql($connect, $managerId)." >= $cost");
    if (mysqli_affected_rows($connect) < 1) { return ['error' => "You need $cost Deep Space Intel shards."]; }

    probeGrantShards($connect, $managerId, (int)$place['galaxylore_ID'], 1);
    return ['location' => $place['Title'], 'balance' => probeIntelBalance($connect, $managerId)];
  }

  // What the launcher shows: the basic probe and every sponsor (Tier 2+ survey choice) with its recharge
  function probeStatus($connect, $managerId) {
    $managerId = (int)$managerId;

    $result = mysqli_query($connect, "SELECT (SELECT COUNT(*) FROM gprobelaunch WHERE spiritmanager_ID = $managerId AND probeType = 1 AND DATE(DateCreated) = CURDATE()) AS used,
                                             TIMESTAMPDIFF(SECOND, NOW(), DATE_ADD(CURDATE(), INTERVAL 1 DAY)) AS toMidnight");
    $row = $result ? mysqli_fetch_assoc($result) : ['used' => 0, 'toMidnight' => 0];
    $basic = ['ready' => ((int)$row['used'] == 0), 'next' => ((int)$row['used'] > 0) ? (int)$row['toMidnight'] : 0];

    $period = PROBE_SPONSOR_HOURS * 3600;
    $result = mysqli_query($connect, "SELECT gss.surveychoice_ID, gss.tierLevel, gss.supportNb, sc.Title AS choiceTitle, s.Title AS surveyTitle,
                                             (SELECT TIMESTAMPDIFF(SECOND, MAX(gp.DateCreated), NOW()) FROM gprobelaunch gp
                                              WHERE gp.spiritmanager_ID = $managerId AND gp.sponsor_ID = gss.surveychoice_ID) AS elapsed
                                      FROM galaxysurveysupport gss
                                      INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                                      LEFT JOIN survey s ON s.survey_ID = sc.survey_ID
                                      WHERE gss.spiritmanager_ID = $managerId AND gss.tierLevel >= 2 AND s.surveyCat_ID IN (4, 5, 6, 7)
                                      ORDER BY gss.tierLevel DESC, gss.supportNb DESC");
    $sponsors = [];
    while ($result && ($row = mysqli_fetch_assoc($result))) {
      $elapsed = ($row['elapsed'] === null) ? null : (int)$row['elapsed'];
      $ready = ($elapsed === null || $elapsed >= $period);
      $sponsors[] = ['id' => (int)$row['surveychoice_ID'], 'tier' => (int)$row['tierLevel'], 'name' => $row['choiceTitle'], 'survey' => $row['surveyTitle'],
                     'range' => min(PROBE_MAX_RANGE, (int)$row['tierLevel']), 'ready' => $ready, 'next' => $ready ? 0 : $period - $elapsed];
    }

    $result = mysqli_query($connect, "SELECT MAX(rechargeHours * 3600 - TIMESTAMPDIFF(SECOND, DateCreated, NOW())) AS wait
                                      FROM gprobelaunch WHERE spiritmanager_ID = $managerId AND probeType = 3 AND DateCreated > DATE_SUB(NOW(), INTERVAL 3 DAY)");
    $row = $result ? mysqli_fetch_assoc($result) : ['wait' => 0];
    $wait = max(0, (int)$row['wait']);
    $lucky = ['ready' => ($wait == 0), 'next' => $wait];

    return ['basic' => $basic, 'sponsors' => $sponsors, 'lucky' => $lucky];
  }

  // Rolls and saves a launch. Returns the result to play, or ['error' => text].
  function probeLaunch($connect, $managerId, $type, $dir, $sponsorId) {
    $managerId = (int)$managerId; $type = (int)$type; $dir = (int)$dir; $sponsorId = (int)$sponsorId;
    if ($dir < 1 || $dir > 3) { return ['error' => 'Choose a direction first.']; }

    $vec = [1 => [-1, 0], 2 => [0, -1], 3 => [1, 0]][$dir];
    $sponsorName = null;
    $range = 1;

    if ($type == 2) {
      $sponsor = null;
      foreach (probeStatus($connect, $managerId)['sponsors'] as $s) { if ($s['id'] == $sponsorId) { $sponsor = $s; } }
      if (!$sponsor) { return ['error' => 'Choose one of your Tier 2 choices as sponsor.']; }
      if (!$sponsor['ready']) { return ['error' => 'This sponsor is recharging.']; }
      $range = $sponsor['range'];
      $sponsorName = $sponsor['name'];
    } else if ($type == 3) {
      $sponsorId = 0;
    } else if ($type != 1) {
      return ['error' => 'Unknown probe.'];
    } else {
      $sponsorId = 0;
    }

    // Lucky probe: the die decides the boost
    $die = 0; $bonus = 0; $saved = 0; $rechargeHours = 0;
    if ($type == 3) {
      $die = random_int(1, 6);
      list($bonus, $saved) = probeLuckyBoost($die);
      $range = min(PROBE_MAX_RANGE, $range + $bonus);
      $rechargeHours = PROBE_LUCKY_HOURS - $saved;
    }

    $size = probeGridSize($range);
    $mid = intdiv($size, 2);
    $spaces = [];
    $credits = 0;
    $intel = 0;        // Deep Space Intel: 1 shard per scanned space, empty or not (2 on the far space)
    $anomalies = 0;
    for ($i = 1; $i <= $range; $i++) {
      $far = ($i >= PROBE_FAR_SPACE);
      $rock = (random_int(1, 100) <= ($far ? PROBE_FAR_ROCK_CHANCE : PROBE_ROCK_CHANCE)) ? random_int(PROBE_ROCK_MIN, PROBE_ROCK_MAX) : 0;
      $anomaly = ($far && random_int(1, 100) <= PROBE_FAR_ANOMALY_CHANCE);
      $credits += $rock;
      $intel += $far ? PROBE_FAR_INTEL : 1;
      $anomalies += $anomaly ? 1 : 0;
      $spaces[] = ['x' => $mid + $vec[0] * $i, 'y' => $mid + $vec[1] * $i, 'credits' => $rock, 'anomaly' => $anomaly];
    }
    $result = ['type' => $type, 'dir' => $dir, 'range' => $range, 'size' => $size, 'center' => $mid, 'sponsor' => $sponsorName,
               'spaces' => $spaces, 'credits' => $credits, 'intel' => $intel, 'anomalies' => $anomalies,
               'dice' => $die, 'bonus' => $bonus, 'saved' => $saved, 'rechargeHours' => $rechargeHours];

    // Saved only if the recharge allows it right now (one query: a double click or a second tab cannot launch twice)
    $json = mysqli_real_escape_string($connect, json_encode($result));
    if ($type == 1) { $limit = "DATE(DateCreated) = CURDATE() AND probeType = 1"; }
    else if ($type == 3) { $limit = "gp2.probeType = 3 AND gp2.DateCreated + INTERVAL gp2.rechargeHours HOUR > NOW()"; }
    else { $limit = "gp2.sponsor_ID = $sponsorId AND gp2.DateCreated > DATE_SUB(NOW(), INTERVAL ".PROBE_SPONSOR_HOURS." HOUR)"; }
    $limit = str_replace('DATE(DateCreated)', 'DATE(gp2.DateCreated)', $limit);
    mysqli_query($connect, "INSERT INTO gprobelaunch (spiritmanager_ID, probeType, sponsor_ID, direction, `range`, credits, intel, rechargeHours, result)
                            SELECT $managerId, $type, $sponsorId, $dir, $range, $credits, $intel, $rechargeHours, '$json' FROM DUAL
                            WHERE NOT EXISTS (SELECT 1 FROM gprobelaunch gp2 WHERE gp2.spiritmanager_ID = $managerId AND $limit)");
    if (mysqli_affected_rows($connect) < 1) { return ['error' => 'This probe is recharging.']; }

    if ($credits > 0) {
      mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId");
    }
    probeGrantShards($connect, $managerId, probeIntelLoreId($connect), $intel);
    if ($anomalies > 0) { probeGrantShards($connect, $managerId, probeAnomalyLoreId($connect), $anomalies); }

    return $result;
  }

  /* JSON action: probeAction=launch (probeType, direction, sponsorId) ------------------------------------------ */
  if ( isset($_POST["probeAction"]) && isset($_SESSION["ManagerId"]) ){
    header('Content-Type: application/json');

    if ( !probeReady($connect) ){
      echo json_encode(['ok' => false, 'error' => 'Probe Launcher is not set up yet: run sql/probe_launcher.sql.']);
      exit;
    }

    if ( $_POST["probeAction"] == 'trade' ){
      $res = probeTrade($connect, (int)$_SESSION["ManagerId"]);
      echo json_encode(isset($res['error']) ? ['ok' => false, 'error' => $res['error']] : ['ok' => true] + $res);
      exit;
    }

    $res = probeLaunch($connect, (int)$_SESSION["ManagerId"], $_POST["probeType"] ?? 1, $_POST["direction"] ?? 0, $_POST["sponsorId"] ?? 0);
    echo json_encode(isset($res['error']) ? ['ok' => false, 'error' => $res['error']] : ['ok' => true, 'result' => $res]);
    exit;
  }

  // "5h 12m" / "42m"
  function probeTimeText($seconds) {
    $seconds = max(0, (int)$seconds);
    $h = intdiv($seconds, 3600);
    $m = (int)ceil(($seconds % 3600) / 60);
    if ($m == 60) { $h++; $m = 0; }
    return ($h > 0 ? $h.'h ' : '').str_pad($m, $h > 0 ? 2 : 1, '0', STR_PAD_LEFT).'m';
  }
