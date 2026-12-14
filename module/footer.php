<?php
  /* Site footer (included by module/header.php, which adds it before </body> of every page).
     Expects from header.php: $connect, $currentPage, $menuLinks (mainMenuLinks()). Shows the menu links in small plain
     text, the Rules page, the feedback button (opens after Survey Quest Tier 1, module/feedback.php) and the game version, which opens the latest news / changelog
     (table galaxynews, newest first). */
  $footNews = [];
  $resultNews = mysqli_query($connect, "SELECT galaxynews_ID, Title, Descr, DatePublished FROM galaxynews
                                        WHERE active = 1 ORDER BY DatePublished DESC, galaxynews_ID DESC LIMIT 5");
  while ($resultNews && ($rowNews = mysqli_fetch_assoc($resultNews))) { $footNews[] = $rowNews; }
?>
<footer class="siteFooter">
  <nav class="footLinks" aria-label="Footer">
    <?php foreach ($menuLinks as $link){ ?>
      <a href="<?= $link[1]; ?>" class="<?= in_array($currentPage, $link[3]) ? 'active' : ''; ?>"><?= $link[2]; ?></a>
    <?php } ?>
    <a href="rules.php" class="<?= ($currentPage == 'rules') ? 'active' : ''; ?>">Rules</a>
    <?php $fbMine = feedbackMine($connect, $managerId ?? 0); ?>
    <?php if (feedbackUnlocked($connect, $managerId ?? 0)) { ?>
      <button type="button" class="footFeedback" id="footFeedback">Feedback</button>
    <?php } else { ?>
      <span class="footSoon" title="Complete the first Survey Quest to unlock">Feedback</span>
    <?php } ?>
    <?php $acct = accountMine($connect, $managerId ?? 0); ?>
    <?php if ($acct) { ?><button type="button" class="footFeedback" id="footAccount">Account</button><?php } ?>
  </nav>
  <div class="footMeta">
    <span>Burarria Galaxy</span>
    <button type="button" class="footVersion" id="footVersion" title="What's new"><?= htmlspecialchars(GAME_VERSION); ?></button>
  </div>
</footer>

<div class="ctnFxdWindow codexDetailWindow" id="footNews">
  <div class="codexDetail">
    <button type="button" class="close-btn">&times;</button>
    <div class="codexDetailBody">
      <div class="codexDetailInfo footNews">
        <div class="codexDetailCat">What's new &middot; <?= htmlspecialchars(GAME_VERSION); ?></div>
        <?php if (!count($footNews)) { ?>
          <p class="codexDetailText">No news yet.</p>
        <?php } ?>
        <?php foreach ($footNews as $news) { ?>
          <h3 class="codexDetailTitle"><?= htmlspecialchars($news['Title']); ?></h3>
          <div class="footNewsDate"><?= htmlspecialchars(substr($news['DatePublished'], 0, 10)); ?></div>
          <div class="footNewsText"><?= $news['Descr']; /* admin written html */ ?></div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
<script>
  (function(){
    var win = document.getElementById("footNews"), bt = document.getElementById("footVersion");
    if (!win || !bt) return;
    bt.addEventListener("click", function(){ win.style.display = "block"; });
    win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn")) win.style.display = "none"; });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") win.style.display = "none"; });
  })();
</script>

<?php if (feedbackUnlocked($connect, $managerId ?? 0)) { ?>
<div class="ctnFxdWindow" id="feedbackWin">
  <div class="ctnCardDetail upgradeResult feedbackResult">
    <button type="button" class="close-btn" aria-label="Close">&times;</button>
    <div class="urLabel">Feedback</div>
    <div class="fbSent" <?= $fbMine ? '' : 'style="display:none;"' ?>>
      <p class="fbHint">Thanks! You sent this for <?= htmlspecialchars(GAME_VERSION); ?>. You can send new feedback after the next major update.</p>
      <div class="fbText" id="fbSentText"><?= $fbMine ? nl2br(htmlspecialchars($fbMine['text'])) : '' ?></div>
    </div>
    <form class="fbForm" id="fbForm" <?= $fbMine ? 'style="display:none;"' : '' ?>>
      <p class="fbHint">Tell us what you like or what to improve.</p>
      <textarea id="fbBox" name="text" maxlength="<?= FEEDBACK_MAX_CHARS ?>" rows="6" placeholder="Your feedback..."></textarea>
      <div class="fbCount"><span id="fbCount">0</span> / <?= FEEDBACK_MAX_CHARS ?></div>
      <div class="fbError" id="fbError" hidden></div>
      <button type="submit" class="button1 small" id="fbSend">Send</button>
    </form>
  </div>
</div>
<script>
  (function(){
    var win = document.getElementById("feedbackWin"), open = document.getElementById("footFeedback");
    if (!win || !open) return;
    var box = document.getElementById("fbBox"), count = document.getElementById("fbCount"), form = document.getElementById("fbForm"),
        sent = win.querySelector(".fbSent"), err = document.getElementById("fbError"), send = document.getElementById("fbSend");
    open.addEventListener("click", function(){ win.style.display = "block"; if (form.style.display !== "none") box.focus(); });
    win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn")) win.style.display = "none"; });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") win.style.display = "none"; });
    box.addEventListener("input", function(){ count.textContent = box.value.length; });
    form.addEventListener("submit", function(e){
      e.preventDefault(); err.hidden = true; send.classList.add("disabled");
      var fd = new FormData(); fd.append("feedbackAction", "send"); fd.append("text", box.value);
      fetch("", {method: "POST", body: fd, credentials: "same-origin"}).then(function(r){ return r.json(); }).then(function(res){
        send.classList.remove("disabled");
        if (!res.ok) { err.textContent = res.error || "Could not send."; err.hidden = false; return; }
        document.getElementById("fbSentText").textContent = res.text;
        form.style.display = "none"; sent.style.display = "block";
      }, function(){ send.classList.remove("disabled"); err.textContent = "Could not send. Try again."; err.hidden = false; });
    });
  })();
