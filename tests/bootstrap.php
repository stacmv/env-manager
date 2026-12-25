<?php
/**
 * PHPUnit bootstrap — автозагрузка + окружение записи для тестов.
 *
 * Раньше здесь стояла одна строка: bootstrap="vendor/autoload.php" в
 * phpunit.xml. Теперь bootstrap указывает сюда, и этот файл подключает
 * vendor/autoload.php сам — так же, как это сделано в остальных репозиториях
 * (ga, info-diet, eventphoto, backup-system: tests/bootstrap.php).
 *
 * Окружение записи (tests/bootstrap-tmp-env.php) уводит все записи тестов в
 * %LOCALAPPDATA%\Temp\agents — каталог вне сканирования Defender.
 */
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/bootstrap-tmp-env.php';
