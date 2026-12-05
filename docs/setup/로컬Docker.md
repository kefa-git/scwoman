<!-- [YMCA-UPGRADE] 2026-12-06 P2 A10 신규: 로컬 Docker 개발 환경 사용법 -->
# 로컬 Docker 개발 환경 (A10 승인, 2026-12-06)

| 구성 | 값 |
|---|---|
| 웹 | `scwoman_web` — PHP 8.4.27 + Apache 2.4 (`docker/web/Dockerfile`), http://127.0.0.1:18080 |
| DB | `scwoman_db` — MariaDB **10.11.20** (`mariadb:10.11`), 127.0.0.1:13306, DB `sywoman` |
| DB 설정 | `utf8`(10.11 표시 `utf8mb3`) / `utf8_general_ci`, `sql_mode=NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION` (현 운영과 동일) — `docker/db/my.cnf` |
| PHP 설정 | `error_reporting=E_ALL`, `display_errors=Off`, `log_errors=On` → `docker/logs/php/error.log`, `short_open_tag=On` — `docker/web/php.ini` |
| 접속 값 | 저장소 루트 `.env` (Git 제외, 무작위 값). 항목은 `.env.example` |

## 운영과 다르게 둔 것 (로컬 전용)

| 항목 | 로컬 | 이유 |
|---|---|---|
| `www/data/dbconfig.php` | `docker/web/dbconfig.local.php`를 읽기 전용으로 덮어씀 (환경변수에서 접속 값 읽음) | 운영 `dbconfig.php`는 읽지 않음 (R7). `data.tar.gz`를 풀 때 제외 |
| 루트 `.htaccess` | `docker/web/htaccess.local`(빈 파일)로 덮어씀 | 운영 파일은 국가 IP 허용 목록이라 컨테이너 내부 IP가 막힘. 원본은 수정 안 함 |
| `G5_MYSQL_SET_MODE` | `true` | 운영 값은 확인 필요 |
| 메일 | 발송 안 됨 (sendmail 없음) | P6에서 필요 시 별도 구성 |

## 처음 구성 (이미 완료)

```bash
docker compose build web
docker compose up -d db
# 운영 data/ 를 www/data 로 (dbconfig.php 제외, Git 제외)
tar -xpzf ../scwoman-backup/2026-12-05_P0/data.tar.gz -C www --exclude='data/dbconfig.php'
# P0 DB 백업 반입 + 테이블별 행 수 대조 (몇 시간 걸릴 수 있음)
tools/docker-import-db.sh ../scwoman-backup/2026-12-05_P0
docker compose up -d web
```

## 자주 쓰는 명령

```bash
docker compose up -d            # 시작
docker compose stop             # 멈춤 (데이터 유지)
docker compose logs -f web      # 웹 로그
tail -f docker/logs/php/error.log   # PHP 오류 (P4 기준: Fatal/Warning 0건)
tools/docker-import-db.sh --verify-only ../scwoman-backup/2026-12-05_P0   # 행 수 다시 대조
```

## 되돌리기 (A10 롤백)

```bash
docker compose down -v          # 컨테이너와 DB 볼륨 삭제 (로컬만)
rm -rf www/data docker/logs     # 로컬 data 사본·로그 삭제
git revert <A10 커밋>           # docker 설정 파일 제거
```

> 개인정보 주의: `www/data`와 DB 볼륨에는 운영 회원·상담 신청 정보가 들어 있다. 로컬 Mac 밖으로 복사하지 않는다.
