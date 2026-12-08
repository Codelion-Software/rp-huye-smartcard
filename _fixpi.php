<?php
$path = __DIR__ . '/index.html';
$raw = file_get_contents($path);
echo "file size: " . strlen($raw) . "\n";
// Show bytes around 'pi.js'
$pos = strpos($raw, 'pi.js');
echo "pi.js at: $pos\n";
if ($pos !== false) {
    echo "surrounding bytes: " . bin2hex(substr($raw, $pos-20, 50)) . "\n";
    echo "text: " . addcslashes(substr($raw, $pos-20, 60), "\r\n\0") . "\n";
    // Replace carefully
    $raw = substr_replace($raw, 'api.js', $pos, strlen('pi.js'));
    file_put_contents($path, $raw);
    echo "replaced.\n";
}
// Confirm
echo (strpos(file_get_contents($path), 'pi.js') === false ? "confirmed: no pi.js\n" : "STILL HAS pi.js\n");
echo (strpos(file_get_contents($path), 'api.js') !== false ? "confirmed: has api.js\n" : "MISSING api.js\n");
