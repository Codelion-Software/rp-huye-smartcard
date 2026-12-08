<?php
$path = __DIR__ . '/index.html';
$c = file_get_contents($path);
$c = str_replace("\r\n", "\n", $c);
// Fix pi.js → api.js
$c = str_replace(
    '<script src="js/pi.js"></script>',
    '<script src="js/api.js"></script>',
    $c
);
file_put_contents($path, $c);
echo file_exists($path) ? "done\n" : "fail\n";
// Confirm
preg_match_all('/script src="js\/[^"]+\.js"/', $c, $m);
print_r($m[0]);
