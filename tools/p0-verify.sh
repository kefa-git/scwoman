#!/bin/bash
# =============================================================================
# [P0] 백업 검증 — 로컬에서만 실행. 개인정보 파일은 열지 않는다.
#   sywoman_full.sql.gz / data.tar.gz : 존재·크기·sha256·gzip 무결성,
#                                       data.tar.gz 는 항목 수만 셈 (Q14 승인, 파일명 출력 안 함)
#
# 사용법: tools/p0-verify.sh [백업폴더]
#   기본 백업폴더: ~/Projects/scwoman-backup/2026-12-05_P0
# 종료 코드: 0 = 모두 PASS(WARN 허용) / 1 = FAIL 있음 / 3 = 그누보드 버전 불일치(즉시 보고·중지)
# 결과는 화면과 <백업폴더>/verify_result.txt 에 남는다.
# =============================================================================
set -u
set -o pipefail

BACKUP_DATE="${BACKUP_DATE:-2026-12-05}"
DIR="${1:-${BACKUP_DIR:-/Volumes/Data/Project/오승환/순천/scwoman_2026/scwoman-backup/${BACKUP_DATE}_P0}}"
EXPECT_VER="5.6.15"
EXPECT_TABLES=71; EXPECT_INNODB=64; EXPECT_MYISAM=7
EXPECT_MYISAM_LIST="g5_write_bbs2 g5_write_bodo g5_write_data g5_write_free g5_write_gd g5_write_job g5_write_notice"

cd "$DIR" 2>/dev/null || { echo "백업 폴더 없음: $DIR" >&2; exit 1; }
OUT="$DIR/verify_result.txt"
umask 077
TMPD=$(mktemp -d) || exit 1
trap 'rm -rf "$TMPD"' EXIT
: > "$OUT"

NPASS=0; NFAIL=0; NWARN=0; VER_STOP=0
r() { # r <PASS|FAIL|WARN|INFO> <항목> <내용>
  case "$1" in PASS) NPASS=$((NPASS+1));; FAIL) NFAIL=$((NFAIL+1));; WARN) NWARN=$((NWARN+1));; esac
  printf '| %-4s | %s | %s |\n' "$1" "$2" "$3" | tee -a "$OUT"
}
num() { tr -dc '0-9' ; }
mval() { grep "^$1=" manifest.txt 2>/dev/null | head -1 | cut -d= -f2- ; }

{ echo "# P0 백업 검증 결과 — $(date '+%Y-%m-%d %H:%M:%S')"; echo; echo "| 결과 | 항목 | 내용 |"; echo "|---|---|---|"; } | tee -a "$OUT"

# 1. 파일 존재·크기 -----------------------------------------------------------
for f in source.tar.gz data.tar.gz sywoman_full.sql.gz sywoman_schema.sql SHA256SUMS \
         manifest.txt counts.txt php_cli.txt db_env.txt tables.tsv exact_rows.tsv; do
  if [ -s "$f" ]; then r PASS "파일 존재" "$f ($(wc -c < "$f" | tr -d ' ') bytes)"
  else r FAIL "파일 존재" "$f 없음 또는 0 bytes"; fi
done

# 2. 체크섬 --------------------------------------------------------------------
if [ -f SHA256SUMS ]; then
  if shasum -a 256 -c SHA256SUMS > "$TMPD/sha" 2>&1; then
    r PASS "SHA256SUMS" "$(grep -c ': OK$' "$TMPD/sha")개 일치"
  else
    r FAIL "SHA256SUMS" "불일치: $(grep -v ': OK$' "$TMPD/sha" | tr '\n' ' ')"
  fi
  rm -f "$TMPD/sha"
fi
# SHA256SUMS 는 서버에서 계산한 값이다 → 위 대조가 곧 서버↔로컬 대조
for f in sywoman_full.sql.gz sywoman_schema.sql source.tar.gz data.tar.gz; do
  grep -q "  $f\$" SHA256SUMS 2>/dev/null && r PASS "SHA256SUMS 포함" "$f" || r FAIL "SHA256SUMS 포함" "$f 항목 없음"
