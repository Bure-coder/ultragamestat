<?php
/* Admin tools (admin.php): a left menu of sections, each one a small generic editor of a database table
   (list with search / filter / paging, edit form, add form, optional delete) plus the player manager with invite links.
   The editors are described by adminConfig(): add a table there to get a new editor. Columns that do not exist in the
   database (a migration not run yet) are skipped. Everything is POST + CSRF token + redirect, admins only. */

// A field of an editor: type = text | textarea | int | bool | select | readonly. 'lookup' => [table, id column, label column] or 'opts' => [value => label].
function admF($label, $type = 'text', $extra = []) { return array_merge(['label' => $label, 'type' => $type], $extra); }
function admLookup($table, $id, $label) { return ['lookup' => [$table, $id, $label]]; }

function adminConfig() {
  static $c = null;
  if ($c !== null) { return $c; }
  $cat = admLookup('surveycat', 'surveyCat_ID', 'Title');
  $card = admLookup('galaxycard', 'galaxycard_ID', 'cardName');
  $faction = admLookup('galaxyfaction', 'galaxyfaction_ID', 'Name');
  $dmg = admLookup('damagetype', 'damagetype_ID', 'damageName');
  $token = admLookup('galaxytokentype', 'galaxytokentype_ID', 'Name');
  $c = [
    'surveys' => ['title' => 'Surveys & rankings', 'items' => [
      'survey' => ['label' => 'Surveys / rankings', 'table' => 'survey', 'pk' => 'survey_ID', 'order' => 'survey_ID', 'search' => ['Title', 'Question'], 'tree' => 'surveyParent_ID',
        'list' => ['survey_ID', 'Title', 'surveyCat_ID', 'surveyType_ID', 'tierLevel', 'active'], 'filter' => 'surveyCat_ID',
        'fields' => ['Title' => admF('Title'), 'Question' => admF('Question'), 'surveyCat_ID' => admF('Category', 'select', $cat), 'surveyType_ID' => admF('Type', 'select', ['opts' => [1 => 'Survey', 2 => 'Ranking'], 'required' => true, 'default' => 1]),
                     'surveyParent_ID' => admF('Parent survey', 'select', admLookup('survey', 'survey_ID', 'Title')), 'tierLevel' => admF('Tier', 'int', ['default' => 1]), 'featured' => admF('Featured (x2 XP)', 'bool'), 'trueAnswer' => admF('True answer'), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'surveycat' => ['label' => 'Categories', 'table' => 'surveycat', 'pk' => 'surveyCat_ID', 'order' => 'tierLevel, surveyCat_ID', 'search' => ['Title'],
        'list' => ['surveyCat_ID', 'Title', 'tierLevel', 'active'],
        'fields' => ['Title' => admF('Title'), 'tierLevel' => admF('Tier', 'int', ['default' => 1]), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'surveychoice' => ['label' => 'Choices', 'table' => 'surveychoice', 'pk' => 'surveyChoice_ID', 'order' => 'surveyChoice_ID', 'search' => ['Title'], 'delete' => true,
        'group' => 'survey_ID', 'groupTable' => ['survey', 'survey_ID', 'Title', 'survey'],
        'list' => ['surveyChoice_ID', 'Title', 'survey_ID', 'nbPoint', 'rank', 'youtubeId'], 'filter' => 'survey_ID',
        'fields' => ['survey_ID' => admF('Survey', 'select', admLookup('survey', 'survey_ID', 'Title')), 'Title' => admF('Title'), 'nbPoint' => admF('Points', 'int'), 'rank' => admF('Rank', 'int'),
                     'series_ID' => admF('Series', 'select', admLookup('series', 'SERIES_ID', 'Name')), 'galaxycard_ID' => admF('Card', 'select', $card), 'npcImg_ID' => admF('NPC image', 'select', admLookup('galaxynpc', 'galaxynpc_ID', 'npcName')),
                     'externalImg' => admF('External image'), 'externalLink' => admF('External link'), 'youtubeId' => admF('YouTube video link', 'video')]],
      'galaxytree' => ['label' => 'Ranking tree', 'table' => 'galaxytree', 'pk' => 'galaxytree_ID', 'order' => 'galaxytreeParent_ID, lstOrder', 'search' => ['title'], 'tree' => 'galaxytreeParent_ID',
        'list' => ['galaxytree_ID', 'title', 'galaxytreeParent_ID', 'lstOrder', 'tierLevel', 'survey_ID', 'active'],
        'fields' => ['title' => admF('Title'), 'galaxytreeParent_ID' => admF('Parent node', 'select', admLookup('galaxytree', 'galaxytree_ID', 'title')), 'lstOrder' => admF('Order', 'int', ['default' => 999]), 'tierLevel' => admF('Tier', 'int', ['default' => 1]),
                     'survey_ID' => admF('Survey', 'select', admLookup('survey', 'survey_ID', 'Title')), 'surveyRank_ID' => admF('Ranking survey', 'select', admLookup('survey', 'survey_ID', 'Title')), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'ranklists' => ['label' => 'Ranking lists', 'custom' => 'ranklists'],
      'requests' => ['label' => 'Request processing', 'custom' => 'requests'],
      'feedback' => ['label' => 'Player feedback', 'custom' => 'feedback'],
    ]],
    'heroes' => ['title' => 'Heroes & cards', 'items' => [
      'ghero' => ['label' => 'Heroes', 'table' => 'ghero', 'pk' => 'ghero_ID', 'order' => 'ghero_ID', 'search' => ['name', 'title'],
        'list' => ['ghero_ID', 'name', 'title', 'tierLevel', 'galaxyfaction_ID', 'basePower', 'active'], 'filter' => 'galaxyfaction_ID',
        'fields' => ['name' => admF('Name'), 'title' => admF('Title'), 'tierLevel' => admF('Tier', 'int', ['default' => 1]), 'galaxycard_ID' => admF('Card', 'select', $card), 'galaxyfaction_ID' => admF('Faction', 'select', $faction),
                     'basePower' => admF('Base power', 'int'), 'health' => admF('Health', 'int'), 'armor' => admF('Armor', 'int'), 'damage' => admF('Damage', 'int'), 'movement' => admF('Movement', 'int'),
                     'm_hits' => admF('Melee hits', 'int'), 'm_damagetype_ID' => admF('Melee damage type', 'select', $dmg), 'r_hits' => admF('Ranged hits', 'int'), 'r_damagetype_ID' => admF('Ranged damage type', 'select', $dmg),
                     'note' => admF('Note'), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxycardset' => ['label' => 'Card sets', 'table' => 'galaxycardset', 'pk' => 'galaxyCardSet_ID', 'order' => 'releaseOrder, galaxyCardSet_ID', 'search' => ['Name', 'Abrv'],
        'list' => ['galaxyCardSet_ID', 'Name', 'Abrv', 'releaseOrder', 'Active'],
        'fields' => ['Name' => admF('Name'), 'Abrv' => admF('Short name'), 'releaseOrder' => admF('Order', 'int', ['default' => 1]), 'Active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxycard' => ['label' => 'Cards', 'table' => 'galaxycard', 'pk' => 'galaxycard_ID', 'order' => 'galaxyCardSet_ID, galaxycard_ID', 'search' => ['cardName', 'className', 'perk'],
        'group' => 'galaxyCardSet_ID', 'groupTable' => ['galaxycardset', 'galaxyCardSet_ID', 'Name', 'galaxycardset'],
        'list' => ['galaxycard_ID', 'cardName', 'className', 'tierLevel', 'galaxyFaction_ID', 'Cost', 'Dmg', 'galaxyCardSet_ID', 'active'], 'filter' => 'galaxyFaction_ID',
        'fields' => ['cardName' => admF('Name'), 'galaxyCardSet_ID' => admF('Card set', 'select', admLookup('galaxycardset', 'galaxyCardSet_ID', 'Name')), 'className' => admF('Class'), 'tierLevel' => admF('Tier / rarity', 'int', ['default' => 1]), 'galaxyFaction_ID' => admF('Faction', 'select', $faction),
                     'perkActivation' => admF('Perk activation'), 'perk' => admF('Perk'), 'Cost' => admF('Cost', 'int'), 'Dmg' => admF('Damage', 'int'), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxyfaction' => ['label' => 'Factions', 'table' => 'galaxyfaction', 'pk' => 'galaxyfaction_ID', 'order' => 'galaxyfaction_ID', 'search' => ['Name'], 'tree' => 'Parent_ID', 'noIds' => true,
        'list' => ['galaxyfaction_ID', 'Name', 'Abrv', 'tierLevel', 'tierRank', 'Parent_ID', 'Active'],
        'fields' => ['Name' => admF('Name'), 'Abrv' => admF('Abbreviation'), 'tierLevel' => admF('Tier', 'int', ['default' => 1]), 'tierRank' => admF('Tier rank'),
                     'Parent_ID' => admF('Parent faction', 'select', admLookup('galaxyfaction', 'galaxyfaction_ID', 'Name') + ['where' => 'Parent_ID = 0']), 'Active' => admF('Active', 'bool', ['default' => 1])]],
    ]],
    'story' => ['title' => 'Story & jobs', 'items' => [
      'lorestats' => ['label' => 'Lore stats', 'custom' => 'lorestats'],
      'galaxystorycat' => ['label' => 'Story chapters', 'table' => 'galaxystorycat', 'pk' => 'galaxystoryCat_ID', 'order' => 'galaxystoryCat_ID', 'search' => ['Title'],
        'list' => ['galaxystoryCat_ID', 'Title', 'Active'],
        'fields' => ['Title' => admF('Title'), 'Descr' => admF('Description', 'textarea'), 'Active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxystory' => ['label' => 'Story steps', 'table' => 'galaxystory', 'pk' => 'galaxystory_ID', 'order' => 'galaxystoryCat_ID, Tier, galaxystory_ID', 'search' => ['Title', 'Descr', 'speakerName'],
        'list' => ['galaxystory_ID', 'Title', 'galaxystoryCat_ID', 'Tier', 'speakerName', 'Active'], 'filter' => 'galaxystoryCat_ID',
        'fields' => ['galaxystoryCat_ID' => admF('Chapter', 'select', admLookup('galaxystorycat', 'galaxystoryCat_ID', 'Title')), 'Tier' => admF('Step number', 'int', ['default' => 1]), 'Title' => admF('Title'),
                     'speakerName' => admF('Speaker'), 'Descr' => admF('Text', 'textarea'), 'Active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxystorychoice' => ['label' => 'Story choices', 'table' => 'galaxystorychoice', 'pk' => 'galaxystorychoice_ID', 'order' => 'galaxystory_ID, galaxystorychoice_ID', 'search' => ['btText', 'fcnText'], 'delete' => true,
        'list' => ['galaxystorychoice_ID', 'galaxystory_ID', 'btText', 'galaxyskill_ID', 'Active'], 'filter' => 'galaxystory_ID',
        'fields' => ['galaxystory_ID' => admF('Story step', 'select', admLookup('galaxystory', 'galaxystory_ID', 'Title')), 'btText' => admF('Button text'), 'fcnText' => admF('Result text (a Plaza place: its description)'), 'stationArea' => admF('Plaza place (1 Arena, 2 Archives, 3 Drone Center)', 'int'),
                     'galaxyskill_ID' => admF('Skill', 'select', admLookup('galaxyskill', 'galaxyskill_ID', 'Name')),
                     'galaxycard_ID' => admF('Card given', 'select', admLookup('galaxycard', 'galaxycard_ID', 'cardName')),
                     'galaxylore_ID' => admF('Lore / faction shard given', 'select', admLookup('galaxylore', 'galaxylore_ID', 'Title')), 'Active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxyactivity' => ['label' => 'Activities', 'table' => 'galaxyactivity', 'pk' => 'galaxyactivity_ID', 'order' => 'parent_ID, lstOrder', 'search' => ['title', 'descr'], 'tree' => 'parent_ID',
        'list' => ['galaxyactivity_ID', 'title', 'parent_ID', 'lstOrder', 'galaxytokentype_ID', 'active'],
        'fields' => ['title' => admF('Title'), 'descr' => admF('Description', 'textarea'), 'parent_ID' => admF('Parent activity', 'select', admLookup('galaxyactivity', 'galaxyactivity_ID', 'title')), 'lstOrder' => admF('Order', 'int', ['default' => 999]),
                     'galaxytokentype_ID' => admF('Token type', 'select', $token), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxyactivitystep' => ['label' => 'Activity steps', 'table' => 'galaxyactivitystep', 'pk' => 'galaxyactivitystep_ID', 'order' => 'galaxyactivity_ID, listOrder', 'search' => ['title', 'descr'],
        'list' => ['galaxyactivitystep_ID', 'title', 'galaxyactivity_ID', 'listOrder', 'minProgress', 'maxProgress', 'Active'], 'filter' => 'galaxyactivity_ID',
        'fields' => ['galaxyactivity_ID' => admF('Activity', 'select', admLookup('galaxyactivity', 'galaxyactivity_ID', 'title')), 'title' => admF('Title'), 'descr' => admF('Description', 'textarea'),
                     'surveyCat_ID' => admF('Survey category', 'select', $cat), 'surveyType_ID' => admF('Survey type', 'select', ['opts' => [1 => 'Survey', 2 => 'Ranking'], 'required' => true, 'default' => 1]), 'listOrder' => admF('Order', 'int', ['default' => 1]), 'tierLevel' => admF('Tier', 'int', ['default' => 1]),
                     'minProgress' => admF('Min story progress', 'int'), 'maxProgress' => admF('Max story progress', 'int', ['default' => 99]), 'Active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxyjob' => ['label' => 'Jobs', 'table' => 'galaxyjob', 'pk' => 'galaxyJob_ID', 'order' => 'galaxyJob_ID', 'search' => ['Name', 'descr'], 'tree' => 'Parent_ID',
        'list' => ['galaxyJob_ID', 'Name', 'Abrv', 'tierLevel', 'Parent_ID', 'galaxyworld_ID', 'Active'],
        'fields' => ['Name' => admF('Name'), 'Abrv' => admF('Abbreviation'), 'descr' => admF('Description', 'textarea'), 'bonus' => admF('Bonus'), 'tierLevel' => admF('Tier', 'int', ['default' => 1]),
                     'Parent_ID' => admF('Parent job', 'select', admLookup('galaxyjob', 'galaxyJob_ID', 'Name')), 'galaxyworld_ID' => admF('Map (world id, 0 = none)', 'int'), 'Active' => admF('Active', 'bool', ['default' => 1])]],
    ]],
    'economy' => ['title' => 'Loot, tokens & summons', 'items' => [
      'galaxylootbox' => ['label' => 'Loot boxes', 'table' => 'galaxylootbox', 'pk' => 'galaxylootbox_ID', 'order' => 'galaxylootbox_ID', 'search' => ['Name'],
        'list' => ['galaxylootbox_ID', 'Name', 'galaxylootboxCat_ID', 'nbHour', 'lootAmount', 'galaxytokentype_ID', 'hidden', 'Active'],
        'fields' => ['Name' => admF('Name'), 'Abrv' => admF('Abbreviation'), 'galaxylootboxCat_ID' => admF('Category', 'select', ['opts' => [1 => 'Card shards', 2 => 'XP & tokens', 3 => 'Credits', 4 => 'Tokens'], 'required' => true, 'default' => 1]), 'tierLevel' => admF('Tier', 'int', ['default' => 1]),
                     'nbHour' => admF('Time', 'int', ['default' => 6, 'suffix' => 'h', 'formHint' => 'hours between claims']), 'lootAmount' => admF('Loot amount', 'int', ['default' => 1]), 'minCredit' => admF('Min credits', 'int'), 'maxCredit' => admF('Max credits', 'int'),
                     'galaxytokentype_ID' => admF('Token type', 'select', $token), 'hidden' => admF('Hidden (setting only)', 'bool'), 'Active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxytokentype' => ['label' => 'Special tokens', 'table' => 'galaxytokentype', 'pk' => 'galaxytokentype_ID', 'order' => 'galaxytokentype_ID', 'search' => ['Name'],
        'list' => ['galaxytokentype_ID', 'Name', 'active'],
        'fields' => ['Name' => admF('Name'), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'galaxysummontype' => ['label' => 'Summon types', 'table' => 'galaxysummontype', 'pk' => 'galaxySummonType_ID', 'order' => 'lstOrder, galaxySummonType_ID', 'search' => ['Name'],
        'list' => ['galaxySummonType_ID', 'Name', 'galaxytokentype_ID', 'tokenCost', 'rarityWeights', 'galaxyFaction_ID', 'className', 'active'],
        'fields' => ['Name' => admF('Name (shown in the drawer)'), 'galaxytokentype_ID' => admF('Token type spent', 'select', $token), 'tokenCost' => admF('Tokens per summon', 'int', ['default' => 1]),
                     'rarityWeights' => admF('Rarity odds (rarity=weight, e.g. 5=3,4=10,3=20,2=30,1=37; empty = default odds)'),
                     'galaxyFaction_ID' => admF('Card pool: faction', 'select', $faction), 'className' => admF('Card pool: class (exact name, empty = all cards)'),
                     'lstOrder' => admF('Order', 'int', ['default' => 999]), 'active' => admF('Active', 'bool', ['default' => 1])]],
      'gsummon' => ['label' => 'Player summons', 'table' => 'gsummon', 'pk' => 'gsummon_ID', 'order' => 'gsummon_ID DESC', 'delete' => true, 'search' => [],
        'list' => ['gsummon_ID', 'spiritmanager_ID', 'galaxycard_ID', 'Qty', 'totalClaim', 'nbSummoned'], 'filter' => 'spiritmanager_ID',
        'fields' => ['spiritmanager_ID' => admF('Player', 'select', admLookup('spiritmanager', 'SpiritManager_ID', 'ManagerName')), 'galaxycard_ID' => admF('Card', 'select', $card),
                     'galaxySummonType_ID' => admF('Summon type', 'select', admLookup('galaxysummontype', 'galaxySummonType_ID', 'Name') + ['required' => true, 'default' => 1]), 'Qty' => admF('Summons waiting', 'int'), 'totalClaim' => admF('Total claimed', 'int'), 'nbSummoned' => admF('Already summoned', 'int'),
                     'pending' => admF('Pending notice', 'bool')]],
    ]],
    'players' => ['title' => 'Players', 'super' => true, 'items' => [
      'sendres' => ['label' => 'Send resources', 'custom' => 'sendres'],
      'spiritmanager' => ['label' => 'Players', 'table' => 'spiritmanager', 'pk' => 'SpiritManager_ID', 'order' => 'SpiritManager_ID', 'search' => ['ManagerName', 'uuid'], 'invite' => true, 'link' => 'uuid',
        'list' => ['SpiritManager_ID', 'ManagerName', 'nbCredit', 'nbExp', 'storyProgress', 'DateLogin', 'Active'],
        'fields' => ['ManagerName' => admF('Name'), 'Active' => admF('Active', 'bool', ['default' => 1]), 'nbCredit' => admF('Credits', 'int'), 'nbExp' => admF('Experience', 'int'),
                     'nbEnergy' => admF('Energy', 'int'), 'maxEnergy' => admF('Max energy', 'int', ['default' => 50]), 'nbToken' => admF('Tokens', 'int'), 'storyProgress' => admF('Story progress', 'int'),
                     'galaxycard_ID' => admF('Main card', 'select', $card), 'galaxyOrigin_ID' => admF('Origin', 'select', admLookup('galaxyorigin', 'galaxyOrigin_ID', 'Name')),
                     'mapColor' => admF('Map color (hex, no #)'), 'uuid' => admF('Login id', 'readonly'), 'DateLogin' => admF('Last login', 'readonly'), 'DateAdded' => admF('Created', 'readonly')]],
    ]],
  ];
  $c = ['players' => $c['players']] + $c;   // the player manager is the first section

  // Editors that share one entry of the side menu: the first one is the menu link (navLabel), all of them show as tabs on top of the editor.
  // Every editor keeps its own key and address (admin.php?e=...), only the menu is shorter.
  $tabGroups = [
    'spiritmanager'    => ['Players', ['sendres']],
    'survey'           => ['Surveys', ['surveychoice', 'surveycat', 'ranklists']],
    'requests'         => ['Requests & feedback', ['feedback']],
    'galaxycard'       => ['Cards', ['galaxycardset']],
    'galaxystorycat'   => ['Story', ['galaxystory', 'galaxystorychoice']],
    'galaxyactivity'   => ['Activities', ['galaxyactivitystep']],
    'galaxylootbox'    => ['Loot & tokens', ['galaxytokentype', 'galaxysummontype']],
  ];
  foreach ($c as $sk => $sec) {
    foreach ($tabGroups as $parent => $g) {
      if (!isset($sec['items'][$parent])) { continue; }
      $c[$sk]['items'][$parent]['navLabel'] = $g[0];
      $c[$sk]['items'][$parent]['tabs'] = array_merge([$parent], $g[1]);
      foreach ($g[1] as $child) { if (isset($c[$sk]['items'][$child])) { $c[$sk]['items'][$child]['tabOf'] = $parent; } }
    }
  }
  return $c;

}

// The id of a YouTube video from what was pasted: a watch / youtu.be / shorts / embed / live link or the bare id. '' when it is none of those.
function adminYoutubeId($text) {
  $t = trim((string)$text);
  if ($t === '') { return ''; }
  if (preg_match('/^[A-Za-z0-9_-]{11}$/', $t)) { return $t; }
  if (!preg_match('#^(?:https?://)?(?:www\.|m\.|music\.)?(youtube\.com|youtu\.be|youtube-nocookie\.com)(/[^\s]*)?$#i', $t, $m)) { return ''; }
  $host = strtolower($m[1]); $rest = $m[2] ?? '';
  if ($host === 'youtu.be') { return preg_match('#^/([A-Za-z0-9_-]{11})(?:[/?&\#]|$)#', $rest, $x) ? $x[1] : ''; }
  if (preg_match('#^/(?:shorts|embed|live|v)/([A-Za-z0-9_-]{11})(?:[/?&\#]|$)#', $rest, $x)) { return $x[1]; }
  return preg_match('#[?&]v=([A-Za-z0-9_-]{11})(?:[&\#]|$)#', $rest, $x) ? $x[1] : '';
}

function adminCsrf() {
  if (empty($_SESSION['adminCsrf'])) { $_SESSION['adminCsrf'] = bin2hex(random_bytes(16)); }
  return $_SESSION['adminCsrf'];
}

// The sections the current user may open
function adminSections() {
  $out = [];
  foreach (adminConfig() as $key => $sec) {
    if (!empty($sec['super']) && !isSuperAdmin()) { continue; }
    $out[$key] = $sec;
  }
  return $out;
}

// editor key => [section key, config]
function adminFindEditor($key) {
  foreach (adminSections() as $sk => $sec) { if (isset($sec['items'][$key])) { return [$sk, $sec['items'][$key]]; } }
  return null;
}

// The columns that really exist in the table (cached)
function adminColumns($connect, $table) {
  static $cache = [];
  if (!isset($cache[$table])) {
    $cache[$table] = [];
    $r = mysqli_query($connect, "SHOW COLUMNS FROM `".preg_replace('/[^A-Za-z0-9_]/', '', $table)."`");
    while ($r && ($t = mysqli_fetch_assoc($r))) { $cache[$table][strtolower($t['Field'])] = ['name' => $t['Field'], 'type' => $t['Type']]; }
  }
  return $cache[$table];
}

// The config with only the existing columns
function adminPrepare($connect, $cfg) {
  if (!empty($cfg['custom'])) { return $cfg; }
  $cols = adminColumns($connect, $cfg['table']);
  $fields = [];
  foreach ($cfg['fields'] as $f => $spec) { if (isset($cols[strtolower($f)])) { $fields[$cols[strtolower($f)]['name']] = $spec; } }
  $cfg['fields'] = $fields;
  $cfg['list'] = array_values(array_filter($cfg['list'], function($c) use ($cols) { return isset($cols[strtolower($c)]); }));
  $cfg['search'] = array_values(array_filter($cfg['search'], function($c) use ($cols) { return isset($cols[strtolower($c)]); }));
  if (!empty($cfg['filter']) && !isset($cols[strtolower($cfg['filter'])])) { unset($cfg['filter']); }
  $cfg['cols'] = $cols;
  return $cfg;
}

// [id => label] of a lookup, or the fixed options
function adminOptions($connect, $spec) {
  static $cache = [];
  if (isset($spec['opts'])) { return $spec['opts']; }
  if (empty($spec['lookup'])) { return []; }
  list($t, $id, $label) = $spec['lookup'];
  $where = !empty($spec['where']) ? ' WHERE '.$spec['where'] : '';   // fixed condition written in this file (e.g. only the top level rows)
  $k = $t.'.'.$id.'.'.$label.'.'.$where;
  if (!isset($cache[$k])) {
    $cache[$k] = [];
    $r = mysqli_query($connect, "SELECT `$id` AS i, `$label` AS l FROM `$t`$where ORDER BY `$label` LIMIT 2000");
    while ($r && ($row = mysqli_fetch_assoc($r))) { $cache[$k][$row['i']] = (string)$row['l']; }
  }
  return $cache[$k];
}

function adminIsBit($cfg, $col) { $c = $cfg['cols'][strtolower($col)] ?? null; return $c && stripos($c['type'], 'bit') === 0; }

// SELECT list: bit columns are cast to numbers
function adminSelect($cfg) {
  $cols = array_unique(array_merge([$cfg['pk']], $cfg['list'], array_keys($cfg['fields'])));
  $sel = [];
  foreach ($cols as $c) { $sel[] = adminIsBit($cfg, $c) ? "(`$c` + 0) AS `$c`" : "`$c`"; }
  return implode(', ', $sel);
}

function adminToast($msg) { $_SESSION['toast'] = $msg; }

function adminBackUrl($editor, $extra = []) {
  return 'admin.php?'.http_build_query(array_merge(['e' => $editor], $extra));
}

// POST: save / delete / invite
// Approves a player request (answer of a request survey): costs ADMIN_APPROVE_ENERGY, gives 1 support point, +1 XP, Ranking and Admin skill exp.
// Returns the message to show. Used by Admin > Request processing and by the Top Requests list of Rankings.
function adminApproveRequest($connect, $me, $answerId) {
  if (!isAdmin()) { return 'Admins only.'; }
    $ans = mysqli_query($connect, "SELECT surveyanswer_ID FROM surveyanswer WHERE surveyanswer_ID = $answerId AND SpiritManager_ID != $me");
    if (!$ans || mysqli_num_rows($ans) < 1) { return 'This request is not available.'; }
    elseif (!spendEnergy($connect, $me, ADMIN_APPROVE_ENERGY)) { return 'Not enough energy: approving a request costs '.ADMIN_APPROVE_ENERGY.'.'; }
    else {
      $chk = mysqli_query($connect, "SELECT galaxySurveySupport_ID FROM galaxysurveysupport WHERE spiritmanager_ID = $me AND surveyanswer_ID = $answerId");
      if ($chk && mysqli_num_rows($chk) > 0) { mysqli_query($connect, "UPDATE galaxysurveysupport SET tokenNb = tokenNb + 1, supportNb = supportNb + 1, DateEdit = NOW() WHERE spiritmanager_ID = $me AND surveyanswer_ID = $answerId"); }
      else { mysqli_query($connect, "INSERT INTO galaxysurveysupport (surveyanswer_ID, spiritmanager_ID, tokenNb, supportNb) VALUES ($answerId, $me, 1, 1)"); }
      mysqli_query($connect, "UPDATE spiritmanager SET DateUpdated = NOW(), nbExp = nbExp + 1 WHERE SpiritManager_ID = $me");
      addSkillExp($me, 14, 'Ranking', $connect);
      $sk = addSkillExp($me, ADMIN_SKILL_ID, 'Admin', $connect);
      return 'Request approved. '.$sk;
    }
  return 'Request approved.';
}

function adminHandle($connect) {
  if (!isset($_POST['adminAction']) || !isAdmin()) { return; }
  if (!hash_equals(adminCsrf(), (string)($_POST['csrf'] ?? ''))) { adminToast('Session expired, try again.'); header('Location: admin.php'); exit; }
  $action = $_POST['adminAction'];
  $key = (string)($_POST['e'] ?? '');
  $found = adminFindEditor($key);
  if (!$found) { header('Location: admin.php'); exit; }
  $cfg = adminPrepare($connect, $found[1]);
  $back = adminBackUrl($key, array_filter(['q' => $_POST['q'] ?? '', 'fv' => $_POST['fv'] ?? '']));

  // Request processing: spend ADMIN_APPROVE_ENERGY energy to give 1 support point to an answer (+1 XP), like the old panel on the profile page
  if ($action == 'approve' && ($cfg['custom'] ?? '') == 'requests') {
    adminToast(adminApproveRequest($connect, (int)($_SESSION['ManagerId'] ?? 0), (int)($_POST['answerId'] ?? 0)));
    header('Location: '.adminBackUrl('requests')); exit;
  }

  // Ranking lists: the super admin scores a list sent to the science archives
  if ($action == 'ranklistScore' && ($cfg['custom'] ?? '') == 'ranklists') {
    adminToast(rankListScore($connect, (int)($_POST['listId'] ?? 0), (int)($_POST['score'] ?? 0)));
    header('Location: '.adminBackUrl('ranklists').(($_POST['st'] ?? '') !== '' ? '&st='.urlencode((string)$_POST['st']) : '')); exit;
  }

  // Players: the super admin sends credits, energy, experience or extra tokens to a player (the player gets a notice in the bell menu)
  if ($action == 'sendres' && ($cfg['custom'] ?? '') == 'sendres') {
    adminToast(adminSendResource($connect, (int)($_POST['playerId'] ?? 0), (string)($_POST['resource'] ?? ''), (int)($_POST['amount'] ?? 0)));
    header('Location: '.adminBackUrl('sendres')); exit;
  }

  if ($action == 'invite' && !empty($cfg['invite'])) {
    $name = trim((string)($_POST['inviteName'] ?? ''));
    $name = mysqli_real_escape_string($connect, $name === '' ? 'New player' : mb_substr($name, 0, 60));
    $uuid = bin2hex(random_bytes(8));
    // the other columns that have no default in the table get a start value (a random map color, position 0)
    $cols = adminColumns($connect, 'spiritmanager');
    $ins = ['ManagerName' => "'$name'", 'uuid' => "'$uuid'", 'mapColor' => "'".substr(bin2hex(random_bytes(3)), 0, 6)."'"];
    foreach (['PosX', 'PosY', 'DposX', 'DposY', 'droneDir'] as $c) { $ins[$c] = '0'; }
    foreach (array_keys($ins) as $c) { if (!isset($cols[strtolower($c)])) { unset($ins[$c]); } }
    mysqli_query($connect, "INSERT INTO spiritmanager (`".implode('`, `', array_keys($ins))."`) VALUES (".implode(', ', $ins).")");
    if (mysqli_affected_rows($connect) > 0) { $_SESSION['adminInvite'] = ['id' => mysqli_insert_id($connect), 'uuid' => $uuid]; adminToast('Invite created.'); }
    else { adminToast('Could not create the player: '.mysqli_error($connect)); }
    header('Location: '.$back); exit;
  }

  // Reset a player's password (super admin): a random temporary password is shown once, to give to the player
  if ($action == 'resetpw' && !empty($cfg['invite']) && isSuperAdmin()) {
    $pid = (int)($_POST['id'] ?? 0);
    $pass = $pid > 0 ? accountAdminReset($connect, $pid) : null;
    if ($pass !== null) { $_SESSION['adminReset'] = ['id' => $pid, 'pass' => $pass]; adminToast('Password reset.'); }
    else { adminToast('Could not reset the password (run sql/account_login.sql first).'); }
    header('Location: '.$back.'&edit='.$pid); exit;
  }

  if ($action == 'delete' && !empty($cfg['delete'])) {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) { mysqli_query($connect, "DELETE FROM `{$cfg['table']}` WHERE `{$cfg['pk']}` = $id LIMIT 1"); adminToast('Deleted.'); }
    header('Location: '.$back); exit;
  }

  if ($action == 'save') {
    $id = (int)($_POST['id'] ?? 0);
    $vals = [];
    foreach ($cfg['fields'] as $col => $spec) {
      if ($spec['type'] == 'readonly') { continue; }
      $raw = $_POST['f'][$col] ?? '';
      if ($spec['type'] == 'video') {   // a pasted link is stored as the video id; empty clears it
        $vid = adminYoutubeId($raw);
        if (trim((string)$raw) !== '' && $vid === '') { adminToast('Not saved: that is not a YouTube link.'); header('Location: '.$back.(($id ?? 0) > 0 ? '&edit='.(int)$id : '')); exit; }
        $vals[$col] = $vid === '' ? 'NULL' : "'".mysqli_real_escape_string($connect, $vid)."'";
      }
      elseif ($spec['type'] == 'bool') { $vals[$col] = isset($_POST['f'][$col]) ? '1' : '0'; }
      elseif ($spec['type'] == 'int' || $spec['type'] == 'select') { $vals[$col] = (string)(int)$raw; }
      else { $vals[$col] = "'".mysqli_real_escape_string($connect, (string)$raw)."'"; }
    }
    if (!$vals) { header('Location: '.$back); exit; }
    foreach ($vals as $col => $v) {   // a parent column must not point at the row itself or at one of its own descendants
      if ($id > 0 && stripos($col, 'parent') !== false && ((int)$v) > 0) {
        $walk = (int)$v; $guard = 0; $loop = false;
        while ($walk > 0 && $guard++ < 50) {
          if ($walk === $id) { $loop = true; break; }
          $up = mysqli_query($connect, "SELECT `$col` AS p FROM `{$cfg['table']}` WHERE `{$cfg['pk']}` = $walk LIMIT 1");
          $walk = ($up && ($u = mysqli_fetch_assoc($up))) ? (int)$u['p'] : 0;
        }
        if ($loop) { adminToast('Not saved: the parent cannot be the row itself or one of its own children.'); header('Location: '.$back); exit; }
      }
    }
    if ($id > 0) {
      $set = [];
      foreach ($vals as $col => $v) { $set[] = "`$col` = $v"; }
      mysqli_query($connect, "UPDATE `{$cfg['table']}` SET ".implode(', ', $set)." WHERE `{$cfg['pk']}` = $id LIMIT 1");
      adminToast(mysqli_errno($connect) ? 'Error: '.mysqli_error($connect) : 'Saved.');
    } else {
      $cn = []; foreach (array_keys($vals) as $col) { $cn[] = "`$col`"; }
      mysqli_query($connect, "INSERT INTO `{$cfg['table']}` (".implode(', ', $cn).") VALUES (".implode(', ', $vals).")");
      adminToast(mysqli_errno($connect) ? 'Error: '.mysqli_error($connect) : 'Added.');
      $id = mysqli_errno($connect) ? 0 : (int)mysqli_insert_id($connect);
    }
    header('Location: '.adminBackUrl($key, array_filter(['q' => $_POST['q'] ?? '', 'fv' => $_POST['fv'] ?? '', 'edit' => $id > 0 ? $id : ''])));
    exit;
  }
  header('Location: '.$back); exit;
}

function adminInviteLink($uuid) {
  global $indexPage;
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
  return ($https ? 'https' : 'http').'://'.$host.$dir.'/'.($indexPage ?? 'index.php').'?uuid='.urlencode($uuid);
}

function adminCell($connect, $cfg, $col, $val) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $spec = $cfg['fields'][$col] ?? null;
  if ($spec && $spec['type'] == 'bool') { return $val ? 'Yes' : 'No'; }
  if ($spec && $spec['type'] == 'select') { $o = adminOptions($connect, $spec); return isset($o[$val]) ? $h($o[$val]).' <small>('.(int)$val.')</small>' : $h($val); }
  $s = (string)$val;
  return $h(mb_strlen($s) > 70 ? mb_substr($s, 0, 70).'…' : $s);
}

function adminMenuHtml($current) {
  $html = '<nav class="statsNav admNav" aria-label="Admin sections"><div class="statsNavTitle">Admin</div>';
  foreach (adminSections() as $sec) {
    $html .= '<div class="admNavGroup">'.htmlspecialchars($sec['title']).'</div>';
    foreach ($sec['items'] as $key => $it) {
      if (!empty($it['tabOf'])) { continue; }   // shown as a tab of its group
      $active = ($key === $current) || (!empty($it['tabs']) && in_array($current, $it['tabs'], true));
      $html .= '<a href="'.adminBackUrl($key).'"'.($active ? ' class="active"' : '').'>'.htmlspecialchars($it['navLabel'] ?? $it['label']).'</a>';
    }
  }
  return $html.'</nav>';
}

// Tabs on top of an editor that shares its menu entry with others (see $tabGroups in adminConfig())
function adminTabsHtml($key) {
  $found = adminFindEditor($key);
  if (!$found) { return ''; }
  $it = $found[1];
  $parent = $it['tabOf'] ?? (!empty($it['tabs']) ? $key : '');
  if ($parent === '') { return ''; }
  $pf = adminFindEditor($parent);
  if (!$pf || empty($pf[1]['tabs'])) { return ''; }
  $html = '<div class="admTabs" role="tablist">';
  foreach ($pf[1]['tabs'] as $tk) {
    $tf = adminFindEditor($tk);
    if (!$tf) { continue; }
    $html .= '<a href="'.adminBackUrl($tk).'" role="tab"'.($tk === $key ? ' class="active" aria-selected="true"' : '').'>'.htmlspecialchars($tf[1]['label']).'</a>';
  }
  return $html.'</div>';
}

function adminFormHtml($connect, $cfg, $key, $row, $hidden) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $id = $row ? (int)$row[$cfg['pk']] : 0;
  $html = '<form method="post" action="" class="admEdit" id="admEditForm"><input type="hidden" name="adminAction" value="save"><input type="hidden" name="csrf" value="'.adminCsrf().'"><input type="hidden" name="e" value="'.$h($key).'"><input type="hidden" name="id" value="'.$id.'">'.$hidden.'<div class="admFields">';
  foreach ($cfg['fields'] as $col => $spec) {
    $val = $row ? ($row[$col] ?? '') : ($spec['default'] ?? '');
    $html .= '<label class="admField'.($spec['type'] == 'textarea' ? ' wide' : '').'"><span>'.$h($spec['label']).(isset($spec['formHint']) ? ' <em class="admLabelHint">('.$h($spec['formHint']).')</em>' : '').'</span>';
    if ($spec['type'] == 'bool') { $html .= '<input type="checkbox" name="f['.$h($col).']" value="1"'.($val ? ' checked' : '').'>'; }
    elseif ($spec['type'] == 'textarea') { $html .= '<textarea name="f['.$h($col).']" rows="4">'.$h($val).'</textarea>'; }
    elseif ($spec['type'] == 'int') { $html .= '<input type="number" name="f['.$h($col).']" value="'.$h($val).'">'; }
    elseif ($spec['type'] == 'readonly') { $html .= '<input type="text" value="'.$h($val).'" readonly>'; }
    elseif ($spec['type'] == 'video') {
      $vid = adminYoutubeId($val);
      $html .= '<input type="text" name="f['.$h($col).']" value="'.($vid !== '' ? $h('https://youtu.be/'.$vid) : '').'" placeholder="Paste a YouTube link" autocomplete="off" spellcheck="false">'
             .($vid !== '' ? '<small class="admHint"><a href="https://www.youtube.com/watch?v='.$h($vid).'" target="_blank" rel="noopener">Open the video</a> to check it</small>' : '<small class="admHint">Any YouTube link (watch, youtu.be, shorts). Empty = no video.</small>');
    }
    elseif ($spec['type'] == 'select') {
      $isParent = (stripos($col, 'parent') !== false);   // a parent column: no "none" wording of a normal list, a row is never its own parent
      $html .= '<select name="f['.$h($col).']">'.(empty($spec['required']) ? '<option value="0">'.($isParent ? '- none (top level) -' : '- none -').'</option>' : '');
      foreach (adminOptions($connect, $spec) as $k => $l) {
        if ($isParent && (int)$k === $id) { continue; }
        $html .= '<option value="'.$h($k).'"'.((string)$k === (string)$val ? ' selected' : '').'>'.$h($l).(($isParent && !empty($cfg['noIds'])) ? '' : ' ('.$h($k).')').'</option>';
      }
      $html .= '</select>';
    } else { $html .= '<input type="text" name="f['.$h($col).']" value="'.$h($val).'">'; }
    $html .= '</label>';
  }
  $html .= '</div><div class="admBtns"><button type="submit" class="button1 small">'.($id ? 'Save' : 'Add').'</button>';
  $html .= '<a href="'.$h(adminBackUrl($key, array_filter(['q' => $_GET['q'] ?? '', 'fv' => $_GET['fv'] ?? '']))).'" class="button1 small">Close</a></div></form>';
  // a dot on the save button as soon as something in the form was changed
  $html .= '<script>(function(){ var f = document.getElementById("admEditForm"), b = f && f.querySelector("button[type=submit]"); if (!b) { return; }
    var ser = function(){ return new URLSearchParams(new FormData(f)).toString(); }, start = ser(), mark = function(){ b.classList.toggle("dirty", ser() !== start); };
    f.addEventListener("input", mark); f.addEventListener("change", mark); })();</script>';
  if ($id && !empty($cfg['delete'])) {
    $html .= '<form method="post" action="" onsubmit="return confirm(\'Delete this row for good?\')"><input type="hidden" name="adminAction" value="delete"><input type="hidden" name="csrf" value="'.adminCsrf().'"><input type="hidden" name="e" value="'.$h($key).'"><input type="hidden" name="id" value="'.$id.'">'.$hidden.'<button type="submit" class="button1 small admDelete">Delete</button></form>';
  }
  if ($id && $key == 'spiritmanager' && !empty($row['uuid'])) {
    $html .= '<p class="admNote">Login link: <input type="text" class="admLink" value="'.$h(adminInviteLink($row['uuid'])).'" readonly onclick="this.select()"></p>';
    if (!empty($cfg['invite']) && isSuperAdmin() && $id) {
      if (!empty($_SESSION['adminReset']) && (int)$_SESSION['adminReset']['id'] === $id) {
        $html .= '<p class="admNote">Temporary password (shown once, give it to the player, who changes it in Account): <input type="text" class="admLink" value="'.$h($_SESSION['adminReset']['pass']).'" readonly onclick="this.select()"></p>';
        unset($_SESSION['adminReset']);
      }
      $html .= '<form method="post" action="" class="admNote" onsubmit="return confirm(\'Reset the password of this player? The old password stops working.\');"><input type="hidden" name="adminAction" value="resetpw"><input type="hidden" name="csrf" value="'.adminCsrf().'"><input type="hidden" name="e" value="'.$h($key).'"><input type="hidden" name="id" value="'.$id.'">'.$hidden.'<button type="submit" class="button1 small">Reset password</button></form>';
    }
  }
  return $html;
}

// The editor page content
const ADMIN_SKILL_ID = 15;       // galaxyskill 'Admin' (sql/admin_skill.sql)
const ADMIN_APPROVE_ENERGY = 5;   // energy paid to approve one request
function adminRequestsHtml($connect) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $me = (int)($_SESSION['ManagerId'] ?? 0);
  $en = regenEnergy($connect, $me);
  $canPay = ($en['energy'] >= ADMIN_APPROVE_ENERGY);
  $html = '<div class="consolePanel adminPanel"><h2>Request processing</h2>'
        . '<p class="taskDescr">Three random player requests. Approving one as an admin costs <b>'.ADMIN_APPROVE_ENERGY.' energy</b> (you have <b>'.$en['energy'].'</b>).</p><div class="taskList adminList">';
  $res = mysqli_query($connect, "SELECT s.survey_ID, s.Title, s.Question, sa.surveyanswer_ID, sa.textAnswer, sm.ManagerName,
                                        (SELECT SUM(supportNb) FROM galaxysurveysupport gss WHERE gss.surveyanswer_ID = sa.surveyanswer_ID) AS SupportCount
                                 FROM survey s
                                 INNER JOIN surveyanswer sa ON sa.survey_ID = s.survey_ID
                                 INNER JOIN spiritmanager sm ON sm.SpiritManager_ID = sa.SpiritManager_ID AND sa.SpiritManager_ID != $me
                                 WHERE s.active = 1 AND s.surveyCat_ID = 2 AND s.surveyType_ID = 1
                                 ORDER BY RAND() LIMIT 3");
  $n = 0;
  while ($res && ($row = mysqli_fetch_assoc($res))) {
    $n++;
    $html .= '<div class="taskRow adminRow"><div class="taskInfo"><span class="taskTitle">'.$h($row['textAnswer']).'</span>'
           . '<span class="taskDescr">'.$h($row['Question']).' &middot; by '.$h($row['ManagerName']).'</span></div>'
           . '<div class="adminSupport" title="Support points"><span>Support</span><b>'.(int)$row['SupportCount'].'</b></div>'
           . '<form method="post" action="" class="taskActions"><input type="hidden" name="adminAction" value="approve"><input type="hidden" name="csrf" value="'.adminCsrf().'">'
           . '<input type="hidden" name="e" value="requests"><input type="hidden" name="answerId" value="'.(int)$row['surveyanswer_ID'].'">'
           . '<button type="submit" class="button1 small'.(!$canPay ? ' disabled' : '').'"'.(!$canPay ? ' disabled' : '').'>Approve</button></form></div>';
  }
  if (!$n) { $html .= '<p class="taskDescr">No request to process right now.</p>'; }
  return $html.'</div></div>';
}

// Player feedback of the footer (module/feedback.php), newest first, read only. Filter by game version, search in the text or the player name.
function adminFeedbackHtml($connect) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $html = '<div class="consolePanel adminPanel"><h2>Player feedback</h2>';
  if (!feedbackReady($connect)) { return $html.'<p class="taskDescr">Feedback is not set up yet: run sql/feedback.sql on the database.</p></div>'; }
  $q = trim((string)($_GET['q'] ?? ''));
  $ver = trim((string)($_GET['ver'] ?? ''));
  $where = [];
  if ($q !== '') {
    $like = mysqli_real_escape_string($connect, str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q));
    $where[] = "(f.text LIKE '%$like%' OR sm.ManagerName LIKE '%$like%')";
  }
  if ($ver !== '') { $where[] = "f.version = '".mysqli_real_escape_string($connect, $ver)."'"; }
  $versions = [];
  $rv = mysqli_query($connect, "SELECT version, COUNT(*) AS n FROM gfeedback GROUP BY version ORDER BY MAX(gfeedback_ID) DESC");
  while ($rv && ($v = mysqli_fetch_assoc($rv))) { $versions[$v['version']] = (int)$v['n']; }

  $html .= '<form method="get" action="" class="adminForm admBar"><input type="hidden" name="e" value="feedback">'
         . '<label class="admField"><span>Search</span><input type="search" name="q" value="'.$h($q).'" placeholder="Text or player"></label>'
         . '<label class="admField"><span>Version</span><select name="ver"><option value="">All versions</option>';
  foreach ($versions as $v => $n) { $html .= '<option value="'.$h($v).'"'.($v === $ver ? ' selected' : '').'>'.$h($v).' ('.$n.')</option>'; }
  $html .= '</select></label><button type="submit" class="button1 small">Filter</button></form>';

  $res = mysqli_query($connect, "SELECT f.gfeedback_ID, f.version, f.text, f.DateAdded, sm.SpiritManager_ID, sm.ManagerName
                                 FROM gfeedback f LEFT JOIN spiritmanager sm ON sm.SpiritManager_ID = f.spiritmanager_ID"
                                 .($where ? ' WHERE '.implode(' AND ', $where) : '')." ORDER BY f.gfeedback_ID DESC LIMIT 100");
  $n = 0;
  $html .= '<div class="taskList adminList">';
  while ($res && ($row = mysqli_fetch_assoc($res))) {
    $n++;
    $html .= '<div class="taskRow adminRow fbRow"><div class="taskInfo"><span class="taskTitle">'.$h($row['ManagerName'] ?? 'Unknown').' <small>(#'.(int)$row['SpiritManager_ID'].')</small></span>'
           . '<span class="taskDescr">'.$h($row['version']).' &middot; '.$h(substr($row['DateAdded'], 0, 16)).'</span>'
           . '<div class="fbBody">'.nl2br($h($row['text'])).'</div></div></div>';
  }
  $html .= '</div>';
  if (!$n) { $html .= '<p class="taskDescr">No feedback'.(($q !== '' || $ver !== '') ? ' matches' : ' yet').'.</p>'; }
  return $html.'</div>';
}

// The resources an admin can send: key => [label, spiritmanager column or token type id]
function adminResourceList($connect) {
  $list = ['credits' => ['Credits', 'nbCredit'], 'energy' => ['Energy', 'nbEnergy'], 'exp' => ['Experience', 'nbExp']];
  $r = mysqli_query($connect, "SELECT galaxytokentype_ID, Name FROM galaxytokentype ORDER BY galaxytokentype_ID");
  while ($r && ($row = mysqli_fetch_assoc($r))) { $list['token'.(int)$row['galaxytokentype_ID']] = [$row['Name'].' tokens', (int)$row['galaxytokentype_ID']]; }
  return $list;
}

// Gives a player credits, energy, experience or extra tokens (tokens may go over the usual maximum). Returns the message to show.
function adminSendResource($connect, $playerId, $resource, $amount) {
  if (!isSuperAdmin()) { return 'Only the super admin can send resources.'; }
  $list = adminResourceList($connect);
  if (!isset($list[$resource])) { return 'Pick what to send.'; }
  if ($amount < 1 || $amount > 100000) { return 'The amount is 1 to 100,000.'; }
  $r = mysqli_query($connect, "SELECT ManagerName FROM spiritmanager WHERE SpiritManager_ID = ".(int)$playerId);
  $p = $r ? mysqli_fetch_assoc($r) : null;
  if (!$p) { return 'Pick a player.'; }
  list($label, $target) = $list[$resource];
  if (is_int($target)) {
    mysqli_query($connect, "UPDATE gtokenjctmanager SET Qty = Qty + $amount, totalNb = totalNb + $amount WHERE galaxytokentype_ID = $target AND spiritmanager_ID = ".(int)$playerId);
    if (mysqli_affected_rows($connect) < 1) {
      mysqli_query($connect, "INSERT INTO gtokenjctmanager (galaxytokentype_ID, spiritmanager_ID, Qty, qtyMax, totalNb, DateLastClaim) VALUES ($target, ".(int)$playerId.", $amount, 10, $amount, NOW())");
    }
  } else {
    mysqli_query($connect, "UPDATE spiritmanager SET `$target` = `$target` + $amount, DateUpdated = NOW() WHERE SpiritManager_ID = ".(int)$playerId);
  }
  playerNoticeAdd($connect, (int)$playerId, 'gift', 'A gift from the admins: '.number_format($amount).' '.strtolower($label).'.', 0);
  return 'Sent '.number_format($amount).' '.strtolower($label).' to '.$p['ManagerName'].'.';
}

function adminSendResourceHtml($connect) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $html = '<div class="consolePanel adminPanel"><h2>Send resources</h2><p class="taskDescr">Gives a player credits, energy, experience or extra tokens. They get a notice in their bell menu.</p>'
        . '<form method="post" action="" class="adminForm" onsubmit="return confirm(\'Send this to the player?\')"><input type="hidden" name="adminAction" value="sendres"><input type="hidden" name="csrf" value="'.adminCsrf().'"><input type="hidden" name="e" value="sendres">'
        . '<label class="admField"><span>Player</span><select name="playerId" required><option value="">Pick a player</option>';
  $r = mysqli_query($connect, "SELECT SpiritManager_ID, ManagerName FROM spiritmanager ORDER BY ManagerName");
  while ($r && ($row = mysqli_fetch_assoc($r))) { $html .= '<option value="'.(int)$row['SpiritManager_ID'].'">'.$h($row['ManagerName']).' (#'.(int)$row['SpiritManager_ID'].')</option>'; }
  $html .= '</select></label><label class="admField"><span>Resource</span><select name="resource">';
  foreach (adminResourceList($connect) as $k => $v) { $html .= '<option value="'.$h($k).'">'.$h($v[0]).'</option>'; }
  $html .= '</select></label><label class="admField"><span>Amount</span><input type="number" name="amount" min="1" max="100000" value="1" required></label>'
         . '<button type="submit" class="button1 small">Send</button></form></div>';
  return $html;
}

// Codex lore entries of each category: researched (counted since sql/lore_stats.sql), shards players got, players that have shards
function adminLoreStatsHtml($connect) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $html = '<div class="consolePanel adminPanel"><h2>Lore stats</h2><p class="taskDescr">Researched counts the research done since the stats started (1 energy each). Shards found also includes shards from probes, the story and admin gifts.</p>';
  $hasCol = false;
  $c = mysqli_query($connect, "SHOW COLUMNS FROM galaxylore LIKE 'nbResearched'");
  if ($c && mysqli_num_rows($c) > 0) { $hasCol = true; }
  else { $html .= '<p class="taskDescr">Researched is not counted yet: run sql/lore_stats.sql.</p>'; }
  $res = mysqli_query($connect, "SELECT l.galaxylore_ID, l.galaxylorecat_ID, l.parentLore_ID, l.Tier, l.Title, ".($hasCol ? "l.nbResearched" : "0")." AS researched, cat.Title AS catTitle,
                                        COALESCE(SUM(j.NbShard), 0) AS shards, COUNT(DISTINCT j.spiritmanager_ID) AS players
                                 FROM galaxylore l LEFT JOIN galaxylorecat cat ON cat.galaxylorecat_ID = l.galaxylorecat_ID
                                 LEFT JOIN glorejctmanager j ON j.galaxylore_ID = l.galaxylore_ID
                                 WHERE l.Active = 1 GROUP BY l.galaxylore_ID ORDER BY l.galaxylorecat_ID, shards DESC, researched DESC, l.Tier, l.galaxylore_ID");
  $cats = [];
  while ($res && ($row = mysqli_fetch_assoc($res))) { $cats[(int)$row['galaxylorecat_ID']]['title'] = $row['catTitle'] ?: 'No category'; $cats[(int)$row['galaxylorecat_ID']]['rows'][] = $row; }
  if (!$cats) { return $html.'<p class="taskDescr">No lore entries.</p></div>'; }
  foreach ($cats as $cat) {
    $tot = ['r' => 0, 's' => 0];
    $list = '<div class="statList loreStats" style="--cols: minmax(140px, 2fr) repeat(3, minmax(70px, 1fr))"><div class="statRow statHead"><span>Entry</span><span>Researched</span><span>Shards found</span><span>Players</span></div>';
    foreach ($cat['rows'] as $row) {
      $tot['r'] += (int)$row['researched']; $tot['s'] += (int)$row['shards'];
      $list .= '<div class="statRow"><span class="lead" data-label="Entry">'.((int)$row['parentLore_ID'] > 0 ? '&ndash; ' : '').$h($row['Title']).((int)$row['Tier'] > 1 ? ' <small>T'.(int)$row['Tier'].'</small>' : '').'</span>'
             . '<span data-label="Researched">'.number_format((int)$row['researched']).'</span><span data-label="Shards found">'.number_format((int)$row['shards']).'</span><span data-label="Players">'.number_format((int)$row['players']).'</span></div>';
    }
    $html .= '<h3>'.$h($cat['title']).' <small>'.number_format($tot['r']).' researched &middot; '.number_format($tot['s']).' shards found</small></h3>'.$list.'</div>';
  }
  return $html.'</div>';
}

// Choices of one survey for the survey editor: a list with an Edit button per choice (opens the Choices editor)
function adminSurveyChoicesHtml($connect, $surveyId) {
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $rows = [];
  $r = mysqli_query($connect, "SELECT surveyChoice_ID, Title, nbPoint, `rank` FROM surveychoice WHERE survey_ID = ".(int)$surveyId." ORDER BY `rank` = 0, `rank`, nbPoint DESC, surveyChoice_ID LIMIT 500");
  while ($r && ($c = mysqli_fetch_assoc($r))) { $rows[] = $c; }
  $tpl = 'minmax(0, 2.4fr) repeat(2, minmax(0, 1fr)) 14px 60px';
  $html = '<div class="consolePanel admPanel admListPanel"><h3>Choices of this survey ('.count($rows).')</h3>
    <div class="cList admTree" style="--cols: '.$tpl.'; --colsM: minmax(0, 1.6fr) repeat(2, minmax(0, 1fr)) 12px 52px">
    <div class="cRow admHead"><span class="cMain">Title</span><span class="admCell v1">Points</span><span class="admCell v2">Rank</span><span></span><span></span></div>';
  foreach ($rows as $c) {
    $id = (int)$c['surveyChoice_ID'];
    $t = (string)$c['Title'];
    $html .= '<div class="cRow admTreeRow" style="--d:0"><span class="cMain"><b>'.($t !== '' ? $h(mb_strlen($t) > 60 ? mb_substr($t, 0, 60).'…' : $t) : '#'.$id).'</b><span class="admIdTag">#'.$id.'</span></span>
      <span class="admCell v1">'.(int)$c['nbPoint'].'</span><span class="admCell v2">'.((int)$c['rank'] > 0 ? (int)$c['rank'] : '').'</span><span></span>
      <span class="admActs"><a class="admEditLink" href="'.$h(adminBackUrl('surveychoice', ['edit' => $id, 'fv' => (int)$surveyId])).'">Edit</a></span></div>';
  }
  if (!$rows) { $html .= '<div class="cRow"><span class="cMain"><span class="cSub">No choices yet.</span></span></div>'; }
  return $html.'</div></div>';
}

function adminEditorHtml($connect, $key, $cfg) {
  if (($cfg['custom'] ?? '') == 'lorestats') { return adminLoreStatsHtml($connect); }
  if (($cfg['custom'] ?? '') == 'sendres') { return adminTabsHtml($key).adminSendResourceHtml($connect); }
  if (($cfg['custom'] ?? '') == 'requests') { return adminTabsHtml($key).adminRequestsHtml($connect); }
  if (($cfg['custom'] ?? '') == 'feedback') { return adminTabsHtml($key).adminFeedbackHtml($connect); }
  if (($cfg['custom'] ?? '') == 'ranklists') { return adminTabsHtml($key).rankListAdminHtml($connect); }
  $h = function($s) { return htmlspecialchars((string)$s, ENT_QUOTES); };
  $q = trim((string)($_GET['q'] ?? ''));
  $fv = (isset($_GET['fv']) && $_GET['fv'] !== '') ? (int)$_GET['fv'] : '';
  $page = max(0, (int)($_GET['p'] ?? 0)); $per = 40;
  $hidden = '<input type="hidden" name="q" value="'.$h($q).'"><input type="hidden" name="fv" value="'.$h($fv).'">';

  $where = [];
  if ($q !== '') {
    $like = mysqli_real_escape_string($connect, str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q));
    $or = [];
    foreach ($cfg['search'] as $c) { $or[] = "`$c` LIKE '%$like%'"; }
    if (ctype_digit($q)) { $or[] = "`{$cfg['pk']}` = ".(int)$q; }
    if ($or) { $where[] = '('.implode(' OR ', $or).')'; }
  }
  if (!empty($cfg['filter']) && $fv !== '') { $where[] = "`{$cfg['filter']}` = $fv"; }
  $wsql = $where ? ' WHERE '.implode(' AND ', $where) : '';

  $html = adminTabsHtml($key).'<h2>'.$h($cfg['label']).'</h2>';

  // the row being edited, or a new one
  if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit']; $row = null;
    if ($eid > 0) {
      $r = mysqli_query($connect, "SELECT ".adminSelect($cfg)." FROM `{$cfg['table']}` WHERE `{$cfg['pk']}` = $eid LIMIT 1");
      $row = $r ? mysqli_fetch_assoc($r) : null;
    }
    if ($eid == 0 || $row) {
      $html .= '<div class="consolePanel admPanel"><h3>'.($row ? 'Edit #'.$eid : 'Add').'</h3>'.adminFormHtml($connect, $cfg, $key, $row, $hidden).'</div>';
    }
  }

  // a survey being edited: its choices, each with an Edit button (the choices editor, filtered on this survey)
  if ($key === 'survey' && isset($eid) && $eid > 0 && !empty($row)) {
    $html .= adminSurveyChoicesHtml($connect, $eid);
  }

  if (!empty($cfg['invite'])) {
    $html .= '<div class="consolePanel admPanel"><h3>Invite a new player</h3><form method="post" action="" class="adminForm"><input type="hidden" name="adminAction" value="invite"><input type="hidden" name="csrf" value="'.adminCsrf().'"><input type="hidden" name="e" value="'.$h($key).'">'.$hidden.'
      <label class="admField"><span>Player name</span><input type="text" name="inviteName" maxlength="60" placeholder="New player"></label><button type="submit" class="button1 small">Create invite link</button></form>';
    if (!empty($_SESSION['adminInvite'])) {
      $inv = $_SESSION['adminInvite']; unset($_SESSION['adminInvite']);
      $html .= '<p class="admNote">Player #'.(int)$inv['id'].' created. Send this link, it logs the player in: <input type="text" class="admLink" value="'.$h(adminInviteLink($inv['uuid'])).'" readonly onclick="this.select()"></p>';
    }
    $html .= '</div>';
  }

  // search / filter bar
  $html .= '<form method="get" action="" class="adminForm admBar"><input type="hidden" name="e" value="'.$h($key).'">
    <label class="admField"><span>Search</span><input type="search" name="q" value="'.$h($q).'" placeholder="Name, text or id"></label>';
  if (!empty($cfg['filter'])) {
    $fspec = $cfg['fields'][$cfg['filter']] ?? null;
    if ($fspec && $fspec['type'] == 'select') {
      $html .= '<label class="admField"><span>'.$h($fspec['label']).'</span><select name="fv" onchange="this.form.submit()"><option value="">All</option>';   // the list updates as soon as an option is picked
      foreach (adminOptions($connect, $fspec) as $k => $l) { $html .= '<option value="'.$h($k).'"'.((string)$k === (string)$fv ? ' selected' : '').'>'.$h($l).' ('.$h($k).')</option>'; }
      $html .= '</select></label>';
    }
  }
  $html .= '<button type="submit" class="button1 small">Filter</button><a class="button1 small" href="'.$h(adminBackUrl($key, ['edit' => 0, 'q' => $q, 'fv' => $fv])).'">+ Add</a></form>';

  // compact list for every editor: one row per record, the column names once in a header row that stays on screen while scrolling.
  // An editor with a parent column ('tree') shows the rows as a tree (children indented under their parent), an editor with a 'group'
  // (survey choices) shows its rows under the record of another table (their survey)
  $cols = $cfg['list'];
  $tc = $cfg['tree'] ?? '';
  $grp = $cfg['group'] ?? '';   // column that points at the parent record of another table: the rows are grouped under it
  $linkCol = $cfg['link'] ?? '';   // a column that holds a login id: the row gets a "Login" link that opens in a new tab
  $activeCol = ''; foreach ($cols as $c) { if (strtolower($c) == 'active') { $activeCol = $c; break; } }
  $mainCol = $cols[1] ?? $cols[0];
  $valCols = [];
  foreach ($cols as $c) { if ($c !== $cfg['pk'] && $c !== $mainCol && $c !== $tc && $c !== $grp && $c !== $activeCol) { $valCols[] = $c; } }
  $label = function($c) use ($cfg) { return isset($cfg['fields'][$c]) ? $cfg['fields'][$c]['label'] : $c; };
  $total = 0;
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM `{$cfg['table']}`$wsql");
  if ($r && ($t = mysqli_fetch_assoc($r))) { $total = (int)$t['n']; }
  $unpaged = ($tc || $grp);
  $r = mysqli_query($connect, "SELECT ".adminSelect($cfg)." FROM `{$cfg['table']}`$wsql ORDER BY {$cfg['order']} ".($unpaged ? 'LIMIT 500' : "LIMIT $per OFFSET ".($page * $per)));
  $rows = [];
  while ($r && ($row = mysqli_fetch_assoc($r))) { $rows[] = $row; }

  $value = function($c, $val) use ($connect, $cfg, $h) {   // compact text of a cell, '' when there is nothing to show
    $spec = $cfg['fields'][$c] ?? null;
    if ($spec && $spec['type'] == 'bool') { return $val ? 'Yes' : ''; }
    if ($spec && $spec['type'] == 'video') { $vid = adminYoutubeId($val); return $vid === '' ? '' : '<a href="https://www.youtube.com/watch?v='.$h($vid).'" target="_blank" rel="noopener" class="admVideo" title="Open the video">&#9654; Video</a>'; }
    if ($spec && $spec['type'] == 'select') { $o = adminOptions($connect, $spec); return (int)$val === 0 ? '' : (isset($o[$val]) ? $h($o[$val]) : $h($val)); }
    $t = (string)$val;
    return $h(mb_strlen($t) > 40 ? mb_substr($t, 0, 40).'…' : $t).(($spec && isset($spec['suffix']) && $t !== '') ? $h($spec['suffix']) : '');   // a unit after the value, e.g. 24h
  };
  $nv = count($valCols);
  $cells = function($vals) use ($nv) {   // the value cells of a row, one per column even when empty so that the columns line up
    $o = '';
    for ($i = 0; $i < $nv; $i++) { $o .= '<span class="admCell v'.($i + 1).'">'.($vals[$i] ?? '').'</span>'; }
    return $o;
  };
  $tail = function($on, $login, $editUrl) use ($activeCol, $linkCol, $h) {   // state dot + buttons
    return ($activeCol !== '' ? '<span class="admState '.($on === null ? 'none' : ($on ? 'on' : 'off')).'"></span>' : '<span></span>').
      '<span class="admActs">'.
      ($linkCol ? ($login ? '<a class="admEditLink" href="'.$h($login).'" target="_blank" rel="noopener" title="Open the game as this player in a new tab">Login</a>' : '<span class="admEditLink admGhost">Login</span>') : '').
      '<a class="admEditLink" href="'.$h($editUrl).'">Edit</a></span>';
  };
  $line = function($row, $depth, $nbKids) use ($cfg, $valCols, $mainCol, $activeCol, $linkCol, $key, $q, $fv, $page, $h, $value, $cells, $tail) {
    $id = (int)$row[$cfg['pk']];
    $on = ($activeCol === '') ? true : !empty($row[$activeCol]);
    $vals = [];
    foreach ($valCols as $c) { $vals[] = $value($c, $row[$c]); }
    $name = $value($mainCol, $row[$mainCol] ?? '');
    $edit = adminBackUrl($key, array_filter(['edit' => $id, 'q' => $q, 'fv' => $fv, 'p' => $page ?: '']));
    $login = ($linkCol && ($row[$linkCol] ?? '') !== '') ? adminInviteLink($row[$linkCol]) : '';
    return '<div class="cRow admTreeRow '.($depth ? 'child' : 'parent').($on ? '' : ' off').'" style="--d:'.(int)$depth.'">
        <span class="cMain"><b>'.($name !== '' ? $name : '#'.$id).'</b>'.($nbKids ? '<span class="admKids" title="Sub-items">'.(int)$nbKids.'</span>' : '').'<span class="admIdTag">#'.$id.'</span></span>'
        .$cells($vals).$tail($on, $login, $edit).'</div>';
  };

  // the header: the name of every column, once
  $head = '<div class="cRow admHead"><span class="cMain">'.$h($label($mainCol)).'</span>';
  foreach ($valCols as $i => $c) { $head .= '<span class="admCell v'.($i + 1).'" title="'.$h($label($c)).'">'.$h($label($c)).'</span>'; }
  $head .= '<span></span><span></span></div>';
  $tpl = 'minmax(0, 2.4fr) repeat('.max(1, $nv).', minmax(0, 1fr)) 14px '.($linkCol ? '128px' : '60px');
  $tplM = 'minmax(0, 1.6fr) repeat('.max(1, min($nv, 2)).', minmax(0, 1fr)) 12px '.($linkCol ? '112px' : '52px');
  if ($nv == 0) { $tpl = 'minmax(0, 1fr) 14px '.($linkCol ? '128px' : '60px'); $tplM = $tpl; }

  $html .= '<div class="consolePanel admPanel admListPanel"><div class="cList admTree" style="--cols: '.$tpl.'; --colsM: '.$tplM.'">'.$head;
  if ($grp) {   // rows grouped under their record of another table
    $gt = $cfg['groupTable'];   // [table, id column, title column, editor key]
    $byG = []; foreach ($rows as $row) { $byG[(int)$row[$grp]][] = $row; }
    $titles = [];
    if ($byG) {
      $ids = implode(',', array_map('intval', array_keys($byG)));
      $gr = mysqli_query($connect, "SELECT `{$gt[1]}` AS i, `{$gt[2]}` AS t FROM `{$gt[0]}` WHERE `{$gt[1]}` IN ($ids)");
      while ($gr && ($g = mysqli_fetch_assoc($gr))) { $titles[(int)$g['i']] = (string)$g['t']; }
    }
    ksort($byG);
    foreach ($byG as $gid => $items) {
      $editG = adminBackUrl($gt[3], ['edit' => $gid]);
      $html .= '<div class="cRow admTreeRow parent admGroup" style="--d:0"><span class="cMain"><b>'.($gid > 0 && isset($titles[$gid]) ? $h($titles[$gid]) : 'No '.$h(strtolower($label($grp)))).'</b><span class="admKids" title="Items">'.count($items).'</span>'.($gid > 0 ? '<span class="admIdTag">#'.$gid.'</span>' : '').'</span>'
             .$cells([]).$tail(null, '', $editG).'</div>';
      foreach ($items as $row) { $html .= $line($row, 1, 0); }
    }
  } elseif ($tc) {
    $byId = []; foreach ($rows as $row) { $byId[(int)$row[$cfg['pk']]] = true; }
    $kids = []; $tops = [];
    foreach ($rows as $row) {
      $par = (int)$row[$tc];
      if ($par > 0 && $par != (int)$row[$cfg['pk']] && isset($byId[$par])) { $kids[$par][] = $row; } else { $tops[] = $row; }   // a row whose parent is not in the list (search) is shown on its own
    }
    $walk = function($row, $depth) use (&$walk, &$html, $kids, $cfg, $line) {
      $mine = $kids[(int)$row[$cfg['pk']]] ?? [];
      $html .= $line($row, $depth, count($mine));
      if ($depth < 5) { foreach ($mine as $k) { $walk($k, $depth + 1); } }
    };
    foreach ($tops as $row) { $walk($row, 0); }
  } else {
    foreach ($rows as $row) { $html .= $line($row, 0, 0); }
  }
  if (!$rows) { $html .= '<div class="cRow"><span class="cMain"><span class="cSub">Nothing found.</span></span></div>'; }
  $html .= '</div>';
  $pages = $unpaged ? 1 : (int)ceil($total / $per);
  $html .= '<div class="admPager"><span class="admPageInfo">'.($unpaged ? count($rows) : $total).' row'.(($unpaged ? count($rows) : $total) == 1 ? '' : 's').($pages > 1 ? ' &middot; page '.($page + 1).' / '.$pages : '').'</span>';
  if ($pages > 1) {
    $html .= '<span class="admPageBtns">';
    $html .= ($page > 0)
      ? '<a class="button1 admPageBtn" href="'.$h(adminBackUrl($key, array_filter(['q' => $q, 'fv' => $fv, 'p' => $page - 1 ?: '']))).'">&larr; Previous</a>'
      : '<span class="button1 admPageBtn disabled">&larr; Previous</span>';
    $html .= ($page + 1 < $pages)
      ? '<a class="button1 admPageBtn" href="'.$h(adminBackUrl($key, array_filter(['q' => $q, 'fv' => $fv, 'p' => $page + 1]))).'">Next '.arrowSvg().'</a>'
      : '<span class="button1 admPageBtn disabled">Next '.arrowSvg().'</span>';
    $html .= '</span>';
  }
  $html .= '</div></div>';
  return $html;
}
