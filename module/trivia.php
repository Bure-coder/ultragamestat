<?php
/* Trivia Master (galaxyactivity 17, tables in sql/trivia_master.sql).
   A run climbs TRIVIA_STEPS steps, one question per step, and ends when the player is out of lives (TRIVIA_LIVES) or answered the last step.
   A question is a survey of the step's survey category with survey.trueAnswer set (as Bibbage); the wrong options are the survey's
   surveychoice titles. survey.tierLevel is the ladder step a question belongs to; when a step has no unseen question, the closest
   step is used. Starting a run costs the activity's token. The question being asked is saved on the run, so a refresh does not re-roll it. */

const TRIVIA_ACTIVITY_ID = 17;
const TRIVIA_STEPS = 5;
const TRIVIA_LIVES = 3;
const TRIVIA_OPTIONS = 4;   // buttons shown per question: the right answer and up to 3 wrong ones
// Rewards, given once when the run ends: per question answered right, plus a bonus for reaching the top of the ladder
const TRIVIA_CREDITS_PER_ANSWER = 10;
const TRIVIA_XP_PER_ANSWER = 2;
const TRIVIA_WIN_CREDITS = 50;
const TRIVIA_WIN_XP = 10;

// the reward columns were added after the first version of the table (sql/trivia_master.sql)
function triviaRewardColumns($connect) {
  static $ready = null;
  if ($ready === null) {
    $r = @mysqli_query($connect, "SHOW COLUMNS FROM gtriviarun LIKE 'rewardCredits'");
    $ready = ($r && mysqli_num_rows($r) > 0);
  }
  return $ready;
}

function triviaReady($connect) {
  static $ready = null;
  if ($ready === null) {
    $a = @mysqli_query($connect, "SHOW TABLES LIKE 'gtriviarun'");
    $b = @mysqli_query($connect, "SHOW TABLES LIKE 'gtriviaround'");
    $ready = ($a && mysqli_num_rows($a) > 0 && $b && mysqli_num_rows($b) > 0);
  }
  return $ready;
}

