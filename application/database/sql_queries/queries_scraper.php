<?php

/**
 * SQL query templates for ModelDatabase
 * o models/model_database.php
 */
return array (
    1  => 'SELECT `KeywordID` FROM `keywords` WHERE `Keyword` LIKE :Keyword',
    2  => 'INSERT INTO `keywords` (`Keyword`) VALUES (:Keyword)',
    3  => 'INSERT INTO `urls` (`KeywordID`, `Rank`, `UrlChecked`, `UrlFound`, `Product`) VALUES (:KeywordID, :Rank, :UrlChecked, :UrlFound, :Product)',
    4  => 'SELECT *, UNIX_TIMESTAMP(t1.DateStamp) AS DateStampInt FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) ORDER BY {FIELD} {SORT}',
    5  => 'SELECT SQL_CALC_FOUND_ROWS t1.UrlID FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`)',
    6  => 'SELECT *, UNIX_TIMESTAMP(t1.DateStamp) AS DateStampInt FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.KeywordID = :KeywordID ORDER BY {FIELD} {SORT}',
    7  => 'SELECT SQL_CALC_FOUND_ROWS t1.UrlID FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.KeywordID = :KeywordID',
    8  => 'SELECT *, UNIX_TIMESTAMP(t1.DateStamp) AS DateStampInt FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3 ORDER BY {FIELD} {SORT}',
    9  => 'SELECT SQL_CALC_FOUND_ROWS t1.UrlID FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3',
    10 => 'SELECT COUNT(DISTINCT `UrlChecked`) AS DomainsMatched FROM `urls`',
    11 => 'SELECT COUNT(DISTINCT t1.UrlChecked) AS DomainsMatched FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.KeywordID = :KeywordID',
    12 => 'SELECT COUNT(DISTINCT t1.UrlChecked) AS DomainsMatched FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3',
    13 => 'SELECT COUNT(DISTINCT `UrlFound`) AS ProductMatched FROM `urls` WHERE `Product` = 1;',
    14 => 'SELECT COUNT(DISTINCT t1.UrlFound) AS ProductMatched FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.KeywordID = :KeywordID AND t1.Product = 1',
    15 => 'SELECT COUNT(DISTINCT t1.UrlFound) AS ProductMatched FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE (t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3) AND t1.Product = 1',
    16  => 'SELECT *, UNIX_TIMESTAMP(t1.DateStamp) AS DateStampInt FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.KeywordID = :KeywordID AND t1.Product = 1 ORDER BY {FIELD} {SORT}',
    17  => 'SELECT SQL_CALC_FOUND_ROWS t1.UrlID FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.KeywordID = :KeywordID AND t1.Product = 1',
    18 => 'SELECT COUNT(DISTINCT t1.UrlChecked) AS DomainsMatched FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.KeywordID = :KeywordID AND t1.Product = 1',
    19  => 'SELECT *, UNIX_TIMESTAMP(t1.DateStamp) AS DateStampInt FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE (t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3) AND t1.Product = 1 ORDER BY {FIELD} {SORT}',
    20  => 'SELECT SQL_CALC_FOUND_ROWS t1.UrlID FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE (t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3) AND t1.Product = 1',
    21 => 'SELECT COUNT(DISTINCT t1.UrlChecked) AS DomainsMatched FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE (t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3) AND t1.Product = 1 ORDER BY {FIELD} {SORT}',    
    22  => 'SELECT *, UNIX_TIMESTAMP(t1.DateStamp) AS DateStampInt FROM `urls` t1 RIGHT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.Product = 1 ORDER BY {FIELD} {SORT}',
    23  => 'SELECT SQL_CALC_FOUND_ROWS t1.UrlID FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.Product = 1',
    24 => 'SELECT COUNT(DISTINCT `UrlChecked`) AS DomainsMatched FROM `urls` WHERE Product = 1',
);
