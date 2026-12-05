#!/bin/bash
# 단계 완료 보고 이슈 생성 + 알림
#
# 사용법:
#   tools/phase-report.sh <단계> "<요약>" <보고서.md>
# 예:
#   tools/phase-report.sh P2 "인벤토리·테이블 분류 완료" /tmp/P2-report.md
#
# 보고서 본문은 CLAUDE.md의 [보고 형식]을 따른다.
# 이슈는 열어 둔다. Kefa가 확인 후 닫으면 다음 단계 진행.

# shellcheck source=tools/lib.sh
. "$(dirname "$0")/lib.sh"
require_gh

PHASE="$1"; SUMMARY="$2"; BODY_FILE="$3"
if [ -z "$PHASE" ] || [ -z "$SUMMARY" ] || [ ! -f "$BODY_FILE" ]; then
  echo "사용법: $0 <단계 P0~P8> \"요약\" <보고서.md>" >&2
  exit 1
fi

MS="$(milestone_title "$PHASE")"
ARGS=(--title "[$PHASE] 완료 보고 — $SUMMARY" --label 단계보고 --body-file "$BODY_FILE")
[ -n "$MS" ] && ARGS+=(--milestone "$MS")

URL="$(gh issue create "${ARGS[@]}")" || { echo "이슈 생성 실패" >&2; exit 1; }
echo "단계 보고 이슈: $URL"

"$(dirname "$0")/notify.sh" -p 4 -t white_check_mark -u "$URL" "[$PHASE] 완료" "$SUMMARY"
