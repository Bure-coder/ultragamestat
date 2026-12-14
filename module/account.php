<?php
/* Username + password login (sql/account_login.sql). Players set a username, a password and an optional email in the footer
   "Account" popup (JSON POST accountAction=save). The login popup of module/header.php calls accountLogin(). Passwords are only
   stored as password_hash() values. Resets are done by the super admin in Admin > Players (accountAdminReset()).
   The ?uuid= login stays for the selected testers. */

const ACCOUNT_NAME_MIN = 3;
const ACCOUNT_NAME_MAX = 20;
const ACCOUNT_PASS_MIN = 8;
const ACCOUNT_PASS_MAX = 72;          // bcrypt only reads the first 72 bytes
const ACCOUNT_FAIL_WINDOW = 900;      // seconds
const ACCOUNT_FAIL_PER_NAME = 5;
const ACCOUNT_FAIL_PER_IP = 20;

function accountReady($connect) {
  static $ready = null;
  if ($ready === null) { $r = mysqli_query($connect, "SHOW COLUMNS FROM spiritmanager LIKE 'passwordHash'"); $ready = ($r && mysqli_num_rows($r) > 0); }
  return $ready;
}

function accountFailReady($connect) {
  static $ready = null;
  if ($ready === null) { $r = mysqli_query($connect, "SHOW TABLES LIKE 'gloginfail'"); $ready = ($r && mysqli_num_rows($r) > 0); }
  return $ready;
}

// The account data of the player: loginName, hasPassword, email
function accountMine($connect, $managerId) {
  if (!accountReady($connect)) { return null; }
  $r = mysqli_query($connect, "SELECT loginName, passwordHash, email FROM spiritmanager WHERE SpiritManager_ID = ".(int)$managerId);
  $row = $r ? mysqli_fetch_assoc($r) : null;
  if (!$row) { return null; }
  return ['loginName' => (string)$row['loginName'], 'hasPassword' => ($row['passwordHash'] ?? '') !== '', 'email' => (string)$row['email']];
}

function accountClientIp() { return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45); }

// True when too many failed tries were made with this username or from this IP in the last ACCOUNT_FAIL_WINDOW seconds
function accountThrottled($connect, $name) {
  if (!accountFailReady($connect)) { return false; }
  $n = mysqli_real_escape_string($connect, $name); $ip = mysqli_real_escape_string($connect, accountClientIp());
  $since = "DateAdded > NOW() - INTERVAL ".ACCOUNT_FAIL_WINDOW." SECOND";
  $r = mysqli_query($connect, "SELECT (SELECT COUNT(*) FROM gloginfail WHERE loginName = '$n' AND $since) AS byName, (SELECT COUNT(*) FROM gloginfail WHERE ip = '$ip' AND $since) AS byIp");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  return $row && ((int)$row['byName'] >= ACCOUNT_FAIL_PER_NAME || (int)$row['byIp'] >= ACCOUNT_FAIL_PER_IP);
}

function accountFailAdd($connect, $name) {
  if (!accountFailReady($connect)) { return; }
  $n = mysqli_real_escape_string($connect, $name); $ip = mysqli_real_escape_string($connect, accountClientIp());
  mysqli_query($connect, "INSERT INTO gloginfail (loginName, ip) VALUES ('$n', '$ip')");
  mysqli_query($connect, "DELETE FROM gloginfail WHERE DateAdded < NOW() - INTERVAL 1 DAY");
}

// Login with username + password. Returns '' when logged in, else the message to show (the same one for an unknown name and a wrong password).
function accountLogin($connect, $name, $password) {
  $name = mb_substr(trim((string)$name), 0, ACCOUNT_NAME_MAX);
  $password = (string)$password;
  if (!accountReady($connect)) { return 'Username login is not set up yet.'; }
  if ($name === '' || $password === '') { return 'Enter your username and password.'; }
  if (accountThrottled($connect, strtolower($name))) { return 'Too many tries. Please wait a few minutes.'; }
  $n = mysqli_real_escape_string($connect, $name);
  $r = mysqli_query($connect, "SELECT uuid, passwordHash FROM spiritmanager WHERE loginName = '$n' AND passwordHash IS NOT NULL LIMIT 1");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  // an unknown name still runs a hash check, so the answer takes the same time
  $hash = $row ? $row['passwordHash'] : '$2y$10$yOhG52ROKIjytKQDWA8j5e/NHt3EZ/8xvtnQzik6XEPCPjymYIPr.';
  $ok = password_verify($password, $hash) && $row;   // (both parts always run)
  if (!$ok) { accountFailAdd($connect, strtolower($name)); return 'Wrong username or password.'; }
  if (password_needs_rehash($row['passwordHash'], PASSWORD_DEFAULT)) {
    mysqli_query($connect, "UPDATE spiritmanager SET passwordHash = '".mysqli_real_escape_string($connect, password_hash($password, PASSWORD_DEFAULT))."' WHERE loginName = '$n'");
  }
  return loginWithUuid($connect, $row['uuid']) ? '' : 'Could not log in.';
}

function accountJson($ok, $error = '', $extra = []) {
  header('Content-Type: application/json');
  echo json_encode(['ok' => $ok, 'error' => $error] + $extra);
  exit;
}

