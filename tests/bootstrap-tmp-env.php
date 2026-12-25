<?php
/**
 * Общая часть PHPUnit-bootstrap'ов: окружение записи для тестов.
 *
 * ЗАЧЕМ. Тесты не должны писать в %LOCALAPPDATA%\Temp: этот каталог Defender
 * сканирует в реальном времени, и каждая запись/чтение в нём — работа
 * антивируса (25-26.12.2026: прогон тестов поднимал Defender на ~1.5 ядра).
 * Все записи идут в DEV_TMP_DIR — %LOCALAPPDATA%\Temp\agents, который есть в
 * исключениях Defender. Путь берётся из paths.env (ключ DEV_TMP_DIR), как уже
 * сделано в taskrunner (scripts/lib-tmp.sh) и digests (tests/lib-tmp-base.sh).
 *
 * Рантаймы, которые здесь закрываются: PHP (sys_get_temp_dir читает TMP/TEMP/
 * TMPDIR), Python (tempfile), Node (os.tmpdir) — все наследуют переменные
 * окружения процесса, поэтому PHP-часть покрывает и дочерние процессы.
 *
 * Подключается из tests/bootstrap.php (phpunit.xml -> bootstrap).
 */
(function (): void {
    $dir = getenv("DEV_TMP_DIR") ?: "";
    if ($dir === "") {
        $pathsEnv = getenv("PATHS_ENV") ?: "D:/dev/.config/paths.env";
        if (is_readable($pathsEnv)) {
            foreach (file($pathsEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                if (preg_match('/^\s*DEV_TMP_DIR\s*=\s*(.+?)\s*$/', $line, $m)) {
                    $dir = trim($m[1], " \t\"'");
                }
            }
        }
    }
    if ($dir === "") {
        $dir = sys_get_temp_dir();
    }
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    foreach (["TMPDIR", "TMP", "TEMP"] as $var) {
        putenv($var . "=" . $dir);
        $_ENV[$var] = $dir;
        $_SERVER[$var] = $dir;
    }
    putenv("TEST_WRITE_ROOT=" . $dir);
    $_ENV["TEST_WRITE_ROOT"] = $dir;
    $_SERVER["TEST_WRITE_ROOT"] = $dir;
})();
