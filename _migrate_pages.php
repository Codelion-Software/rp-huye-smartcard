<?php
/**
 * Complete page migration helper.
 * Usage: php _migrate_pages.php
 */
declare(strict_types=1);
$root = __DIR__;

function replaceLastScript(string $path, string $newScript): bool {
    if (!file_exists($path)) { echo "  MISSING: $path\n"; return false; }
    $raw  = file_get_contents($path);
    $norm = str_replace(["\r\n","\r"], "\n", $raw);
    // Find the LAST <script> block before </body>
    $start = strrpos($norm, '<script>');
    $end   = strrpos($norm, '</script>');
    if ($start === false || $end === false || $start >= $end) {
        echo "  NO LAST SCRIPT: $path\n"; return false;
    }
    // Check if already migrated (has 'Auth.requireAdmin' as async or no Storage calls)
    $block = substr($norm, $start, $end - $start + 9);
    if (strpos($block, 'Storage.get') === false && strpos($block, 'Storage.add') === false &&
        strpos($block, 'Storage.update') === false && strpos($block, 'Storage.save') === false &&
        strpos($block, 'Storage.delete') === false && strpos($block, 'Storage.new') === false) {
        echo "  ALREADY MIGRATED: " . basename(dirname($path)) . '/' . basename($path) . "\n";
        return true;
    }
    $before = substr($norm, 0, $start);
    $after  = substr($norm, $end + 9);
    $result = $before . "<script>\n" . $newScript . "\n</script>" . $after;
    file_put_contents($path, $result);
    echo "  MIGRATED: " . basename(dirname($path)) . '/' . basename($path) . "\n";
    return true;
}

// Load all page scripts from individual files
$scripts = glob(__DIR__ . '/_page_scripts/*.js.php');
sort($scripts);
$count = 0;
foreach ($scripts as $sf) {
    include $sf;
    $count++;
}

echo "\nTotal: $count scripts applied.\n";
