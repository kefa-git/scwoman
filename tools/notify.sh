#!/bin/bash
# 알림 보내기: Mac 화면 알림 + 휴대폰(ntfy)
#
# 사용법:
#   tools/notify.sh [-p 우선순위1~5] [-t 태그] [-u 클릭URL] [-l] "제목" "내용"
#     -l : Mac 화면 알림만 (휴대폰으로 보내지 않음)
#
# 예:
#   tools/notify.sh "[P3] 완료" "다음: P4 PHP 8.4 호환"
#   tools/notify.sh -p 5 -t lock -u https://github.com/... "승인 요청 A8" "신규 테이블 1개"
#
# 메시지에 계정 정보·개인정보(상담 내용 등)를 넣지 말 것.

# shellcheck source=tools/lib.sh
. "$(dirname "$0")/lib.sh"

PRIORITY=3
TAGS="bell"
CLICK=""
LOCAL_ONLY=0
while getopts "p:t:u:l" opt; do
  case "$opt" in
    p) PRIORITY="$OPTARG" ;;
    t) TAGS="$OPTARG" ;;
    u) CLICK="$OPTARG" ;;
    l) LOCAL_ONLY=1 ;;
    *) echo "사용법: $0 [-p 1~5] [-t 태그] [-u URL] [-l] 제목 내용" >&2; exit 1 ;;
  esac
done
shift $((OPTIND - 1))

TITLE="${1:-순천YMCA}"
MSG="${2:-}"
[ -z "$MSG" ] && MSG="$TITLE"

# 1) Mac 화면 알림 (인자로 넘겨 따옴표 문제·명령 주입 방지)
if command -v osascript >/dev/null 2>&1; then
  osascript - "순천YMCA · $TITLE" "$MSG" >/dev/null 2>&1 <<'APPLESCRIPT'
on run argv
  display notification (item 2 of argv) with title (item 1 of argv) sound name "Glass"
end run
APPLESCRIPT
fi

# 2) 휴대폰 알림 (ntfy) — NTFY_TOPIC이 설정된 경우만
if [ "$LOCAL_ONLY" -eq 0 ] && [ -n "${NTFY_TOPIC:-}" ]; then
  SERVER="${NTFY_SERVER:-https://ntfy.sh}"
  JSON="{\"topic\":\"$(json_escape "$NTFY_TOPIC")\",\"title\":\"$(json_escape "$TITLE")\",\"message\":\"$(json_escape "$MSG")\",\"priority\":$PRIORITY,\"tags\":[\"$(json_escape "$TAGS")\"]"
  [ -n "$CLICK" ] && JSON="$JSON,\"click\":\"$(json_escape "$CLICK")\""
  JSON="$JSON}"
  curl -s -m 10 -H "Content-Type: application/json" -d "$JSON" "$SERVER" >/dev/null 2>&1 \
    || echo "경고: ntfy 알림 전송 실패 (네트워크 확인)" >&2
fi

# 터미널에도 한 줄 남김
echo "🔔 [$TITLE] $MSG"
