#!/bin/bash
# [YMCA-UPGRADE] 2026-12-06 P2 A10 신규: P0 운영 DB 백업을 로컬 Docker MariaDB 10.11 에 반입하고 행 수를 대조한다
# - 사용법: tools/docker-import-db.sh <P0 백업 폴더>        (예: ../scwoman-backup/2026-12-05_P0)
#           tools/docker-import-db.sh --verify-only <P0 백업 폴더>
# - 로컬 전용. 운영 서버에는 접속하지 않는다 (R6). 운영 접속 정보를 쓰지 않는다 (R7)
# - DB 비밀번호는 컨테이너 안 환경변수(MARIADB_ROOT_PASSWORD)로만 쓰고 화면·로그에 출력하지 않는다
# - 반입 전 검사: 대상 DB가 비어 있어야 함, 덤프 구조 줄에 utf8mb4·uca1400 없음 (CLAUDE.md 3장 6번)
# - 결과: docker/logs/import_<시각>.log (Git 제외)
set -u
VERIFY_ONLY=0
[ "${1:-}" = "--verify-only" ] && { VERIFY_ONLY=1; shift; }
B="${1:?P0 백업 폴더를 지정하세요}"
C=scwoman_db
DB=sywoman
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
LOG="$ROOT/docker/logs/import_$(date +%Y%m%d_%H%M%S).log"
mkdir -p "$ROOT/docker/logs"
log(){ printf '%s %s\n' "$(date '+%F %T')" "$*" | tee -a "$LOG"; }
# [YMCA-UPGRADE] 2026-12-06 수정: -i 와 표준입력을 쓰면 행 수 대조 while 루프의 입력(exact_rows.tsv)을 먹어 1개만 비교됨 → -i 제거, </dev/null
q(){ docker exec "$C" sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" --default-character-set=utf8 -N -B "$0" -e "$1"' "$DB" "$1" </dev/null; }

[ -f "$B/sywoman_full.sql.gz" ] && [ -f "$B/exact_rows.tsv" ] || { log "FAIL 백업 파일 없음"; exit 1; }
docker exec "$C" true 2>/dev/null || { log "FAIL 컨테이너 $C 가 실행 중이 아님 (docker compose up -d db)"; exit 1; }

if [ $VERIFY_ONLY -eq 0 ]; then
  n=$(q "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$DB'")
  [ "$n" = "0" ] || { log "FAIL $DB 에 테이블 ${n}개가 이미 있음 — 덮어쓰지 않음"; exit 1; }
  bad=$(gzip -dc "$B/sywoman_full.sql.gz" | grep -vE '^INSERT INTO' | grep -cE 'utf8mb4|uca1400')
  [ "$bad" = "0" ] || { log "FAIL 덤프 구조 줄에 utf8mb4/uca1400 ${bad}줄"; exit 1; }
  log "반입 시작 (gzip $(du -h "$B/sywoman_full.sql.gz" | cut -f1))"
  t0=$(date +%s)
  gzip -dc "$B/sywoman_full.sql.gz" \
    | docker exec -i "$C" sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" --default-character-set=utf8 "$0"' "$DB" 2>>"$LOG"
  rc=${PIPESTATUS[1]}
  log "반입 종료 rc=$rc, $(( ($(date +%s)-t0)/60 ))분"
  [ "$rc" = "0" ] || { log "FAIL 반입 오류 (로그 확인)"; exit 1; }
fi

log "== 행 수 대조 (P0 exact_rows.tsv vs 로컬 COUNT(*))"
pass=0; fail=0
while IFS=$'\t' read -r t r; do
  [ "$t" = "table_name" ] && continue
  l=$(q "SELECT COUNT(*) FROM \`$t\`" 2>/dev/null || echo "없음")
  if [ "$l" = "$r" ]; then pass=$((pass+1)); else fail=$((fail+1)); log "DIFF $t 운영=$r 로컬=$l"; fi
done < "$B/exact_rows.tsv"
total=$(q "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$DB'")
eng=$(q "SELECT CONCAT(ENGINE,'=',COUNT(*)) FROM information_schema.TABLES WHERE TABLE_SCHEMA='$DB' GROUP BY ENGINE" | tr '\n' ' ')
log "테이블 ${total}개 (${eng}), 행 수 일치 ${pass} / 불일치 ${fail}"
[ "$fail" = "0" ] && log "PASS" || { log "FAIL"; exit 1; }
