-- Remembers which choice a player made in each story scene, so older chapters can be replayed
-- with "Your choice" shown instead of the choice buttons.
-- Safe to run twice on the game database (same naming pattern as gskilljctmanager, glootboxjctmanager).
CREATE TABLE IF NOT EXISTS gstorychoicejctmanager (
  gStoryChoiceJctManager_ID INT NOT NULL AUTO_INCREMENT,
  galaxystory_ID            INT NOT NULL,
  galaxystorychoice_ID      INT NOT NULL,
  SpiritManager_ID          INT NOT NULL,
  DateChosen                DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (gStoryChoiceJctManager_ID),
  UNIQUE KEY uq_player_scene (SpiritManager_ID, galaxystory_ID)
);
