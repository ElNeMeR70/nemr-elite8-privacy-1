<?php
header('Content-Type: application/json; charset=UTF-8');
if (($_GET['k'] ?? '') !== 'a449c6a63b3ab8a36de67a9e') { http_response_code(403); echo json_encode(['ok'=>false]); exit; }
$parent = dirname(__DIR__);
$copied = [];
foreach (['hub.php', 'privacy.php'] as $topFn) {
    if (file_exists(__DIR__ . '/' . $topFn)) {
        copy(__DIR__ . '/' . $topFn, $parent . '/' . $topFn);
    }
}
foreach (scandir(__DIR__) as $entry) {
    if ($entry[0] === '.' || !is_dir(__DIR__ . '/' . $entry)) continue;
    $dst = $parent . '/' . $entry;
    if (!is_dir($dst)) mkdir($dst, 0755, true);
    foreach (['privacy.php', 'index.php', 'app_icon.png'] as $fn) {
        $s = __DIR__ . '/' . $entry . '/' . $fn;
        if (file_exists($s)) copy($s, $dst . '/' . $fn);
    }
    $copied[] = $entry;
}
echo json_encode(['ok' => true, 'privacy_root' => file_exists($parent . '/privacy.php'), 'count' => count($copied)]);
