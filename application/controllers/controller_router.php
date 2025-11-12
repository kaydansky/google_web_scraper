<?php

/**
 * Class controller Router
 * o Routes script regarding URI and HTTP request
 * o Dispatch methods
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 02/20/2017
 * @extends ModelMysql - PDO MySQL interface
 */
class Router extends ModelMysql 
{
    /**
     * Main HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateMain = 'index.html';
    
    /**
     * Message HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateMessage = 'message.html';
    
    /**
     * Home page HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateHome = 'home.html';
    
    /**
     * Rank page HTML template filename
     * 
     * @access public
     * @var string
     */
    public $templateRank = 'rank.html';
    
    private $templateHcp = 'header_col_product.html';
    private $templateHcps = 'header_col_product_selected.html';
    private $selectedMenu = '';

    /**
     * Class constructor
     * o Dispatch action depending on URI and HTTP request
     * o Include necessary models/controllers files
     * o Define default internal content
     * o Echo messages if any
     * o Establish datbase connection
     * 
     * @access public
     * @param void
     * @return void
     */
    public function __construct() {
        $dbh = $this->dbConnect();

        require_once(MODELS_PATH . 'model_wrapper.php');
        $wrapper = new ModelWrapper;

        $request = $this->parseUri();

        switch ($request[0]) {
            default:
                $this->selectedMenu = '{scraper}';
                require_once(MODELS_PATH . 'model_file_handler.php');
                $file = new ModelFileHandler();
                $remainingKeywords = $file->remainingKeywords();
                $content = $wrapper->renderContent($this->templateHome, array('{REMAINING_KEYWORDS}' => $remainingKeywords));
                break;
            case 'ajax_launch':
                require_once(CONTROLLERS_PATH . 'controller_scraper.php');
                new ControllerScraper($wrapper, $dbh);
                exit;
                break;
            case 'rank':
                $this->selectedMenu = '{rank}';
                require_once(MODELS_PATH . 'model_format.php');
                require_once(MODELS_PATH . 'model_database.php');
                require_once(CONTROLLERS_PATH . 'controller_fetch.php');

                $fetch = new ControllerFetch($dbh, $wrapper);
                $fetch->keywordID = isset($request[1]) ? urldecode($request[1]) : '';
                $fetch->q = trim(filter_input(INPUT_GET, 'q', FILTER_DEFAULT) ?? '');
                $fetch->searchString = isset($request[2]) ? urldecode($request[2]) : ($fetch->q ?: '');
                $fetch->product = filter_input(INPUT_GET, 'product', FILTER_SANITIZE_NUMBER_INT);
                $fetch->sort = trim(filter_input(INPUT_GET, 'sort', FILTER_DEFAULT) ?? '');
                $fetch->field = trim(filter_input(INPUT_GET, 'field', FILTER_DEFAULT) ?? '');
                
                if ($fetch->sort == 'asc') {
                    $sort = 'desc';
                    $sortSmbl = '&#9650;';
                }
                else {
                    $sort = 'asc';
                    $sortSmbl = '&#9660;';
                }
                
                $fetch->fetch();
                $fetch->renderView($fetch->data);
                $content = $wrapper->renderContent($this->templateRank, array(
                    '{DATA_ROWS}' => $fetch->rows,
                    '{TOTAL_PAGES}' => $fetch->totalPages ?: 1,
                    '{START_PAGE}' => $fetch->page,
                    '{SEARCH_DISPLAY}' => ($fetch->searchString || $fetch->keywordID) ? 'inline-block' : 'none',
                    '{SRC}' => $fetch->searchString,
                    '{TOTAL_RECORDS}' => $fetch->totalRecords,
                    '{DOMAINS_MATCHED}' => $fetch->domainsMatched,
                    '{PRODUCT_MATCHED}' => $fetch->productMatched,
                    '{HEADER_COL_PRODUCT}' => $wrapper->renderContent($fetch->product ? $this->templateHcps : $this->templateHcp),
                    '{SORT_DIRECTION}' => $sort,
                    '{DIRECTION_SMBL}' => $sortSmbl,
                    ));
                break;
            case 'ajax_search':
                require_once(MODELS_PATH . 'model_search.php');
                $search = new Model_Search($dbh);
                echo $search->search();
                exit;
                break;
            case 'download_csv':
                require_once(MODELS_PATH . 'model_format.php');
                require_once(MODELS_PATH . 'model_database.php');
                require_once(CONTROLLERS_PATH . 'controller_fetch.php');
                require_once(CONTROLLERS_PATH . 'controller_csv.php');
                $fetch = new ControllerFetch($dbh, $wrapper);
                $csv = new ControllerCsv();
                $getUrl = trim(filter_input(INPUT_GET, 'url', FILTER_DEFAULT) ?? '');
                $url = parse_url($getUrl);
                $fetch->keywordID = trim($url['path'], '/rank/');
                
                if (isset($url['query'])) {
                    $query = array();
                    parse_str($url['query'], $query);
                    $fetch->q = $query['q'];
                    $fetch->field = $query['field'];
                    $fetch->sort = $query['sort'];
                    $fetch->product = $query['product'];
                }
                
                $fetch->fetch(true);
                
                try {
                    $fileCsv = $csv->compileCsv($fetch->data);
                }
                catch (Exception $ex) {
                    echo $ex->getMessage();
                    exit;
                }
                
                Router::fileForceDownload($fileCsv, false);
                unlink($fileCsv);
                exit;
                break;
            case 'completed':
                header('location: /');
                exit;
                break;
        }

        $this->renderIndex($wrapper, $content);
    }

    /**
     * URI parser
     * 
     * @access private
     * @return boolean|array
     */
    private function parseUri() {
        $get = trim(filter_input(INPUT_GET, 'uri', FILTER_DEFAULT) ?? '');

        if (isset($get)) {
            $a = strval($get);
            return explode('/', $a);
        }

        return false;
    }
    
    /**
     * Compile main HTML template
     * 
     * @access public
     * @param object $wrapper
     * @param string $content
     * @return void
     */
    public function renderIndex($wrapper, $content) {   
        $wrapper->wrap($this->templateMain, array(
            '{CONTENT}' => $content,
            '{MESSAGE}' => $wrapper->renderMessage($this->templateMessage),
            $this->selectedMenu => 'selectedMenu'
            )
        );
    }
    
    static function fileForceDownload($file, $exit = true) {
        if (!file_exists($file)) {
            return false;
        }
        
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename(str_replace(array(',', ';', ' '), '_', $file)));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($file));
        
        $f = fopen($file, 'rb');
        
        if ($f) {
            while (!feof($f)) {
                print fread($f, 1024);
            }
            
            fclose($f);
        }
        
        if ($exit) {
            exit;
        }
    }
}
