# 알림 · GitHub 운영 설정 가이드

IntelliJ + Claude Code + GitHub 환경에서 **단계 전환·승인 요청·작업 대기**를 놓치지 않기 위한 설정입니다.

## 구성 한눈에 보기

| 상황 | 알림 경로 | 받는 곳 |
|---|---|---|
| Claude Code가 권한·입력을 기다림 | Claude Code `Notification` 훅 → `notify.sh` | Mac 알림 + 휴대폰 |
| Claude Code 응답 종료 | `Stop` 훅 | Mac 알림 |
| 응답에 `[승인 요청]` 포함 | `Stop` 훅 | Mac 알림 + 휴대폰 (최우선) |
| 승인 요청 이슈 생성 | `tools/approval-request.sh` | Mac + 휴대폰 + GitHub 이슈 |
| 단계 완료 보고 | `tools/phase-report.sh` | Mac + 휴대폰 + GitHub 이슈 |
| 커밋 단계가 바뀜 (로컬) | Git `post-commit` 훅 | Mac 알림 |
| 커밋 단계가 바뀜 (push 후) | GitHub Actions `phase-notify.yml` | 휴대폰 + GitHub 이슈(담당자 지정 → GitHub 앱 알림) |

> GitHub는 **본인 계정으로 한 활동은 본인에게 알리지 않습니다.** Claude Code가 Kefa 계정으로 만든 이슈는 알림이 오지 않기 때문에, 실시간 알림은 Mac·ntfy로 받고 GitHub는 기록·승인 용도로 씁니다. (Actions 봇이 만든 단계 전환 이슈는 담당자 지정 알림이 옵니다.)

## 파일 구성..

```
CLAUDE.md                         ← 실행 프롬프트 (알림·GitHub 규칙 포함)
.claude/settings.json             ← Claude Code 훅·권한 (커밋 대상)
.github/workflows/phase-notify.yml← push 시 단계 전환 알림
.github/ISSUE_TEMPLATE/           ← 승인 요청 / 단계 보고 템플릿
.github/pull_request_template.md
.gitignore / .env.example
tools/
  notify.sh            알림 보내기 (Mac + ntfy)
  claude-hook.sh       Claude Code 훅 처리
  approval-request.sh  승인 요청 이슈 생성 + 알림
  approval-status.sh   승인 여부 확인 (실행 직전 필수)
  phase-report.sh      단계 완료 보고 이슈 + 알림
  setup-github.sh      라벨·마일스톤·Secret 초기 설정
  install-hooks.sh     로컬 Git 훅 설치
  hooks/post-commit    단계 전환 Mac 알림
  hooks/commit-msg     커밋 메시지 형식 검사
  lib.sh               공통 함수
```

## 설치 순서 (처음 한 번)

### 1. GitHub 비공개 저장소 만들기
```bash
brew install gh          # 없으면
gh auth login
cd ~/프로젝트/scwoman     # IntelliJ 프로젝트 폴더
git init -b main
gh repo create scwoman-upgrade --private --source=. --remote=origin
```

### 2. 이 키트 파일 복사
압축을 풀어 나온 파일·폴더(숨김 폴더 `.claude`, `.github`, `.gitignore`, `.env.example` 포함)를 프로젝트 루트에 그대로 복사합니다.
Finder에서 숨김 파일이 안 보이면 `Cmd + Shift + .`

### 3. 휴대폰 알림(ntfy) 준비
1. 휴대폰에 **ntfy** 앱 설치 (iOS / Android, 무료)
2. 남이 추측하기 어려운 토픽 이름을 정함 (예: `scwoman-upg-7f3k9q2x`)
3. 앱에서 그 토픽을 구독(Subscribe)
4. 프로젝트에서:
```bash
cp .env.example .env
# .env 파일을 열어 NTFY_TOPIC=정한토픽 입력
```
> 공개 ntfy.sh 서버는 토픽 이름을 아는 사람은 누구나 볼 수 있습니다. 알림에 계정 정보·개인정보를 넣지 않도록 스크립트와 프롬프트에 규칙을 넣어 두었습니다.

