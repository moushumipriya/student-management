<?php
class FileManager {
    private $filename;

    public function __construct($filename) {
        $this->filename = $filename;
        if (!file_exists($this->filename)) {
            file_put_contents($this->filename, json_encode([]));
        }
    }

    public function read() {
        $json = file_get_contents($this->filename);
        return json_decode($json, true);
    }

    public function write($data) {
        file_put_contents($this->filename, json_encode($data, JSON_PRETTY_PRINT));
    }
}
?>
