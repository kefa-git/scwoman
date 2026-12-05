#!/bin/bash
# 로컬 Git 훅 설치 + 스크립트 실행 권한 부여 (clone 후 한 번)

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
chmod +x "$ROOT"/tools/*.sh "$ROOT"/tools/hooks/*
HOOK_DIR="$(git -C "$ROOT" rev-parse --git-path hooks)"
case "$HOOK_DIR" in /*) ;; *) HOOK_DIR="$ROOT/$HOOK_DIR" ;; esac
mkdir -p "$HOOK_DIR"
for h in post-commit commit-msg; do
  cp "$ROOT/tools/hooks/$h" "$HOOK_DIR/$h"
  chmod +x "$HOOK_DIR/$h"
  echo "설치: $HOOK_DIR/$h"
done
echo "완료. 알림 테스트: tools/notify.sh \"테스트\" \"알림 설정 확인\""
