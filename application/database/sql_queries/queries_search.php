<?php

/**
 * SQL query templates for ModelSearch
 * o models/model_search.php
 */
return array (
    1 => 'SELECT t2.KeywordID, t2.Keyword, t1.UrlChecked, t1.UrlFound FROM `urls` t1 LEFT JOIN `keywords` t2 USING(`KeywordID`) WHERE t1.UrlChecked LIKE :src1 OR t1.UrlFound LIKE :src2 OR t2.Keyword LIKE :src3',
);
