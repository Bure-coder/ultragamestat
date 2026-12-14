-- Trivia Master questions (category 10, see module/trivia.php): 3 "community pick" copies of Clan Feud rankings and 6 general knowledge questions.
-- A question is a survey with trueAnswer; the other choices of the survey are the wrong options shown as buttons. tierLevel = ladder step (1-5).
-- The Clan Feud rankings are only read, never changed. Safe to run twice (a question that already exists, by title, is skipped).

-- 1) Community picks: the true answer is the top scored choice of the ranking, the options are the choices of that ranking

-- Community pick: Best JRPG Series

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 1, 'Community pick: Best JRPG Series', 'In the Clan Feud ranking of the Best JRPG Series, which answer is number 1?', (SELECT sc.Title FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID WHERE r.Title = 'Best JRPG Series' AND r.surveyType_ID = 2 ORDER BY sc.nbPoint DESC, sc.surveyChoice_ID LIMIT 1)
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best JRPG Series');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best JRPG Series' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
  SELECT @tq, sc.Title, 0, 0 FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID
  WHERE r.Title = 'Best JRPG Series' AND r.surveyType_ID = 2 AND @tq IS NOT NULL
    AND NOT EXISTS (SELECT 1 FROM surveychoice x WHERE x.survey_ID = @tq AND x.Title = sc.Title);

-- Community pick: Best FPS

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 2, 'Community pick: Best FPS', 'In the Clan Feud ranking of the Best First Person Shooter, which answer is number 1?', (SELECT sc.Title FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID WHERE r.Title = 'Best FPS' AND r.surveyType_ID = 2 ORDER BY sc.nbPoint DESC, sc.surveyChoice_ID LIMIT 1)
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best FPS');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Best FPS' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
  SELECT @tq, sc.Title, 0, 0 FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID
  WHERE r.Title = 'Best FPS' AND r.surveyType_ID = 2 AND @tq IS NOT NULL
    AND NOT EXISTS (SELECT 1 FROM surveychoice x WHERE x.survey_ID = @tq AND x.Title = sc.Title);

-- Community pick: Metal Band

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 3, 'Community pick: Metal Band', 'In the Clan Feud ranking of the Best Metal Band, which answer is number 1?', (SELECT sc.Title FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID WHERE r.Title = 'Metal Band' AND r.surveyType_ID = 2 ORDER BY sc.nbPoint DESC, sc.surveyChoice_ID LIMIT 1)
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Metal Band');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Community pick: Metal Band' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
  SELECT @tq, sc.Title, 0, 0 FROM surveychoice sc JOIN survey r ON r.survey_ID = sc.survey_ID
  WHERE r.Title = 'Metal Band' AND r.surveyType_ID = 2 AND @tq IS NOT NULL
    AND NOT EXISTS (SELECT 1 FROM surveychoice x WHERE x.survey_ID = @tq AND x.Title = sc.Title);

-- 2) General knowledge

-- Trivia: Red Planet

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 1, 'Trivia: Red Planet', 'Which planet is known as the Red Planet?', 'Mars'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Red Planet');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Red Planet' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Venus', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Venus');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Jupiter', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Jupiter');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Mercury', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Mercury');

-- Trivia: Largest ocean

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 2, 'Trivia: Largest ocean', 'What is the largest ocean on Earth?', 'Pacific Ocean'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Largest ocean');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Largest ocean' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Atlantic Ocean', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Atlantic Ocean');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Indian Ocean', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Indian Ocean');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Arctic Ocean', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Arctic Ocean');

-- Trivia: Super Mario Bros.

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 3, 'Trivia: Super Mario Bros.', 'In what year was the first Super Mario Bros. released in Japan?', '1985'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Super Mario Bros.');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Super Mario Bros.' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1983', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1983');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1987', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1987');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1990', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1990');

-- Trivia: Capital of Australia

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 4, 'Trivia: Capital of Australia', 'What is the capital city of Australia?', 'Canberra'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Capital of Australia');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Capital of Australia' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Sydney', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Sydney');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Melbourne', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Melbourne');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Perth', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Perth');

-- Trivia: Symbol of gold

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 4, 'Trivia: Symbol of gold', 'What is the chemical symbol for gold?', 'Au'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Symbol of gold');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Symbol of gold' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Ag', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Ag');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Gd', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Gd');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, 'Go', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = 'Go');

-- Trivia: Berlin Wall

INSERT INTO survey (surveyParent_ID, active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
  SELECT 0, 1, 10, 1, 5, 'Trivia: Berlin Wall', 'In what year did the Berlin Wall fall?', '1989'
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Berlin Wall');
SET @tq := (SELECT survey_ID FROM survey WHERE surveyCat_ID = 10 AND Title = 'Trivia: Berlin Wall' LIMIT 1);

INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1985', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1985');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1987', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1987');
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`) SELECT @tq, '1991', 0, 0 FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @tq AND Title = '1991');
