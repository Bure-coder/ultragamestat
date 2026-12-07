<?php
  /* Site footer (included by module/header.php, which adds it before </body> of every page).
     Expects from header.php: $connect, $currentPage, $menuLinks (mainMenuLinks()). Shows the menu links in small plain
     text, the Rules page, the feedback link (coming soon) and the game version, which opens the latest news / changelog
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
    <span class="footSoon" title="Coming soon">Feedback <i>coming soon</i></span>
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
