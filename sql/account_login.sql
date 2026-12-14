-- Username + password login (module/account.php). The uuid login keeps working for the testers. Safe to run twice.
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `loginName` varchar(30) DEFAULT NULL COMMENT 'username, unique, not case sensitive';
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `passwordHash` varchar(255) DEFAULT NULL COMMENT 'password_hash() value, never the password';
ALTER TABLE `spiritmanager` ADD COLUMN IF NOT EXISTS `email` varchar(120) DEFAULT NULL COMMENT 'optional contact email';
ALTER TABLE `spiritmanager` ADD UNIQUE KEY IF NOT EXISTS `uq_spiritmanager_loginName` (`loginName`);

-- Failed password logins, to slow down guessing (per username and per IP)
CREATE TABLE IF NOT EXISTS `gloginfail` (
  `gloginfail_ID` int(11) NOT NULL AUTO_INCREMENT,
  `loginName` varchar(30) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `DateAdded` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`gloginfail_ID`),
  KEY `idx_gloginfail_name` (`loginName`, `DateAdded`),
  KEY `idx_gloginfail_ip` (`ip`, `DateAdded`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
