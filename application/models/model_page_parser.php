<?php

/**
 * Class model Page Parser
 * o Parse html page
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 02/20/2017
 */
class ModelPageParser {
    
    /**
     * Create DOM object from HTML doc
     * Extract HTML elements using XPath expression
     *
     * @param {string} $html
     * @param {string} $XPathExpression
     * @return {object}
     */
    public function parseSerpHtml($html, $XPathExpression) {
        $dom = new domDocument;
        libxml_use_internal_errors(true);
        
        if (!$dom->loadHTML($html)) {
            throw new Exception('Load HTML from scraped string failure');
        }
        
        $dom->preserveWhiteSpace = false;
        $xpath = new DOMXPath($dom);
        
        $result = $xpath->evaluate($XPathExpression);
        
        if (!$result) {
            throw new Exception('Evaluate XPath expression failure');
        }
        
        return $result;
    }
}
