<?php
header('Content-Type: application/json; charset=UTF-8');
if (($_GET['k'] ?? '') !== '19de2adc1b69b35e3baf1592') { http_response_code(403); echo json_encode(['ok'=>false]); exit; }
$parent = dirname(__DIR__);
$copied = [];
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
echo json_encode(['ok' => true, 'count' => count($copied), 'folders' => $copied]);
