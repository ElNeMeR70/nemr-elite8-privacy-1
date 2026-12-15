<?php
header('Content-Type: application/json; charset=UTF-8');
if (($_GET['k'] ?? '') !== '974dd09fe14ef638f881b2a3') { http_response_code(403); echo json_encode(['ok'=>false]); exit; }
$parent = dirname(__DIR__);
$copied = [];
if (file_exists(__DIR__ . '/hub.php')) {
    copy(__DIR__ . '/hub.php', $parent . '/hub.php');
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
echo json_encode(['ok' => true, 'hub' => file_exists($parent . '/hub.php'), 'count' => count($copied)]);
