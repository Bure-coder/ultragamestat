-- Vids ranking category (surveyCat 12): more surveys, each with 10 choices (no videos). Safe to run more than once.
INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Sci-Fi Movie', 'Best Sci-Fi Movie', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Sci-Fi Movie' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Sci-Fi Movie' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Blade Runner' AS title, 10 AS pts
 UNION ALL   SELECT 'The Matrix', 9
 UNION ALL   SELECT 'Alien', 8
 UNION ALL   SELECT 'Star Wars: A New Hope', 7
 UNION ALL   SELECT 'Interstellar', 6
 UNION ALL   SELECT 'Back to the Future', 5
 UNION ALL   SELECT 'Terminator 2', 4
 UNION ALL   SELECT 'Arrival', 3
 UNION ALL   SELECT '2001: A Space Odyssey', 2
 UNION ALL   SELECT 'Dune: Part Two', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best TV Series of All Time', 'Best TV Series of All Time', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best TV Series of All Time' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best TV Series of All Time' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Breaking Bad' AS title, 10 AS pts
 UNION ALL   SELECT 'The Wire', 9
 UNION ALL   SELECT 'The Sopranos', 8
 UNION ALL   SELECT 'Game of Thrones', 7
 UNION ALL   SELECT 'Chernobyl', 6
 UNION ALL   SELECT 'Better Call Saul', 5
 UNION ALL   SELECT 'Stranger Things', 4
 UNION ALL   SELECT 'The Office', 3
 UNION ALL   SELECT 'Succession', 2
 UNION ALL   SELECT 'Dark', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Animated Series', 'Best Animated Series', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Animated Series' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Animated Series' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Avatar: The Last Airbender' AS title, 10 AS pts
 UNION ALL   SELECT 'Arcane', 9
 UNION ALL   SELECT 'Rick and Morty', 8
 UNION ALL   SELECT 'The Simpsons', 7
 UNION ALL   SELECT 'BoJack Horseman', 6
 UNION ALL   SELECT 'Futurama', 5
 UNION ALL   SELECT 'South Park', 4
 UNION ALL   SELECT 'Gravity Falls', 3
 UNION ALL   SELECT 'Adventure Time', 2
 UNION ALL   SELECT 'Invincible', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Anime', 'Best Anime', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Anime' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Anime' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Cowboy Bebop' AS title, 10 AS pts
 UNION ALL   SELECT 'Fullmetal Alchemist: Brotherhood', 9
 UNION ALL   SELECT 'Attack on Titan', 8
 UNION ALL   SELECT 'Death Note', 7
 UNION ALL   SELECT 'Neon Genesis Evangelion', 6
 UNION ALL   SELECT 'Steins;Gate', 5
 UNION ALL   SELECT 'One Piece', 4
 UNION ALL   SELECT 'Demon Slayer', 3
 UNION ALL   SELECT 'Vinland Saga', 2
 UNION ALL   SELECT 'Mob Psycho 100', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Movie Villain', 'Best Movie Villain', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Movie Villain' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Movie Villain' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'Darth Vader' AS title, 10 AS pts
 UNION ALL   SELECT 'The Joker (Heath Ledger)', 9
 UNION ALL   SELECT 'Hannibal Lecter', 8
 UNION ALL   SELECT 'Hans Gruber', 7
 UNION ALL   SELECT 'Anton Chigurh', 6
 UNION ALL   SELECT 'Agent Smith', 5
 UNION ALL   SELECT 'Thanos', 4
 UNION ALL   SELECT 'Roy Batty', 3
 UNION ALL   SELECT 'Sauron', 2
 UNION ALL   SELECT 'Gollum', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Horror Movie', 'Best Horror Movie', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Horror Movie' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Horror Movie' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'The Shining' AS title, 10 AS pts
 UNION ALL   SELECT 'Alien', 9
 UNION ALL   SELECT 'The Thing', 8
 UNION ALL   SELECT 'Get Out', 7
 UNION ALL   SELECT 'Hereditary', 6
 UNION ALL   SELECT 'The Exorcist', 5
 UNION ALL   SELECT 'Halloween', 4
 UNION ALL   SELECT 'Psycho', 3
 UNION ALL   SELECT 'A Nightmare on Elm Street', 2
 UNION ALL   SELECT 'Evil Dead II', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

INSERT INTO survey (active, surveyCat_ID, surveyType_ID, tierLevel, Title, Question, trueAnswer)
SELECT 1, 12, 2, 1, 'Best Movie Trilogy', 'Best Movie Trilogy', '' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM survey WHERE Title = 'Best Movie Trilogy' AND surveyCat_ID = 12);
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Best Movie Trilogy' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, t.pts, 0 FROM (
  SELECT 'The Lord of the Rings' AS title, 10 AS pts
 UNION ALL   SELECT 'The Dark Knight', 9
 UNION ALL   SELECT 'Original Star Wars', 8
 UNION ALL   SELECT 'Back to the Future', 7
 UNION ALL   SELECT 'Toy Story', 6
 UNION ALL   SELECT 'The Dollars Trilogy', 5
 UNION ALL   SELECT 'Mad Max', 4
 UNION ALL   SELECT 'The Godfather', 3
 UNION ALL   SELECT 'Matrix', 2
 UNION ALL   SELECT 'How to Train Your Dragon', 1
) t
WHERE NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);

-- More choices for the Vids starter survey
SET @v := (SELECT survey_ID FROM survey WHERE Title = 'Favorite Movie / TV Genre' AND surveyCat_ID = 12 ORDER BY survey_ID LIMIT 1);
INSERT INTO surveychoice (survey_ID, Title, nbPoint, `rank`)
SELECT @v, t.title, 5, 0 FROM (
  SELECT 'Comedy' AS title
 UNION ALL   SELECT 'Horror'
 UNION ALL   SELECT 'Action'
 UNION ALL   SELECT 'Animation'
 UNION ALL   SELECT 'Documentary'
 UNION ALL   SELECT 'Mystery'
) t
WHERE @v IS NOT NULL AND NOT EXISTS (SELECT 1 FROM surveychoice WHERE survey_ID = @v AND Title = t.title);
