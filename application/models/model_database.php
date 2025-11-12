<?php

/**
 * Class model Database
 * o CRUD model for scraped data
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 05/20/2017
 * @extends ModelMysql
 */
class ModelDatabase extends Pager {
    
    public $dbh;
    private  $query;

    /**
     * Class constructor
     * o Get databse queries from files
     * 
     * @param resource $dbh
     */
    public function __construct($dbh) {
        $this->query = include QUERIES_PATH . 'queries_scraper.php';
        $this->dbh = $dbh;
    }
    
    public function create($rank, $keyword) {
        $KeywordID = 0;
        
        if (!count($rank)) {
            throw new Exception('Unable to create record. No scraped data supplied.');
        }
        
        if (!$keyword) {
            throw new Exception('Unable to create record. No keyword supplied.');
        }
        
        $arrayKeyword = array('Keyword' => $keyword);
        
        try {
            $this->dbh->beginTransaction();
            $sth = $this->dbh->prepare($this->query[1]);
            $sth->execute($arrayKeyword);
            $r = $sth->fetch();

            if (isset($r['KeywordID'])) {
                $KeywordID = $r['KeywordID'];
            }
            else {
                $sth = $this->dbh->prepare($this->query[2]);
                $sth->execute($arrayKeyword);
                $KeywordID = $this->dbh->lastInsertId();
            }
            
            $this->dbh->commit();
        }
        catch (PDOException $ex) {
            $this->dbh->rollBack();
            throw new Exception('Recording transaction failure:<br>' . $ex->getMessage());
        }
        
        foreach ($rank as $data) {
            $this->dbQuery($this->dbh, $this->query[3], array(
                'KeywordID' => $KeywordID,
                'Rank' => $data['Rank'], 
                'UrlChecked' => $data['UrlChecked'],
                'UrlFound' => $data['UrlFound'],
                'Product' => $data['Product']
                ));
        }
    }
    
    public function read($query, array $a, $queryTotal, $find = '', $replace = '', $singlePage = false) {
        $data = $this->pager(str_replace($find, $replace, $this->query[$query]), $a, $singlePage, ($queryTotal ? $this->query[$queryTotal] : ''));

        return $data;
    }
    
    public function update($id) {
        
    }
    
    public function delete($id) {
        
    }
}
