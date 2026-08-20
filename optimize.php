<?php
// optimize.php

function optimize_images($directory) {
    if (!is_dir($directory)) {
        echo "Directory not found: $directory\n";
        return;
    }

    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $ext = strtolower($file->getExtension());
            $filepath = $file->getPathname();
            
            if (in_array($ext, ['jpg', 'jpeg'])) {
                try {
                    $img = @imagecreatefromjpeg($filepath);
                    if (!$img) {
                        echo "Failed to load image: $filepath\n";
                        continue;
                    }
                    $resized = resize_image($img, imagesx($img), imagesy($img), 1920, 1920);
                    imagejpeg($resized, $filepath, 65);
                    imagedestroy($img);
                    imagedestroy($resized);
                    echo "Optimized $filepath\n";
                } catch (Exception $e) {
                    echo "Failed to optimize $filepath: " . $e->getMessage() . "\n";
                }
            } elseif ($ext === 'png') {
                try {
                    $img = @imagecreatefrompng($filepath);
                    if (!$img) {
                        echo "Failed to load image: $filepath\n";
                        continue;
                    }
                    $resized = resize_image($img, imagesx($img), imagesy($img), 1920, 1920);
                    
                    // Preserve transparency
                    imagealphablending($resized, false);
                    imagesavealpha($resized, true);
                    
                    imagepng($resized, $filepath, 9);
                    imagedestroy($img);
                    imagedestroy($resized);
                    echo "Optimized $filepath\n";
                } catch (Exception $e) {
                    echo "Failed to optimize $filepath: " . $e->getMessage() . "\n";
                }
            }
        }
    }
}

function resize_image($src, $w, $h, $max_width, $max_height) {
    if ($w <= $max_width && $h <= $max_height) {
        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopy($dst, $src, 0, 0, 0, 0, $w, $h);
        return $dst;
    }
    
    $ratio = min($max_width / $w, $max_height / $h);
    $new_w = (int)round($w * $ratio);
    $new_h = (int)round($h * $ratio);
    
    $dst = imagecreatetruecolor($new_w, $new_h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_w, $new_h, $w, $h);
    return $dst;
}

function gzip_files($directory) {
    if (!is_dir($directory)) {
        return;
    }

    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
    foreach ($iterator as $file) {
        if ($file->isFile()) {
            $ext = strtolower($file->getExtension());
            if (in_array($ext, ['html', 'css', 'js'])) {
                $filepath = $file->getPathname();
                $content = file_get_contents($filepath);
                $gz_content = gzencode($content, 9);
                file_put_contents($filepath . '.gz', $gz_content);
                echo "Gzipped $filepath\n";
            }
        }
    }
}

$target_dir = "c:/Users/3bd33/Downloads/publication-93a1b5";
optimize_images($target_dir);
gzip_files($target_dir);
?>
