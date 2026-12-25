# tmp-env.sh — окружение записи для тестов.
#
# ЗАЧЕМ. Тесты не должны писать в %LOCALAPPDATA%\Temp: этот каталог Defender
# сканирует в реальном времени, и каждая запись/чтение в нём — это работа
# антивируса (25-26.12.2026: прогон тестов поднимал Defender на ~1.5 ядра).
# Все записи тестов идут в DEV_TMP_DIR — %LOCALAPPDATA%\Temp\agents, который
# есть в исключениях Defender.
#
# Экспортируются TMPDIR/TMP/TEMP — их понимают ВСЕ рантаймы: bash (mktemp),
# PHP (sys_get_temp_dir), Python (tempfile), Node (os.tmpdir), PowerShell
# ($env:TEMP). Один набор переменных закрывает все языки.
#
# Путь берётся из paths.env (ключ DEV_TMP_DIR) — как уже сделано в taskrunner
# (scripts/lib-tmp.sh) и digests (tests/lib-tmp-base.sh). Переопределения:
# DEV_TMP_DIR (прямой путь), PATHS_ENV (путь к файлу).
#
# Подключение (в Makefile-рецепте или в раннере):
#   . tests/tmp-env.sh && vendor/bin/phpunit
set -u

_tmpev_paths_env="${PATHS_ENV:-/d/dev/.config/paths.env}"
_tmpev_dir="${DEV_TMP_DIR:-}"
if [ -z "$_tmpev_dir" ] && [ -r "$_tmpev_paths_env" ]; then
    _tmpev_dir="$(sed -n 's/^[[:space:]]*DEV_TMP_DIR[[:space:]]*=[[:space:]]*//p' "$_tmpev_paths_env" | tail -n1)"
    _tmpev_dir="${_tmpev_dir%\"}"; _tmpev_dir="${_tmpev_dir#\"}"
    _tmpev_dir="${_tmpev_dir%\'}"; _tmpev_dir="${_tmpev_dir#\'}"
fi
: "${_tmpev_dir:=${TMPDIR:-/tmp}}"
mkdir -p "$_tmpev_dir" 2>/dev/null || true

TMPDIR="$_tmpev_dir"
TMP="$_tmpev_dir"
TEMP="$_tmpev_dir"
export TMPDIR TMP TEMP

# Каталог, в который тестам положено писать. Наборы, которые проверяют
# изоляцию, сверяются с ним.
TEST_WRITE_ROOT="$TMPDIR"
export TEST_WRITE_ROOT
