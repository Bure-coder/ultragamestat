-- Best of the Year 2026 surveys (Rankings > Best of the Year). Choices are in the order they were listed. Safe to run more than once.
-- Best TV Series 2026
INSERT INTO `survey` (`surveyParent_ID`,`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`)
SELECT 0,1,5,2,1,'Best TV Series 2026','Best TV Series of the Year 2026','',0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best TV Series 2026' AND `surveyType_ID`=2);
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`)
SELECT s.`survey_ID`, c.`t`, 0, 0 FROM `survey` s JOIN (
SELECT 'One Piece S2' AS t
  UNION ALL SELECT 'Fallout S2' AS t
  UNION ALL SELECT 'The Boys S5' AS t
  UNION ALL SELECT 'House of The Dragon S3' AS t
  UNION ALL SELECT 'VisionQuest' AS t
  UNION ALL SELECT 'A Knight of the Seven Kingdoms S1' AS t
  UNION ALL SELECT 'The Pitt S2' AS t
  UNION ALL SELECT 'Dexter: Resurrection S2' AS t
  UNION ALL SELECT 'Daredevil: Born Again S2' AS t
  UNION ALL SELECT 'Spider-Noir S1' AS t
) c WHERE s.`Title`='Best TV Series 2026' AND s.`surveyType_ID`=2
  AND NOT EXISTS (SELECT 1 FROM `surveychoice` x WHERE x.`survey_ID`=s.`survey_ID`);

-- Best Movie 2026
INSERT INTO `survey` (`surveyParent_ID`,`active`,`surveyCat_ID`,`surveyType_ID`,`tierLevel`,`Title`,`Question`,`trueAnswer`,`featured`)
SELECT 0,1,5,2,1,'Best Movie 2026','Best Movie of the Year 2026','',0 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM `survey` WHERE `Title`='Best Movie 2026' AND `surveyType_ID`=2);
INSERT INTO `surveychoice` (`survey_ID`,`Title`,`nbPoint`,`rank`)
SELECT s.`survey_ID`, c.`t`, 0, 0 FROM `survey` s JOIN (
SELECT 'Spider-Man: Brand New Day' AS t
  UNION ALL SELECT 'Avengers: Doomsday' AS t
  UNION ALL SELECT 'The Odyssey' AS t
  UNION ALL SELECT 'Dune: Part Three' AS t
  UNION ALL SELECT 'Project Hail Mary' AS t
  UNION ALL SELECT 'Resident Evil (2026)' AS t
  UNION ALL SELECT 'Mortal Kombat II' AS t
  UNION ALL SELECT 'Toy Story 5' AS t
  UNION ALL SELECT 'Street Fighter (2026)' AS t
  UNION ALL SELECT 'The Super Mario Galaxy Movie' AS t
) c WHERE s.`Title`='Best Movie 2026' AND s.`surveyType_ID`=2
  AND NOT EXISTS (SELECT 1 FROM `surveychoice` x WHERE x.`survey_ID`=s.`survey_ID`);

