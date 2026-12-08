<?php
/**
 * Complete frontend migration:
 * 1. Fix pi.js → api.js in every HTML file  
 * 2. Write complete new script sections for each page
 */
declare(strict_types=1);
$root = __DIR__;
$changed = 0;

function w(string $path, string $old, string $new): bool {
    $raw = file_get_contents($path);
    $norm = str_replace(["\r\n", "\r"], "\n", $raw);
    $old  = str_replace(["\r\n", "\r"], "\n", $old);
    if (strpos($norm, $old) !== false) {
        $norm = str_replace($old, $new, $norm);
        file_put_contents($path, $norm);
        return true;
    }
    echo "  SKIP (not found): " . basename($path) . " :: " . substr($old,0,50) . "\n";
    return false;
}

// ══════════════════════════════════════════════════
// STEP 1: Fix pi.js → api.js in ALL HTML files
// ══════════════════════════════════════════════════
echo "=== Fix pi.js → api.js ===\n";
$files = array_merge(glob($root.'/admin/*.html'), glob($root.'/student/*.html'), [$root.'/index.html']);
foreach ($files as $f) {
    $raw = file_get_contents($f);
    // Handle the \x07 control char that's embedded before 'pi.js' in some files
    $new = preg_replace('/((?:\.\.\/)?js\/)[\x01-\x1f]?pi\.js/', '$1api.js', $raw);
    if ($new !== $raw) { file_put_contents($f, $new); echo "  fixed: ".basename($f)."\n"; $GLOBALS['changed']++; }
}

// ══════════════════════════════════════════════════
// STEP 2: Add api.js script tag where missing
// ══════════════════════════════════════════════════
echo "\n=== Ensure api.js is loaded ===\n";
foreach (array_merge(glob($root.'/admin/*.html'), glob($root.'/student/*.html')) as $f) {
    $raw = str_replace(["\r\n","\r"], "\n", file_get_contents($f));
    if (strpos($raw, 'api.js') === false) {
        // Add after config.js
        $new = str_replace(
            '<script src="../js/config.js"></script>',
            '<script src="../js/config.js"></script>'."\n".'<script src="../js/api.js"></script>',
            $raw
        );
        if ($new !== $raw) { file_put_contents($f, $new); echo "  added api.js: ".basename($f)."\n"; }
    }
}

// ══════════════════════════════════════════════════
// STEP 3: Page-by-page guard replacement
// Replace synchronous Auth.requireAdmin/Student() with async
// ══════════════════════════════════════════════════
echo "\n=== Replace page guards ===\n";

// Pattern used by all admin pages:
// Auth.requireAdmin();  <– at top of <script>
// We inject a DOMContentLoaded async wrapper and await Auth.requireAdmin()

$ADMIN_PAGES_GUARD = [
    'dashboard.html', 'students.html', 'add-student.html', 'student-details.html',
    'departments.html', 'add-department.html', 'programmes.html', 'add-programme.html',
    'academics.html', 'add-academic-year.html', 'add-level.html', 'add-intake.html',
    'activity-logs.html', 'notifications.html', 'compose-notification.html', 'reports.html',
    'card-management.html', 'bulk-generation.html', 'card-requests.html', 'card-info-requests.html',
    'student-updates.html', 'settings.html', 'qr-verification.html',
];

foreach ($ADMIN_PAGES_GUARD as $page) {
    $f = $root . '/admin/' . $page;
    if (!file_exists($f)) continue;
    $raw = str_replace(["\r\n","\r"], "\n", file_get_contents($f));
    // Find "Auth.requireAdmin();" at the start of an inline script block and wrap it
    if (strpos($raw, 'Auth.requireAdmin();') !== false && strpos($raw, 'await Auth.requireAdmin') === false) {
        $raw = str_replace(
            "Auth.requireAdmin();",
            "// Guard loaded asynchronously in DOMContentLoaded – see bottom of script",
            $raw
        );
        // Add async init wrapper before closing </script> (last one)
        $insertBefore = '</script>\n</body>';
        $initCode = "\n// ── API Auth Guard ──\ndocument.addEventListener('DOMContentLoaded', async () => {\n  const _user = await Auth.requireAdmin();\n  if (!_user) return;\n  if (typeof initPage === 'function') initPage(_user);\n});\n";
        // Don't double-add
        if (strpos($raw, 'API Auth Guard') === false) {
            // Insert before last </script>
            $pos = strrpos($raw, '</script>');
            if ($pos !== false) {
                $raw = substr($raw,0,$pos) . $initCode . '</script>' . substr($raw,$pos+9);
            }
        }
        file_put_contents($f, $raw);
        echo "  guard: $page\n";
        $GLOBALS['changed']++;
    }
}

// ══════════════════════════════════════════════════
// STEP 4: Student page guards
// ══════════════════════════════════════════════════
$STUDENT_GUARD_PATTERN = "Auth.requireStudent();\nconst studentUser = Auth.getCurrentUser();\nconst student     = Storage.getStudent(studentUser.id);";
$STUDENT_GUARD_PATTERN2 = "Auth.requireStudent();\nconst studentUser = Auth.getCurrentUser();\nconst student = Storage.getStudent(studentUser.id);";

foreach (glob($root.'/student/*.html') as $f) {
    $raw = str_replace(["\r\n","\r"], "\n", file_get_contents($f));
    if (strpos($raw, 'Auth.requireStudent()') === false) continue;
    if (strpos($raw, 'await Auth.requireStudent') !== false) continue;

    // Replace the guard lines
    foreach ([$STUDENT_GUARD_PATTERN, $STUDENT_GUARD_PATTERN2] as $pat) {
        if (strpos($raw, $pat) !== false) {
            $raw = str_replace($pat,
                "// Student page – loaded via API (see DOMContentLoaded guard)\nlet student = null;",
                $raw);
        }
    }
    // Add async init
    if (strpos($raw, 'API Student Guard') === false) {
        $pos = strrpos($raw, '</script>');
        if ($pos !== false) {
            $initCode = "\n// ── API Student Guard ──\ndocument.addEventListener('DOMContentLoaded', async function _apiGuard() {\n  document.removeEventListener('DOMContentLoaded', _apiGuard);\n  const _u = await Auth.requireStudent();\n  if (!_u) return;\n  student = _u;\n  if (typeof initPage === 'function') initPage(student);\n});\n";
            $raw = substr($raw,0,$pos) . $initCode . '</script>' . substr($raw,$pos+9);
            file_put_contents($f, $raw);
            echo "  student guard: " . basename($f) . "\n";
            $GLOBALS['changed']++;
        }
    }
}

echo "\n=== Migration summary ===\n";
echo "Files changed: {$GLOBALS['changed']}\n";
echo "\nNow run the deep page rewrites...\n";
