-- Example data for the new story model (adjust ids to your data; nothing here runs automatically).
-- Tier = gate of a chapter: every block of a chapter has the same Tier, storyProgress moves on when the chapter ends.
-- replyToChoice_ID = 0 is the main line, otherwise the block is only shown after that choice was picked.

-- block 23 belongs to the same chapter step as the rest of "Battle Station Alpha"
UPDATE galaxystory SET Tier = 1 WHERE galaxystory_ID = 23;

-- "You're going to the Arena?" is the reply to the choice "I'm here for the Arena" (choice 1)
UPDATE galaxystory SET replyToChoice_ID = 1 WHERE galaxystory_ID = 22;

-- the card now comes from the choice instead of fcnText = 'btCtn1' (Cyklops = card 8)
UPDATE galaxystorychoice SET galaxycard_ID = 8, fcnText = '' WHERE galaxystorychoice_ID = 4;
