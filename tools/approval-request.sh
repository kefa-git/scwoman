#!/bin/bash
# 승인 요청 이슈 생성 + 알림
#
# 사용법:
#   tools/approval-request.sh <승인ID> <단계> "<제목>" <본문.md>
# 예:
#   tools/approval-request.sh A8 P5 "5.6.50 표준 신규 테이블 2개 생성" /tmp/A8.md
#
# 본문 파일은 아래 항목을 포함한다 (이슈 템플릿과 동일):
#   ## 무엇을 / ## 왜 / ## 영향 / ## 롤백 / ## 대안
#
# 규칙: 승인은 사람(Kefa)만 한다. 이 스크립트나 Claude Code가 '승인완료' 라벨을 붙이지 않는다.

# shellcheck source=tools/lib.sh
. "$(dirname "$0")/lib.sh"
require_gh

ID="$1"; PHASE="$2"; TITLE="$3"; BODY_FILE="$4"
if [ -z "$ID" ] || [ -z "$PHASE" ] || [ -z "$TITLE" ] || [ ! -f "$BODY_FILE" ]; then
  echo "사용법: $0 <승인ID> <단계 P0~P8> \"제목\" <본문.md>" >&2
  exit 1
fi

# 같은 ID의 열린 요청이 있으면 중복 생성하지 않음
EXIST="$(gh issue list --state open --label 승인요청 --search "\"[승인 요청] $ID \" in:title" --json url --jq '.[0].url' 2>/dev/null)"
if [ -n "$EXIST" ]; then
  echo "이미 열린 승인 요청이 있습니다: $EXIST"
  exit 0
fi

MS="$(milestone_title "$PHASE")"
ARGS=(--title "[승인 요청] $ID — $TITLE" --label 승인요청 --body-file "$BODY_FILE")
[ -n "$MS" ] && ARGS+=(--milestone "$MS")

URL="$(gh issue create "${ARGS[@]}")" || { echo "이슈 생성 실패" >&2; exit 1; }
echo "승인 요청 이슈: $URL"

"$(dirname "$0")/notify.sh" -p 5 -t lock -u "$URL" "승인 요청 $ID ($PHASE)" "$TITLE"
