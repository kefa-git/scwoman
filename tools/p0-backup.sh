#!/bin/sh
# =============================================================================
# [P0] 운영 서버에서 직접 실행하는 백업·환경 조사 스크립트 (POSIX sh — bash2·dash 호환)
#
# 설치 (로컬 Mac):   scp tools/p0-backup.sh scwoman-prod:p0-backup.sh     ← 홈 폴더에만 둔다
# 실행 (운영 서버 SSH 접속 후, 홈 폴더에서):
#   sh p0-backup.sh preflight            # 1) 도구·폴더·파일 수·용량 점검 (DB 비밀번호 불필요)
#   sh p0-backup.sh survey  <DB계정명>   # 2) PHP CLI·DB 환경/권한/테이블 조사 (Enter password: 1회)
#   sh p0-backup.sh backup  <DB계정명>   # 3) DB 전체·구조 덤프 + 소스·data 압축 (Enter password: 2회)
#   sh p0-backup.sh clean                # 5) 로컬로 내려받고 검증한 뒤 서버 임시 파일 삭제
#   (4) 내려받기·검증은 로컬에서: tools/p0-fetch.sh → tools/p0-verify.sh
#
# 규칙 (CLAUDE.md R6·R7 세부)
#   - dbconfig.php 를 읽지 않는다. DB 비밀번호는 mysql/mysqldump 의 -p 프롬프트에만 입력한다.
#     이 스크립트는 비밀번호를 변수·인자·파일로 다루지 않는다. DB 계정명만 인자로 받는다.
#   - DB 에는 SELECT/SHOW 만 실행한다 (행 수 집계용 세션 SET·PREPARE/EXECUTE 포함 — 데이터 변경 없음).
#   - 웹 루트(~/www)에는 아무것도 쓰지 않는다. 결과는 ~/p0_20261205/ 에만 쓴다.
#   - 덤프 잠금은 --lock-tables (A8 승인, RELOAD 권한 없음). 실패하면 자동 대체 없이 중지한다.
#   - 개인정보 파일(sywoman_full.sql.gz, data.tar.gz)은 만들기만 하고 내용을 출력하지 않는다.
# =============================================================================
set -u
umask 077

OUT="$HOME/p0_20261205"
WWW="$HOME/www"
DB_NAME="sywoman"
DUMP_LOCK="--lock-tables"   # A8 승인(2026-12-05). 변경 금지 (변경은 승인 사항)
LOG="$OUT/backup.log"

usage() { sed -n '2,11p' "$0" >&2; exit 1; }
# Cafe24 서버에는 tee·wc·sha256sum·openssl 이 없다 → printf·awk·find·php 로 대체
log()   { _m=$(printf "[%s] %s" "$(date "+%Y-%m-%d %H:%M:%S")" "$*"); printf "%s\n" "$_m" >&2; printf "%s\n" "$_m" >> "$LOG"; }
nlines() { awk "END{print NR}"; }                      # wc -l 대체
fsize()  { find "$1" -maxdepth 0 -printf "%s"; }      # wc -c 대체 (GNU find)
die()   { log "중지: $*"; exit 1; }

check_acct() {
  case "${1:-}" in
    ''|*[!A-Za-z0-9_]*) echo "DB 계정명을 인자로 주세요 (영문·숫자·_ 만)" >&2; usage ;;
  esac
}

