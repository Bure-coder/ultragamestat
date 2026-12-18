<?php
/* Player notices: the bell menu of the sticky header (sql/player_notice.sql). Everything here does nothing until the table exists.
   - playerNoticeAdd(): adds a notice. seen = 0 waits in the menu until the player opens it (shards sent by an admin).
   - playerToast(): sets the toast for the next page AND keeps it in the list (already shown, so seen = 1).
   - Opening an unread notice (POST noticeAction=open) marks it seen, gives its reward (shards) once, and the page shows its text as the alert.
     The POST is handled by playerNoticeHandle(), called by module/header.php once the shard functions are loaded. */

define('NOTICE_KEEP', 15);   // notices shown in the menu

function playerNoticeReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = mysqli_query($connect, "SHOW TABLES LIKE 'playernotice'");
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

function playerNoticeRewardsReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = playerNoticeReady($connect) ? mysqli_query($connect, "SHOW COLUMNS FROM playernotice LIKE 'rewardKind'") : null;
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

function playerNoticeLinkReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = playerNoticeReady($connect) ? mysqli_query($connect, "SHOW COLUMNS FROM playernotice LIKE 'link'") : null;
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

// $link: page opened when the player taps the notice (needs sql/notice_link.sql; without it the notice is only a text)
// $reward: [kind, targetId, qty] given when the player opens the notice (needs the reward columns of sql/player_notice.sql)
function playerNoticeAdd($connect, $managerId, $kind, $text, $seen = 0, $reward = null, $link = '') {
  if (!playerNoticeReady($connect)) { return false; }
  $kind = mysqli_real_escape_string($connect, substr($kind, 0, 20));
  $text = mysqli_real_escape_string($connect, mb_substr($text, 0, 255));
  if ($reward && playerNoticeRewardsReady($connect)) {
    mysqli_query($connect, "INSERT INTO playernotice (`spiritmanager_ID`, `kind`, `text`, `rewardKind`, `rewardTarget`, `rewardQty`, `seen`)
                            VALUES (".(int)$managerId.", '$kind', '$text', '".mysqli_real_escape_string($connect, $reward[0])."', ".(int)$reward[1].", ".(int)$reward[2].", ".($seen ? 1 : 0).")");
    return true;
  }
  if ($link !== '' && playerNoticeLinkReady($connect)) {
    mysqli_query($connect, "INSERT INTO playernotice (`spiritmanager_ID`, `kind`, `text`, `link`, `seen`) VALUES (".(int)$managerId.", '$kind', '$text', '".mysqli_real_escape_string($connect, substr($link, 0, 120))."', ".($seen ? 1 : 0).")");
    return true;
  }
  mysqli_query($connect, "INSERT INTO playernotice (`spiritmanager_ID`, `kind`, `text`, `seen`) VALUES (".(int)$managerId.", '$kind', '$text', ".($seen ? 1 : 0).")");
  return true;
}

function playerToast($connect, $managerId, $kind, $text) {
  $_SESSION["toast"] = empty($_SESSION["toast"]) ? $text : $_SESSION["toast"]." ".$text;
  playerNoticeAdd($connect, $managerId, $kind, $text, 1);
}

function playerNoticeAgo($date) {
  $s = max(0, time() - strtotime($date));
  if ($s < 90) { return 'now'; }
  if ($s < 3600) { return floor($s / 60).' min ago'; }
  if ($s < 86400) { return floor($s / 3600).' h ago'; }
  return floor($s / 86400).' d ago';
}

/* JSON actions of the menu (called by module/header.php after the shard functions are loaded) */
function playerNoticeHandle($connect) {
  if ( !isset($_POST["noticeAction"]) || !isset($_SESSION["ManagerId"]) ){ return; }
  header('Content-Type: application/json');
  $managerId = (int)$_SESSION["ManagerId"];
  if ( !playerNoticeReady($connect) ){ echo json_encode(['ok' => false]); exit; }

  if ( $_POST["noticeAction"] === 'open' ){
    $nid = (int)($_POST["id"] ?? 0);
    $rewardCols = (playerNoticeRewardsReady($connect) ? ", rewardKind, rewardTarget, rewardQty" : "").(playerNoticeLinkReady($connect) ? ", link" : "");
    $r = mysqli_query($connect, "SELECT text$rewardCols FROM playernotice WHERE playernotice_ID = $nid AND spiritmanager_ID = $managerId");
    $row = $r ? mysqli_fetch_assoc($r) : null;
    if ( !$row ){ echo json_encode(['ok' => false]); exit; }

    // the first open claims it: only one request can flip seen from 0 to 1, so the reward is given once
    mysqli_query($connect, "UPDATE playernotice SET seen = 1 WHERE playernotice_ID = $nid AND spiritmanager_ID = $managerId AND seen = 0");
    $popup = '';
    if ( mysqli_affected_rows($connect) > 0 && !empty($row['rewardKind']) ){
      $got = grantShardReward($connect, $managerId, $row['rewardKind'], (int)$row['rewardTarget'], (int)$row['rewardQty']);
      if ( $got ){
        // result window: the shard count before and after
        $popup = upgradeResultWindow('ctnShardClaim', 'Shard claimed', $got['name'], $got['sub'], $got['img'], 0, 0, 0, 'tier',
                                     (int)$got['before'].' <span class="urArrow">&rarr;</span> '.(int)$got['after'].' shard'.((int)$got['after'] > 1 ? 's' : ''),
                                     [], '<a href="javascript:;" class="button1 small btCloseShard">Continue</a>', false);
      }
    }
  }elseif ( $_POST["noticeAction"] === 'readAll' ){
    // shards wait for their own open: only the notices without a reward are marked
    $where = playerNoticeRewardsReady($connect) ? "AND rewardKind = ''" : "";
    mysqli_query($connect, "UPDATE playernotice SET seen = 1 WHERE spiritmanager_ID = $managerId AND seen = 0 $where");
  }
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM playernotice WHERE spiritmanager_ID = $managerId AND seen = 0");
  echo json_encode(['ok' => true, 'unread' => $r ? (int)mysqli_fetch_assoc($r)['n'] : 0, 'popup' => $popup ?? '', 'link' => $row['link'] ?? '']);
  exit;
}

/* The menu itself (echoed by module/header.php inside the sticky bar) */
function playerNoticeMenu($connect, $managerId) {
  if (!playerNoticeReady($connect)) { return ''; }
  $managerId = (int)$managerId;
  $r = mysqli_query($connect, "SELECT playernotice_ID, kind, text, seen, DateCreated".(playerNoticeRewardsReady($connect) ? ", rewardKind" : "").(playerNoticeLinkReady($connect) ? ", link" : "")." FROM playernotice
                               WHERE spiritmanager_ID = $managerId ORDER BY playernotice_ID DESC LIMIT ".NOTICE_KEEP);
  $items = ''; $unread = 0;
  while ($r && ($row = mysqli_fetch_assoc($r))) {
    $new = !(int)$row['seen'];
    if ($new) { $unread++; }
    $reward = $new && !empty($row['rewardKind']);
    $items .= '<li class="notItem'.($new ? ' new' : '').($reward ? ' reward' : '').'" data-id="'.(int)$row['playernotice_ID'].'" data-text="'.htmlspecialchars($row['text'], ENT_QUOTES).'"'.(!empty($row['link']) ? ' data-link="'.htmlspecialchars($row['link'], ENT_QUOTES).'"' : '').'>
                 <span class="notDot"></span><span class="notText">'.htmlspecialchars($row['text']).'</span>
                 <span class="notAgo">'.playerNoticeAgo($row['DateCreated']).'</span>'.($reward ? '<span class="notClaim">Tap to claim</span>' : (!empty($row['link']) ? '<span class="notClaim notGo">Open</span>' : '')).'
               </li>';
  }
  // a total of unread beyond the ones listed still counts on the bell
  $r = mysqli_query($connect, "SELECT COUNT(*) AS n FROM playernotice WHERE spiritmanager_ID = $managerId AND seen = 0");
  $unread = $r ? (int)mysqli_fetch_assoc($r)['n'] : $unread;

  return '<div class="hudSeg hudBell" id="noticeBell">
            <button type="button" class="bellBtn" id="bellBtn" aria-haspopup="true" aria-expanded="false" aria-label="Notices">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 22a2.5 2.5 0 0 0 2.4-1.8h-4.8A2.5 2.5 0 0 0 12 22zm7-6.5V11a7 7 0 0 0-5.5-6.8V3.5a1.5 1.5 0 0 0-3 0v.7A7 7 0 0 0 5 11v4.5L3 17.5V19h18v-1.5z"/></svg>
              <span class="bellCount" id="bellCount"'.($unread ? '' : ' hidden').'>'.($unread > 9 ? '9+' : $unread).'</span>
            </button>
            <div class="noticeMenu" id="noticeMenu" hidden>
              <div class="noticeHead"><b>Notices</b><a href="javascript:;" id="noticeReadAll"'.($unread ? '' : ' hidden').'>Mark all read</a></div>
              <ul class="noticeList">'.($items !== '' ? $items : '<li class="notEmpty">Nothing yet.</li>').'</ul>
            </div>
          </div>
          <script>
            (function(){
              var bell = document.getElementById("noticeBell"), btn = document.getElementById("bellBtn"), menu = document.getElementById("noticeMenu"),
                  count = document.getElementById("bellCount"), all = document.getElementById("noticeReadAll");
              function setUnread(n){ count.hidden = !n; count.textContent = n > 9 ? "9+" : n; all.hidden = !n; }
              function post(data){
                var fd = new FormData(); for (var k in data) fd.append(k, data[k]);
                return fetch("", {method: "POST", body: fd, credentials: "same-origin"}).then(function(r){ return r.json(); });
              }
              function alertText(text){
                var t = document.createElement("div");
                t.className = "toast"; t.setAttribute("role", "status"); t.textContent = text;
                document.body.appendChild(t);
                requestAnimationFrame(function(){ t.classList.add("show"); });
                var hide = function(){ t.classList.remove("show"); setTimeout(function(){ t.remove(); }, 400); };
                setTimeout(hide, 5000); t.addEventListener("click", hide);
              }
              // result window of a claimed reward (built by the server)
              function showPopup(html){
                var old = document.getElementById("ctnShardClaim"); if (old) old.remove();
                document.body.insertAdjacentHTML("beforeend", html);
                var win = document.getElementById("ctnShardClaim");
                win.style.zIndex = 1000;
                win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn") || e.target.closest(".btCloseShard")) win.remove(); });
              }
              btn.addEventListener("click", function(){ menu.hidden = !menu.hidden; btn.setAttribute("aria-expanded", String(!menu.hidden)); });
              document.addEventListener("click", function(e){ if (!bell.contains(e.target)) { menu.hidden = true; btn.setAttribute("aria-expanded", "false"); } });
              document.addEventListener("keydown", function(e){ if (e.key === "Escape") { menu.hidden = true; } });
              menu.addEventListener("click", function(e){
                var li = e.target.closest(".notItem");
                if (!li) return;
                if (li.dataset.link) {   // a notice with a page (game invite): mark it read, then open the page
                  var go = function(){ window.location.href = li.dataset.link; };
                  if (li.classList.contains("new")) { post({noticeAction: "open", id: li.dataset.id}).then(go, go); } else { go(); }
                  return;
                }
                if (li.classList.contains("new")) {
                  post({noticeAction: "open", id: li.dataset.id}).then(function(res){
                    if (!res.ok) return;
                    var wasReward = li.classList.contains("reward");
                    li.classList.remove("new", "reward"); var c = li.querySelector(".notClaim"); if (c) c.remove(); setUnread(res.unread);
                    if (res.popup) { menu.hidden = true; showPopup(res.popup); }
                    else { alertText((wasReward ? "Claimed! " : "") + li.dataset.text); }
                  });
                } else { alertText(li.dataset.text); }
              });
              all.addEventListener("click", function(){
                post({noticeAction: "readAll"}).then(function(res){
                  if (!res.ok) return;
                  menu.querySelectorAll(".notItem.new:not(.reward)").forEach(function(i){ i.classList.remove("new"); });
                  setUnread(res.unread);
                });
              });
            })();
          </script>';
}