</script>
<?php } ?>

<?php if ($acct) { ?>
<div class="ctnFxdWindow" id="accountWin">
  <div class="ctnCardDetail upgradeResult feedbackResult">
    <button type="button" class="close-btn" aria-label="Close">&times;</button>
    <div class="urLabel">Account</div>
    <form class="fbForm acctForm" id="acctForm" autocomplete="off">
      <p class="fbHint" id="acctHint"><?= $acct['hasPassword'] ? 'Your login. Enter your current password to change anything.' : 'Choose a username and password to log in without your ID link.' ?></p>
      <label>Username<input type="text" name="loginName" id="acctName" maxlength="<?= ACCOUNT_NAME_MAX ?>" value="<?= htmlspecialchars($acct['loginName']); ?>" autocapitalize="none" spellcheck="false"></label>
      <label id="acctCurRow" <?= $acct['hasPassword'] ? '' : 'hidden' ?>>Current password<input type="password" name="currentPassword" id="acctCur" maxlength="<?= ACCOUNT_PASS_MAX ?>" autocomplete="current-password"></label>
      <label><span id="acctNewLabel"><?= $acct['hasPassword'] ? 'New password (leave empty to keep it)' : 'Password' ?></span><input type="password" name="newPassword" id="acctNew" maxlength="<?= ACCOUNT_PASS_MAX ?>" autocomplete="new-password"></label>
      <label>Email (optional)<input type="email" name="email" id="acctMail" maxlength="120" value="<?= htmlspecialchars($acct['email']); ?>" autocapitalize="none"></label>
      <div class="fbError" id="acctError" hidden></div>
      <button type="submit" class="button1 small" id="acctSave">Save</button>
    </form>
    <div class="acctDone" id="acctDone" hidden>
      <div class="acctOk" id="acctOk"></div>
      <button type="button" class="button1 small" id="acctClose">Close</button>
    </div>
  </div>
</div>
<script>
  (function(){
    var win = document.getElementById("accountWin"), open = document.getElementById("footAccount");
    if (!win || !open) return;
    var form = document.getElementById("acctForm"), err = document.getElementById("acctError"), ok = document.getElementById("acctOk"), save = document.getElementById("acctSave"),
        done = document.getElementById("acctDone");
    // opening the popup shows the form again, after a save it only shows the result (until the popup is opened again)
    open.addEventListener("click", function(){ done.hidden = true; form.style.display = ""; err.hidden = true; win.style.display = "block"; });
    // the "Set a username and password" notice of the bell links here
    if (/[?&]openAccount=1/.test(location.search)) { open.click(); history.replaceState(null, "", location.pathname + location.search.replace(/[?&]openAccount=1/, "").replace(/^&/, "?")); }
    document.getElementById("acctClose").addEventListener("click", function(){ win.style.display = "none"; });
    win.addEventListener("click", function(e){ if (e.target === win || e.target.closest(".close-btn")) win.style.display = "none"; });
    document.addEventListener("keydown", function(e){ if (e.key === "Escape") win.style.display = "none"; });
    form.addEventListener("submit", function(e){
      e.preventDefault(); err.hidden = true; save.classList.add("disabled");
      var fd = new FormData(form); fd.append("accountAction", "save");
      fetch("", {method: "POST", body: fd, credentials: "same-origin"}).then(function(r){ return r.json(); }).then(function(res){
        save.classList.remove("disabled");
        if (!res.ok) { err.textContent = res.error || "Could not save."; err.hidden = false; return; }
        ok.textContent = res.message;
        form.style.display = "none"; done.hidden = false;
        document.getElementById("acctCurRow").hidden = false;
        document.getElementById("acctNewLabel").textContent = "New password (leave empty to keep it)";
        document.getElementById("acctHint").textContent = "Your login. Enter your current password to change anything.";
        document.getElementById("acctCur").value = ""; document.getElementById("acctNew").value = "";
      }, function(){ save.classList.remove("disabled"); err.textContent = "Could not save. Try again."; err.hidden = false; });
    });
  })();
</script>
<?php } ?>
