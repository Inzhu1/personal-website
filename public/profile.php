<?php
require __DIR__ . '/auth.php';
$lang = lang();
if (!logged_in()) { header("Location: login.php?lang=$lang"); exit; }
$file = __DIR__ . '/private/content.php';
$c = (require (is_file($file) ? $file : __DIR__ . '/private/content.example.php'))[$lang];
$photos = array_map('basename', glob(__DIR__ . '/private/photos/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG}', GLOB_BRACE) ?: []);
page_top($lang, $c['title'], 'profile.php');
echo '<section><h1>' . e($c['title']) . '</h1><p class="quote">' . e($c['intro']) . '</p><div class="grid">';
foreach ($c['cards'] as [$h, $p]) echo '<article class="card"><h3>' . e($h) . '</h3><p>' . e($p) . '</p></article>';
echo '</div></section><section><h2>' . e($c['photos']) . '</h2>';
if ($photos) {
    echo '<div class="gallery">';
    foreach ($photos as $i => $name) echo '<img src="photo.php?f=' . rawurlencode($name) . '" alt="' . e($c['alt'] . ' ' . ($i + 1)) . '" loading="lazy">';
    echo '</div>';
} else echo '<p>' . e($c['nophotos']) . '</p>';
echo '</section><form method="post" action="logout.php?lang=' . $lang . '"><input type="hidden" name="csrf" value="' . csrf() . '"><button class="btn" type="submit">' . e($c['logout']) . '</button></form></main></body></html>';
