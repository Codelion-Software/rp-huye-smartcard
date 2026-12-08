<?php
$path = __DIR__ . '/index.html';
$raw = file_get_contents($path);
// Find the \x07api.js or /\x07pi.js and replace the whole src attribute cleanly
$raw = preg_replace('/"js\/\x07?pi\.js"/', '"js/api.js"', $raw);
// Also clean any other embedded control chars from script srcs
$raw = preg_replace('/(src="js\/)[\x00-\x1F\x7F]+([^"]+")/', '$1$2', $raw);
file_put_contents($path, $raw);
// Confirm
$check = file_get_contents($path);
echo (strpos($check, 'pi.js') === false ? "confirmed: no pi.js\n" : "STILL HAS pi.js at " . strpos($check,'pi.js') . "\n");
echo (strpos($check, 'api.js') !== false ? "confirmed: has api.js\n" : "MISSING api.js\n");
// Show script src lines
preg_match_all('/<script src="[^"]+"/', $check, $m);
print_r($m[0]);
