<?php
/* Mission objectives: the checklist in the sticky header (a dropdown next to the notices bell).
   Progress is counted from what the player already did (no table of its own), so a mission is done as soon as the count is reached.
   To add a mission, add a row to missionList() and a count to missionCounts(). */

// [key, label, goal]
function missionList() {
  return [
    ['arena',   'Play Arena battles',  3],
    ['card',    'Play Card battles',   3],
    ['raid',    'Play a Raid',         1],
    ['survey',  'Answer Surveys',      3],
    ['support', 'Support Rankings',    3],
  ];
}

// How many times the player did each thing (a missing table counts 0)
function missionCounts($connect, $managerId) {
  $managerId = (int)$managerId;
  $one = function($sql) use ($connect) {
    $r = @mysqli_query($connect, $sql);
    $row = $r ? mysqli_fetch_row($r) : null;
    return $row ? (int)$row[0] : 0;
  };
  return [
    'arena'   => $one("SELECT COUNT(*) FROM gherobattle WHERE challenger_ID = $managerId AND battleStatus = 3"),
    'card'    => $one("SELECT COUNT(*) FROM galaxycardbattle WHERE challenger_ID = $managerId AND battleStatus = 3"),
    'raid'    => $one("SELECT COUNT(*) FROM graidjctmanager WHERE spiritmanager_ID = $managerId AND totalDamage > 0"),
    'survey'  => $one("SELECT COUNT(*) FROM surveyanswer WHERE spiritmanager_ID = $managerId"),
    'support' => $one("SELECT COALESCE(SUM(supportNb), 0) FROM galaxysurveysupport WHERE spiritmanager_ID = $managerId AND surveychoice_ID > 0"),
  ];
}

// The bell-like button and its dropdown. The badge shows the missions left; the button is hidden once all are done.
function missionsMenu($connect, $managerId) {
  $counts = missionCounts($connect, $managerId);
  $items = ''; $left = 0;
  foreach (missionList() as [$key, $label, $goal]) {
    $n = min($goal, $counts[$key] ?? 0);
    $done = ($n >= $goal);
    if (!$done) { $left++; }
    $items .= '<li class="misItem'.($done ? ' done' : '').'">
                 <span class="misCheck"></span>
                 <span class="misText">'.htmlspecialchars($label).'</span>
                 <span class="misNb">'.$n.'/'.$goal.'</span>
                 <span class="misBar"><i style="width:'.round($n / $goal * 100).'%"></i></span>
               </li>';
  }
  if ($left == 0) { return ''; }

  return '<div class="hudSeg hudBell" id="missionBell">
            <button type="button" class="bellBtn" id="missionBtn" aria-haspopup="true" aria-expanded="false" aria-label="Missions">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 4h16a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1zm1 2v12h14V6zm2.2 5.4 1.1-1.1 1.4 1.4 3-3 1.1 1.1-4.1 4.1zM7 16h10v-1.6H7z"/></svg>
              <span class="bellCount missionCount">'.$left.'</span>
            </button>
            <div class="noticeMenu" id="missionMenu" hidden>
              <div class="noticeHead"><b>Missions</b><span class="misHeadNb">'.(count(missionList()) - $left).'/'.count(missionList()).'</span></div>
              <ul class="noticeList misList">'.$items.'</ul>
            </div>
          </div>
          <script>
            (function(){
              var box = document.getElementById("missionBell"), btn = document.getElementById("missionBtn"), menu = document.getElementById("missionMenu");
              btn.addEventListener("click", function(){ menu.hidden = !menu.hidden; btn.setAttribute("aria-expanded", String(!menu.hidden)); });
              document.addEventListener("click", function(e){ if (!box.contains(e.target)) { menu.hidden = true; btn.setAttribute("aria-expanded", "false"); } });
              document.addEventListener("keydown", function(e){ if (e.key === "Escape") { menu.hidden = true; } });
            })();
          </script>';
}
