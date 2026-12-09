<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }

// Admin tools: editors of the game content (module/adminTools.php). Admins only, the player manager is for the super admin.
if ( !isAdmin() ){
  header("Location: ".$indexPage);
  exit;
}

adminHandle($connect);

$sections = adminSections();
$editorKey = (string)($_GET['e'] ?? '');
$found = adminFindEditor($editorKey);
if (!$found) {   // first editor of the first section
  $firstSec = reset($sections);
  $editorKey = (string)key($firstSec['items']);
  $found = adminFindEditor($editorKey);
}
$cfg = adminPrepare($connect, $found[1]);
?>

<h1>Admin tools</h1>

<div class="statsLayout">
<?= adminMenuHtml($editorKey); ?>
<div class="statsMain">
<?= adminEditorHtml($connect, $editorKey, $cfg); ?>
</div><!-- /statsMain -->
</div><!-- /statsLayout -->

</body>
</html>
