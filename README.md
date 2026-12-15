# Crown of Ash — Cloud Save, Anti-Tamper & Conflict Resolution Service

Backend service (Laravel + MySQL + Redis + Cloudflare R2) cung cấp hệ thống **Cloud Save**, **chống gian lận (Anti-Tamper)**, **xử lý xung đột đa thiết bị (Atomic Optimistic Locking)** và **Snapshot / Rollback qua Queue** cho tựa game *Crown of Ash* (Unity 6, phát hành trên itch.io).

> Đặc tả chi tiết xem tại [SPEC_MiniProject_CloudSave_v2.md](./SPEC_MiniProject_CloudSave_v2.md).

## Tính năng chính

- **Per-session HMAC-SHA256 + Anti-Replay:** Cấp `session_secret` mã hóa theo từng Sanctum token, ký trên raw body bytes (`METHOD\nPATH\nX-Timestamp\nIdempotency-Key\nSHA256(body)`), cửa sổ thời gian ±60s, hỗ trợ Idempotency-Key (`Idempotent-Replay: true`).
- **Server-side Sanity Validator:** Kiểm tra R1–R8 (`TURN_REGRESSION`, `TURN_JUMP_TOO_LARGE`, `RESOURCE_GAIN_WITHOUT_TURN`, `NEGATIVE_RESOURCE`, `RESOURCE_SPIKE`, `BUILDING_SPIKE`, `INVALID_SIGIL`), tự động ghi `tamper_logs` và áp `ACCOUNT_COOLDOWN` khi phát hiện gian lận lặp lại.
- **Atomic Optimistic Locking (409 Conflict):** Conditional `UPDATE ... WHERE id = ? AND version = ?`, tự dọn object R2 khi conflict, tự tạo snapshot bản server cũ trước khi `force_overwrite` hoặc `rollback`.
- **Immutable Object Storage (Cloudflare R2 / Local):** Nén `.json.gz`, lưu key mới theo UUID, verify SHA-256 checksum khi đọc và trong `CreateSnapshotJob`. Retention giữ 10 auto snapshot + tối đa 20 milestone snapshot, kèm Scheduled Jobs (`PruneOrphansJob`, `PruneExpiredIdempotencyKeysJob`).
- **Game Wiki & Cloud Save Console:** Trang Wiki lấy cảm hứng từ *Demacia Rising* & *The Demon's Hand*, cùng Dashboard với **Demo Simulator 10 kịch bản**, **Cloud Save Inspector**, **Snapshot Rollback UI** và **Redis Leaderboard**.

## Chạy nhanh bằng Docker

```bash
cp .env.example .env
docker compose up -d --build
docker compose run --rm app composer install --no-interaction
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate
docker compose up -d --force-recreate app queue
```

Truy cập:
- **Game Wiki:** `http://localhost:8000/`
- **Cloud Save Dashboard & Simulator:** `http://localhost:8000/dashboard`
- **Healthcheck:** `http://localhost:8000/up`

## Cấu hình Cloudflare R2 & Admin Auth

Trong `.env`:
```env
SAVE_DISK=r2
R2_ACCESS_KEY_ID=...
R2_SECRET_ACCESS_KEY=...
R2_DEFAULT_REGION=auto
R2_BUCKET=crown-of-ash-saves
R2_ENDPOINT=https://<account_id>.r2.cloudflarestorage.com

# Bật HTTP Basic Auth cho /dashboard khi deploy
COA_ADMIN_AUTH_ENABLED=true
COA_ADMIN_USER=admin
COA_ADMIN_PASSWORD=your-strong-password
```

## Chạy bộ kiểm thử (Tests)

```bash
docker exec coa_app php artisan test
```

## Danh sách API Endpoints

| Method | Endpoint | Mô tả | HMAC |
|---|---|---|---|
| `POST` | `/api/auth/login` | Đăng nhập, nhận `token` + `session_secret` | Không |
| `POST` | `/api/auth/logout` | Thu hồi token hiện tại | Không |
| `POST` | `/api/saves/{slot}` | Lưu game (`auto_save`, `slot_1`, `slot_2`) | **Có** |
| `GET` | `/api/saves/{slot}` | Tải bản save mới nhất (hỗ trợ `ETag` / `304`) | Không |
| `GET` | `/api/saves/{slot}/snapshots` | Danh sách snapshot của slot | Không |
| `POST` | `/api/saves/{slot}/rollback/{snapshotId}` | Rollback tạo version mới từ snapshot | **Có** |
| `GET` | `/api/leaderboard` | Top bảng xếp hạng từ Redis Sorted Set | Không |
