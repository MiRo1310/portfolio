<?php
class FileReader {
    private $filePath;

    public function __construct($filePath) {
        $this->filePath = $filePath;
    }

    public function readFile() {
        if (file_exists($this->filePath)) {
            return file_get_contents($this->filePath);
        } else {
            return "Datei nicht gefunden.";
        }
    }
}
