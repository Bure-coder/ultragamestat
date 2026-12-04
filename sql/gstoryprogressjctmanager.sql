-- Where each player is inside each story category (chapter): the last block they have seen.
-- The story page resumes after this block; storyProgress only advances when the chapter's last main block is done.
CREATE TABLE IF NOT EXISTS gstoryprogressjctmanager (
  gStoryProgressJctManager_ID INT AUTO_INCREMENT PRIMARY KEY,
  SpiritManager_ID INT NOT NULL,
  galaxystoryCat_ID INT NOT NULL,
  galaxystory_ID INT NOT NULL DEFAULT 0,          -- last block seen (0 = nothing yet)
  DateEdit DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_player_cat (SpiritManager_ID, galaxystoryCat_ID)
);
