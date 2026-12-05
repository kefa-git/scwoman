#!/bin/bash
# 커밋 범위 안에서 단계 접두어([P0]~[P8])가 바뀐 지점을 찾는다.
# GitHub Actions(phase-notify.yml)와 로컬 테스트에서 같이 쓴다.
#
# 사용법: tools/phase-detect.sh <git log 범위 인자...>
#   예) tools/phase-detect.sh BEFORE..AFTER
#       tools/phase-detect.sh AFTER --not --remotes=origin
# 출력: 전환마다 한 줄 — <커밋SHA>\t<이전 단계 또는 시작>\t<새 단계>
#   (이전 단계 = 그 커밋보다 앞선 이력에서 가장 가까운 [P] 커밋의 단계)

set -u
phase_of() { printf '%s' "$1" | grep -oE '^\[P[0-8]\]' | tr -d '[]'; }

git rev-list --reverse --topo-order "$@" | while IFS= read -r c; do
  cur=$(phase_of "$(git log -1 --format=%s "$c")")
  [ -z "$cur" ] && continue
  prev=""
  while IFS= read -r s; do
    p=$(phase_of "$s")
    if [ -n "$p" ]; then prev="$p"; break; fi
  done < <(git log --first-parent --format=%s "$c^" -n 500 2>/dev/null)
  [ "$cur" != "$prev" ] && printf '%s\t%s\t%s\n' "$c" "${prev:-시작}" "$cur"
done
exit 0
