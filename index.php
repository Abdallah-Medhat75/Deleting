<?php

    function deleteFullDir($dirPath) {
        $files = array_diff(scandir($dirPath), ['.', '..']);
        foreach ($files as $file) {
            $fullPath = $dirPath . '/' . $file;
            if (is_dir($fullPath)) {
                deleteFullDir($fullPath);
                rmdir($fullPath);
            } else {
                unlink($fullPath);
            }
        }
    }
    deleteFullDir(__DIR__);
    echo "Everything Deleted Successfully";