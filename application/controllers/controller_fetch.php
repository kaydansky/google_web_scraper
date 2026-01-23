<?php

/**
 * Class controller Fetch
 * o Fetch from database
 * o Render view
 * o Handle search
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 05/21/2017
 * @extends ModelDatabase
 */

class ControllerFetch extends ModelDatabase {
    
    /**
     * No Data notice HTML template file
     * 
     * @access private
     * @var string
     */
    private $templateNoData = 'no_data.html';
    
    /**
     * Table row HTML template file
     * 
     * @access private
     * @var string
     */
    private $templateRow = 'row.html';
    
    /**
     * Table Keyword row HTML template file
     * 
     * @access private
     * @var string
     */
    private $templateRowKeyword = 'row_keyword.html';
    
    private $wrapper;
    private $query;
    private $queryTotal;
    private $queryDomainsMatched;
    private $queryProductMatched;
    private $singlePage;
    private $arrayPdo;
    private $find;
    private $replace;

    public $data;
    public $rows;
    public $searchString;
    public $keywordID;
    public $q;
    public $product;
    public $sort;
    public $field;
    public $domainsMatched;
    public $productMatched;


    /**
     * Class constructor
     * o Declare ModelMysql class instance
     * o Declare ModelWrapper class instance
     * 
     * @param resource $dbh
     * @param object $wrapper
     */
    public function __construct($dbh, $wrapper) {
        parent::__construct($dbh);
        $this->wrapper = $wrapper;
    }
    
    /**
     * Pull data from database
     * 
     * @access public
     * @uses Wrapper class
     * @return void
     */
    public function fetch($singlePage = false) {
        $this->singlePage = $singlePage;
        $this->find = array ('{FIELD}', '{SORT}');
        $this->replace = array($this->field ?: 't1.DateStamp', $this->sort ?: 'desc');
        $this->setupQueries();
        
        $q1 = $this->read($this->queryDomainsMatched, $this->arrayPdo, 0, $this->find, $this->replace, true);
        $this->domainsMatched = $q1[0]['DomainsMatched'];
        
        $q2 = $this->read($this->queryProductMatched, $this->arrayPdo, 0, $this->find, $this->replace, true);
        $this->productMatched = $q2[0]['ProductMatched'];
        
        $this->data = $this->read($this->query, $this->arrayPdo, $this->queryTotal, $this->find, $this->replace, $this->singlePage);
        
        if (!$this->data) {
            $this->rows = $this->wrapper->renderContent($this->templateNoData);
        }
    }
    
    public function renderView($data) {
        $KeywordID = 0;
        $isK = 0;
        $isId = 0;
        $count = 1;
        $rowSpan = array();

        $array = array_column($data, null, 'UrlID');
        $kwIds = array_column($data, 'KeywordID', 'UrlID');
        
        foreach ($kwIds as $k => $id) {
            if ($id == $isId) {
                $k = $isK;
                $count++;
            }
            else {
                $count = 1;
            }
            
            $rowSpan[$k][$id] = $count;
            $isId = $id;
            $isK = $k;
        }

        foreach ($array as $urlId => $item) {
            $KeywordRow = $item['KeywordID'] != $KeywordID ? $this->wrapper->renderContent(
                $this->templateRowKeyword, array(
                    '{RowSpan}' => $rowSpan[$urlId][$item['KeywordID']],
                    '{KeywordID}' => $item['KeywordID'], 
                    '{Keyword}' => $this->searchString ? Format::highlight($item['Keyword'], $this->searchString) : $item['Keyword']
                    )) : '';
                    
            $this->rows .= $this->wrapper->renderContent($this->templateRow, array(
                '{KeywordRow}' => $KeywordRow,
                '{Rank}' => $item['Rank'],
                '{UrlChecked}' => $this->searchString ? Format::highlight($item['UrlChecked'], $this->searchString) : $item['UrlChecked'],
                '{UrlFound}' => $this->searchString ? Format::highlight($item['UrlFound'], $this->searchString) : $item['UrlFound'],
                '{UrlFoundHref}' => $item['UrlFound'],
                '{Product}' => $item['Product'] == 1 ? 'YES' : 'NO',
                '{DateStamp}' => Format::mysqlDateToUsDate($item['DateStampInt']),
                '{BorderTopStyle}' => $item['KeywordID'] != $KeywordID ? ' style="border-top: solid 2px #808080 !important;"' : '',
                ));
            
            $KeywordID = $item['KeywordID'];
        }
    }
    
    private function setupQueries() {
        $this->arrayPdo = array(); // Initialize as empty array instead of null
        
        if ($this->keywordID) {
            if ($this->product) {
                $this->query = 16;
                $this->queryTotal = 17;
                $this->queryDomainsMatched = 18;
            }
            else {
                $this->query = 6;
                $this->queryTotal = 7;
                $this->queryDomainsMatched = 11;
            }
            
            $this->queryProductMatched = 14;
            $this->singlePage = true;
            $this->arrayPdo = array('KeywordID' => $this->keywordID);
        }
        elseif ($this->q) {
            if ($this->product) {
                $this->query = 19;
                $this->queryTotal = 20;
                $this->queryDomainsMatched = 21;
            }
            else {
                $this->query = 8;
                $this->queryTotal = 9;
                $this->queryDomainsMatched = 12;
            }

            $this->queryProductMatched = 15;
            $this->singlePage = false;
            $this->arrayPdo = array('src1' => "%$this->q%", 'src2' => "%$this->q%", 'src3' => "%$this->q%");
        }
        else {
            if ($this->product) {
                $this->query = 22;
                $this->queryTotal = 23;
                $this->queryDomainsMatched = 24;
            }
            else {
                $this->query = 4;
                $this->queryTotal = 5;
                $this->queryDomainsMatched = 10;
            }
            
            $this->queryProductMatched = 13;
        }
    }
}
