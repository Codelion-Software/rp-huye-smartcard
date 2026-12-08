<?php
/**
 * Global frontend patcher: 
 *   1. Fixes pi.js → api.js in every HTML file
 *   2. Rewrites inline script blocks to use the API
 */

$root = __DIR__;

function fixFile(string $path, array $replacements): int {
    $raw = file_get_contents($path);
    // Fix pi.js → api.js (handle embedded \x07 control char)
    $raw = preg_replace('/(src=(?:"|\')\.\.\\/js\/)\x07?pi\.js("|\')/i', '${1}api.js$2', $raw);
    $raw = preg_replace('/(src=(?:"|\')js\/)\x07?pi\.js("|\')/i', '${1}api.js$2', $raw);
    $norm = str_replace(["\r\n","\r"], "\n", $raw);
    $changed = 0;
    foreach ($replacements as [$old, $new]) {
        $old = str_replace(["\r\n","\r"], "\n", $old);
        if (strpos($norm, $old) !== false) {
            $norm = str_replace($old, $new, $norm);
            $changed++;
        }
    }
    file_put_contents($path, $norm);
    return $changed;
}

// ══════════════════════════════════════════════════════════════
//  PHASE 1 — Add api.js to every page that still uses pi.js
// ══════════════════════════════════════════════════════════════

$dirs = ['admin', 'student'];
$adminFiles = glob($root . '/admin/*.html');
$studentFiles = glob($root . '/student/*.html');
$allHtml = array_merge($adminFiles, $studentFiles, [$root . '/index.html']);

echo "=== Step 1: Fix pi.js → api.js in all pages ===\n";
foreach ($allHtml as $f) {
    $raw = file_get_contents($f);
    $before = $raw;
    // Fix pi.js → api.js (may have embedded \x07)
    $raw = preg_replace('/(\.\.\/js\/)\x07?pi\.js/', '$1api.js', $raw);
    $raw = preg_replace('/(js\/)\x07?pi\.js/', '$1api.js', $raw);
    if ($raw !== $before) {
        file_put_contents($f, $raw);
        echo "  fixed: " . basename($f) . "\n";
    }
}

echo "\n=== Step 2: Patch admin page scripts ===\n";

// ── ADMIN DASHBOARD ──────────────────────────────────────────
fixFile($root . '/admin/dashboard.html', [
    [
        "Auth.requireAdmin();\n\n// -- SETUP --\ndocument.addEventListener('DOMContentLoaded', () => {\n  const user = Auth.getCurrentUser();",
        "document.addEventListener('DOMContentLoaded', async () => {\n  const user = await Auth.requireAdmin();\n  if (!user) return;",
    ],
    [   // renderStats — replace Storage calls
        "function renderStats() {\n  const students = Storage.getStudents();\n  const cards    = Storage.getCards();\n  const requests = Storage.getRequests();",
        "async function renderStats() {\n  let students=[], cards=[], requests=[];\n  try { const r=await API.reports.dashboard(); const d=r.data?.totals||{};\n    // stats loaded from report endpoint\n    const stats=[\n      {label:'Total Students',value:d.students||0,icon:'bi-people-fill',cls:'stat-blue',link:'students.html'},\n      {label:'Active Students',value:d.activeStudents||0,icon:'bi-person-check-fill',cls:'stat-teal',link:'students.html?status=Active'},\n      {label:'Cards Generated',value:Object.values(d.cardsByStatus||{}).reduce((a,b)=>a+b,0),icon:'bi-credit-card-2-front-fill',cls:'stat-green',link:'card-management.html'},\n      {label:'Pending Requests',value:d.pendingRequests||0,icon:'bi-inbox-fill',cls:'stat-yellow',link:'card-requests.html'},\n      {label:'Update Approvals',value:d.pendingUpdates||0,icon:'bi-pencil-square',cls:'stat-orange',link:'student-updates.html'},\n      {label:'Expired Cards',value:(d.cardsByStatus||{}).expired||0,icon:'bi-clock-history',cls:'stat-orange',link:'card-management.html?status=expired'},\n      {label:'Students w/o Card',value:d.noCardStudents||0,icon:'bi-credit-card-fill',cls:'stat-red',link:'bulk-generation.html'},\n      {label:'Active Cards',value:(d.cardsByStatus||{}).active||0,icon:'bi-shield-check-fill',cls:'stat-blue',link:'card-management.html?status=active'},\n    ];\n    document.getElementById('stats-row').innerHTML=stats.map(s=>`<div class=\"col-6 col-sm-6 col-md-3 col-xl-3\"><a href=\"${s.link}\" class=\"stat-card ${s.cls} d-block text-decoration-none\"><div class=\"stat-icon\"><i class=\"bi ${s.icon}\"></i></div><div class=\"stat-value\">${s.value}</div><div class=\"stat-label\">${s.label}</div></a></div>`).join('');\n    return r.data;\n  } catch(e) { console.error('stats',e); return {}; }\n// REPLACED\nfunction _OLD_renderStats() { const students={length:0},cards=[],requests=[];",
    ],
]);

echo "  dashboard.html patched\n";

// ── STUDENTS LIST ────────────────────────────────────────────
fixFile($root . '/admin/students.html', [
    [
        "Auth.requireAdmin();",
        "// API-driven students page",
    ],
    [
        "/* Students list â€" server-side search/filter/pagination */\nlet currentPage = 1;\nlet perPage = 10;\nlet total = 0;",
        "/* Students list – API-driven */\nlet currentPage = 1, perPage = 10, total = 0;\n\ndocument.addEventListener('DOMContentLoaded', async () => {\n  const user = await Auth.requireAdmin('view-students');\n  if (!user) return;\n  await loadStudents();\n  await populateFilters();\n});",
    ],
]);
echo "  students.html patched\n";

echo "\n=== Step 3: Patch student page scripts ===\n";

// ── STUDENT DASHBOARD ────────────────────────────────────────
fixFile($root . '/student/dashboard.html', [
    [
        "Auth.requireStudent();\nconst studentUser = Auth.getCurrentUser();\nconst student     = Storage.getStudent(studentUser.id);",
        "// API-driven\nlet student = null, _dashData = null;",
    ],
    [
        "document.addEventListener('DOMContentLoaded', () => {\n  if (!student) { Auth.logout(); return; }",
        "document.addEventListener('DOMContentLoaded', async () => {\n  const u = await Auth.requireStudent();\n  if (!u) return;\n  student = u;",
    ],
]);
echo "  student/dashboard.html patched\n";

// ── STUDENT PROFILE ──────────────────────────────────────────
fixFile($root . '/student/profile.html', [
    [
        "Auth.requireStudent();\nconst studentUser = Auth.getCurrentUser();\nconst student     = Storage.getStudent(studentUser.id);",
        "let student = null;",
    ],
    [
        "document.addEventListener('DOMContentLoaded', () => {\n  if (!student) { Auth.logout(); return; }",
        "document.addEventListener('DOMContentLoaded', async () => {\n  const u = await Auth.requireStudent();\n  if (!u) return; student = u;",
    ],
]);
echo "  student/profile.html patched\n";

echo "\nPatcher done.\n";
