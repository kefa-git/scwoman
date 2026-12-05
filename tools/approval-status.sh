#!/bin/bash
# 승인 상태 확인 — 승인 대상 작업을 실행하기 직전에 반드시 호출
#
# 사용법: tools/approval-status.sh <승인ID>
# 출력 / 종료 코드:
#   APPROVED (0) : '승인완료' 라벨이 붙어 있음 → 실행 가능
#   PENDING  (2) : 요청은 있으나 아직 승인 안 됨 → 실행 금지
#   ON_HOLD  (3) : '보류' 라벨 → 실행 금지
#   NOT_FOUND(4) : 요청 이슈가 없음 → approval-request.sh로 먼저 요청

# shellcheck source=tools/lib.sh
. "$(dirname "$0")/lib.sh"
require_gh

ID="$1"
[ -z "$ID" ] && { echo "사용법: $0 <승인ID>" >&2; exit 1; }

LABELS="$(gh issue list --state all --label 승인요청 --search "\"[승인 요청] $ID \" in:title" \
  --json number,labels --jq '.[0] | if . == null then "NONE" else ([.labels[].name] | join(",")) end' 2>/dev/null)"

case "$LABELS" in
  ""|NONE)       echo "NOT_FOUND: $ID 승인 요청 이슈가 없습니다"; exit 4 ;;
  *승인완료*)    echo "APPROVED: $ID"; exit 0 ;;
  *보류*)        echo "ON_HOLD: $ID"; exit 3 ;;
  *)             echo "PENDING: $ID (승인 대기 중)"; exit 2 ;;
esac