prepare() {
  [ -d "$WWW" ] || { echo "~/www 가 없습니다. 운영 서버 홈 폴더에서 실행하세요." >&2; exit 1; }
  case "$OUT" in "$WWW"|"$WWW"/*) echo "출력 폴더가 웹 루트 안에 있음 — 중지" >&2; exit 1 ;; esac
  mkdir -p "$OUT" && chmod 700 "$OUT" || { echo "출력 폴더 생성 실패" >&2; exit 1; }
  touch "$LOG"; chmod 600 "$LOG"
}

# sha256: PHP CLI 의 hash_file (파일을 나눠 읽으므로 큰 파일도 메모리 문제 없음). 형식은 sha256sum 과 같다.
sha_files() {
  for f in "$@"; do
    h=$(php -r 'echo hash_file("sha256", $argv[1]);' "$f") || return 1
    [ ${#h} -eq 64 ] || return 1
    printf "%s  %s\n" "$h" "$f"
  done
}

# ---------------------------------------------------------------------------
# 1) preflight
# ---------------------------------------------------------------------------
cmd_preflight() {
  prepare
  m="$OUT/manifest.txt"
  log "preflight 시작"
  {
    echo "# manifest (경로·계정 정보 없음)"
    echo "CHECKED_AT=$(date '+%Y-%m-%d %H:%M:%S %Z')"
    echo "SHELL_NAME=$(basename "${SHELL:-unknown}")"
    for c in tar gzip awk sed grep cut head tr find du date cat mkdir chmod touch mv rm rmdir uname basename mysqldump mysql php; do
      if command -v "$c" >/dev/null 2>&1; then echo "TOOL_$c=OK"; else echo "TOOL_$c=MISSING"; fi
    done
    echo "TAR_VERSION=$(tar --version 2>/dev/null | head -1)"
    echo "MYSQLDUMP_VERSION=$(mysqldump --version 2>/dev/null)"
    [ -L "$WWW/data" ] && echo "DATA_IS_SYMLINK=YES" || echo "DATA_IS_SYMLINK=NO"
    [ -d "$WWW/data" ] && echo "DATA_DIR=OK" || echo "DATA_DIR=MISSING"
    cd "$WWW" || exit 1
    echo "SOURCE_FILES=$(find . -path ./data -prune -o ! -type d -print | nlines)"
    echo "DATA_FILES=$(find data ! -type d | nlines)"
    echo "WWW_KB=$(du -sk . 2>/dev/null | cut -f1)"
    echo "DATA_KB=$(du -sk data 2>/dev/null | cut -f1)"
    echo "UNREADABLE_SOURCE=$(find . -path ./data -prune -o ! -readable -print 2>/dev/null | nlines)"
    echo "UNREADABLE_DATA=$(find data ! -readable 2>/dev/null | nlines)"
    echo "HAS_COMMUNITY_JOB_01=$([ -f community/job_01.php ] && echo YES || echo NO)"
    echo "HAS_GUIDE_04_02=$([ -f guide/04_02.php ] && echo YES || echo NO)"
    echo "VER_LINE=$(grep -h "G5_GNUBOARD_VER'" config.php version.php 2>/dev/null | grep define | head -1)"
    echo "PHP_SHA256=$(php -r 'echo strlen(hash("sha256", "")) == 64 ? "OK" : "NG";' 2>/dev/null || echo NG)"
  } > "$m"
  chmod 600 "$m"
  cat "$m"
  grep -q '=MISSING' "$m" && log "경고: MISSING 항목이 있음 — 진행 전에 알려 주세요"
  tar --version 2>/dev/null | grep -q 'GNU tar' || log "경고: GNU tar 가 아님 — backup 의 --anchored 옵션이 동작하지 않을 수 있음. 알려 주세요"
  log "preflight 완료 → ~/p0_20261205/manifest.txt"
}

# ---------------------------------------------------------------------------
# 2) survey — SELECT/SHOW 만
# ---------------------------------------------------------------------------
SURVEY_SQL="SELECT '## variables' AS '#';
SHOW GLOBAL VARIABLES WHERE Variable_name IN ('version','version_comment','character_set_server','collation_server','character_set_database','collation_database','sql_mode','innodb_file_format','innodb_large_prefix','innodb_file_per_table','innodb_default_row_format','lower_case_table_names','max_allowed_packet','time_zone','system_time_zone','default_storage_engine','storage_engine');
SELECT '## grants' AS '#';
SHOW GRANTS;
SELECT '## schema_charset' AS '#';
SELECT default_character_set_name, default_collation_name FROM information_schema.schemata WHERE schema_name=DATABASE();
SELECT '## engine_count' AS '#';
SELECT engine, COUNT(*) AS cnt FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE' GROUP BY engine;
SELECT '## table_collation_count' AS '#';
SELECT table_collation, COUNT(*) AS cnt FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE' GROUP BY table_collation;
SELECT '## column_charset_count' AS '#';
SELECT character_set_name, collation_name, COUNT(*) AS cnt FROM information_schema.columns WHERE table_schema=DATABASE() AND character_set_name IS NOT NULL GROUP BY 1,2;
SELECT '## objects' AS '#';
SELECT 'views' AS kind, COUNT(*) AS cnt FROM information_schema.views WHERE table_schema=DATABASE() UNION ALL SELECT 'routines', COUNT(*) FROM information_schema.routines WHERE routine_schema=DATABASE() UNION ALL SELECT 'triggers', COUNT(*) FROM information_schema.triggers WHERE trigger_schema=DATABASE() UNION ALL SELECT 'events', COUNT(*) FROM information_schema.events WHERE event_schema=DATABASE();
SELECT '## tables' AS '#';
SELECT table_name, engine, row_format, table_collation, table_rows AS rows_estimate, data_length, index_length, auto_increment FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE' ORDER BY table_name;
SELECT '## exact_rows' AS '#';
SET SESSION group_concat_max_len=1000000;
SET @p0q=(SELECT GROUP_CONCAT(CONCAT('SELECT ''',table_name,''' AS table_name, COUNT(*) AS exact_rows FROM ',table_name) ORDER BY table_name SEPARATOR ' UNION ALL ') FROM information_schema.tables WHERE table_schema=DATABASE() AND table_type='BASE TABLE');
PREPARE p0s FROM @p0q;
EXECUTE p0s;
DEALLOCATE PREPARE p0s;
SELECT '## end' AS '#';"

cmd_survey() {
  check_acct "${1:-}"; acct="$1"
  prepare
  log "survey: PHP CLI 조사"
  p="$OUT/php_cli.txt"
  {
    echo "## php -v"; php -v 2>&1
    echo "## php -m"; php -m 2>&1
    echo "## ini (CLI 기준 — 웹 PHP 값과 다를 수 있음)"
    php -i 2>/dev/null | grep -E '^(memory_limit|upload_max_filesize|post_max_size|max_execution_time|max_input_vars|date.timezone|default_charset|short_open_tag|display_errors|error_reporting|log_errors|allow_url_fopen|file_uploads|session.gc_maxlifetime|output_buffering) =>'
    echo "## OS"; uname -sr
  } > "$p"

  log "survey: DB 조사 (SELECT/SHOW) — 아래 'Enter password:' 에 DB 비밀번호를 입력하세요"
  d="$OUT/db_env.txt"
  # GRANT 결과의 계정·호스트 부분은 파일에 쓰기 전에 지운다
  { mysql -u "$acct" -p --default-character-set=utf8 -B "$DB_NAME" -e "$SURVEY_SQL"; echo $? > "$OUT/.rc"; } \
    | sed -e '/^Grants for /d' -e 's/^\(GRANT .*\) TO .*$/\1/' > "$d"
  rc=$(cat "$OUT/.rc" 2>/dev/null || echo 99); rm -f "$OUT/.rc"
  [ "$rc" = 0 ] || die "DB 조사 실패 (rc=$rc) — 위 오류 메시지를 알려 주세요"
  grep -q '^## end$' "$d" || die "db_env.txt 가 끝까지 기록되지 않음"
  awk '/^## tables$/{f=1;next} /^## /{f=0} f && $0!="#"' "$d" > "$OUT/tables.tsv"
  awk '/^## exact_rows$/{f=1;next} /^## /{f=0} f && $0!="#"' "$d" > "$OUT/exact_rows.tsv"
  chmod 600 "$OUT"/*
  echo; sed -n '/^## variables$/,/^## schema_charset$/p' "$d" | grep -v '^#$'
  echo; sed -n '/^## engine_count$/,/^## table_collation_count$/p' "$d" | grep -v '^#$'
  if awk '/^## grants$/{f=1;next} /^## /{f=0} f' "$d" | grep -Eq 'ALL PRIVILEGES ON \*\.\*|RELOAD'; then
    log "권한: RELOAD 있음 (추정) — --lock-all-tables 사용 가능"
  else
    log "주의: RELOAD 권한이 보이지 않음 — backup 의 --lock-all-tables 가 실패할 가능성이 높음. backup 전에 알려 주세요."
  fi
  log "survey 완료 → php_cli.txt, db_env.txt, tables.tsv, exact_rows.tsv"
}

# ---------------------------------------------------------------------------
# 3) backup
# ---------------------------------------------------------------------------
cmd_backup() {
  check_acct "${1:-}"; acct="$1"
  prepare
  [ -f "$OUT/manifest.txt" ] || die "preflight 를 먼저 실행하세요"
  wk=$(grep '^WWW_KB=' "$OUT/manifest.txt" | cut -d= -f2)
  echo "" >&2
  echo "  ------------------------------------------------------------------" >&2
  echo "   DB 전체 덤프는 $DUMP_LOCK 로 실행합니다." >&2
  echo "   덤프하는 동안 사이트의 글쓰기 등이 잠시 대기합니다 → 이용이 적은 시간대에 실행하세요." >&2
  echo "   잠금 권한 오류가 나면 자동 대체 없이 중지합니다." >&2
  echo "   서버 홈에 웹 루트(약 ${wk:-?} KB)의 압축본 + DB 덤프가 임시로 생깁니다." >&2
  echo "   Cafe24 남은 용량이 충분한지 먼저 확인하세요." >&2
  echo "   'Enter password:' 는 두 번 나옵니다 (전체 덤프, 구조 덤프)." >&2
  echo "  ------------------------------------------------------------------" >&2
  printf '계속하려면 yes 입력: ' >&2; read -r ans
  [ "$ans" = "yes" ] || die "사용자 취소"

  # 3-1 DB 전체 덤프
  f="$OUT/sywoman_full.sql.gz"
  if [ -f "$f" ]; then log "건너뜀: sywoman_full.sql.gz 이미 있음"; else
    log "DB 전체 덤프 시작 ($DUMP_LOCK) — Enter password:"
    { mysqldump -u "$acct" -p --default-character-set=utf8 --routines --triggers --hex-blob $DUMP_LOCK "$DB_NAME"; echo $? > "$OUT/.rc"; } \
      | gzip -c > "$f.part"
    rc=$(cat "$OUT/.rc" 2>/dev/null || echo 99); rm -f "$OUT/.rc"
    if [ "$rc" != 0 ]; then
      rm -f "$f.part"
      die "DB 전체 덤프 실패 (rc=$rc). 잠금·권한 오류여도 자동 대체하지 않습니다. 위 오류 메시지를 그대로 알려 주세요."
    fi
    mv "$f.part" "$f"; log "DB 전체 덤프 완료 ($(fsize "$f") bytes)"
  fi

  # 3-2 DB 구조 덤프
  f="$OUT/sywoman_schema.sql"
  if [ -f "$f" ]; then log "건너뜀: sywoman_schema.sql 이미 있음"; else
    log "DB 구조 덤프 시작 (--no-data) — Enter password:"
    mysqldump -u "$acct" -p --default-character-set=utf8 --routines --triggers --no-data "$DB_NAME" > "$f.part"
    rc=$?
    [ "$rc" = 0 ] || { rm -f "$f.part"; die "DB 구조 덤프 실패 (rc=$rc) — 위 오류 메시지를 알려 주세요"; }
    mv "$f.part" "$f"; log "DB 구조 덤프 완료"
  fi

  # 3-3 소스 (data 제외, 최상위 www 없이)
  f="$OUT/source.tar.gz"
  if [ -f "$f" ]; then log "건너뜀: source.tar.gz 이미 있음"; else
    log "소스 압축 시작 (data 제외)"
    tar -C "$WWW" --anchored --exclude=./data -czf "$f.part" .
    rc=$?
    [ "$rc" = 0 ] || [ "$rc" = 1 ] || { rm -f "$f.part"; die "소스 압축 실패 (rc=$rc)"; }
    [ "$rc" = 1 ] && log "경고: tar rc=1 (읽는 중 파일 변경) — 파일 수 비교로 확인"
    mv "$f.part" "$f"; log "소스 압축 완료"
  fi

  # 3-4 data 전체
  f="$OUT/data.tar.gz"
  if [ -f "$f" ]; then log "건너뜀: data.tar.gz 이미 있음"; else
    log "data 압축 시작"
    tar -C "$WWW" -czf "$f.part" data
    rc=$?
    [ "$rc" = 0 ] || [ "$rc" = 1 ] || { rm -f "$f.part"; die "data 압축 실패 (rc=$rc)"; }
    [ "$rc" = 1 ] && log "경고: tar rc=1 (읽는 중 파일 변경) — 파일 수 비교로 확인"
    mv "$f.part" "$f"; log "data 압축 완료"
  fi

  # 3-5 서버 측 점검: gzip 무결성, 압축 항목 수 (이름은 출력하지 않음)
  for g in sywoman_full.sql.gz source.tar.gz data.tar.gz; do
    gzip -t "$OUT/$g" 2>/dev/null || die "$g gzip 무결성 실패"
  done
  {
    echo "SOURCE_TAR_ENTRIES=$(tar -tzf "$OUT/source.tar.gz" | grep -cv '/$')"
    echo "DATA_TAR_ENTRIES=$(tar -tzf "$OUT/data.tar.gz" | grep -cv '/$')"
  } > "$OUT/counts.txt"
  cat "$OUT/counts.txt"; grep -E '^(SOURCE|DATA)_FILES=' "$OUT/manifest.txt"

  # 3-6 SHA256SUMS (서버에서 계산 → 로컬에서 대조)
  cd "$OUT" || die "출력 폴더 이동 실패"
  list="sywoman_full.sql.gz sywoman_schema.sql source.tar.gz data.tar.gz manifest.txt counts.txt"
  for e in php_cli.txt db_env.txt tables.tsv exact_rows.tsv; do [ -f "$e" ] && list="$list $e"; done
  sha_files $list > SHA256SUMS || die "SHA256SUMS 생성 실패"
  chmod 600 "$OUT"/*
  log "backup 완료. 로컬에서 tools/p0-fetch.sh → tools/p0-verify.sh 실행 후, 서버에서 'sh p0-backup.sh clean'"
}

# ---------------------------------------------------------------------------
# 5) clean — 정해진 파일만 지우고 빈 폴더를 rmdir
# ---------------------------------------------------------------------------
cmd_clean() {
  [ -d "$OUT" ] || { echo "임시 폴더가 이미 없습니다."; exit 0; }
  printf '로컬 내려받기·검증(p0-verify.sh)이 끝났습니까? 서버 임시 파일을 지우려면 yes 입력: ' >&2
  read -r ans; [ "$ans" = "yes" ] || { echo "취소"; exit 1; }
  cd "$OUT" || exit 1
  rm -f sywoman_full.sql.gz sywoman_schema.sql source.tar.gz data.tar.gz \
        manifest.txt counts.txt php_cli.txt db_env.txt tables.tsv exact_rows.tsv SHA256SUMS backup.log \
        ./*.part .rc
  cd "$HOME" || exit 1
  rmdir "$OUT" || { echo "임시 폴더에 예상하지 않은 파일이 남아 있어 삭제하지 않았습니다. 알려 주세요." >&2; exit 1; }
  echo "서버 임시 폴더 삭제 완료."
  echo "스크립트 파일도 지우세요:  rm ~/p0-backup.sh"
}

case "${1:-}" in
  preflight) cmd_preflight ;;
  survey)    cmd_survey "${2:-}" ;;
  backup)    cmd_backup "${2:-}" ;;
  clean)     cmd_clean ;;
  *) usage ;;
esac
