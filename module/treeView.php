<?php
/* Player view of the galaxytree (shown on the Codex page).
   A branch is shown when the player supports a choice of its survey / ranking, or of a branch below it (so the path is clear).
   One extra level is shown as locked "???" branches: the branches under a shown branch that the player has no support in.
   They get their name once the player has a Tier 2 choice in the parent branch. Admins see everything in stats.php. */

function playerTreeHtml($connect, $managerId) {
  $managerId = (int)$managerId;
  $h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

  $result = mysqli_query($connect, "SELECT galaxytree_ID, galaxytreeParent_ID, tierLevel, title, survey_ID, surveyRank_ID
                                    FROM galaxytree WHERE active = 1 AND tierLevel BETWEEN 1 AND 7 ORDER BY lstOrder, galaxytree_ID");
  $nodes = []; $kids = []; $roots = [];
  while ($result && ($row = mysqli_fetch_assoc($result))) {
    $id = (int)$row['galaxytree_ID'];
    $nodes[$id] = $row;
    if ((int)$row['tierLevel'] === 1) { $roots[] = $id; } else { $kids[(int)$row['galaxytreeParent_ID']][] = $id; }
  }
  if (!$nodes) { return ''; }

  // the player's supported choices, by survey
  $bySurvey = [];
  $result = mysqli_query($connect, "SELECT sc.survey_ID, sc.Title, gss.supportNb, gss.tierLevel
                                    FROM galaxysurveysupport gss
                                    INNER JOIN surveychoice sc ON sc.surveyChoice_ID = gss.surveychoice_ID
                                    WHERE gss.spiritmanager_ID = $managerId AND gss.surveychoice_ID > 0
                                    ORDER BY gss.tierLevel DESC, gss.supportNb DESC, sc.Title");
  while ($result && ($row = mysqli_fetch_assoc($result))) { $bySurvey[(int)$row['survey_ID']][] = $row; }

  // choices of a branch: its survey and its ranking. A branch with no survey of its own stands for one choice of its parent's survey / ranking
  // (e.g. "Tales of..." under "Series"): it matches the choice with the same title.
  $direct = function ($id) use ($nodes, $bySurvey) {
    $list = [];
    foreach ([(int)$nodes[$id]['survey_ID'], (int)$nodes[$id]['surveyRank_ID']] as $sid) {
      if ($sid > 0 && isset($bySurvey[$sid])) { $list = array_merge($list, $bySurvey[$sid]); }
    }
    return $list;
  };
  $own = function ($id) use ($nodes, $direct) {
    if ((int)$nodes[$id]['survey_ID'] > 0 || (int)$nodes[$id]['surveyRank_ID'] > 0) { return $direct($id); }
    $parent = (int)$nodes[$id]['galaxytreeParent_ID'];
    if ($parent <= 0 || !isset($nodes[$parent])) { return []; }
    return array_values(array_filter($direct($parent), fn($c) => mb_strtolower(trim($c['Title'])) === mb_strtolower(trim($nodes[$id]['title']))));
  };

  // shown: supported itself or a branch below is
  $shown = [];
  $mark = function ($id) use (&$mark, &$shown, $own, $kids) {
    $any = count($own($id)) > 0;
    foreach ($kids[$id] ?? [] as $k) { if ($mark($k)) { $any = true; } }
    if ($any) { $shown[$id] = true; }
    return $any;
  };
  foreach ($roots as $r) { $mark($r); }

  $render = function ($id) use (&$render, $nodes, $kids, $shown, $own, $h) {
    $choices = $own($id);
    $open = false;   // Tier 2 on a choice of this branch reveals the branches below
    foreach ($choices as $c) { if ((int)$c['tierLevel'] >= 2) { $open = true; } }

    $html = '<li class="ptNode">';
    $chips = '';
    foreach ($choices as $c) {
      $chips .= '<span class="ptChoice" title="'.(int)$c['supportNb'].' support"><span>'.$h($c['Title']).'</span><b>T'.(int)$c['tierLevel'].'</b></span>';
    }
    $head = '<span class="ptTitle">'.$h($nodes[$id]['title']).'</span>'.($chips !== '' ? '<span class="ptChoices">'.$chips.'</span>' : '');

    $items = '';
    foreach ($kids[$id] ?? [] as $k) {
      if (isset($shown[$k])) { $items .= $render($k); continue; }
      // the extra level: locked until Tier 2 in this branch
      if ($open) {
        $items .= '<li class="ptNode"><div class="ptRow ptOpen"><span class="ptTitle">'.$h($nodes[$k]['title']).'</span><span class="ptHint">Not supported yet</span></div></li>';
      } else {
        $hasSurvey = ((int)$nodes[$id]['survey_ID'] > 0 || (int)$nodes[$id]['surveyRank_ID'] > 0);
        $items .= '<li class="ptNode"><div class="ptRow ptLocked"><span class="ptTitle">???</span>'
                . ($hasSurvey ? '<span class="ptHint">Tier 2 in '.$h($nodes[$id]['title']).'</span>' : '').'</div></li>';
      }
    }

    if ($items !== '') {
      $html .= '<details open><summary class="ptRow">'.$head.'</summary><ul class="ptList">'.$items.'</ul></details>';
    } else {
      $html .= '<div class="ptRow">'.$head.'</div>';
    }
    return $html.'</li>';
  };

  $list = '';
  foreach ($roots as $r) {
    if (isset($shown[$r])) { $list .= $render($r); }
    else { $list .= '<li class="ptNode"><div class="ptRow ptLocked"><span class="ptTitle">???</span></div></li>'; }
  }

  $intro = $shown ? 'Your supported choices open branches. Reach Tier 2 on a choice to reveal what lies below it.'
                  : 'Support a choice in the rankings to open your first branch.';
  return '<div class="consolePanel ptPanel"><h2>Branches'.adminTag().'</h2><p class="taskDescr">'.$intro.'</p><ul class="ptList ptRoot">'.$list.'</ul></div>';
}