done
# 서버에서 센 압축 항목 수(counts.txt)와 서버 파일 수(manifest.txt) 비교
ST=$(grep '^SOURCE_TAR_ENTRIES=' counts.txt 2>/dev/null | cut -d= -f2 | tr -dc '0-9')
DT=$(grep '^DATA_TAR_ENTRIES=' counts.txt 2>/dev/null | cut -d= -f2 | tr -dc '0-9')
SF=$(grep '^SOURCE_FILES=' manifest.txt 2>/dev/null | cut -d= -f2 | tr -dc '0-9')
DF=$(grep '^DATA_FILES=' manifest.txt 2>/dev/null | cut -d= -f2 | tr -dc '0-9')
[ -n "$ST" ] && [ "$ST" = "$SF" ] && r PASS "서버 압축 항목 수 (source)" "$ST = 서버 파일 $SF" || r WARN "서버 압축 항목 수 (source)" "압축 ${ST:-?} / 서버 파일 ${SF:-?} (preflight 이후 변경 가능)"
[ -n "$DT" ] && [ "$DT" = "$DF" ] && r PASS "서버 압축 항목 수 (data)" "$DT = 서버 파일 $DF" || r WARN "서버 압축 항목 수 (data)" "압축 ${DT:-?} / 서버 파일 ${DF:-?} (세션·캐시 변동 가능)"

# 3. gzip 무결성 (내용 출력 없음) ---------------------------------------------
for f in source.tar.gz data.tar.gz sywoman_full.sql.gz; do
  if gzip -t "$f" 2>/dev/null; then r PASS "gzip 무결성" "$f"; else r FAIL "gzip 무결성" "$f 손상"; fi
done

# 4. source/ 구조 ---------------------------------------------------------------
if [ -d source ]; then
  [ -e source/www ]  && r FAIL "source 구조" "source/www 가 있음 (한 겹 더 있음)" || r PASS "source 구조" "www 한 겹 없음"
  [ -e source/data ] && r FAIL "source 구조" "source/data 가 있음"              || r PASS "source 구조" "data 없음"
  for f in index.php common.php config.php; do
    [ -f "source/$f" ] && r PASS "source 구조" "최상위 $f 있음" || r FAIL "source 구조" "최상위 $f 없음"
  done
else
  r FAIL "source 구조" "source/ 폴더 없음 (tools/p0-fetch.sh 필요)"
fi

# 5. 그누보드 버전 (5.6.x 는 config.php 가 version.php 를 include 하는 구조일 수 있음) -----
ver_from() { grep -h "define *( *'G5_GNUBOARD_VER'" "$1" 2>/dev/null | head -1 | sed -E "s/.*G5_GNUBOARD_VER' *, *'([^']+)'.*/\1/"; }
VER=""; VSRC=""
for f in source/config.php source/version.php; do
  v=$(ver_from "$f"); if [ -n "$v" ]; then VER="$v"; VSRC="${f#source/}"; break; fi
done
if [ -z "$VER" ]; then r FAIL "G5_GNUBOARD_VER" "config.php·version.php 에서 찾지 못함"; VER_STOP=1
elif [ "$VER" = "$EXPECT_VER" ]; then r PASS "G5_GNUBOARD_VER" "$VER ($VSRC)"
else r FAIL "G5_GNUBOARD_VER" "$VER ($VSRC) — 기대값 $EXPECT_VER 아님 → 즉시 보고·중지"; VER_STOP=1; fi

# 6. 센터 고유 페이지 ------------------------------------------------------------
for f in community/job_01.php guide/04_02.php; do
  [ -f "source/$f" ] && r PASS "고유 페이지" "$f 있음" || r FAIL "고유 페이지" "$f 없음"
done

# 7. 파일 수 비교 ----------------------------------------------------------------
SV=$(mval SOURCE_FILES | num); DV=$(mval DATA_FILES | num)
if [ -d source ] && [ -n "$SV" ]; then
  # .DS_Store(Finder 가 만든 파일)는 세지 않는다
  LC=$(find source ! -type d ! -name .DS_Store | wc -l | num)
  DS=$(find source -name .DS_Store | wc -l | num)
  [ "$DS" = 0 ] || r INFO "source/.DS_Store" "${DS}개 (Finder 생성 — 비교에서 제외, P1 커밋 전 삭제 필요)"
  # UTF-8 이 아닌 파일명(EUC-KR 등)은 macOS(APFS)에서 풀 수 없다 → 압축본에는 있으나 source/ 에 없는 항목으로 센다
  MISS=$(LC_ALL=C tar -tzf source.tar.gz 2>/dev/null | grep -v '/$' | grep -E '\\[0-7]{3}' | while IFS= read -r n; do
           f=$(printf '%b' "$(printf '%s' "$n" | sed 's/\\\([0-7][0-7][0-7]\)/\\0\1/g')")
           [ -e "source/$f" ] || echo x
         done | wc -l | num)
  if [ "$LC" = "$SV" ]; then r PASS "파일 수 (source)" "서버 $SV = 로컬 $LC"
  elif [ $((LC + MISS)) = "$SV" ]; then
    r WARN "파일 수 (source)" "서버 $SV = 로컬 $LC + macOS 에서 풀 수 없는 비 UTF-8 파일명 ${MISS}개 (source.tar.gz 에는 있음)"
  else r FAIL "파일 수 (source)" "서버 $SV ≠ 로컬 $LC (+ 풀 수 없는 이름 ${MISS}개)"; fi
