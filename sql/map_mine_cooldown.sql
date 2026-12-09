-- Map 0: a Rock stays in its space and can be mined again 24h after it was last mined (MAP_MINE_COOLDOWN_H in module/mapExplore.php).
ALTER TABLE `galaxymap` ADD COLUMN IF NOT EXISTS `minedAt` datetime DEFAULT NULL;
