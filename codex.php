<?php
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php');
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php');
  }

  /* Codex: side menu of categories (Cards + galaxylorecat) on the left, grid of entries on the right.
     Clicking an entry opens its detail window. Lore entries are unlocked with at least 1 shard (glorejctmanager). */

  function codexRows($connect, $sql) {
    $rows = [];
    $result = mysqli_query($connect, $sql);
    while ($result && $row = mysqli_fetch_assoc($result)) { $rows[] = $row; }
    return $rows;
  }

  // Placeholder art for lore entries without a picture, one look per category
  function codexPlaceholder($catId, $seed) {
    $hue = (int)$seed * 47 % 360;
    $icons = [
      1 => '<path d="M4 6h16v12H4z M4 10h16 M8 14h5" />',                                            // Intel: data pad
      2 => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',               // Characters
      4 => '<path d="M4 5c3-1 5-1 8 1 3-2 5-2 8-1v14c-3-1-5-1-8 1-3-2-5-2-8-1z M12 6v14"/>',           // Books
      5 => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z M8 9l4 3 4-3 M8 13l4 3 4-3"/>',                   // Factions
    ];
    if ($catId == 3) { // Locations: a planet with a ring
      return '<div class="codexArt codexPlanet" style="--hue: '.$hue.'"><span class="planetBody"></span><span class="planetRing"></span></div>';
    }
    return '<div class="codexArt codexIconArt" style="--hue: '.$hue.'"><svg viewBox="0 0 24 24">'.($icons[$catId] ?? $icons[1]).'</svg></div>';
  }

  // $codexOpen comes from module/header.php: codexUnlocked() (story progress + at least one entry unlocked)
?>

<h1>Codex</h1>
<?php stationTutorial($connect, $managerId, AREA_ARCHIVES, 'Welcome to the Archives', [
  ['The Codex', 'The Archives hold what the station knows. Browse the sections on the left: Cards, then Lore (characters, locations, intel) and the Factions of the galaxy.'],
  ['Research with intel shards', 'An entry stays hidden until you collect enough intel shards for it. Shards come from the story, the rankings and your research: open an entry to see how many you have.'],
  ['Research costs energy', 'Spend energy on research to uncover new intel. Higher tier entries need more shards, so keep digging.'],
]); ?>

