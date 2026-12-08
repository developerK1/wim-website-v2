

<?php

$dir = __DIR__;
$files = scandir($dir);

foreach ($files as $file) {
    if ($file === '.' || $file === '..') {
        continue;
    }

    $oldPath = $dir . DIRECTORY_SEPARATOR . $file;

    // Only rename files (skip directories)
    if (!is_file($oldPath)) {
        continue;
    }

    // Replace one or more whitespace characters with a hyphen
    $newFile = preg_replace('/\s+/', '-', $file);

    if ($newFile !== null && $newFile !== $file) {
        $newPath = $dir . DIRECTORY_SEPARATOR . $newFile;

        if (file_exists($newPath)) {
            echo "Skipped (target exists): $file -> $newFile\n";
            continue;
        }

        if (rename($oldPath, $newPath)) {
            echo "Renamed: $file -> $newFile\n";
        } else {
            echo "Failed to rename: $file\n";
        }
    }
}