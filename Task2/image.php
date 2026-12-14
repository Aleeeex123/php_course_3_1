<?php
session_start();

const LENGTH = 5;
const STEP = 40;
const SIZE_MIN = 18;
const SIZE_MAX = 30;
const ANGLE = 30;
const FONT = __DIR__ . '/fonts/COMIC.TTF';
const ALPHABET = 'abcdefghijklmnopqrstuvwxyz0123456789';

$code = '';
for ($i = 0; $i < LENGTH; $i++) {
    $code .= ALPHABET[random_int(0, strlen(ALPHABET) - 1)];
}
$_SESSION['captcha'] = $code;

$font = str_replace('\\', '/', FONT);
$img = imagecreatefromjpeg(__DIR__ . '/noise.jpg');
$color = imagecolorallocate($img, 0, 0, 0);
for ($i = 0; $i < LENGTH; $i++) {
    imagettftext($img, random_int(SIZE_MIN, SIZE_MAX), random_int(-ANGLE, ANGLE), 10 + $i * STEP, random_int(30, 38), $color, $font, $code[$i]);
}

header('Content-Type: image/png');
header('Cache-Control: no-store');
imagepng($img);