<?php
  if (!$codexOpen) {
    echo '<div class="consolePanel"><p>The Codex is still locked. Keep playing the story and collect a card or intel shards to unlock it.</p></div>';
  } else {
    $managerId = (int)$managerId;
    // Deep Space Intel the player can trade for station location intel (module/probe.php); -1 = probes not set up
    $probeIntel = probeReady($connect) ? probeIntelBalance($connect, $managerId) : -1;
    $researchEnergy = (int)($energyInfo['energy'] ?? 0);   // header.php brought it up to date

    /* Categories: Cards first, then the lore categories */
    $categories = [['key' => 'cards', 'title' => 'Cards', 'entries' => []]];

    // card sets (sql/card_sets.sql): the cards are listed under the heading of their set; without the table there is one list
    $resultCol = mysqli_query($connect, "SHOW COLUMNS FROM galaxycard LIKE 'galaxyCardSet_ID'");
    $cardSets = ($resultCol && mysqli_num_rows($resultCol) > 0);
    $cards = codexRows($connect, "SELECT gc.galaxycard_ID, gc.cardName, gc.className, gc.Cost, gc.Dmg, gc.perk, gc.perkActivation, gc.tierLevel,
                                         gf.Name AS factionName".($cardSets ? ", gc.galaxyCardSet_ID, COALESCE(cs.Name, 'Other cards') AS setName, COALESCE(cs.releaseOrder, 9999) AS setOrder" : "").",
                                         (SELECT SUM(Qty) FROM gsummon gs WHERE gs.spiritmanager_ID = $managerId AND gs.galaxycard_ID = gc.galaxycard_ID) AS CardCount
                                  FROM galaxycard gc
                                  LEFT JOIN galaxyfaction gf ON gf.galaxyfaction_ID = gc.galaxyFaction_ID
                                  ".($cardSets ? "LEFT JOIN galaxycardset cs ON cs.galaxyCardSet_ID = gc.galaxyCardSet_ID" : "")."
                                  WHERE gc.active = 1".($cardSets ? " AND (cs.Active = 1 OR cs.galaxyCardSet_ID IS NULL)" : "")."
                                  ORDER BY ".($cardSets ? "setOrder, gc.galaxyCardSet_ID, " : "")."CardCount DESC, gc.galaxycard_ID");
    foreach ($cards as $card) {
      $categories[0]['entries'][] = ['type' => 'card', 'row' => $card, 'unlocked' => (int)$card['CardCount'] > 0, 'group' => $cardSets ? $card['setName'] : ''];
    }

    // Lore categories: Characters, Locations, Intel, then any other category that has entries. Factions are listed from galaxyfaction below.
    $loreCats = codexRows($connect, "SELECT galaxylorecat_ID, Title FROM galaxylorecat WHERE Active = 1
                                     ORDER BY FIELD(galaxylorecat_ID, 2, 3, 1) = 0, FIELD(galaxylorecat_ID, 2, 3, 1), galaxylorecat_ID");
    // galaxylore.galaxyfaction_ID (sql/codex_factions.sql) links a lore entry to a faction: unlocking it unlocks the faction
    $resultCol = mysqli_query($connect, "SHOW COLUMNS FROM galaxylore LIKE 'galaxyfaction_ID'");
    $loreFactionLink = ($resultCol && mysqli_num_rows($resultCol) > 0);

    // galaxylore.parentLore_ID (sql/codex_lore_tiers.sql): a higher tier text of the same subject, shown in the first entry's window
    $resultCol = mysqli_query($connect, "SHOW COLUMNS FROM galaxylore LIKE 'parentLore_ID'");
    $loreTierLink = ($resultCol && mysqli_num_rows($resultCol) > 0);

    $lore = codexRows($connect, "SELECT gl.galaxylore_ID, gl.galaxylorecat_ID, gl.Tier, gl.Title, gl.Descr,
                                        ".($loreFactionLink ? "gl.galaxyfaction_ID" : "0 AS galaxyfaction_ID").",
                                        ".($loreTierLink ? "gl.parentLore_ID" : "0 AS parentLore_ID").",
                                        (SELECT SUM(NbShard) FROM glorejctmanager gjm WHERE gjm.spiritmanager_ID = $managerId AND gjm.galaxylore_ID = gl.galaxylore_ID) AS ShardCount
                                 FROM galaxylore gl
                                 WHERE gl.Active = 1
                                 ORDER BY gl.galaxylore_ID");
    // Entries with a parent are not tiles: they are the next tier texts of their first entry (chain ordered by tier)
    foreach ($lore as $i => $row) {
      $lore[$i]['ShardNeed'] = loreShardsNeeded($row['Tier']);
      $lore[$i]['unlocked'] = (int)$row['ShardCount'] >= $lore[$i]['ShardNeed'];
    }
    $loreById = array_column($lore, null, 'galaxylore_ID');
    $loreChain = [];   // root id => next tier entries
    $loreTiles = [];
    foreach ($lore as $row) {
      $root = $row;
      for ($guard = 0; (int)$root['parentLore_ID'] > 0 && isset($loreById[(int)$root['parentLore_ID']]) && $guard < 10; $guard++) {
        $root = $loreById[(int)$root['parentLore_ID']];
      }
      if ($root['galaxylore_ID'] == $row['galaxylore_ID']) { $loreTiles[] = $row; }
      else { $loreChain[$root['galaxylore_ID']][] = $row; }
    }
    foreach ($loreChain as $id => $chain) { usort($loreChain[$id], function($a, $b) { return [$a['Tier'], $a['galaxylore_ID']] <=> [$b['Tier'], $b['galaxylore_ID']]; }); }
    $lore = $loreTiles;

    $factionLore = [];
    foreach ($loreCats as $cat) {
      $entries = [];
      foreach ($lore as $row) {
        if ((int)$row['galaxylorecat_ID'] == (int)$cat['galaxylorecat_ID']) {
          $entries[] = ['type' => 'lore', 'row' => $row, 'unlocked' => $row['unlocked'], 'next' => $loreChain[$row['galaxylore_ID']] ?? [], 'catId' => (int)$cat['galaxylorecat_ID']];
        }
      }
      if ((int)$cat['galaxylorecat_ID'] == 5) { $factionLore = $entries; continue; } // faction lore goes with the factions
      if (!count($entries)) { continue; }                                           // no empty categories (Books)
      $categories[] = ['key' => 'lore'.(int)$cat['galaxylorecat_ID'], 'title' => $cat['Title'], 'entries' => $entries, 'catId' => (int)$cat['galaxylorecat_ID'], 'sub' => 'lore', 'subAll' => true];
    }
    // "Lore" menu level: it shows every lore category under its own heading, the categories are its sub menu (Factions keep their own menu)
    $loreAll = [];
    foreach ($categories as $c) { if (($c['sub'] ?? '') == 'lore') { foreach ($c['entries'] as $e) { $e['group'] = $c['title']; $loreAll[] = $e; } } }
    if (count($loreAll)) { array_splice($categories, 1, 0, [['key' => 'lore', 'title' => 'Lore', 'entries' => $loreAll]]); }

    /* Factions: the main factions (Parent_ID = 0) are always listed. A faction is unlocked by its linked lore entry
       (galaxylore.galaxyfaction_ID); once a main faction is unlocked its branches (sub-factions) appear after it.
       Before sql/codex_factions.sql is run there is no link: main factions count as known and branches stay hidden. */
    $factionIntel = []; // galaxyfaction_ID => linked lore entry
    $otherFactionLore = [];
    foreach ($lore as $row) {
      if ((int)$row['galaxyfaction_ID'] > 0) {
        $row['ShardNeed'] = loreShardsNeeded($row['Tier']);
        $factionIntel[(int)$row['galaxyfaction_ID']] = ['row' => $row, 'unlocked' => (int)$row['ShardCount'] >= $row['ShardNeed']];
      }
    }
    foreach ($factionLore as $entry) { if ((int)$entry['row']['galaxyfaction_ID'] == 0) { $otherFactionLore[] = $entry; } }

    $allFactions = codexRows($connect, "SELECT galaxyfaction_ID, Parent_ID, Name, Abrv, tierRank FROM galaxyfaction WHERE Active = 1 ORDER BY galaxyfaction_ID");
    $branches = [];
    foreach ($allFactions as $row) { if ((int)$row['Parent_ID'] > 0) { $branches[(int)$row['Parent_ID']][] = $row; } }

    // Factions tab: the main factions. Each unlocked main faction with branches also gets a group (a sub menu item
    // under Factions) showing the faction followed by its branches.
    $factionEntries = [];
    $factionGroups = [];
    foreach ($allFactions as $row) {
      if ((int)$row['Parent_ID'] != 0) { continue; }
      $id = (int)$row['galaxyfaction_ID'];
      $intel = $factionIntel[$id] ?? null;
      $unlocked = $loreFactionLink ? ($intel && $intel['unlocked']) : true;
      $row['subCount'] = count($branches[$id] ?? []);
      $main = ['type' => 'faction', 'row' => $row, 'unlocked' => $unlocked, 'intel' => $intel, 'main' => true, 'showBranches' => $loreFactionLink && $unlocked];
      $factionEntries[] = $main;

      if ($loreFactionLink && $unlocked && $row['subCount'] > 0) {
        $group = [$main];
        foreach ($branches[$id] as $sub) {
          $subIntel = $factionIntel[(int)$sub['galaxyfaction_ID']] ?? null;
          $group[] = ['type' => 'faction', 'row' => $sub + ['parentName' => $row['Name']], 'unlocked' => true, 'intel' => $subIntel, 'main' => false];
        }
        $factionGroups[] = ['key' => 'faction'.$id, 'title' => $row['Name'], 'entries' => $group, 'catId' => 5, 'sub' => 'factions'];
      }
    }
    $factionEntries = array_merge($factionEntries, $otherFactionLore);
    if (count($factionEntries)) {
      $categories[] = ['key' => 'factions', 'title' => 'Factions', 'entries' => $factionEntries, 'catId' => 5];
      foreach ($factionGroups as $group) { $categories[] = $group; }
    }

    // Gradual unlock: the Codex opens with the Cards section only. Lore opens with the player's first lore shard, Factions with the first
    // faction shard (e.g. given by the story). Admins see everything.
    $hasLoreShard = false; $hasFactionShard = false;
    foreach ($lore as $row) {
      if ((int)$row['ShardCount'] <= 0) { continue; }
      if ((int)$row['galaxylorecat_ID'] == 5 || (int)$row['galaxyfaction_ID'] > 0) { $hasFactionShard = true; } else { $hasLoreShard = true; }
    }
    // The Archives of the Main Plaza (story.php) open the Lore and Factions sections for good
    if ($stationAreas & AREA_ARCHIVES) { $hasLoreShard = true; $hasFactionShard = true; }
    $categories = array_values(array_filter($categories, function($c) use ($hasLoreShard, $hasFactionShard) {
      if (isAdmin() || $c['key'] == 'cards') { return true; }
      $isFaction = ($c['key'] == 'factions' || (($c['sub'] ?? '') == 'factions'));
      return $isFaction ? $hasFactionShard : $hasLoreShard;
    }));

    $currentCat = $_GET['cat'] ?? 'cards';
    if (!in_array($currentCat, array_column($categories, 'key'))) { $currentCat = 'cards'; }
?>

  <div class="consolePanel codexPanel">
    <nav class="codexNav">
      <div class="codexNavTitle">Codex</div>
      <?php
        $currentSub = '';
        foreach ($categories as $cat) { if ($cat['key'] == $currentCat && isset($cat['sub'])) { $currentSub = $cat['sub']; } }

        foreach ($categories as $cat) {
          if (isset($cat['sub'])) { continue; }
          $unlocked = count(array_filter($cat['entries'], function($e) { return $e['unlocked']; }));
          $subItems = array_filter($categories, function($c) use ($cat) { return ($c['sub'] ?? '') == $cat['key']; });
          $subOpen = ($cat['key'] == $currentCat || $cat['key'] == $currentSub);
      ?>
        <a href="codex.php?cat=<?= $cat['key'] ?>" class="codexNavItem <?= $cat['key'] == $currentCat ? 'active' : '' ?>" data-cat="<?= $cat['key'] ?>">
          <span><?= htmlspecialchars($cat['title']) ?></span>
          <span class="codexNavCount"><?= $unlocked ?>/<?= count($cat['entries']) ?></span>
          <?php if (count($subItems)) { ?><span class="codexNavToggle <?= $subOpen ? 'open' : '' ?>" title="Show branches">&#9662;</span><?php } ?>
        </a>
        <?php if (count($subItems)) { ?>
          <div class="codexSubNav" data-parent="<?= $cat['key'] ?>" <?= $subOpen ? '' : 'style="display: none;"' ?>>
            <?php foreach ($subItems as $sub) { ?>
              <a href="codex.php?cat=<?= $sub['key'] ?>" class="codexNavItem codexSubItem <?= $sub['key'] == $currentCat ? 'active' : '' ?>" data-cat="<?= $sub['key'] ?>" data-parent="<?= $cat['key'] ?>">
                <span><?= htmlspecialchars($sub['title']) ?></span>
                <span class="codexNavCount"><?= count($sub['entries']) - (isset($sub['subAll']) ? 0 : 1) ?></span>
              </a>
            <?php } ?>
          </div>
        <?php } ?>
      <?php } ?>
    </nav>

    <div class="codexMain">
      <?php foreach ($categories as $cat) { ?>
        <section class="codexSection <?= $cat['key'] == $currentCat ? '' : 'hidden' ?>" data-cat="<?= $cat['key'] ?>">
          <h2 class="codexTitle"><?= htmlspecialchars($cat['title']) ?></h2>

          <?php if (!count($cat['entries'])) { ?>
            <p class="codexEmpty">No entries yet.</p>
          <?php } ?>

          <div class="codexGrid">
            <?php $lastGroup = null; foreach ($cat['entries'] as $entry) {
              if (($entry['group'] ?? '') !== '' && $entry['group'] !== $lastGroup) {
                $lastGroup = $entry['group'];
                echo '<h3 class="codexGroupHead">'.htmlspecialchars($lastGroup).'</h3>';
              }
              $row = $entry['row'];
              $locked = $entry['unlocked'] ? '' : 'locked';

              if ($entry['type'] == 'card') {
                $tier = (int)$row['tierLevel'];
                // medium card image (_mid.jpg, tall card format); the _tn thumbnail is a square close-up of the face.
                // Falls back to the full image when a card has no _mid yet.
                $cardId = (int)$row['galaxycard_ID'];
                $cardImg = is_file(__DIR__.'/DATA/CARD/'.$cardId.'_mid.jpg') ? $cardId.'_mid.jpg' : $cardId.'.jpg';
                $badges = $entry['unlocked'] ? '<div class="cardCost" title="Cost">'.(int)$row['Cost'].'</div><div class="cardDmg" title="Power">'.(int)$row['Dmg'].'</div>' : '';
                $art = '<div class="codexArt codexCardArt" style="background-image: url(DATA/CARD/'.$cardImg.');">'.$badges.($entry['unlocked'] ? '<span class="codexEntryBadge" title="Shards">x'.(int)$row['CardCount'].'</span>' : '').'</div>';
            ?>
              <button type="button" class="codexEntry tierLevel<?= $tier ?> <?= $locked ?>">
                <?= $art ?>
                <span class="codexEntryName"><?= htmlspecialchars($row['cardName']) ?></span>
                

                <template class="codexDetailTpl">
                  <div class="codexDetailArt" style="background-image: url(DATA/CARD/<?= (int)$row['galaxycard_ID'] ?>.jpg);"><?= $badges ?></div>
                  <div class="codexDetailInfo">
                    <div class="codexDetailCat">Card &middot; <span class="rarityLvl tierLevel<?= $tier ?>"><?= htmlspecialchars($RarityArray[$tier] ?? '') ?></span></div>
                    <h3 class="codexDetailTitle"><?= htmlspecialchars($row['cardName']) ?></h3>
                    <div class="codexDetailSub"><?= htmlspecialchars($row['className']) ?><?= $row['factionName'] ? ' &middot; '.htmlspecialchars($row['factionName']) : '' ?></div>
                    <div class="codexStats">
                      <div><span>Cost</span><b><?= (int)$row['Cost'] ?></b></div>
                      <div><span>Damage</span><b><?= (int)$row['Dmg'] ?></b></div>
                      <div><span>Owned</span><b><?= (int)$row['CardCount'] ?></b></div>
                    </div>
                    <?php if ($row['perk'] != '') { ?>
                      <?php /* card perk hidden for now:
<p class="codexDetailText"><b class="codexPerk"><?= $row['perkActivation'] != '' ? htmlspecialchars($row['perkActivation']).': ' : 'Perk: ' ?></b><?= htmlspecialchars($row['perk']) ?></p>
                      */ ?>
                    <?php } ?>
                    <?php if (!$entry['unlocked']) { ?><p class="codexLockedText">Summon this card to add it to your collection.</p><?php } ?>
                  </div>
                </template>
              </button>
            <?php } else if ($entry['type'] == 'faction') {
                $art = codexPlaceholder(5, $row['galaxyfaction_ID']);
                $intel = $entry['intel'];
            ?>
              <button type="button" class="codexEntry <?= $locked ?> <?= $entry['main'] ? '' : 'codexBranch' ?>">
                <?= $art ?>
                <span class="codexEntryName"><?= htmlspecialchars($row['Name']) ?></span>
                <span class="codexEntryBadge"><?= htmlspecialchars($row['Abrv']) ?></span>

                <template class="codexDetailTpl">
                  <div class="codexDetailArt"><?= $art ?></div>
                  <div class="codexDetailInfo">
                    <div class="codexDetailCat"><?= $entry['main'] ? 'Faction' : 'Faction branch &middot; '.htmlspecialchars($row['parentName']) ?></div>
                    <h3 class="codexDetailTitle"><?= htmlspecialchars($row['Name']) ?></h3>
                    <div class="codexStats">
                      <div><span>Symbol</span><b><?= htmlspecialchars($row['Abrv']) ?></b></div>
                      <div><span>Rank</span><b><?= htmlspecialchars($row['tierRank']) ?></b></div>
                      <?php if ($entry['main']) { ?><div><span>Branches</span><b><?= (int)$row['subCount'] ?></b></div><?php } ?>
                      <?php if ($intel && !$intel['unlocked']) { ?><div><span>Intel shards</span><b><?= (int)$intel['row']['ShardCount'] ?> / <?= (int)$intel['row']['ShardNeed'] ?></b></div><?php } ?>
                    </div>
                    <?php if ($intel && $intel['unlocked']) { ?>
                      <p class="codexDetailText"><?= nl2br(htmlspecialchars($intel['row']['Descr'])) ?></p>
                    <?php } else if ($intel) { ?>
                      <p class="codexLockedText">Data encrypted. Find <?= (int)$intel['row']['ShardNeed'] ?> intel shard<?= $intel['row']['ShardNeed'] > 1 ? 's' : '' ?> to unlock this <?= $entry['main'] ? 'faction and its branches' : 'branch' ?>.</p>
                    <?php } else if ($entry['main'] && !$entry['showBranches']) { ?>
                      <p class="codexLockedText">Intel on this faction's branches is still classified.</p>
                    <?php } else { ?>
                      <p class="codexLockedText">No intel gathered on this <?= $entry['main'] ? 'faction' : 'branch' ?> yet.</p>
                    <?php } ?>
                  </div>
                </template>
              </button>
            <?php } else {
                $art = codexPlaceholder($entry['catId'], $row['galaxylore_ID']);
            ?>
              <button type="button" class="codexEntry <?= $locked ?> <?= $entry['catId'] == 2 ? 'codexSquareTile' : '' ?>">
                <?= $art ?>
                <span class="codexEntryName"><?= htmlspecialchars($row['Title']) ?></span>

                <template class="codexDetailTpl">
                  <div class="codexDetailArt <?= $entry['catId'] == 2 ? 'codexSquare' : '' ?>"><?= $art ?></div>
                  <div class="codexDetailInfo">
                    <div class="codexDetailCat"><?= htmlspecialchars($cat['title']) ?></div>
                    <h3 class="codexDetailTitle"><?= htmlspecialchars($row['Title']) ?></h3>
                    <?php $tierOpen = true; foreach (array_merge([$row], $entry['next']) as $n => $part) {
                      if (!$tierOpen) { break; }   // a tier only shows once the one before it is unlocked (the first locked tier is the goal)
                      $tierOpen = (bool)$part['unlocked']; ?>
                      <div class="codexTierBlock <?= $n > 0 ? 'codexTierNext' : '' ?>">
                        <?php if ($n > 0) { ?><div class="codexTierHead">Tier <?= max(1, (int)$part['Tier']) ?><?= $part['Title'] != $row['Title'] ? ' &middot; '.htmlspecialchars($part['Title']) : '' ?></div><?php } ?>
                        <?php if ($part['unlocked']) { ?>
                          <p class="codexDetailText"><?= nl2br(htmlspecialchars($part['Descr'])) ?></p>
                        <?php } else { ?>
                          <p class="codexLockedText">Data encrypted. Find <?= (int)$part['ShardNeed'] ?> intel shard<?= $part['ShardNeed'] > 1 ? 's' : '' ?> to unlock <?= $n > 0 ? 'this tier' : 'this entry' ?>.</p>
                        <?php } ?>
                        <div class="codexStats">
                          <?php if ($n == 0) { ?><div><span>Tier</span><b><?= max(1, (int)$part['Tier']) ?></b></div><?php } ?>
                          <div><span>Intel shards</span><b><?= (int)$part['ShardCount'] ?> / <?= (int)$part['ShardNeed'] ?></b></div>
                        </div>
                      </div>
                    <?php } ?>
                    <div class="codexResearch" data-lore="<?= (int)$row['galaxylore_ID'] ?>">
                      <div class="codexTierHead">Research</div>
                      <p class="codexDetailText">Spend <?= RESEARCH_ENERGY ?> energy to research <?= htmlspecialchars($row['Title']) ?> and gain 1 intel shard.</p>
                      <div class="codexTradeRow">
                        <span class="codexResearchState"><span class="researchClock"></span><span class="researchTxt">Cost: <?= RESEARCH_ENERGY ?> energy</span></span>
                        <button type="button" class="button1 small codexResearchBtn" <?= $researchEnergy < RESEARCH_ENERGY ? 'disabled' : '' ?>>Research</button>
                      </div>
                      <div class="codexTradeMsg"></div>
                    </div>
                    <?php if ($probeIntel >= 0 && $entry['catId'] == 3 && in_array($row['Title'], PROBE_TRADE_LOCATIONS)) { ?>
                      <div class="codexTrade">
                        <div class="codexTierHead">Trade intel</div>
                        <p class="codexDetailText">Trade <?= PROBE_TRADE_COST ?> Deep Space Intel shards for 1 shard of station intel (Battle Station Alpha or (O)mega Station, picked at random).</p>
                        <div class="codexTradeRow">
                          <span class="codexTradeQty"><b><?= $probeIntel ?></b> Deep Space Intel shard<?= $probeIntel == 1 ? '' : 's' ?></span>
                          <button type="button" class="button1 small codexTradeBtn" <?= $probeIntel < PROBE_TRADE_COST ? 'disabled' : '' ?>>Trade</button>
                        </div>
                        <div class="codexTradeMsg"></div>
                      </div>
                    <?php } ?>
                  </div>
                </template>
              </button>
            <?php } } ?>
          </div>
        </section>
      <?php } ?>
    </div>
  </div>

  <!-- Detail window, filled from the clicked entry's template -->
  <div class="ctnFxdWindow codexDetailWindow" id="codexDetail">
    <div class="codexDetail">
      <button class="close-btn">&times;</button>
      <div class="codexDetailBody"></div>
    </div>
  </div>

  <script>
    (function(){
      // side menu: switch category without reloading, keep it in the URL
      $(".codexNavItem").click(function(e) {
        e.preventDefault();
        var cat = $(this).data("cat"), parent = $(this).data("parent") || cat;
        $(".codexNavItem").removeClass("active");
        $(this).addClass("active");

        // the sub menu of the chosen category (or of the parent of a sub item) slides open
        $(".codexSubNav").not("[data-parent='" + parent + "']").slideUp(200).end().filter("[data-parent='" + parent + "']").slideDown(200);
        $(".codexNavToggle").removeClass("open").filter(function() { return $(this).closest(".codexNavItem").data("cat") == parent; }).addClass("open");
        $(".codexSection").addClass("hidden").filter("[data-cat='" + cat + "']").removeClass("hidden");
        history.replaceState(null, "", "?cat=" + cat);
      });

      // arrow: slide the sub menu open / closed without changing the page
      $(".codexNavToggle").click(function(e) {
        e.preventDefault();
        e.stopPropagation();
        var cat = $(this).closest(".codexNavItem").data("cat");
        $(this).toggleClass("open");
        $(".codexSubNav[data-parent='" + cat + "']").slideToggle(200);
      });

      // entry detail
      var win = $("#codexDetail");
      var currentEntry = null;
      $(".codexEntry").click(function() {
        currentEntry = this;
        win.find(".codexDetailBody").html($(this).find(".codexDetailTpl").html());
        win.find(".codexDetail").toggleClass("locked", $(this).hasClass("locked"));
        win.show();
      });
      var traded = false, researching = false, researchEnergy = <?= (int)$researchEnergy ?>;
      function closeDetail() { if (researching) { return; } win.hide(); if (traded) { location.reload(); } }   // reload so the shard counts are up to date; no closing while researching
      // reloads every tile from the server and redraws the open window from its entry (new shard counts, unlocked text, new tiers)
      async function refreshEntries() {
        var page = $("<div>").append($.parseHTML(await (await fetch(location.href, {credentials: "same-origin"})).text()));
        var fresh = page.find(".codexEntry");
        if (fresh.length != $(".codexEntry").length) { throw new Error("page changed"); }
        $(".codexEntry").each(function(i) { $(this).attr("class", fresh.eq(i).attr("class")).html(fresh.eq(i).html()); });
        win.find(".codexDetailBody").html($(currentEntry).find(".codexDetailTpl").html());
        win.find(".codexDetail").toggleClass("locked", $(currentEntry).hasClass("locked"));
      }
      win.on("click", function(e) {
        if (e.target === this || $(e.target).closest(".close-btn").length) { closeDetail(); }
      });
      $(document).on("keydown", function(e) { if (e.key === "Escape") { closeDetail(); } });

      // research: a 3 second clock fills up, then the server pays 1 energy and gives the shard
      win.on("click", ".codexResearchBtn", async function() {
        var btn = this, box = $(btn).closest(".codexResearch"), msg = box.find(".codexTradeMsg"), clock = box.find(".researchClock");
        if (btn.disabled || researching) { return; }
        researching = true;
        win.addClass("busy");
        btn.disabled = true;
        msg.removeClass("ok").text("");
        clock.addClass("on");
        box.find(".researchTxt").text("Researching…");
        var start = performance.now(), total = 3000;
        await new Promise(function(done) {
          (function tick(now) {
            var p = Math.min(1, (now - start) / total);
            clock.css("--p", (p * 360) + "deg");
            if (p < 1) { requestAnimationFrame(tick); } else { done(); }
          })(start);
        });
        var fd = new FormData();
        fd.append("researchAction", "lore");
        fd.append("loreId", box.data("lore"));
        try {
          var res = await (await fetch("", {method: "POST", body: fd, credentials: "same-origin"})).json();
          if (!res.ok) { msg.text(res.error || "The research failed."); }
          else {
            researchEnergy = res.energy;
            window.dispatchEvent(new CustomEvent("energyChanged", {detail: {energy: res.energy, next: res.next}}));
            try {
              await refreshEntries();
              box = win.find(".codexResearch"); msg = box.find(".codexTradeMsg"); btn = box.find(".codexResearchBtn")[0]; clock = box.find(".researchClock");
            } catch (e) { traded = true; }   // could not refresh: reload on close instead
            msg.addClass("ok").text("+1 intel shard: " + res.lore);
          }
        } catch (e) { msg.text("Connection problem."); }
        researching = false;
        win.removeClass("busy");
        clock.removeClass("on").css("--p", "0deg");
        box.find(".researchTxt").text("Cost: <?= RESEARCH_ENERGY ?> energy");
        btn.disabled = researchEnergy < <?= RESEARCH_ENERGY ?>;
      });

      // trade Deep Space Intel for station location intel
      win.on("click", ".codexTradeBtn", async function() {
        var btn = this, msg = win.find(".codexTradeMsg");
        if (btn.disabled) { return; }
        btn.disabled = true;
        var fd = new FormData();
        fd.append("probeAction", "trade");
        try {
          var res = await (await fetch("", {method: "POST", body: fd, credentials: "same-origin"})).json();
          if (!res.ok) { msg.removeClass("ok").text(res.error || "The trade failed."); btn.disabled = false; return; }
          try {
            await refreshEntries();   // the window and the tiles show the new balance and the new location shard
            msg = win.find(".codexTrade .codexTradeMsg"); btn = win.find(".codexTradeBtn")[0];
          } catch (e) { traded = true; win.find(".codexTradeQty b").text(res.balance); }   // could not refresh: reload on close instead
          msg.addClass("ok").text("+1 " + res.location + " intel shard");
          if (btn) { btn.disabled = res.balance < <?= PROBE_TRADE_COST ?>; }
        } catch (e) { msg.removeClass("ok").text("Connection problem."); btn.disabled = false; }
      });
    })();
  </script>

  <?php if (isAdmin()) { require_once __DIR__.'/module/treeView.php'; echo playerTreeHtml($connect, $managerId); } /* the galaxytree is not ready for players yet */ ?>

<?php } ?>

<?php stationGuide($connect, $managerId, AREA_ARCHIVES, <<<'JS'
  var win = $('#codexDetail');
  if (win.is(':visible')) {
    var msg = win.find('.codexTradeMsg.ok:visible').first();
    if (msg.length) { return {target: msg, text: 'Research done: +1 intel shard! Collect enough shards and the entry unlocks. Close the window when you are ready.', final: true}; }
    if (win.hasClass('busy')) { return {target: win.find('.researchClock').first(), text: 'Researching... the clock fills up in a few seconds.', wait: true}; }
    var btn = win.find('.codexResearchBtn').first();
    if (btn.length && !btn[0].disabled) { return {target: btn, text: 'Research costs 1 energy and gives 1 intel shard of this entry.'}; }
    if (btn.length) { return {target: btn, text: 'Not enough energy for a research right now. Energy refills over time, come back later.', final: true}; }
    return {target: win.find('.codexDetailTitle').first(), text: 'Pick a Lore entry to research. This one is not researchable.', final: true};
  }
  var section = $('.codexSection:not(.hidden)').first(), cat = String(section.data('cat') || '');
  if (!/^lore/.test(cat)) {
    var nav = $('.codexNavItem[data-cat="lore"]').first();
    if (!nav.length) { nav = $('.codexNavItem[data-cat^="lore"]').first(); }
    if (nav.length) { return {target: nav, text: 'The Lore section: its entries can be researched.'}; }
  }
  var entry = section.find('.codexEntry:visible').first();
  if (entry.length) { return {target: entry, text: 'Open an entry to see its research options.'}; }
  return null;
JS); ?>

</body>
</html>
