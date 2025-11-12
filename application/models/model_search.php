<?php
/**
 * Class model Search
 * o Process search for Keyword, Checked URL and Found URL matches
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 05/22/2017
 * @extends model ModelMysql
 */
class Model_Search extends ModelMysql {
    public $dbh;
    private $query;
    
    public function __construct($dbh) {
        $this->query = include QUERIES_PATH . 'queries_search.php';
        $this->dbh = $dbh;
    }
    
    public function search() {
        $src = trim(filter_input(INPUT_GET, 'query', FILTER_DEFAULT) ?? '');
        $a = array();
        $a['suggestions'][1000000] = array('value' => 'No results', 'data' => '');
        $KeywordID = 0;
        $UrlChecked = '';
        $UrlFound = '';
        $q = $this->issueQuery($this->query[1], array('src1' => "%$src%", 'src2' => "%$src%", 'src3' => "%$src%"));
        
        if ($q) {
            unset($a['suggestions'][1000000]);
            
            for ($i = 0; $i < count($q); $i++) {
                if (stripos($q[$i]['Keyword'], $src) !== false && $q[$i]['KeywordID'] != $KeywordID) {
                    $a['suggestions'][] = array('value' => $q[$i]['Keyword'] . '&nbsp;&nbsp;[<span class="green">keyword</span>]', 'data' => array($q[$i]['KeywordID'], urlencode($src)));
                }
                
                if (stripos($q[$i]['UrlChecked'], $src) !== false && $q[$i]['UrlChecked'] != $UrlChecked) {
                    $a['suggestions'][] = array('value' => $q[$i]['UrlChecked'], 'data' => array(0, urlencode($q[$i]['UrlChecked'])));
                }
                
                if (stripos($q[$i]['UrlFound'], $src) !== false && $q[$i]['UrlFound'] != $UrlFound) {
                    $a['suggestions'][] = array('value' => $q[$i]['UrlFound'], 'data' => array(0, urlencode($q[$i]['UrlFound'])));
                }
                
                $KeywordID = $q[$i]['KeywordID'];
                $UrlChecked = $q[$i]['UrlChecked'];
                $UrlFound = $q[$i]['UrlFound'];
            }
        }
        
        return json_encode($a);
    }
    
    private function issueQuery($sql, $data) {
        $q = $this->dbQuery($this->dbh, $sql, $data);
        
        if ($q['rows']) {
            return $q['data'];
        }
        
        return false;
    }
}