// Account popup of a logged in player: sets the username, the password and the email
function accountHandle($connect) {
  if (!isset($_POST['accountAction']) || !isset($_SESSION['ManagerId'])) { return; }
  $id = (int)$_SESSION['ManagerId'];
  if (!accountReady($connect)) { accountJson(false, 'Accounts are not set up yet.'); }
  $mine = accountMine($connect, $id);
  $name = trim((string)($_POST['loginName'] ?? ''));
  $new = (string)($_POST['newPassword'] ?? '');
  $current = (string)($_POST['currentPassword'] ?? '');
  $email = trim((string)($_POST['email'] ?? ''));

  if (!preg_match('/^[A-Za-z0-9_.-]{'.ACCOUNT_NAME_MIN.','.ACCOUNT_NAME_MAX.'}$/', $name)) {
    accountJson(false, 'Username: '.ACCOUNT_NAME_MIN.' to '.ACCOUNT_NAME_MAX.' letters, numbers, . _ or -.');
  }
  if ($email !== '' && (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL))) { accountJson(false, 'That email does not look right.'); }
  if ($new === '' && !$mine['hasPassword']) { accountJson(false, 'Choose a password.'); }
  if ($new !== '' && (strlen($new) < ACCOUNT_PASS_MIN || strlen($new) > ACCOUNT_PASS_MAX)) {
    accountJson(false, 'Password: '.ACCOUNT_PASS_MIN.' to '.ACCOUNT_PASS_MAX.' characters.');
  }
  // changing anything of an account that already has a password needs the current password
  if ($mine['hasPassword']) {
    if (accountThrottled($connect, 'id'.$id)) { accountJson(false, 'Too many tries. Please wait a few minutes.'); }
    $r = mysqli_query($connect, "SELECT passwordHash FROM spiritmanager WHERE SpiritManager_ID = $id");
    $row = $r ? mysqli_fetch_assoc($r) : null;
    if (!$row || !password_verify($current, (string)$row['passwordHash'])) { accountFailAdd($connect, 'id'.$id); accountJson(false, 'Your current password is not right.'); }
  }

  $set = ["loginName = '".mysqli_real_escape_string($connect, $name)."'", "email = ".($email === '' ? 'NULL' : "'".mysqli_real_escape_string($connect, $email)."'")];
  if ($new !== '') { $set[] = "passwordHash = '".mysqli_real_escape_string($connect, password_hash($new, PASSWORD_DEFAULT))."'"; }
  try {
    mysqli_query($connect, "UPDATE spiritmanager SET ".implode(', ', $set)." WHERE SpiritManager_ID = $id");
  } catch (mysqli_sql_exception $e) {   // PHP 8.1+ throws on a duplicate key
    accountJson(false, $e->getCode() == 1062 ? 'That username is already taken.' : 'Could not save.');
  }
  if (playerNoticeReady($connect)) { mysqli_query($connect, "DELETE FROM playernotice WHERE spiritmanager_ID = $id AND kind = 'account'"); }
  accountJson(true, '', ['loginName' => $name, 'message' => 'Saved. Next time, tap Log in and enter your username and password. Your ID link still works too.']);
}

// Admin reset (super admin, Admin > Players): sets a random temporary password and returns it, to give to the player who then changes it
function accountAdminReset($connect, $playerId) {
  if (!accountReady($connect)) { return null; }
  $alphabet = 'abcdefghjkmnpqrstuvwxyzACDEFGHJKLMNPQRTUVWXYZ2346789';
  $pass = '';
  for ($i = 0; $i < 12; $i++) { $pass .= $alphabet[random_int(0, strlen($alphabet) - 1)]; }
  mysqli_query($connect, "UPDATE spiritmanager SET passwordHash = '".mysqli_real_escape_string($connect, password_hash($pass, PASSWORD_DEFAULT))."' WHERE SpiritManager_ID = ".(int)$playerId);
  return mysqli_affected_rows($connect) > 0 ? $pass : null;
}

// Notice in the bell of the header for a player who has no password yet: tapping it opens the Account popup (?openAccount=1, see module/footer.php).
// Added once per player (kind 'account'); it is removed when the player saves the account.
function accountNoticeEnsure($connect, $managerId) {
  $managerId = (int)$managerId;
  if ($managerId <= 0 || !accountReady($connect) || !playerNoticeLinkReady($connect)) { return; }
  $r = mysqli_query($connect, "SELECT passwordHash FROM spiritmanager WHERE SpiritManager_ID = $managerId");
  $row = $r ? mysqli_fetch_assoc($r) : null;
  if (!$row || ($row['passwordHash'] ?? '') !== '') { return; }
  // one statement: nothing is added when the player already has this notice (even with two requests at once)
  mysqli_query($connect, "INSERT INTO playernotice (`spiritmanager_ID`, `kind`, `text`, `link`, `seen`)
                          SELECT $managerId, 'account', 'Set a username and password to log in without your ID link.', '?openAccount=1', 0 FROM DUAL
                          WHERE NOT EXISTS (SELECT 1 FROM playernotice WHERE spiritmanager_ID = $managerId AND kind = 'account')");
}
