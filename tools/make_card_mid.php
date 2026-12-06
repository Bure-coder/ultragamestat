<?php
/* Makes the medium card images used by the Codex tiles: DATA/CARD/{id}_mid.jpg (longest side 640 px).
   Run from the project root after adding card images:  php tools/make_card_mid.php
   Existing _mid files are kept; add --force to make them again. */

$force = in_array('--force', $argv ?? []);
$maxSide = 640;
$made = 0;

foreach (glob(__DIR__.'/../DATA/CARD/*.jpg') as $file) {
  if (!preg_match('/\/(\d+)\.jpg$/', $file, $m)) { continue; }       // only the full images (not _tn / _mid)
  $out = dirname($file).'/'.$m[1].'_mid.jpg';
  if (is_file($out) && !$force) { continue; }

  $src = imagecreatefromjpeg($file);
  [$w, $h] = [imagesx($src), imagesy($src)];
  $scale = min(1, $maxSide / max($w, $h));
  $dst = imagescale($src, max(1, (int)round($w * $scale)), max(1, (int)round($h * $scale)), IMG_BICUBIC);
  imageinterlace($dst, true);
  imagejpeg($dst, $out, 82);
  echo "made {$m[1]}_mid.jpg\n";
  $made++;
}
echo "$made image(s) made\n";
