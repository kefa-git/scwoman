#!/bin/bash
# 공통 함수 — 다른 스크립트에서 source 해서 사용

# 저장소 루트
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

# .env 불러오기 (NTFY_TOPIC 등). .env는 Git에 올리지 않는다.
if [ -f "$ROOT/.env" ]; then
  set -a
  # shellcheck disable=SC1091
  . "$ROOT/.env"
  set +a
fi

# JSON 문자열 이스케이프
json_escape() {
  local s="$1"
  s="${s//\\/\\\\}"
  s="${s//\"/\\\"}"
  s="${s//$'\n'/\\n}"
  s="${s//$'\r'/}"
  s="${s//$'\t'/\\t}"
  printf '%s' "$s"
}

# 단계 코드(P0~P8) → GitHub 마일스톤 이름
milestone_title() {
  case "$1" in
    P0) echo "P0 준비·백업" ;;
    P1) echo "P1 형상관리 구성" ;;
    P2) echo "P2 현황 분석" ;;
    P3) echo "P3 코어 업그레이드" ;;
    P4) echo "P4 PHP 8.4 호환" ;;
    P5) echo "P5 DB 업그레이드" ;;
    P6) echo "P6 통합 테스트" ;;
    P7) echo "P7 운영 전환" ;;
    P8) echo "P8 추가 개발 계획" ;;
    *)  echo "" ;;
  esac
}

require_gh() {
  if ! command -v gh >/dev/null 2>&1; then
    echo "오류: GitHub CLI(gh)가 필요합니다. brew install gh 후 gh auth login" >&2
    exit 1
  fi
}
