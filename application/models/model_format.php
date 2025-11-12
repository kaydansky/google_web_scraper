<?php

/**
 * Class model Format
 * o Format date/time
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 05/21/2017
 */
class Format {
    
    static function mysqlDateToUsDate($date = '') {
        if (!$date) {
            return false;
        }
        
        return date('M d, Y | H:i:s', $date);
    }
    
    static function shorten($string, $length = 20)
    {
        if (strlen($string) > $length) {
            return substr($string, 0, $length) . '...';
        }

        return $string;
    }
    
    /**
     * Highlight search keyword
     * 
     * @access static
     * @param string $subject
     * @param string $string
     * @return string
     */
    static function highlight($subject, $string)
    {
        if (is_array($string)) {
            foreach ($string as $value) {
                $a[] = '<b style="background: peachpuff; color: black;">' . $value . '</b>';
            }
            
            return str_ireplace($string, $a, $subject);
        }
        
        return str_ireplace($string, '<b style="background: peachpuff; color: black;">' . $string . '</b>', $subject);
    }
}
