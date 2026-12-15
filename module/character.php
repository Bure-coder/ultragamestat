<?php
/* Character creator (sql/character_creator.sql): appearance (hair, face, body, main color) and the two main attributes of the player.
   spiritmanager.charHair / charFace / charBody = 1-3 (0 = not created yet), mapColor = 6 hex digits without "#" (also the player's color on the map),
   mainAttr / secondAttr = 1-4 (CHAR_ATTRS). The popup is module/characterCreator.php, drawn by js/characterCreator.js. */
const CHAR_ATTRS = [1 => 'STR', 2 => 'DEF', 3 => 'MAG', 4 => 'DEX'];
const CHAR_OPTIONS = 3;          // options of the hair, the face and the body
const CHAR_DEFAULT_COLOR = '3df5ff';
const CHAR_STORY_AREA = 5;       // galaxystorychoice.stationArea = 5: the choice opens the character creator instead of picking an answer

function charReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = mysqli_query($connect, "SHOW COLUMNS FROM spiritmanager LIKE 'mainAttr'");
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

// The saved look of a player (defaults for the first time)
function charMine($connect, $managerId) {
  $def = ['hair' => 1, 'face' => 1, 'body' => 1, 'color' => CHAR_DEFAULT_COLOR, 'main' => 0, 'second' => 0, 'created' => false];
  if ((int)$managerId <= 0 || !charReady($connect)) { return $def; }
  $r = mysqli_query($connect, "SELECT charHair, charFace, charBody, mapColor, mainAttr, secondAttr FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  if (!$row) { return $def; }
  if ((int)$row['charHair'] > 0) { $def['hair'] = (int)$row['charHair']; $def['face'] = max(1, (int)$row['charFace']); $def['body'] = max(1, (int)$row['charBody']); $def['created'] = true; }
  if (preg_match('/^[0-9a-fA-F]{6}$/', (string)$row['mapColor'])) { $def['color'] = strtolower($row['mapColor']); }
  $def['main'] = (int)$row['mainAttr']; $def['second'] = (int)$row['secondAttr'];
  return $def;
}

// POST charAction=save: validates, saves and finishes the story chapter that opened the creator. Answers JSON.
function charHandle($connect) {
  if (($_POST['charAction'] ?? '') !== 'save') { return; }
  header('Content-Type: application/json');
  $fail = function($msg) { echo json_encode(['ok' => false, 'error' => $msg]); exit; };
  $managerId = (int)($_SESSION['ManagerId'] ?? 0);
  if ($managerId <= 0) { $fail('Log in first.'); }
  if (!charReady($connect)) { $fail('The character creator is not set up yet.'); }

  $chapter = questChapterLive($connect, $managerId);
  if ($chapter <= 0) { $fail('The character creator is not open.'); }

  $hair = (int)($_POST['hair'] ?? 0); $face = (int)($_POST['face'] ?? 0); $body = (int)($_POST['body'] ?? 0);
  $main = (int)($_POST['main'] ?? 0); $second = (int)($_POST['second'] ?? 0);
  $color = strtolower(ltrim(trim((string)($_POST['color'] ?? '')), '#'));
  foreach ([$hair, $face, $body] as $v) { if ($v < 1 || $v > CHAR_OPTIONS) { $fail('Pick a look first.'); } }
  if (!preg_match('/^[0-9a-f]{6}$/', $color)) { $fail('The color must be 6 hex digits, like 3df5ff.'); }
  if (!isset(CHAR_ATTRS[$main]) || !isset(CHAR_ATTRS[$second])) { $fail('Choose a main and a secondary attribute.'); }
  if ($main == $second) { $fail('The main and secondary attributes must be different.'); }

  mysqli_query($connect, "UPDATE spiritmanager SET charHair = $hair, charFace = $face, charBody = $body, mapColor = '$color', mainAttr = $main, secondAttr = $second,
                          DateUpdated = now() WHERE SpiritManager_ID = $managerId");
  stationAreaAdd($connect, $managerId, questChapterBit($connect, $chapter));   // the chapter is finished
  echo json_encode(['ok' => true]);
  exit;
}
