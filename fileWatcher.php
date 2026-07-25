<?php


 class FileWatcher {
    private string $filePath ;
    private int $lastFileMod;   
    private int $debounceTime =1; 

    public function __construct(string $filePath, $callback )
    {
        $this->filePath = $filePath;
        $this->lastFileMod = filemtime($filePath);
        $this->watcher($callback);
    }

    private function watcher(callable $cb) {
        while(true){
            clearstatcache();
            $currentMod = filemtime($this-> filePath);

            if($currentMod !== $this->lastFileMod){
                $this->lastFileMod = $currentMod;
                call_user_func($cb);
                
            }

            sleep($this->debounceTime);
        }

    }
 }
