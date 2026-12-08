<?php
$root = __DIR__;
$dirs = ['admin','student'];
$files = [$root . '/index.html'];
foreach ($dirs as $d) foreach (glob("$root/$d/*.html") as $f) $files[] = $f;

$results = [];
foreach ($files as $f) {
    $content = file_get_contents($f);
    $hasStorage = preg_match('/Storage\.(get|set|save|add|update|delete|seed|reset|mark)/', $content);
    $hasOldAuth = strstr($content, "Auth.requireAdmin();\n") ? true : false;
    $hasApiCall = strpos($content, 'API.') !== false || strpos($content, 'Auth.requireAdmin') !== false;
    $hasPiJs    = preg_match('/js\/\x07?pi\.js/', $content);
    $results[] = [
        'file'       => str_replace($root.'/', '', $f),
        'storage'    => $hasStorage ? 'YES' : 'no',
        'oldAuth'    => $hasOldAuth ? 'YES' : 'no',
        'apiCall'    => $hasApiCall ? 'yes' : 'NO',
        'pi.js'      => $hasPiJs ? 'YES' : 'no',
    ];
}

printf("%-40s %-9s %-9s %-9s %-6s\n", 'File', 'Storage', 'OldAuth', 'ApiCall', 'pi.js');
printf("%s\n", str_repeat('-', 80));
foreach ($results as $r) {
    printf("%-40s %-9s %-9s %-9s %-6s\n", $r['file'], $r['storage'], $r['oldAuth'], $r['apiCall'], $r['pi.js']);
}

$storageCount = count(array_filter($results, fn($r) => $r['storage'] === 'YES'));
$noApiCount   = count(array_filter($results, fn($r) => $r['apiCall'] === 'NO'));
$piJsCount    = count(array_filter($results, fn($r) => $r['pi.js'] === 'YES'));
echo "\nFiles with Storage calls: $storageCount / " . count($results) . "\n";
echo "Files without any API calls: $noApiCount\n";
echo "Files with pi.js: $piJsCount\n";
