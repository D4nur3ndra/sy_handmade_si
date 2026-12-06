<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Bersihkan output buffer jika ada
while (ob_get_level()) {
    ob_end_clean();
}

try {
    define('LARAVEL_START', microtime(true));

    $baseDir = __DIR__; 
    if (file_exists(__DIR__ . '/vendor/autoload.php')) {
        $baseDir = __DIR__;
    } elseif (file_exists(__DIR__ . '/core/vendor/autoload.php')) {
        $baseDir = __DIR__ . '/core';
    } elseif (@file_exists(dirname(__DIR__) . '/vendor/autoload.php')) {
        $baseDir = dirname(__DIR__);
    }

    if (file_exists($maintenance = $baseDir . '/storage/framework/maintenance.php')) {
        require $maintenance;
    }

    require $baseDir . '/vendor/autoload.php';

    $app = require_once $baseDir . '/bootstrap/app.php';

    $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

    $response = $kernel->handle(
        $request = \Illuminate\Http\Request::capture()
    )->send();

    $kernel->terminate($request, $response);
} catch (\Throwable $e) {
    echo "<div style='font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif; padding:24px; background:#fff1f2; color:#881337; border:2px solid #f43f5e; border-radius:16px; margin:24px; max-width:900px; box-shadow:0 10px 25px rgba(0,0,0,0.1);'>";
    echo "<h2 style='margin-top:0; color:#be123c; font-size:20px; display:flex; align-items:center; gap:8px;'>⚠️ Error Terdeteksi di InfinityFree:</h2>";
    echo "<div style='background:#ffffff; padding:16px; border-radius:10px; border:1px solid #fecdd3; margin-bottom:16px;'>";
    echo "<strong style='color:#9f1239; display:block; font-size:14px; margin-bottom:4px;'>Pesan Error:</strong>";
    echo "<div style='font-size:15px; font-weight:600; color:#1e293b;'>" . htmlspecialchars($e->getMessage()) . "</div>";
    echo "</div>";
    echo "<p style='font-size:13px; color:#475569;'><strong>File:</strong> " . htmlspecialchars($e->getFile()) . " <br><strong>Baris:</strong> " . $e->getLine() . "</p>";
    echo "<details style='margin-top:16px;'><summary style='cursor:pointer; font-weight:bold; color:#be123c; font-size:13px;'>Lihat Detail Stack Trace</summary>";
    echo "<pre style='background:#0f172a; color:#f1f5f9; padding:16px; border-radius:10px; overflow-x:auto; margin-top:8px; font-size:11px; line-height:1.6;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre></details>";
    echo "</div>";
    exit;
}
