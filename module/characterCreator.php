<?php
/* Character creator popup (opened by the story choice with stationArea = CHAR_STORY_AREA). Step 1: hair, face, body and main color of the character,
   step 2: main and secondary attribute. Drawn by js/characterCreator.js, saved by charHandle() in module/character.php. Expects $charMine. */
?>
<div class="ctnFxdWindow" id="charWin">
  <div class="ctnCardDetail upgradeResult feedbackResult charBox">
    <button type="button" class="close-btn" aria-label="Close">&times;</button>
    <div class="urLabel">Your character</div>

    <div class="charStep" id="charStep1">
      <div class="charScene" id="charScene">
        <div class="charArrows" data-part="hair" style="top: 12%"><span class="charCap">Hair</span><span class="charCap right" data-count="hair">1/3</span>
          <button type="button" class="charArrow left" data-part="hair" data-dir="-1" aria-label="Previous hair"><svg viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
          <button type="button" class="charArrow right" data-part="hair" data-dir="1" aria-label="Next hair"><svg viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button></div>
        <div class="charArrows" data-part="face" style="top: 28%"><span class="charCap">Face</span><span class="charCap right" data-count="face">1/3</span>
          <button type="button" class="charArrow left" data-part="face" data-dir="-1" aria-label="Previous face"><svg viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
          <button type="button" class="charArrow right" data-part="face" data-dir="1" aria-label="Next face"><svg viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button></div>
        <div class="charArrows" data-part="body" style="top: 52%"><span class="charCap">Body</span><span class="charCap right" data-count="body">1/3</span>
          <button type="button" class="charArrow left" data-part="body" data-dir="-1" aria-label="Previous body"><svg viewBox="0 0 24 24"><path d="M15 5l-7 7 7 7"/></svg></button>
          <button type="button" class="charArrow right" data-part="body" data-dir="1" aria-label="Next body"><svg viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg></button></div>
      </div>
      <div class="charColor">
        <div class="charSwatches" id="charSwatches"></div>
        <label class="charHex">Main color <span class="charHexBox"><i id="charColorPreview"></i><b>#</b><input type="text" id="charHexInput" maxlength="7" autocomplete="off" spellcheck="false" autocapitalize="none"></span></label>
      </div>
      <div class="fbError" id="charColorErr" hidden>Use 6 hex digits, like 3df5ff.</div>
      <button type="button" class="button1 small" id="charNext">Confirm appearance</button>
    </div>

    <div class="charStep" id="charStep2" hidden>
      <div class="charMini" id="charMini"></div>
      <p class="fbHint">Choose your main attribute and a secondary one.</p>
      <form class="fbForm acctForm" id="charAttrForm" autocomplete="off" onsubmit="return false">
        <label>Main attribute
          <select id="charMain"><option value="0">Choose...</option><?php foreach (CHAR_ATTRS as $id => $abr) { echo '<option value="'.$id.'">'.$abr.'</option>'; } ?></select></label>
        <label>Secondary attribute
          <select id="charSecond"><option value="0">Choose...</option><?php foreach (CHAR_ATTRS as $id => $abr) { echo '<option value="'.$id.'">'.$abr.'</option>'; } ?></select></label>
        <div class="fbError" id="charError" hidden></div>
        <div class="charBtns">
          <button type="button" class="button1 small" id="charBack">Back</button>
          <button type="button" class="button1 small disabled" id="charSave">Confirm</button>
        </div>
      </form>
    </div>

    <div class="charStep" id="charStep3" hidden>
      <div class="charMini charDone" id="charDone"></div>
      <p class="charIssued">Your file has been issued.</p>
      <div class="codexStats charTiles">
        <div><span>Main attribute</span><b id="charResMain"></b></div>
        <div><span>Secondary attribute</span><b id="charResSecond"></b></div>
        <div><span>Main color</span><b class="profileColor"><i id="charResColor"></i><em id="charResHex"></em></b></div>
      </div>
      <button type="button" class="button1 small" id="charClose">Continue</button>
    </div>
  </div>
</div>
<script>window.charStart = <?= json_encode(['hair' => $charMine['hair'], 'face' => $charMine['face'], 'body' => $charMine['body'], 'color' => $charMine['color'], 'main' => $charMine['main'], 'second' => $charMine['second']]); ?>;</script>
<script src="js/characterCreator.js?v=2"></script>
