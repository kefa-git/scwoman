#!/bin/bash
# GitHub 저장소 초기 설정 (한 번만 실행)
#   - 저장소 비공개 여부 확인
#   - 라벨 생성: 승인요청 / 승인완료 / 보류 / 단계보고 / 단계전환 / 위험
#   - 마일스톤 생성: P0 ~ P8
#   - Actions Secret 등록: NTFY_TOPIC (.env에 있을 때)
#
# 사용법: 저장소 폴더에서  tools/setup-github.sh

# shellcheck source=tools/lib.sh
. "$(dirname "$0")/lib.sh"
require_gh

REPO="$(gh repo view --json nameWithOwner --jq .nameWithOwner)" || { echo "GitHub 저장소를 찾을 수 없습니다 (git remote 확인)" >&2; exit 1; }
VIS="$(gh repo view --json visibility --jq .visibility)"
echo "저장소: $REPO ($VIS)"
if [ "$VIS" != "PRIVATE" ]; then
  echo "⚠️  저장소가 비공개가 아닙니다. 운영 소스·설정이 노출될 수 있으니 Private로 바꾸세요:"
  echo "    gh repo edit $REPO --visibility private --accept-visibility-change-consequences"
fi

echo "── 라벨"
gh label create 승인요청 --color D73A4A --description "승인이 필요한 작업 (R2·R4·R5 등)" --force
gh label create 승인완료 --color 0E8A16 --description "Kefa 승인 — 실행 가능" --force
gh label create 보류     --color 999999 --description "승인 보류 — 실행 금지" --force
gh label create 단계보고 --color 1D76DB --description "단계 완료 보고" --force
gh label create 단계전환 --color 5319E7 --description "커밋 단계 접두어 변경 (Actions 자동 생성)" --force
gh label create 위험     --color FBCA04 --description "발견된 위험·이슈" --force

echo "── 마일스톤"
EXISTING="$(gh api "repos/$REPO/milestones?state=all&per_page=100" --jq '.[].title')"
for P in P0 P1 P2 P3 P4 P5 P6 P7 P8; do
  T="$(milestone_title "$P")"
  if printf '%s\n' "$EXISTING" | grep -qxF "$T"; then
    echo "  있음: $T"
  else
    gh api "repos/$REPO/milestones" -f title="$T" >/dev/null && echo "  생성: $T"
  fi
done

echo "── Actions Secret"
if [ -n "${NTFY_TOPIC:-}" ]; then
  printf '%s' "$NTFY_TOPIC" | gh secret set NTFY_TOPIC --repo "$REPO" && echo "  NTFY_TOPIC 등록 완료"
else
  echo "  .env에 NTFY_TOPIC이 없어 건너뜀 (휴대폰 알림을 쓰려면 .env 작성 후 다시 실행)"
fi

echo "완료."
