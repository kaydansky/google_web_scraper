<?php

/**
 * Class controller Scraper
 * o Get keywords from CSV file
 * o Query SE (Google)
 * o Find a keyword rating
 * o Record to database
 *
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 02/20/2017
 */

class ControllerScraper {

    private $se;
    private $page;
    private $db;
    private $wrapper;
    private $keywordsFile;
    private $domainsFile;
    private $numResults = 0;
    private $keywordsSourceFileName = 'KeywordsFile';
    private $domainsSourceFileName = 'DomainsFile';
    private $templateScraperStatus = 'scraper_status.html';
    private $templateMatch = 'match.html';
    private $templateMatchRow = 'match_row.html';

    public  $file;
    public  $domain;
    public  $addresses;

    public function __construct($wrapper, $dbh) {
        require_once(MODELS_PATH . 'model_file_handler.php');
        require_once(MODELS_PATH . 'model_se_query.php');
        require_once(MODELS_PATH . 'model_page_parser.php');
        require_once(MODELS_PATH . 'model_database.php');

        $this->file = new ModelFileHandler();
        $this->se = new ModelSeQuery();
        $this->page = new ModelPageParser();
        $this->db = new ModelDatabase($dbh);
        $this->wrapper = $wrapper;

        if (isset($_FILES[$this->keywordsSourceFileName])) {
            $this->fireMoveFile('keywordsFile', $this->keywordsSourceFileName, KEYWORDS_PATH);
        }
        else {
            $this->firePickupFile(KEYWORDS_PATH, 'keywordsFile');
        }

        if (isset($_FILES[$this->domainsSourceFileName])) {
            $this->fireMoveFile('domainsFile', $this->domainsSourceFileName, DOMAINS_PATH);
        }
        else {
            $this->firePickupFile(DOMAINS_PATH, 'domainsFile');
        }

        $this->getAddressList();

        try {
            $this->rotateKeywords();
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }
    }

    private function fireMoveFile($fileName, $sourceFileName, $path) {
        try {
            $this->$fileName = $this->file->moveFile($_FILES[$sourceFileName], $path);
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }
    }

    private function firePickupFile($path, $fileName) {
        try {
            $this->$fileName = $this->file->pickupFile($path, $fileName);
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }
    }

    /**
     * Parse keywords file by keyword
     *
     * @access public
     * @param string $file
     * @return array
     * @throws Exception
     */
    public function getAddressList() {
        $this->addresses = array();

        try {
            $handler = $this->file->fileHandler($this->domainsFile);
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }

        while (($line = fgetcsv($handler, 4096, ',')) !== false) {
            $this->addresses[] = $line[0];
        }

        fclose($handler);
    }

    /**
     * Process keywords keywords from file
     *
     * @access public
     * @param string $file
     * @return array
     * @throws Exception
     */
    private function rotateKeywords() {
        try {
            $handler = $this->file->fileHandler($this->keywordsFile);
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }

        $line = fgetcsv($handler, 4096, ',');

        if ($line === false) {
            throw new Exception('Reading keywords CSV failure');
        }

        try {
            $resultUrls = $this->seRequest($line[0]);
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }

        if (!$this->file->reduceFile($handler, $this->keywordsFile, ftell($handler))) {
            throw new Exception('No more keywords left. Upload keywords CSV file.');
        }

        fclose($handler);

        if (is_array($resultUrls)) {
            $rank = $this->fireGetRank($resultUrls);

            if (is_array($rank)) {
                $this->recordRank($rank, $line[0]);
                $rankTable = $this->compileRank($rank);
            }
            else {
                $rankTable = $rank;
            }
        }
        else {
            $rankTable = $resultUrls;
        }

        $remainingKeyWords = $this->file->remainingKeywords();

        echo json_encode(array(
            $remainingKeyWords,
            $this->wrapper->renderContent($this->templateScraperStatus, array(
                '{LAST_KEYWORD_CHECKED}' => $line[0],
                '{NUM_REMAINING}' => count(explode(', ', $remainingKeyWords)),
                '{NUM_RESULTS}' => $this->numResults
                )),
            $rankTable
            ));

        exit;
    }

