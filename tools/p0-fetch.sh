#!/bin/bash
# =============================================================================
# [P0] 운영 서버 ~/p0_20261205/ 의 백업·조사 결과를 로컬로 내려받는다 (로컬 Mac 에서 실행).
#   - 접속은 ~/.ssh/config 별칭 "scwoman-prod" 만 사용. 서버에는 읽기(scp 다운로드)만 한다.
#   - 내려받은 뒤 서버가 계산한 SHA256SUMS 로 대조하고, source.tar.gz 를 source/ 에 푼다.
#   - 개인정보 파일(sywoman_full.sql.gz, data.tar.gz)은 열지 않는다.
#
# 사용법: tools/p0-fetch.sh
#   저장 위치: ~/Projects/scwoman-backup/2026-12-05_P0/  (BACKUP_DIR 로 변경 가능)
# 다음: tools/p0-verify.sh → 서버에서 sh p0-backup.sh clean
# =============================================================================
set -u
set -o pipefail
umask 077

HOST_ALIAS="scwoman-prod"
REMOTE_DIR="p0_20261205"            # 원격 홈 기준 상대 경로
BACKUP_DATE="${BACKUP_DATE:-2026-12-05}"
BACKUP_DIR="${BACKUP_DIR:-/Volumes/Data/Project/오승환/순천/scwoman_2026/scwoman-backup/${BACKUP_DATE}_P0}"

die() { echo "중지: $*" >&2; exit 1; }

mkdir -p "$BACKUP_DIR" && chmod 700 "$BACKUP_DIR" || die "백업 폴더 생성 실패"
[ -e "$BACKUP_DIR/SHA256SUMS" ] && die "이미 내려받은 결과가 있음 ($BACKUP_DIR). 다시 받으려면 폴더를 비운 뒤 실행하세요."

echo "내려받기: $HOST_ALIAS:$REMOTE_DIR/ → $BACKUP_DIR/"
scp -p "$HOST_ALIAS:$REMOTE_DIR/*" "$BACKUP_DIR/" || die "scp 실패 — 화면의 오류를 알려 주세요"
chmod 600 "$BACKUP_DIR"/* 2>/dev/null

cd "$BACKUP_DIR" || die "백업 폴더 이동 실패"
[ -s SHA256SUMS ] || die "SHA256SUMS 가 없음 — 서버에서 backup 이 끝났는지 확인"
echo "체크섬 대조 (서버 계산값 기준)"
shasum -a 256 -c SHA256SUMS || die "체크섬 불일치 — 다시 내려받아야 함"

if [ -d source ]; then
  echo "건너뜀: source/ 이미 있음"
else
  mkdir source && tar -xpzf source.tar.gz -C source || die "source.tar.gz 압축 해제 실패"
  echo "source/ 압축 해제 완료"
fi
echo "완료. 다음: tools/p0-verify.sh"
