<?php
  /* Codex research (included by module/header.php, used by the detail window of the Codex lore entries in codex.php).
     Researching a lore entry costs 1 energy and gives 1 intel shard of it (probeGrantShards() in module/probe.php: the
     shard fills the first tier of the entry that is not full yet). The page plays a 3 second clock, then asks the
     server, which checks everything and pays the energy. POST researchAction=lore, loreId. */

  const RESEARCH_ENERGY = 1;

  // Returns ['lore' => title, 'energy' => left, 'next' => seconds to the next energy point] or ['error' => text]
  function researchLore($connect, $managerId, $loreId) {
    $managerId = (int)$managerId; $loreId = (int)$loreId;
    $result = mysqli_query($connect, "SELECT galaxylore_ID, Title FROM galaxylore WHERE galaxylore_ID = $loreId AND Active = 1");
    $lore = $result ? mysqli_fetch_assoc($result) : null;
    if (!$lore) { return ['error' => 'Nothing to research here.']; }

    // the energy is paid first: a player without energy gets nothing
    if (!spendEnergy($connect, $managerId, RESEARCH_ENERGY)) { return ['error' => 'Not enough energy.']; }

    probeGrantShards($connect, $managerId, $loreId, 1);
    try { mysqli_query($connect, "UPDATE galaxylore SET nbResearched = nbResearched + 1 WHERE galaxylore_ID = $loreId"); } catch (mysqli_sql_exception $e) { }   // sql/lore_stats.sql
    $energy = regenEnergy($connect, $managerId);
    stationGuideFinish($connect, $managerId, AREA_ARCHIVES);   // the page shows the closing step by itself
    return ['lore' => $lore['Title'], 'energy' => $energy['energy'], 'next' => $energy['next']];
  }

  if ( isset($_POST["researchAction"]) && isset($_SESSION["ManagerId"]) ){
    header('Content-Type: application/json');
    $res = researchLore($connect, (int)$_SESSION["ManagerId"], $_POST["loreId"] ?? 0);
    echo json_encode(isset($res['error']) ? ['ok' => false, 'error' => $res['error']] : ['ok' => true] + $res);
    exit;
  }
