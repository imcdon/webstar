<?php

declare(strict_types=1);

$src = dirname(__DIR__) . '/assets/images/new-home-page.jpg';
if (!is_file($src)) {
    fwrite(STDERR, "missing: $src\n");
    exit(1);
}

if (!function_exists('imagecreatefromjpeg')) {
    fwrite(STDERR, "GD not available\n");
    exit(1);
}

$img = @imagecreatefromjpeg($src);
if ($img === false) {
    fwrite(STDERR, "jpeg load failed\n");
    exit(1);
}

$w = imagesx($img);
$h = imagesy($img);
$dir = dirname($src);

$maxW = 1920;
if ($w > $maxW) {
    $nw = $maxW;
    $nh = (int) round($h * ($maxW / $w));
    $dst = imagecreatetruecolor($nw, $nh);
    imagecopyresampled($dst, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imagewebp($dst, $dir . '/new-home-page.webp', 82);
    imagedestroy($dst);
} else {
    imagewebp($img, $dir . '/new-home-page.webp', 82);
}

$mobW = min(768, $w);
$mobH = (int) round($mobW * 9 / 16);
if ($mobH > $h) {
    $mobH = $h;
    $mobW = (int) round($h * 16 / 9);
    if ($mobW > $w) {
        $mobW = $w;
        $mobH = (int) round($w * 9 / 16);
    }
}
$sx = (int) max(0, ($w - $mobW) / 2);
$sy = (int) max(0, ($h - $mobH) / 2);
$mob = imagecreatetruecolor($mobW, $mobH);
imagecopy($mob, $img, 0, 0, $sx, $sy, $mobW, $mobH);
imagewebp($mob, $dir . '/new-home-page-768.webp', 80);
imagedestroy($mob);
imagedestroy($img);

echo "wrote new-home-page.webp and new-home-page-768.webp\n";