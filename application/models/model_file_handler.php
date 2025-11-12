<?php

/**
 * Class model File Handler
 * o Move uploaded file to a server directory
 * o Get file from directory
 * o Remove processed keywords from file
 * o Create file handler instance
 * o Delete empty file from server
 * 
 * @author Alex Kaydansky <kaydansky@gmail.com>
 * @package Keywords Rank
 * @version 1.0
 * @since 02/20/2017
 */
class ModelFileHandler {
    
    /**
     * Move uploaded source file to server directory
     * 
     * @access public
     * @param array $fileData User uploaded file
     * @return string File path
     * @throws Exception
     */
    public function moveFile($fileData, $path) {
        if (!is_uploaded_file($fileData['tmp_name'])) {
            throw new Exception('File ' . $fileData['tmp_name'] . ' has not been uploaded.');
        }
        
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }
        else {
            chmod($path, 0777);
        }

        $uploadfile = $path . '/' . str_replace(' ', '', basename($fileData['name']));

        if (move_uploaded_file($fileData['tmp_name'], $uploadfile)) {
            
            return $uploadfile;
        }
        else {
            chmod($path, 0755);
            throw new Exception('File has not been recorded.');
        }
        
        return false;
    }
    
    public function pickupFile($path, $fileName = '"Unknown"') {
        $scanDir = @scandir($path);
        
        if (!$scanDir) {
            throw new Exception($path . ' not found');
        }
        
        $dir = array_diff($scanDir, array('..', '.'));
        
        if (!count($dir)) {
            throw new Exception('No ' . $fileName . ' file found. Please upload new file.');
        }
        
        foreach ($dir as $file) {
            $filePath = $path . '/' . $file;
            
            if (!filesize($filePath)) {
                unlink($filePath);
            }
            else {
                return $filePath;
            }
        }
    }
    
    /**
     * Remove processed lines from source file
     * 
     * @access public
     * @param object $handle
     * @param string $file
     * @param integer $pointer
     * @return integer
     */
    public function reduceFile($handle, $file, $pointer) {
        $content = '';
        fseek($handle, $pointer);
        
        while (($buffer = fgets($handle, 4096)) !== false) {
            $content .= $buffer;
        }
        
        return file_put_contents($file, $content);
    }
    
    public function fileHandler($file) {        
        if (!file_exists($file)) {
            throw new Exception('File ' . $file . ' not found');
        }
        
        if (($handler = fopen($file, 'r')) === false) {
            throw new Exception('Unable to read file ' . $file);
        }
        
        return $handler;
    }
    
    /**
     * Delete file from server
     * 
     * @access public
     * @param string $file
     * @return void
     * @throws Exception
     */
    public function deleteFile($file) {
        if (!unlink($file)) {
            throw new Exception('Unable to delete file: ' . $file);
        }
    }
    
    public function remainingKeywords() {
        try {
            $keyWordsFile = $this->pickupFile(KEYWORDS_PATH, 'keywords');
            $handle = $this->fileHandler($keyWordsFile);
            $remainingKeywords = str_replace(PHP_EOL, ', ', fread($handle, 4096));
        }
        catch (Exception $ex) {
            $remainingKeywords = $ex->getMessage();
        }
        
        return $remainingKeywords;
    }
}