    private function seRequest($keyword) {
        $tagVlaue = null;

        /**
         * @todo Uncomment the DO/WHILE loop to skip cUrl errors
         */
//        do {
//            $this->se->fireCurl($keyword);
//        }
//        while ($this->se->error !== false);

        /**
         * @todo Comment off the IF statement below for skip cUrl error mode
         */
        if (!$this->se->fireCurl($keyword)) {
            throw new Exception($this->se->error);
        }

        if ($this->se->output) {
            $nodes = $this->page->parseSerpHtml($this->se->output, $this->se->XPathExpression);
        }
        else {
            throw new Exception('Unknown cUrl error');
        }

        for ($i = 0; $i < $nodes->length; $i++) {
            /**
             * @todo Comment off 2 lines below for production
             */
            list($link) = explode('&sa=', $nodes->item($i)->nodeValue);
            $tagVlaue[] = substr($link, 7);
            //
            $tagVlaue[] = $nodes->item($i)->nodeValue;
        }

        return $tagVlaue;
    }

    private function fireGetRank($resultUrls) {
        try {
            $rank = $this->getRank($resultUrls);
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }

        return $rank;
    }

    private function compileRank(array $rank) {
        $rows = '';

        if (!count($rank)) {
            return false;
        }

        foreach ($rank as $v) {
            $rows .= $this->wrapper->renderContent(
                    $this->templateMatchRow, array(
                        '{RANK}' => $v['Rank'],
                        '{URL_CHECKED}' => $v['UrlChecked'],
                        '{URL_FOUND}' => $v['UrlFound'],
                        '{PRODUCT}' => ($v['Product'] == '1' ? 'YES' : 'NO')
                        ));
        }

        return $this->wrapper->renderContent($this->templateMatch, array('{ROWS}' => $rows));
    }

    /**
     * Parse SE output page
     * o Get site position on SE output page
     *
     * @param {string} $cites
     * @param {string} $domain
     * @return {mixed}
     */
    public function getRank($rawUrls) {
        $rank = array();

        if (!count($this->addresses)) {
            throw new Exception('URLs list not found');
        }

        $urls = array_filter($rawUrls, array($this, 'isValidDomain'));

        foreach ($this->addresses as $address) {
            $this->domain = parse_url($address);

            if (isset($this->domain['host'])) {
                $match = preg_grep('/' . $this->domain['host'] . '/', $urls);
                $rank += $this->gatherRank($match, $address, (isset($this->domain['path']) ? $this->domain['path'] : ''));
            }

//            print_r($match);
//            echo '<br><br>';
//            print_r($urls);
//            echo '<br><br>';
//            print_r($rawUrls);
//            exit;
        }

        $this->numResults = count($urls);

        if (!count($rank)) {
            return 'NO MATCH FOUND';
        }

        ksort($rank);

        return $rank;
    }

    private function gatherRank(array $match, $address, $path) {
        $rank = array();

        if (count($match)) {
            foreach ($match as $key => $value) {
                $rank[$key]['Rank'] = $key + 1;
                $rank[$key]['UrlChecked'] = $address;
                $rank[$key]['UrlFound'] = $this->huskUrl($value);
                $rank[$key]['Product'] = $path ? $this->checkProduct($path, $value) : 0;
            }
        }

        return $rank;
    }

    private function huskUrl($url) {
        $d = 'http';
        $patterns = array(
            '/&rct=.*/', 
            '/&frm=.&/',
            );
        
        $a = explode($d, $url);

        if (!count($a)) {
            return $url;
        }

        foreach ($a as $v) {
            if (strpos($v, $this->domain['host']) !== false) {
               $url = $d . $v;
               break;
            }
        }
        
        $cleanUrl = preg_replace($patterns, '', $url);
        
        return $cleanUrl;
    }

    private function checkProduct($path, $url) {
        return preg_match('/' . str_replace(array('.', '/', '*'), array('\.', '\/', '.*'), $path) . '/', $url);
    }

    public function isValidDomain($url) {
        $a = parse_url($url);

        if (isset($a['host'])) {
            return true;
        }

        return false;
    }

    public function recordRank(array $rank, $keyword) {
        try {
            $this->db->create($rank, $keyword);
        }
        catch (Exception $ex) {
            $_SESSION['message'] = $ex->getMessage();
            echo json_encode(array('end'));
            exit;
        }
    }
}
