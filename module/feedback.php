<?php
/* Feedback of the footer (sql/feedback.sql). Opens after Survey Quest Tier 1 (admins always). A player sends one message of up to
   FEEDBACK_MAX_CHARS characters per game version (GAME_VERSION); the popup then shows the sent message until the version changes.
   The send is a JSON POST (feedbackAction=send) handled by feedbackHandle(), called by module/header.php. */

const FEEDBACK_MAX_CHARS = 500;

function feedbackReady($connect) {
  static $ready = null;
  if ($ready === null) { $r = mysqli_query($connect, "SHOW TABLES LIKE 'gfeedback'"); $ready = ($r && mysqli_num_rows($r) > 0); }
  return $ready;
}

function feedbackUnlocked($connect, $managerId) {
  return (int)$managerId > 0 && (isAdmin() || surveyQuestDone($connect, $managerId));
}

// The feedback of the player for the current version, or null
function feedbackMine($connect, $managerId) {
  if (!feedbackReady($connect)) { return null; }
  $r = mysqli_query($connect, "SELECT text, DateAdded FROM gfeedback WHERE spiritmanager_ID = ".(int)$managerId." AND version = '".mysqli_real_escape_string($connect, GAME_VERSION)."'");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

function feedbackHandle($connect) {
  if (!isset($_POST['feedbackAction']) || !isset($_SESSION['ManagerId'])) { return; }
  header('Content-Type: application/json');
  $managerId = (int)$_SESSION['ManagerId'];
  if (!feedbackReady($connect)) { echo json_encode(['ok' => false, 'error' => 'Feedback is not set up yet.']); exit; }
  if (!feedbackUnlocked($connect, $managerId)) { echo json_encode(['ok' => false, 'error' => 'Complete the first Survey Quest to unlock feedback.']); exit; }
  $text = trim(preg_replace('/[ \t]+/', ' ', str_replace("\r", '', (string)($_POST['text'] ?? ''))));
  if ($text === '') { echo json_encode(['ok' => false, 'error' => 'Write your feedback first.']); exit; }
  $text = mb_substr($text, 0, FEEDBACK_MAX_CHARS);
  // the unique key (player, version) lets only one send through, even with a double click
  mysqli_query($connect, "INSERT IGNORE INTO gfeedback (spiritmanager_ID, version, text) VALUES ($managerId, '".mysqli_real_escape_string($connect, GAME_VERSION)."', '".mysqli_real_escape_string($connect, $text)."')");
  if (mysqli_affected_rows($connect) != 1) { echo json_encode(['ok' => false, 'error' => 'You already sent your feedback for this version.']); exit; }
  echo json_encode(['ok' => true, 'text' => $text]);
  exit;
}
