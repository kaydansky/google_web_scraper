
--
-- Table structure for `keywords_rank` database
--

CREATE TABLE IF NOT EXISTS `keywords` (
  `KeywordID` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `Keyword` varchar(128) NOT NULL,
  `DateStamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FULLTEXT (`Keyword`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

CREATE TABLE IF NOT EXISTS `urls` (
  `UrlID` int(11) unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `KeywordID` int(11) unsigned NOT NULL DEFAULT '0',
  `Rank` tinyint(3) UNSIGNED NOT NULL DEFAULT '0',
  `UrlChecked` text NOT NULL,
  `UrlFound` text NOT NULL,
  `Product` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0',
  `DateStamp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `DateStamp` (`DateStamp`),
  FULLTEXT (`UrlChecked`),
  FULLTEXT (`UrlFound`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;