<?php
/* UnderStation Floor 0 popup (opened by the story choice with stationArea = UNDERSTORY_AREA): the 3x3 grid, a caption that teaches the moves, and the
   elevator button. Logic and drawing: js/underStory.js, server: module/underStory.php. */
?>
<div class="ctnFxdWindow" id="underWin">
  <div class="ctnCardDetail upgradeResult feedbackResult underBox">
    <button type="button" class="close-btn" aria-label="Close">&times;</button>
    <div class="urLabel">UnderStation: Floor 0</div>
    <div class="usBody">
      <div class="usGrid" id="usGrid" aria-label="Floor 0 map"></div>
      <div class="usMsg" id="usMsg"></div>
      <div class="usActions"><button type="button" class="button1 small" id="usElevator" hidden>Take the elevator</button></div>
    </div>
  </div>
</div>
<script src="js/underStory.js?v=4"></script>
