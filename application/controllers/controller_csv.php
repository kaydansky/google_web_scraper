<?php

/**
 * Class controller Csv
 * o Compile CSV file
 *
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 05/23/2017
 */

class ControllerCsv {

    public function compileCsv($data) {
        $header = array('Keyword', 'SERP Rank', 'URL Checked', 'Landing Page', 'Product', 'Date of Check');
        $fileCsv = FILES_PATH . '/' . 'Rank_' . date('m-d-Y_h_i_s', time()) . '.csv';

        if (!is_dir(FILES_PATH)) {
            mkdir(FILES_PATH, 0755, true);
        }
        else {
            chmod(FILES_PATH, 0755);
        }

        if (!$h = @fopen($fileCsv, 'w')) {
            throw new Exception('Failed creating CSV file "' . $fileCsv . '".');
        }

        fputcsv($h, $header);

        for ($i = 0; $i < count($data); $i++) {
            $row = array(
                $data[$i]['Keyword'],
                $data[$i]['Rank'],
                $data[$i]['UrlChecked'],
                $data[$i]['UrlFound'],
                $data[$i]['Product'] == 1 ? 'YES' : 'NO',
                Format::mysqlDateToUsDate($data[$i]['DateStampInt'])
            );

            fputcsv($h, $row);
        }

        fclose($h);

        return $fileCsv;
    }
}

