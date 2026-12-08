<?php
declare(strict_types=1);

/**
 * Wim Tombstones image converter
 *
 * Place this file directly inside assets/images/.
 * It scans:
 *   - files directly inside this directory
 *   - files directly inside each immediate subdirectory
 *
 * It does NOT scan deeper nested directories.
 *
 * Original JPG/JPEG/PNG files are never changed or deleted.
 * Each processed image is saved beside its original as WebP:
 *   example.jpg  -> example.webp
 *
 * Output dimensions: 300 x 400 pixels.
 * Images are proportionally centre-cropped (not stretched).
 *
 * Requirements: PHP GD extension with WebP support.
 *
 * SAFETY: Run locally or remove this script after use. Do not leave
 * an unrestricted file-processing script publicly accessible.
 */

const OUTPUT_WIDTH = 300;
const OUTPUT_HEIGHT = 400;
const WEBP_QUALITY = 82;

function report(string $message): void
{
    if (PHP_SAPI === 'cli') {
        echo $message . PHP_EOL;
    } else {
        echo htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "<br>\n";
        @ob_flush();
        flush();
    }
}

/**
 * Load a supported raster image using GD.
 */
function loadImage(string $path, string $extension)
{
    return match ($extension) {
        'jpg', 'jpeg' => @imagecreatefromjpeg($path),
        'png' => @imagecreatefrompng($path),
        default => false,
    };
}

/**
 * Crop proportionally from the centre and resize to exactly 300 x 400.
 */
function createWebpCopy(string $sourcePath, string $destinationPath, string $extension): bool
{
    $source = loadImage($sourcePath, $extension);

    if ($source === false) {
        return false;
    }

    $sourceWidth = imagesx($source);
    $sourceHeight = imagesy($source);

    if ($sourceWidth < 1 || $sourceHeight < 1) {
        imagedestroy($source);
        return false;
    }

    // Crop to the target 3:4 aspect ratio without stretching.
    $targetRatio = OUTPUT_WIDTH / OUTPUT_HEIGHT;
    $sourceRatio = $sourceWidth / $sourceHeight;

    if ($sourceRatio > $targetRatio) {
        $cropHeight = $sourceHeight;
        $cropWidth = (int) round($sourceHeight * $targetRatio);
        $sourceX = (int) floor(($sourceWidth - $cropWidth) / 2);
        $sourceY = 0;
    } else {
        $cropWidth = $sourceWidth;
        $cropHeight = (int) round($sourceWidth / $targetRatio);
        $sourceX = 0;
        $sourceY = (int) floor(($sourceHeight - $cropHeight) / 2);
    }

    $output = imagecreatetruecolor(OUTPUT_WIDTH, OUTPUT_HEIGHT);

    if ($output === false) {
        imagedestroy($source);
        return false;
    }

    // Preserve transparency for PNG sources.
    imagealphablending($output, false);
    imagesavealpha($output, true);
    $transparent = imagecolorallocatealpha($output, 0, 0, 0, 127);
    imagefill($output, 0, 0, $transparent);

    $resampled = imagecopyresampled(
        $output,
        $source,
        0,
        0,
        $sourceX,
        $sourceY,
        OUTPUT_WIDTH,
        OUTPUT_HEIGHT,
        $cropWidth,
        $cropHeight
    );

    $saved = $resampled && imagewebp($output, $destinationPath, WEBP_QUALITY);

    imagedestroy($source);
    imagedestroy($output);

    return $saved && is_file($destinationPath) && filesize($destinationPath) > 0;
}

$root = __DIR__;

if (!extension_loaded('gd')) {
    http_response_code(500);
    report('ERROR: PHP GD is not enabled. Enable/install the GD extension, then try again.');
    exit(1);
}

if (!function_exists('imagewebp')) {
    http_response_code(500);
    report('ERROR: This PHP GD installation does not support WebP output.');
    exit(1);
}

$directories = [$root];

// Include only immediate subdirectories of the root.
foreach (new DirectoryIterator($root) as $entry) {
    if ($entry->isDot() || !$entry->isDir() || $entry->isLink()) {
        continue;
    }

    $directories[] = $entry->getPathname();
}

$stats = [
    'found' => 0,
    'converted' => 0,
    'skipped_existing' => 0,
    'failed' => 0,
];

report('Starting image conversion.');
report('<h3>Image Converting to webp format scrip</h3>');
report('Root directory: ' . $root);
report('Target dimensions: ' . OUTPUT_WIDTH . ' x ' . OUTPUT_HEIGHT);
report('WebP quality: ' . WEBP_QUALITY);
report('Original files will not be modified.');
report('');

foreach ($directories as $directory) {
    report('Folder: ' . $directory);

    foreach (new DirectoryIterator($directory) as $file) {
        if ($file->isDot() || !$file->isFile() || $file->isLink()) {
            continue;
        }

        $extension = strtolower($file->getExtension());

        if (!in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
            continue;
        }

        $stats['found']++;

        $sourcePath = $file->getPathname();
        $destinationPath = $file->getPath() . DIRECTORY_SEPARATOR
            . $file->getBasename('.' . $file->getExtension()) . '.webp';

        report('  Processing: ' . $file->getFilename());

        // Never overwrite an existing WebP copy.
        if (is_file($destinationPath)) {
            $stats['skipped_existing']++;
            report('    SKIPPED: WebP copy already exists: ' . basename($destinationPath));
            continue;
        }

        if (createWebpCopy($sourcePath, $destinationPath, $extension)) {
            $stats['converted']++;
            report('    OK: Created ' . basename($destinationPath));
        } else {
            $stats['failed']++;
            // Remove a partial output if conversion failed.
            if (is_file($destinationPath)) {
                @unlink($destinationPath);
            }
            report('    FAILED: Could not convert this image.');
        }
    }

    report('');
}

report('========== SUMMARY ==========');
report('Images found: ' . $stats['found']);
report('Successfully converted: ' . $stats['converted']);
report('Skipped (WebP already exists): ' . $stats['skipped_existing']);
report('Failed: ' . $stats['failed']);
report('Finished. Original images were left untouched.');

if (PHP_SAPI !== 'cli') {
    echo '<p><strong>You can now close this page. Keep the original images as your backup.</strong></p>';
}