### 4. 훅 설치와 GitHub 초기 설정
```bash
tools/install-hooks.sh     # 실행 권한 + Git 훅 설치
tools/setup-github.sh      # 비공개 확인, 라벨, 마일스톤 P0~P8, NTFY_TOPIC Secret 등록
```

### 5. 알림 테스트
```bash
tools/notify.sh "테스트" "알림 설정 확인"
```
- Mac 오른쪽 위에 알림이 뜨는지 확인
  - 안 뜨면: **시스템 설정 → 알림 → 스크립트 편집기(Script Editor)** 알림 허용
- 휴대폰 ntfy 앱에 같은 알림이 오는지 확인

### 6. GitHub 모바일 앱 (선택, 권장)
- GitHub 앱 설치 → 설정 → 알림 → **Assigned(담당 지정)** 푸시 켜기
- 단계 전환 이슈(Actions 봇 생성)와 승인 이슈를 휴대폰에서 바로 확인·댓글 가능

### 7. 첫 커밋
```bash
git add .
git commit -m "[setup] 설정: 알림·GitHub 운영 키트 추가"
git push -u origin main
```

## IntelliJ에서 Claude Code 사용 시
- IntelliJ 터미널에서 프로젝트 루트로 이동 후 `claude` 실행 → `.claude/settings.json`과 `CLAUDE.md`를 자동으로 읽습니다.
- 처음 실행 시 훅 사용 확인이 나오면 허용합니다. `/hooks` 명령으로 등록 상태를 볼 수 있습니다.
- IntelliJ 창을 보고 있지 않아도 Mac 알림으로 대기 상태를 알 수 있습니다.

## 승인 흐름

```
Claude Code: 승인 대상 발견
  → tools/approval-request.sh A8 P5 "제목" 본문.md   (이슈 생성 + 휴대폰 알림)
  → 다른 작업 계속

Kefa: GitHub 이슈 확인
  → 승인: 라벨 '승인완료' + 댓글 "승인"
  → 보류: 라벨 '보류' + 사유

Claude Code: 실행 직전
  → tools/approval-status.sh A8   (APPROVED일 때만 실행)
  → 실행 결과를 이슈 댓글로 남김 → Kefa가 이슈 닫기
```

`.claude/settings.json`에서 Claude Code의 `gh label`, `gh issue edit`, `gh api` 사용을 막아 두었습니다. **승인 라벨은 Kefa만 붙일 수 있습니다.**

## 권한 설정 요약 (.claude/settings.json)

| 구분 | 대상 | 이유 |
|---|---|---|
| 금지 | `.env` 읽기 | NTFY 토픽 등 비밀값 보호 (R7) |
| 금지 | `gh label`, `gh issue edit`, `gh api`, `gh secret` | 스스로 승인 라벨을 붙이는 것 방지 |
| 금지 | `git push --force` / `-f` | 이력 손상 방지 |
| 매번 확인 | `ssh`, `scp`, `sftp`, `rsync` | 운영 서버 접근은 사람이 확인 (R6) |
| 매번 확인 | `git push`, `gh issue close`, `gh pr merge` | 원격 반영 전 확인 |

필요하면 `.claude/settings.local.json`(Git 제외)에서 개인적으로 조정할 수 있습니다.

## 자주 묻는 문제

| 증상 | 확인 |
|---|---|
| Mac 알림이 안 뜸 | 시스템 설정 → 알림 → 스크립트 편집기 허용, 집중 모드 해제 |
| 휴대폰 알림이 안 옴 | `.env`의 NTFY_TOPIC과 앱 구독 토픽이 같은지 |
| Actions 알림이 안 옴 | 저장소 Settings → Secrets → Actions에 `NTFY_TOPIC` 등록 여부 (`tools/setup-github.sh` 재실행) |
| 단계 전환 이슈에 마일스톤이 없음 | `tools/setup-github.sh`로 마일스톤 생성 여부 확인 |
| 커밋이 거부됨 | 메시지 형식 `[P4] PHP84: 요약` — `[vendor]`, `[setup]`도 허용 |
