<?php 
  $httpHost = $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'];

  if ($httpHost == "localhost"){
    require_once('module/header.php'); 
  }else{
    require_once('/homepages/46/d4299148655/htdocs/module/header.php'); 
  }
?>

<!-- Placeholder: player profile details page (the previous version of this file is in git history) -->
<h1>Profile</h1>

<div class="container">
  <p>Profile details coming soon.</p>
</div>
