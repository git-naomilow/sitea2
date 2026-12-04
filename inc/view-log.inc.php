<?php
$logFile = 'log/' . PATH_LOG;
if (is_file($logFile)) {
    $lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo '<ol>';
    foreach ($lines as $line) {
        $parts = explode('|', $line);
        $dt = date('d-m-Y H:i:s', (int)($parts[0] ?? 0));
        $page = htmlspecialchars($parts[1] ?? '', ENT_QUOTES, 'UTF-8');
        $ref = htmlspecialchars($parts[2] ?? '', ENT_QUOTES, 'UTF-8');
        echo "<li>$dt<br>$page -> $ref</li>";
    }
    echo '</ol>';
}