else r FAIL "파일 수 (source)" "서버 값 또는 source/ 없음"; fi
if [ -f data.tar.gz ] && [ -n "$DV" ]; then
  LD=$(tar -tzf data.tar.gz 2>/dev/null | grep -cv '/$' | num)
  [ "$LD" = "$DV" ] && r PASS "파일 수 (data)" "서버 $DV = 압축 항목 $LD" \
                    || r WARN "파일 수 (data)" "서버 $DV ≠ 압축 항목 $LD (세션·캐시 파일 변동 가능 — 차이 크기 확인)"
else r FAIL "파일 수 (data)" "서버 값 또는 data.tar.gz 없음"; fi

# 8. 스키마: 테이블 수·엔진 -------------------------------------------------------
if [ -s sywoman_schema.sql ]; then
  awk '
    /^CREATE TABLE `/ { split($0,a,"`"); t=a[2]; next }
    t!="" && /^\) ENGINE=/ { e=$0; sub(/^\) ENGINE=/,"",e); sub(/[ ;].*/,"",e); print t "\t" e; t="" }
  ' sywoman_schema.sql > "$TMPD/eng"
  T=$(wc -l < "$TMPD/eng" | num)
  I=$(awk -F'\t' '$2=="InnoDB"' "$TMPD/eng" | wc -l | num)
  M=$(awk -F'\t' '$2=="MyISAM"' "$TMPD/eng" | wc -l | num)
  O=$((T - I - M))
  [ "$T" = "$EXPECT_TABLES" ] && r PASS "테이블 수" "$T" || r FAIL "테이블 수" "$T (기대 $EXPECT_TABLES)"
  [ "$I" = "$EXPECT_INNODB" ] && r PASS "InnoDB" "$I" || r FAIL "InnoDB" "$I (기대 $EXPECT_INNODB)"
  [ "$M" = "$EXPECT_MYISAM" ] && r PASS "MyISAM" "$M" || r FAIL "MyISAM" "$M (기대 $EXPECT_MYISAM)"
  [ "$O" = 0 ] || r WARN "기타 엔진" "$O개: $(awk -F'\t' '$2!="InnoDB" && $2!="MyISAM"{printf "%s(%s) ",$1,$2}' "$TMPD/eng")"
  ML=$(awk -F'\t' '$2=="MyISAM"{print $1}' "$TMPD/eng" | sort | tr '\n' ' ' | sed 's/ $//')
  EL=$(echo $EXPECT_MYISAM_LIST | tr ' ' '\n' | sort | tr '\n' ' ' | sed 's/ $//')
  [ "$ML" = "$EL" ] && r PASS "MyISAM 목록" "$ML" || r FAIL "MyISAM 목록" "실제: $ML"
  C8=$(grep -ci 'utf8mb4\|uca1400' sywoman_schema.sql | num)
  [ "$C8" = 0 ] && r PASS "utf8mb4·uca1400 없음" "0건" || r WARN "utf8mb4·uca1400" "${C8}줄 발견"
  CS=$(grep -o 'DEFAULT CHARSET=[a-z0-9_]*' sywoman_schema.sql | sort | uniq -c | awk '{printf "%s×%s ",$3,$1}')
  r INFO "테이블 기본 문자셋" "$CS"
  rm -f "$TMPD/eng"
  # DB 조사값과 교차 확인
  if [ -s tables.tsv ]; then
    ST=$(($(wc -l < tables.tsv | num) - 1))
    [ "$ST" = "$T" ] && r PASS "스키마↔DB 조사 테이블 수" "$T" || r WARN "스키마↔DB 조사 테이블 수" "스키마 $T / 조사 $ST"
  fi
else
  r FAIL "스키마" "sywoman_schema.sql 없음"
fi

# 요약 ---------------------------------------------------------------------------
{ echo; echo "요약: PASS $NPASS / WARN $NWARN / FAIL $NFAIL"; } | tee -a "$OUT"
if [ $VER_STOP -eq 1 ]; then echo "!! 그누보드 버전이 $EXPECT_VER 가 아닙니다. 작업을 멈추고 결과를 알려 주세요." | tee -a "$OUT"; exit 3; fi
[ $NFAIL -eq 0 ] && exit 0 || exit 1
