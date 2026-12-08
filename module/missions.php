<?php
/* Mission objectives: the checklist in the sticky header (a dropdown next to the notices bell), with rewards.
   Progress is counted from what the player already did. A finished mission is claimed once (sql/missions.sql, table playermission):
   it gives Mission XP and credits. Mission XP makes the mission level, and every level above 1 adds MISSION_LEVEL_BONUS to the credits.
   To add a mission, add a row to missionList() and a count to missionCounts(). */

const MISSION_LEVEL_BONUS = 0.10;   // +10% credits per mission level above 1

// [key, label, goal, Mission XP, credits at mission level 1]
function missionList() {
  return [
    ['arena',   'Play Arena battles',  3, 10, 25],
    ['card',    'Play Card battles',   3, 10, 25],
    ['raid',    'Play a Raid',         1, 10, 40],
    ['survey',  'Answer Surveys',      3, 10, 30],
    ['support', 'Support Rankings',    3, 10, 50],
  ];
}

// Mission XP needed to go from level $level to the next one: 30, 40, 50 ...
function missionLevelCost($level) { return 20 + 10 * (int)$level; }

// ['level', 'into' (XP in this level), 'need' (XP for the next level)]
function missionLevelInfo($xp) {
  $level = 1; $xp = max(0, (int)$xp);
  while ($xp >= missionLevelCost($level)) { $xp -= missionLevelCost($level); $level++; }
  return ['level' => $level, 'into' => $xp, 'need' => missionLevelCost($level)];
}

function missionCredits($baseCredits, $level) {
  return (int)round($baseCredits * (1 + MISSION_LEVEL_BONUS * (max(1, (int)$level) - 1)));
}

function missionsReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = @mysqli_query($connect, "SHOW TABLES LIKE 'playermission'");
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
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
    'raid'    => $one("SELECT COALESCE(SUM(totalFights), 0) FROM graidjctmanager WHERE spiritmanager_ID = $managerId"),
    'survey'  => $one("SELECT COUNT(*) FROM surveyanswer WHERE spiritmanager_ID = $managerId"),
    'support' => $one("SELECT COALESCE(SUM(supportNb), 0) FROM galaxysurveysupport WHERE spiritmanager_ID = $managerId AND surveychoice_ID > 0"),
  ];
}

// Claimed missions (keys) and the Mission XP earned so far
function missionClaims($connect, $managerId) {
  $claimed = []; $xp = 0;
  if (!missionsReady($connect)) { return [$claimed, $xp]; }
  $r = mysqli_query($connect, "SELECT missionKey, xp FROM playermission WHERE spiritmanager_ID = ".(int)$managerId);
  while ($r && ($row = mysqli_fetch_assoc($r))) { $claimed[$row['missionKey']] = true; $xp += (int)$row['xp']; }
  return [$claimed, $xp];
}

// POST missionAction=claim&key=... (fetch from the dropdown): gives the rewards once and answers with JSON
function missionHandle($connect) {
  if (!isset($_POST["missionAction"]) || !isset($_SESSION["ManagerId"])) { return; }
  header('Content-Type: application/json');
  $managerId = (int)$_SESSION["ManagerId"];
  if (!missionsReady($connect) || $_POST["missionAction"] !== 'claim') { echo json_encode(['ok' => false]); exit; }

  $mission = null;
  foreach (missionList() as $m) { if ($m[0] === ($_POST["key"] ?? '')) { $mission = $m; } }
  if (!$mission) { echo json_encode(['ok' => false]); exit; }
  [$key, $label, $goal, $xpGain, $baseCredits] = $mission;

  $counts = missionCounts($connect, $managerId);
  if (($counts[$key] ?? 0) < $goal) { echo json_encode(['ok' => false, 'text' => 'Not finished yet.']); exit; }

  [$claimed, $xpBefore] = missionClaims($connect, $managerId);
  $levelBefore = missionLevelInfo($xpBefore)['level'];
  $credits = missionCredits($baseCredits, $levelBefore);

  // the unique key (player, mission) lets only one request claim it
  mysqli_query($connect, "INSERT IGNORE INTO playermission (spiritmanager_ID, missionKey, xp, credits) VALUES ($managerId, '".mysqli_real_escape_string($connect, $key)."', $xpGain, $credits)");
  if (mysqli_affected_rows($connect) < 1) { echo json_encode(['ok' => false, 'text' => 'Already claimed.']); exit; }

  mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId");
  $r = mysqli_query($connect, "SELECT nbCredit FROM spiritmanager WHERE SpiritManager_ID = $managerId");
  $nbCredit = $r ? (int)mysqli_fetch_row($r)[0] : 0;

  $info = missionLevelInfo($xpBefore + $xpGain);
  $text = "Mission complete! +$xpGain Mission XP, +$credits credits.";
  if ($info['level'] > $levelBefore) { $text .= " Mission level ".$info['level']."!"; }
  echo json_encode(['ok' => true, 'text' => $text, 'credits' => number_format($nbCredit), 'level' => $info['level'], 'into' => $info['into'], 'need' => $info['need']]);
  exit;
}