// The player's latest run of this step (any status), or null
function triviaRun($connect, $managerId, $stepId) {
  $r = mysqli_query($connect, "SELECT * FROM gtriviarun WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyactivitystep_ID = ".(int)$stepId."
                               ORDER BY gtriviarun_ID DESC LIMIT 1");
  return $r ? (mysqli_fetch_assoc($r) ?: null) : null;
}

// A question for this ladder step: unseen by the player (all runs), closest tier first. Returns the survey id, 0 when there is none.
function triviaPickQuestion($connect, $managerId, $catId, $ladderStep, $excludeSurveyId = 0) {   // $excludeSurveyId: the question just answered (not saved as a round yet)
  foreach ([true, false] as $unseenOnly) {   // second try: allow questions already asked
    $r = mysqli_query($connect, "SELECT s.survey_ID FROM survey s
        WHERE s.active = 1 AND s.surveyCat_ID = ".(int)$catId." AND s.survey_ID <> ".(int)$excludeSurveyId." AND TRIM(s.trueAnswer) <> ''
          AND (SELECT COUNT(*) FROM surveychoice sc WHERE sc.survey_ID = s.survey_ID AND LOWER(TRIM(sc.Title)) <> LOWER(TRIM(s.trueAnswer))) >= 1
          ".($unseenOnly ? "AND NOT EXISTS (SELECT 1 FROM gtriviaround tr WHERE tr.survey_ID = s.survey_ID AND tr.spiritmanager_ID = ".(int)$managerId.")" : "")."
        ORDER BY ABS(s.tierLevel - ".(int)$ladderStep."), RAND() LIMIT 1");
    $row = $r ? mysqli_fetch_assoc($r) : null;
    if ($row) { return (int)$row['survey_ID']; }
  }
  return 0;
}

// Question text, the true answer and the options (true answer + the other choices) in an order that is stable for the run
function triviaQuestion($connect, $surveyId, $runId) {
  $r = mysqli_query($connect, "SELECT Question, trueAnswer FROM survey WHERE survey_ID = ".(int)$surveyId);
  $s = $r ? mysqli_fetch_assoc($r) : null;
  if (!$s) { return null; }
  $true = trim($s['trueAnswer']);
  $options = [$true];
  $r = mysqli_query($connect, "SELECT Title FROM surveychoice WHERE survey_ID = ".(int)$surveyId);
  while ($r && ($c = mysqli_fetch_assoc($r))) {
    $t = trim($c['Title']);
    if ($t !== '' && mb_strtolower($t) !== mb_strtolower($true) && !in_array($t, $options, true)) { $options[] = $t; }
  }
  // the same order and the same wrong answers on every page load of a run (so a refresh shows the same buttons), different between runs
  $byHash = fn($a, $b) => strcmp(md5($runId.'|'.$surveyId.'|'.$a), md5($runId.'|'.$surveyId.'|'.$b));
  $wrong = array_slice($options, 1);
  usort($wrong, $byHash);
  $options = array_merge([$true], array_slice($wrong, 0, TRIVIA_OPTIONS - 1));
  usort($options, $byHash);
  return ['question' => $s['Question'], 'true' => $true, 'options' => $options];
}

function triviaStep($connect, $stepId) {
  $r = mysqli_query($connect, "SELECT galaxyactivity_ID, surveyCat_ID, galaxyactivitystep_ID FROM galaxyactivitystep
                               WHERE galaxyactivitystep_ID = ".(int)$stepId." AND galaxyactivity_ID = ".TRIVIA_ACTIVITY_ID." AND Active = 1");
  return $r ? mysqli_fetch_assoc($r) : null;
}

// Starts a run (costs the activity token). Returns the toast text.
function triviaStart($connect, $managerId, $stepId) {
  $managerId = (int)$managerId; $stepId = (int)$stepId;
  if (!triviaReady($connect)) { return 'Trivia Master is not set up yet.'; }
  $step = triviaStep($connect, $stepId);
  if (!$step) { return 'This activity is not available.'; }
  $run = triviaRun($connect, $managerId, $stepId);
  if ($run && (int)$run['status'] === 1) { return ''; }   // already running

  $tokenType = activityTokenType($connect, $stepId);
  if (getTokenQty($connect, $managerId, $tokenType) < 1) { return 'Not enough tokens.'; }
  $survey = triviaPickQuestion($connect, $managerId, (int)$step['surveyCat_ID'], 1);
  if ($survey < 1) { return 'There are no trivia questions yet.'; }

  addPlayerExp($managerId, 0, 1, $tokenType, $connect);
  mysqli_query($connect, "INSERT INTO gtriviarun (spiritmanager_ID, galaxyactivitystep_ID, status, step, lives, currentSurvey_ID)
                          VALUES ($managerId, $stepId, 1, 1, ".TRIVIA_LIVES.", $survey)");
  // the player has this activity step now (the story page lists the steps of gactivityjctmanager)
  $r = mysqli_query($connect, "SELECT 1 FROM gactivityjctmanager WHERE spiritmanager_ID = $managerId AND galaxyactivitystep_ID = $stepId");
  if ($r && mysqli_num_rows($r) == 0) {
    mysqli_query($connect, "INSERT INTO gactivityjctmanager (galaxyactivity_ID, galaxyactivitystep_ID, spiritmanager_ID) VALUES (".TRIVIA_ACTIVITY_ID.", $stepId, $managerId)");
  }
  return 'Trivia run started. Climb '.TRIVIA_STEPS.' steps, you have '.TRIVIA_LIVES.' lives.';
}

// Answers the question of the current run. Returns the toast text ('' when the answer is not allowed).
function triviaAnswer($connect, $managerId, $stepId, $runId, $answer) {
  $managerId = (int)$managerId; $stepId = (int)$stepId; $runId = (int)$runId;
  if (!triviaReady($connect)) { return ''; }
  $step = triviaStep($connect, $stepId);
  $run = triviaRun($connect, $managerId, $stepId);
  if (!$step || !$run || (int)$run['gtriviarun_ID'] !== $runId || (int)$run['status'] !== 1 || (int)$run['currentSurvey_ID'] < 1) { return ''; }

  $surveyId = (int)$run['currentSurvey_ID'];
  $q = triviaQuestion($connect, $surveyId, $runId);
  if (!$q || !in_array($answer, $q['options'], true)) { return ''; }
  $correct = (mb_strtolower(trim($answer)) === mb_strtolower($q['true']));

  $ladder = (int)$run['step']; $lives = (int)$run['lives']; $score = (int)$run['score'];
  if ($correct) { $score++; $ladder++; } else { $lives--; }

  $status = 1; $next = 0;
  if ($correct && $ladder > TRIVIA_STEPS) { $status = 2; }
  elseif (!$correct && $lives <= 0) { $status = 3; }
  else {
    $next = triviaPickQuestion($connect, $managerId, (int)$step['surveyCat_ID'], $ladder, $surveyId);
    if ($next < 1) { $status = $correct ? 2 : 3; }   // out of questions: the run ends
  }

  // only the request that still finds this question on the run counts (a double click answers once)
  mysqli_query($connect, "UPDATE gtriviarun SET step = ".min($ladder, TRIVIA_STEPS).", lives = $lives, score = $score, status = $status, currentSurvey_ID = $next, DateEdit = NOW()
                          WHERE gtriviarun_ID = $runId AND spiritmanager_ID = $managerId AND status = 1 AND currentSurvey_ID = $surveyId");
  if (mysqli_affected_rows($connect) < 1) { return ''; }

  mysqli_query($connect, "INSERT INTO gtriviaround (gtriviarun_ID, spiritmanager_ID, step, survey_ID, textAnswer, isCorrect)
                          VALUES ($runId, $managerId, ".(int)$run['step'].", $surveyId, '".mysqli_real_escape_string($connect, $answer)."', ".($correct ? 1 : 0).")");
  if ($status === 2) {
    mysqli_query($connect, "UPDATE gactivityjctmanager SET complete = 1, progressLvl = $score, DateEdit = NOW(), DateCompleted = IFNULL(DateCompleted, NOW())
                            WHERE spiritmanager_ID = $managerId AND galaxyactivitystep_ID = $stepId");
  }

  if ($status !== 1) {
    // the run ended with this answer: rewards once (the update above let only one request through) and the result window
    $credits = $score * TRIVIA_CREDITS_PER_ANSWER + ($status === 2 ? TRIVIA_WIN_CREDITS : 0);
    $xp = $score * TRIVIA_XP_PER_ANSWER + ($status === 2 ? TRIVIA_WIN_XP : 0);
    if ($credits > 0 || $xp > 0) {
      mysqli_query($connect, "UPDATE spiritmanager SET nbCredit = nbCredit + $credits, nbExp = nbExp + $xp, DateUpdated = NOW() WHERE SpiritManager_ID = $managerId");
    }
    if (triviaRewardColumns($connect)) {
      mysqli_query($connect, "UPDATE gtriviarun SET rewardCredits = $credits, rewardXp = $xp WHERE gtriviarun_ID = $runId");
    }
    $r = mysqli_query($connect, "SELECT COALESCE(MAX(score), 0) AS best FROM gtriviarun WHERE spiritmanager_ID = $managerId AND galaxyactivitystep_ID = $stepId");
    $best = $r ? (int)mysqli_fetch_assoc($r)['best'] : $score;
    $_SESSION['triviaResult'] = ['won' => $status === 2, 'score' => $score, 'credits' => $credits, 'xp' => $xp, 'best' => $best,
                                 'lastTrue' => $q['true'], 'lastCorrect' => $correct];
    return 'Run over';
  }
  return $correct ? 'Correct!' : 'Wrong! The answer was '.$q['true'].'. '.$lives.' '.($lives == 1 ? 'life' : 'lives').' left.';
}

// The result window of a run that just ended (shown once, from the session); '' when there is none
function triviaResultWindow() {
  if (empty($_SESSION['triviaResult'])) { return ''; }
  $res = $_SESSION['triviaResult'];
  unset($_SESSION['triviaResult']);
  $stats = [['Questions right', (int)$res['score'].' / '.TRIVIA_STEPS], ['Credits', '+'.number_format((int)$res['credits'])], ['XP', '+'.(int)$res['xp']],
            ['Best run', (int)$res['best']]];
  $sub = $res['won'] ? 'You answered every step!' : ($res['lastCorrect'] ? 'No more questions' : 'The answer was '.$res['lastTrue']);
  return upgradeResultWindow('ctnTriviaResult', $res['won'] ? 'Top of the ladder!' : 'Run over', 'Trivia Master', $sub, '',
                             TRIVIA_STEPS, 0, (int)$res['score'], 'tier', 'Step '.min((int)$res['score'] + ($res['won'] ? 0 : 1), TRIVIA_STEPS).' of '.TRIVIA_STEPS, $stats,
                             '<a href="javascript:;" class="button1 small btCloseResult">Continue</a>', false);
}

// The play area on the activity page (module of rankings.php?surveyAct=...)
function triviaPanelHtml($connect, $managerId, $stepId, $tokenQty) {
  if (!triviaReady($connect)) { return '<div class="taskRow"><div class="taskInfo"><span class="taskDescr">Trivia Master is not set up yet: run sql/trivia_master.sql on the database.</span></div></div>'; }
  $run = triviaRun($connect, $managerId, $stepId);
  $playing = $run && (int)$run['status'] === 1;

  $best = 0; $runs = 0;
  $r = mysqli_query($connect, "SELECT COUNT(*) AS runs, COALESCE(MAX(score), 0) AS best FROM gtriviarun WHERE spiritmanager_ID = ".(int)$managerId." AND galaxyactivitystep_ID = ".(int)$stepId);
  if ($r && ($row = mysqli_fetch_assoc($r))) { $runs = (int)$row['runs']; $best = (int)$row['best']; }

  $html = '<div class="feudSummary">
             <div class="feudStat"><span>Step</span><b>'.($run ? min((int)$run['step'], TRIVIA_STEPS) : 0).' / '.TRIVIA_STEPS.'</b></div>
             <div class="feudStat"><span>Misses</span><b class="feudPips">';
  for ($i = 1; $i <= TRIVIA_LIVES; $i++) { $html .= '<i class="'.($run && $i > (int)$run['lives'] ? 'on' : '').'"></i>'; }
  $html .= '</b></div><div class="feudStat"><span>Best</span><b>'.$best.'</b></div></div>';

  if ($playing) {
    $q = triviaQuestion($connect, (int)$run['currentSurvey_ID'], (int)$run['gtriviarun_ID']);
    if ($q) {
      $html .= '<h3>Step '.(int)$run['step'].'</h3><p class="triviaQ">'.htmlspecialchars($q['question']).'</p>
                <form method="post" action="" class="triviaOpts">
                  <input type="hidden" name="triviaRun" value="'.(int)$run['gtriviarun_ID'].'">';
      foreach ($q['options'] as $opt) { $html .= '<button type="submit" name="triviaAnswer" value="'.htmlspecialchars($opt, ENT_QUOTES).'" class="button1">'.htmlspecialchars($opt).'</button>'; }
      return $html.'</form>';
    }
  }

  if ($run && !$playing) {
    $html .= '<div class="feudOver"><b>'.((int)$run['status'] === 2 ? 'You reached the top!' : 'Run over').'</b><br>You answered <b>'.(int)$run['score'].'</b> question'.((int)$run['score'] == 1 ? '' : 's').' right.</div>';
  }
  if ($tokenQty < 1) { return $html.'<div class="taskRow"><div class="taskInfo"><span class="taskDescr">(Out of tokens)</span></div></div>'; }
  return $html.'<form method="post" action="" class="formStyle"><input type="hidden" name="triviaStart" value="1"><button type="submit" class="button1">'.($runs > 0 ? 'Play again' : 'Start run').' (1 token)</button></form>';
}
