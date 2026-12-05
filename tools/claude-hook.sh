#!/bin/bash
# Claude Code 훅에서 호출 (.claude/settings.json)
#   notification : 권한 확인·입력 대기 → Mac + 휴대폰
#   stop         : 응답 종료 → Mac만. 마지막 응답에 [승인 요청]이 있으면 휴대폰에도 우선 알림

DIR="$(cd "$(dirname "$0")" && pwd)"
MODE="${1:-}"
INPUT="$(cat)"

# JSON에서 문자열 필드 하나 꺼내기 (jq 없이)
field() {
  printf '%s' "$INPUT" | sed -n "s/.*\"$1\"[[:space:]]*:[[:space:]]*\"\([^\"]*\)\".*/\1/p" | head -n 1
}

case "$MODE" in
  notification)
    MSG="$(field message)"
    "$DIR/notify.sh" -p 4 -t warning "Claude Code 확인 필요" "${MSG:-입력 또는 승인을 기다립니다}" >/dev/null
    ;;
  stop)
    TRANSCRIPT="$(field transcript_path)"
    if [ -n "$TRANSCRIPT" ] && [ -f "$TRANSCRIPT" ] && tail -n 5 "$TRANSCRIPT" | grep -q '\[승인 요청\]'; then
      "$DIR/notify.sh" -p 5 -t lock "승인 요청 발생" "Claude Code 보고와 GitHub 이슈를 확인하세요" >/dev/null
    else
      "$DIR/notify.sh" -l "작업 멈춤" "Claude Code 응답이 끝났습니다" >/dev/null
    fi
    ;;
esac
exit 0
