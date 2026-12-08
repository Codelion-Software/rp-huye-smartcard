<?php
$path = __DIR__ . '/index.html';
$raw = file_get_contents($path);
$pos = strpos($raw, 'pi.js');
echo "pi.js context: " . addcslashes(substr($raw, max(0,$pos-30), 70), "\r\n\x00-\x1f\x7f") . "\n";
// Remove the orphaned reference entirely since it's just text now, not in a script tag
// The \x07api.js tag already has the right src. The pi.js at pos 19793 is in-tag: check
$before = substr($raw, $pos-15, 15);
echo "before pi.js: " . bin2hex($before) . "\n";
echo "in src attr: " . (strpos($before, 'src=') !== false ? 'YES' : 'NO') . "\n";