// The button and its dropdown. Badge: missions ready to claim, else missions left.
function missionsMenu($connect, $managerId) {
  $counts = missionCounts($connect, $managerId);
  $canClaim = missionsReady($connect);
  [$claimed, $xp] = missionClaims($connect, $managerId);
  $info = missionLevelInfo($xp);
  $items = ''; $left = 0; $ready = 0;
  foreach (missionList() as [$key, $label, $goal, $xpGain, $baseCredits]) {
    $n = min($goal, $counts[$key] ?? 0);
    $done = ($n >= $goal);
    $isClaimed = !empty($claimed[$key]);
    if (!$done) { $left++; } elseif (!$isClaimed && $canClaim) { $ready++; }
    $reward = '+'.$xpGain.' XP &middot; +<span class="misCr">'.missionCredits($baseCredits, $info['level']).'</span> credits';
    $items .= '<li class="misItem'.($done ? ' done' : '').($isClaimed ? ' claimed' : '').'" data-key="'.$key.'" data-base="'.$baseCredits.'">
                 <span class="misCheck"></span>
                 <span class="misText">'.htmlspecialchars($label).'</span>
                 <span class="misNb">'.$n.'/'.$goal.'</span>
                 <span class="misRew">'.($isClaimed ? 'Claimed' : $reward).'</span>'
               .($done && !$isClaimed && $canClaim ? '<button type="button" class="misClaim">Claim</button>' : '').'
                 <span class="misBar"><i style="width:'.round($n / $goal * 100).'%"></i></span>
               </li>';
  }
  $badge = $ready > 0 ? $ready : $left;

  return '<div class="hudSeg hudBell" id="missionBell">
            <button type="button" class="bellBtn" id="missionBtn" aria-haspopup="true" aria-expanded="false" aria-label="Missions">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 4h16a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1zm1 2v12h14V6zm2.2 5.4 1.1-1.1 1.4 1.4 3-3 1.1 1.1-4.1 4.1zM7 16h10v-1.6H7z"/></svg>
              <span class="bellCount missionCount'.($ready > 0 ? ' ready' : '').'" id="missionCount"'.($badge ? '' : ' hidden').'>'.$badge.'</span>
            </button>
            <div class="noticeMenu" id="missionMenu" hidden>
              <div class="noticeHead"><b>Missions</b><span class="misHeadNb" id="misLevel">Level '.$info['level'].'</span></div>
              <div class="misXp" title="Mission XP: higher levels give more credits"><span class="misXpBar"><i id="misXpFill" style="width:'.round($info['into'] / $info['need'] * 100).'%"></i></span><span id="misXpTxt">'.$info['into'].' / '.$info['need'].' XP</span></div>
              <ul class="noticeList misList">'.$items.'</ul>
            </div>
          </div>
          <script>
            (function(){
              var box = document.getElementById("missionBell"), btn = document.getElementById("missionBtn"), menu = document.getElementById("missionMenu"),
                  count = document.getElementById("missionCount"), BONUS = '.MISSION_LEVEL_BONUS.';
              btn.addEventListener("click", function(){ menu.hidden = !menu.hidden; btn.setAttribute("aria-expanded", String(!menu.hidden)); });
              document.addEventListener("click", function(e){ if (e.target.isConnected && !box.contains(e.target)) { menu.hidden = true; btn.setAttribute("aria-expanded", "false"); } });
              document.addEventListener("keydown", function(e){ if (e.key === "Escape") { menu.hidden = true; } });
              function toast(text){
                var t = document.createElement("div");
                t.className = "toast"; t.setAttribute("role", "status"); t.textContent = text;
                document.body.appendChild(t);
                requestAnimationFrame(function(){ t.classList.add("show"); });
                var hide = function(){ t.classList.remove("show"); setTimeout(function(){ t.remove(); }, 400); };
                setTimeout(hide, 5000); t.addEventListener("click", hide);
              }
              function badge(){
                var ready = menu.querySelectorAll(".misClaim").length, left = menu.querySelectorAll(".misItem:not(.done)").length, n = ready || left;
                count.hidden = !n; count.textContent = n; count.classList.toggle("ready", ready > 0);
              }
              menu.addEventListener("click", function(e){
                var b = e.target.closest(".misClaim"); if (!b) return;
                var li = b.closest(".misItem"); b.disabled = true;
                var fd = new FormData(); fd.append("missionAction", "claim"); fd.append("key", li.dataset.key);
                fetch("", {method: "POST", body: fd, credentials: "same-origin"}).then(function(r){ return r.json(); }).then(function(res){
                  if (!res.ok) { b.disabled = false; if (res.text) toast(res.text); return; }
                  b.remove(); li.classList.add("claimed"); li.querySelector(".misRew").textContent = "Claimed";
                  document.getElementById("misLevel").textContent = "Level " + res.level;
                  document.getElementById("misXpFill").style.width = Math.round(res.into / res.need * 100) + "%";
                  document.getElementById("misXpTxt").textContent = res.into + " / " + res.need + " XP";
                  var cr = document.querySelector(".hudVal.credits"); if (cr) cr.textContent = res.credits;
                  menu.querySelectorAll(".misItem:not(.claimed) .misCr").forEach(function(s){ s.textContent = Math.round(s.closest(".misItem").dataset.base * (1 + BONUS * (res.level - 1))); });
                  badge(); toast(res.text);
                }).catch(function(){ b.disabled = false; });
              });
            })();
          </script>';
}
