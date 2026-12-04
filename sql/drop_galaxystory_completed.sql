-- The "completed" column of galaxystory is not used anymore: chapters can be replayed from the story page.
-- Run once on the database.

ALTER TABLE galaxystory DROP COLUMN completed;

-- Optional: row 17 was only the old "completed" summary entry ('Battle Station Alpha', inactive, completed = 1).
-- DELETE FROM galaxystory WHERE galaxystory_ID = 17;
