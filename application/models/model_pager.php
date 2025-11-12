<?php

/**
 * Class model Pager
 * o Get paginated data list
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 02/20/2017
 */
class Pager extends ModelMysql
{   
    /**
     * Default records per page number
     * 
     * @access public
     * @var integer
     */
    public $recordsPage = 20;
    
    private $uriVarName = 'page';


    /**
     * Get data from database
     * o Get total records number
     * o Get number of pages
     * o Get records for one page
     * 
     * @access public
     * @param string $query
     * @param array $a
     * @param boolean $singlePage
     * @param string $queryTotal
     * @param string $uriVarName
     * @return array
     */
    public function pager($query, array $a = [], $singlePage = false, $queryTotal = '') {
        $q['data'] = array();
        $page = filter_input(INPUT_GET, $this->uriVarName, FILTER_SANITIZE_NUMBER_INT);
        $this->page = $page ?: 1;
        $limit = $singlePage ? '' : ' LIMIT ' . (($this->page - 1) * $this->recordsPage) . ', ' . $this->recordsPage;
        
        if ($queryTotal) {
            $this->dbQuery($this->dbh, $queryTotal, $a);            
            $this->getTotals();
            $q = $this->dbQuery($this->dbh, $query . $limit, $a);
        }
        else {
            $q = $this->dbQuery($this->dbh, $query . $limit, $a);
            $this->getTotals();
        }

        if (!count($q['data']) && $this->totalRecords) {
            $limit = ' LIMIT ' . ($this->totalRecords - $this->recordsPage) . ', ' . $this->recordsPage;
            $q = $this->dbQuery($this->dbh, $query . $limit, $a);
            $this->page = $this->totalPages;
        }
        
        return $q['data'];
    }
    
    public function getTotals() {
        $n = $this->dbQuery($this->dbh, 'SELECT FOUND_ROWS() AS total');
        $this->totalRecords = $n['data'][0]['total'];
        $this->totalPages = ceil($this->totalRecords / $this->recordsPage);
    }
}
