# ĐẶC TẢ DỰ ÁN MINI-PROJECT (v2.1): CROWN OF ASH — CLOUD SAVE, ANTI-TAMPER & CONFLICT RESOLUTION SERVICE

> Phiên bản 2.1: chuẩn hóa đồng bộ với mã nguồn triển khai (Laravel 13 + PHP 8.4 + Docker + Cloudflare R2 thật), bổ sung chi tiết kiến trúc **Offline-First + Local Checkpoint Queue (Outbox Sync)**, phương án mở rộng **Hybrid Hot/Cold**, bảng `sanity_state`, `ACCOUNT_COOLDOWN`, Redis Leaderboard, Scheduled Cleanup Jobs và kết quả kiểm thử thực tế.

---

## 1. Tổng Quan, Mục Tiêu & Phạm Vi

### 1.1. Thông tin chung
* **Tên dự án:** *Crown of Ash — Cloud Save, Anti-Tamper & Conflict Resolution Service*
* **Stack thực tế:** PHP 8.4 / Laravel 13, MySQL 8.0, Cloudflare R2 (S3 driver `league/flysystem-aws-s3-v3`), Redis 7 (cache + queue + Leaderboard Sorted Set), Laravel Sanctum, PHPUnit 12, Blade + Tailwind CSS, Docker Compose.
* **Mô hình đồng bộ:** **Offline-First + Cloud Sync** (tương tự Steam Cloud / Hades / Balatro). Game chơi offline vẫn lưu tức thời trên máy người chơi; khi có mạng sẽ đồng bộ bất biến lên Cloudflare R2 thông qua **Local Checkpoint Queue (Outbox)**.
* **Mục tiêu kép:**
  1. **Ngắn hạn (báo cáo T6 tại Kaopiz / Codestar):** chứng minh năng lực thiết kế Backend qua các case study khó (Security, Concurrency, Async Queue, Cloud Storage), không phải CRUD thuần túy.
  2. **Dài hạn (đồ án tốt nghiệp):** hệ thống Cloud Save & Ecosystem cho game *Crown of Ash* (Unity 6 — lấy cảm hứng từ *Demacia Rising* & *The Demon's Hand*) phát hành trên **itch.io** (không có sẵn Cloud Save như Steam).

### 1.2. Phân loại phạm vi (MoSCoW)

| Mức | Hạng mục | Trạng thái / Ghi chú |
|---|---|---|
| **Must** | Auth + per-session secret, HMAC + timestamp + nonce, Sanity Validator (R1–R8), Optimistic Locking atomic (409), Save/Get bất biến lên R2, Tamper log, Unified Error Schema + `request_id`, Feature Tests + Concurrency test thật | Đã hoàn thiện (không được cắt) |
| **Should** | Snapshot async (Queue + verify checksum), Auto-snapshot trước `force_overwrite`/`rollback`, Rollback, Idempotency, Rate Limit theo `user_id`, Simulator 10 kịch bản trên Dashboard | Đã hoàn thiện |
| **Could** | Dashboard Overview + Inspector + Rollback UI + Admin Basic Auth, `ACCOUNT_COOLDOWN`, Scheduled cleanup (`PruneOrphansJob`, `PruneExpiredIdempotencyKeysJob`), Redis Leaderboard | Đã hoàn thiện |
| **Won't (đợt này)** | Client Unity thật, đăng ký tài khoản qua email/OAuth, Shop Merch thanh toán SePay (VietQR + Webhook), Hybrid Hot/Cold tier cho real-time MMO, mã hóa E2E, anti-cheat mức process/memory | Ghi vào mục "Hướng phát triển" |

### 1.3. Nguyên tắc thiết kế
1. **Server là nguồn tin cậy duy nhất.** Mọi thứ client gửi lên đều coi là không đáng tin; HMAC chỉ là lớp "nâng ngưỡng", lớp phòng thủ thật là validate phía server.
2. **Object trên R2 là bất biến (immutable).** Mỗi lần save ghi một object mới, không ghi đè object cũ.
3. **DB là nơi quyết định version.** Thao tác chuyển version phải atomic.
4. **Mọi lỗi trả về theo một schema thống nhất** (mục 4.5).

---

## 2. Threat Model

| # | Kịch bản tấn công / sự cố | Lớp phòng thủ | Kết quả mong đợi |
|---|---|---|---|
| T1 | Người chơi sửa file save / sửa payload (thêm tài nguyên) | HMAC trên raw body + Sanity Validator | `403 INVALID_SIGNATURE` hoặc `403 SANITY_VIOLATION`, ghi `tamper_logs` |
| T2 | Bắt gói tin rồi gửi lại (replay) | Timestamp ±60s + nonce (Idempotency-Key) + ký cả method/path | Request lặp trả về response cache, **không** thay đổi state; request cũ quá 60s bị `403 REPLAY_DETECTED` |
| T3 | Rút secret từ bản build Unity (decompile) | Per-session secret (cấp lúc login), Sanity Validator phía server, rate limit, cooldown | Attacker có secret vẫn bị chặn bởi sanity; thiệt hại bị giới hạn |
| T4 | Lùi lượt / dùng save cũ để "reroll" | Rule `turn_number` không lùi | `403 SANITY_VIOLATION` (`TURN_REGRESSION`) |
| T5 | Hai máy/tab lưu đè nhau | Optimistic Locking atomic | Một bên thành công, bên kia `409 VERSION_CONFLICT` |
| T6 | Mạng chập chờn, client retry cùng một request | Idempotency-Key + bảng lưu kết quả | Chỉ lưu 1 lần, các lần retry nhận response cũ |
| T7 | Spam API làm cạn quota R2 gói Free | Rate limit theo user + giới hạn payload | `429 RATE_LIMITED`, `413 PAYLOAD_TOO_LARGE` |
| T8 | File save hỏng / R2 lỗi giữa chừng | Upload trước – commit DB sau, checksum, snapshot, rollback | Không có bản ghi trỏ vào file không tồn tại; có thể khôi phục |
| T9 | Lạm dụng `force_overwrite` để vượt locking | Ghi log audit, tự động snapshot bản bị ghi đè (`Auto: before force_overwrite`) | Luôn khôi phục được bản bị đè |
| T10 | Chơi offline nhiều lượt rồi mới bật mạng đồng bộ (dễ bị chặn oan `TURN_JUMP_TOO_LARGE`) | **Local Checkpoint Queue (Outbox)** phía client đẩy tuần tự từng mốc ≤ 5 lượt kèm `Idempotency-Key` cố định | Qua mượt Sanity Validator mà không cần nới lỏng rule chống gian lận |

> **Giới hạn đã biết (nói thẳng khi báo cáo):** secret nằm ở client thì không thể chống hack tuyệt đối. Mục tiêu là tăng chi phí tấn công và đảm bảo thiệt hại có giới hạn nhờ server-side validation.

---

## 3. Kiến Trúc Hệ Thống

```text
[Unity Client / Postman / Web Simulator]
        │  JSON save + headers: Authorization, X-Timestamp, X-Signature, Idempotency-Key
        ▼
┌──────────────────────── Laravel API ────────────────────────┐
│ 0. AssignRequestId (gắn X-Request-Id xuyên suốt log/error)  │
│ 1. Auth (Sanctum) → nạp user & session_secret               │
│ 2. Rate Limiter (theo IP cho /login, theo user_id cho /saves)│
│ 3. Payload size guard (≤ 256 KB, áp cho cả save & rollback) │
│ 4. HMAC + Timestamp (±60s) + Account Cooldown middleware    │
│ 5. Idempotency middleware (trả response cache nếu trùng)    │
│ 6. FormRequest: validate schema & từ chối khóa lạ           │
│ 7. Sanity Validator (R1–R8 nghiệp vụ game)                  │
│ 8. SaveService: upload R2 → atomic DB commit → post-commit  │
│    (CreateSnapshotJob + Redis Leaderboard chịu lỗi)         │
└──────┬───────────────┬──────────────────────┬───────────────┘
       ▼               ▼                      ▼
  [MySQL 8.0]     [Cloudflare R2]         [Redis 7]
  metadata, ver,  object bất biến         cache/cooldown, queue,
  sanity_state,   saves/{uid}/{slot}/     rate limit, leaderboard
  snapshots, logs {uuid}.json.gz          ZSET
                                              │
                                              ▼
                                    [Queue Worker & Scheduler]
                     CreateSnapshotJob / PruneOrphansJob / PruneExpiredIdempotencyKeysJob
```

### 3.1. Thứ tự middleware (cố định)
`AssignRequestId` → `auth:sanctum` → `throttle` (theo `user_id`, riêng `/auth/login` là `throttle:auth-login` theo IP trước auth) → `LimitPayloadSize` → `VerifyHmacSignature` (+ check `ACCOUNT_COOLDOWN`) → `HandleIdempotency` → `SaveGameRequest` → `SanityValidator` → `SaveService`.

Lý do:
* `AssignRequestId` đi đầu để mọi response (kể cả lỗi `401`, `429`, `422`, `403`, `409`) và dòng `tamper_logs` dùng chung đúng 1 `request_id`.
* `auth:sanctum` đứng trước `throttle:save-write` để khóa rate limit chính xác theo `user_id` (tránh nhiều người chơi chung Wi-Fi/NAT bị khóa chéo).
* `LimitPayloadSize` chặn body > 256 KB trước khi hash SHA-256/HMAC.
* `VerifyHmacSignature` đứng trước `HandleIdempotency` để attacker không thể "đầu độc" bảng `idempotency_keys` bằng request chưa xác thực.
* Các tác vụ hậu kỳ sau khi DB commit (`CreateSnapshotJob::dispatch()`, `LeaderboardService::updateScore()`) được tách khỏi khối `try/catch` dọn object R2 để lỗi Queue/Redis **không bao giờ** xóa nhầm bản save đã commit.

### 3.2. Quyết định công nghệ

| Quyết định | Lựa chọn | Lý do |
|---|---|---|
| Lưu nội dung save | R2 (object) + metadata ở DB | JSON save có thể lớn dần; R2 rẻ, không phí egress |
| Môi trường dev/demo | Disk `local` đổi qua `.env` (`SAVE_DISK=local|r2`) | Demo không phụ thuộc mạng |
| Nén | gzip khi **lưu** lên R2; HTTP body gửi lên là JSON thuần | Tránh rắc rối chữ ký khi nén |
| Checksum | SHA-256 của JSON **chưa nén** | Client verify sau khi tải, không phụ thuộc mức nén |
| Locking | Optimistic (conditional UPDATE) | Xung đột hiếm, không muốn giữ khóa dài |

---

## 4. Giao Thức Client ↔ Server

### 4.1. Đăng nhập & session secret
* `POST /api/auth/login` trả về `token` (Sanctum) và `session_secret` (32 byte ngẫu nhiên, base64).
* Server lưu `session_secret` **mã hóa** (Laravel `Crypt`) gắn với `personal_access_token_id`; xóa khi token bị revoke/hết hạn.
* Mỗi lần login ra secret mới, nên lộ secret của phiên cũ không ảnh hưởng phiên mới.
* Token có hạn (ví dụ 24 giờ).

### 4.2. Headers bắt buộc cho `POST /api/saves/*`

| Header | Ý nghĩa |
|---|---|
| `Authorization: Bearer <token>` | Sanctum token |
| `X-Timestamp` | Unix epoch giây (UTC) |
| `Idempotency-Key` | UUID v4, mỗi **hành động lưu** một key (retry dùng lại key) |
| `X-Signature` | `hex(HMAC_SHA256(session_secret, signing_string))` |

### 4.3. Signing string (canonical)
```text
signing_string =
  UPPERCASE(HTTP_METHOD) + "\n" +
  REQUEST_PATH           + "\n" +   // ví dụ /api/saves/auto_save
  X-Timestamp            + "\n" +
  Idempotency-Key        + "\n" +
  HEX(SHA256(raw_body_bytes))
```
* Ký trên **raw body bytes** đúng như gửi đi, **không** parse rồi encode lại JSON (tránh lệch thứ tự key, khoảng trắng, định dạng số).
* Có method + path trong chuỗi ký để chữ ký của endpoint này không dùng lại được cho endpoint khác (vd. dùng chữ ký `save` cho `rollback`).
* Server so sánh bằng `hash_equals()` (constant-time).

### 4.4. Quy tắc xác thực request (theo thứ tự)
1. Thiếu header → `400 MISSING_HEADER`.
2. `|now − X-Timestamp| > 60s` → `403 REPLAY_DETECTED` (ghi tamper_log, reason `Stale Timestamp`).
3. Tính lại chữ ký, không khớp → `403 INVALID_SIGNATURE` (ghi tamper_log, reason `Invalid HMAC`).
4. Tra `Idempotency-Key` của user:
   * Chưa có → xử lý bình thường, lưu bản ghi trạng thái `processing`.
   * Đã có, **cùng** `request_hash` và đã hoàn tất → trả lại **nguyên response cũ** (kèm header `Idempotent-Replay: true`), không xử lý lại.
   * Đã có, **khác** `request_hash` → `422 IDEMPOTENCY_KEY_REUSED`.
   * Đang `processing` → `409 REQUEST_IN_PROGRESS`.

> **Vì sao thiết kế này chống replay mà vẫn cho phép retry hợp lệ?**
> Retry hợp lệ: client ký lại với timestamp mới, **giữ nguyên Idempotency-Key** và body → nhận response cũ. Attacker phát lại nguyên xi request bắt được trong 60 giây → cũng chỉ nhận response cũ, không có tác dụng phụ. Sau 60 giây → bị chặn bởi timestamp.

### 4.5. Error schema thống nhất
```json
{
  "error": {
    "code": "VERSION_CONFLICT",
    "message": "Save trên server mới hơn bản bạn đang giữ.",
    "details": {}
  },
  "request_id": "9f1c2b…"
}
```

| HTTP | `code` | Khi nào |
|---|---|---|
| 400 | `MISSING_HEADER` | Thiếu header ký |
| 401 | `UNAUTHENTICATED` | Token sai/hết hạn |
| 403 | `INVALID_SIGNATURE`, `REPLAY_DETECTED`, `SANITY_VIOLATION`, `ACCOUNT_COOLDOWN` | Phát hiện gian lận / bị khóa tạm |
| 404 | `SAVE_NOT_FOUND`, `SNAPSHOT_NOT_FOUND` | Không có dữ liệu |
| 409 | `VERSION_CONFLICT`, `REQUEST_IN_PROGRESS` | Xung đột phiên bản / request trùng đang chạy |
| 413 | `PAYLOAD_TOO_LARGE` | Quá 256 KB |
| 422 | `VALIDATION_FAILED`, `IDEMPOTENCY_KEY_REUSED` | Sai schema / dùng lại key với body khác |
| 429 | `RATE_LIMITED` | Vượt hạn mức (kèm `Retry-After`) |

---

## 5. Các Case Study Kỹ Thuật Chi Tiết

### 5.1. Anti-Tamper
* Cơ chế ký/replay: xem mục 4.
* **Lớp phòng thủ chính là Sanity Validator** (mục 5.2), HMAC chỉ lọc request sửa vặt/giả mạo thô.
* **Cooldown (Could):** nếu một user có ≥ 5 bản ghi `severity = high` trong 10 phút → khóa ghi save 15 phút (`403 ACCOUNT_COOLDOWN`). Lưu trạng thái ở Redis.

### 5.2. Logic Sanity Validator

**Dữ liệu đầu vào:** payload mới (`new`) và bản save hiện tại (`current`, đọc từ R2 theo `r2_path` hiện hành; có thể cache `turn_number` + `resources` ngay trong DB để tránh đọc R2 mỗi lần).

**Các rule (mỗi rule trả về mã lý do riêng):**

| Rule | Điều kiện hợp lệ | Mã lý do |
|---|---|---|
| R1 | `new.turn_number >= current.turn_number` | `TURN_REGRESSION` |
| R2 | `new.turn_number − current.turn_number <= max_turn_jump` (mặc định 5) | `TURN_JUMP_TOO_LARGE` |
| R3 | Nếu `turn_number` bằng nhau: nội dung phải không làm tăng tài nguyên | `RESOURCE_GAIN_WITHOUT_TURN` |
| R4 | Tài nguyên ≥ 0 và là số nguyên | `NEGATIVE_RESOURCE` |
| R5 | `gain(r) <= allowed_gain(r, Δturn)` với mỗi tài nguyên `r` | `RESOURCE_SPIKE` |
| R6 | `building.type` thuộc whitelist; `1 <= level <= max_level`; `slot` không trùng | `INVALID_BUILDING` |
| R7 | Số công trình/level không tăng quá `max_build_per_turn × Δturn` | `BUILDING_SPIKE` |
| R8 | `unlocked_sigils` ⊇ `current.unlocked_sigils` (không mất), mọi id thuộc whitelist, tăng tối đa N mỗi lần | `INVALID_SIGIL` |

**Công thức `allowed_gain` (R5):**
```text
income_per_turn(r) = base_income[r] + Σ production[building.type → r] × building.level   (dùng công trình của bản CURRENT)
allowed_gain(r, Δturn) = ceil( income_per_turn(r) × Δturn × tolerance ) + event_allowance[r]
gain(r) = max(0, new.resources[r] − current.resources[r])
```
* Chỉ chặn **tăng** bất thường. Giảm tài nguyên (chi tiêu) là hợp lệ miễn là ≥ 0.
* `tolerance` (mặc định 1.5) và `event_allowance` bù cho sự kiện/loot ngẫu nhiên.
* `silver_sigil` là tài nguyên hiếm: không dùng công thức sản lượng mà dùng trần cứng `max_silver_sigil_gain_per_save` (mặc định 2).

**Cấu hình (`config/crown_of_ash.php`) — không hard-code:**
```php
return [
    'max_payload_kb'                 => (int) env('COA_MAX_PAYLOAD_KB', 256),
    'max_turn_jump'                  => (int) env('COA_MAX_TURN_JUMP', 5),
    'tolerance'                      => (float) env('COA_TOLERANCE', 1.5),
    'timestamp_window_seconds'       => (int) env('COA_TIMESTAMP_WINDOW', 60),
    'save_disk'                      => env('SAVE_DISK', 'local'), // local | r2
    'allowed_slots'                  => ['auto_save', 'slot_1', 'slot_2'],
    'allowed_phases'                 => ['DAY_KINGDOM', 'NIGHT_FEAST', 'AUTOBATTLE'],
    'allowed_milestones'             => ['before_boss', 'before_shadow_feast'],
    'base_income'                    => ['wood' => 5, 'stone' => 3, 'food' => 8, 'silver_sigil' => 0],
    'production'                     => [
        'Farm'       => ['food' => 10],
        'Lumberyard' => ['wood' => 8],
        'Quarry'     => ['stone' => 6],
        'Forge'      => ['stone' => 4],
    ],
    'event_allowance'                => ['wood' => 50, 'stone' => 30, 'food' => 50, 'silver_sigil' => 0],
    'initial_cap'                    => ['wood' => 200, 'stone' => 150, 'food' => 250, 'silver_sigil' => 5],
    'initial_max_building_levels'    => 6,
    'max_silver_sigil_gain_per_save' => 2,
    'max_building_level'             => 3,
    'max_build_per_turn'             => 2,
    'building_whitelist'             => ['Farm', 'Lumberyard', 'Quarry', 'Forge', 'RuneTower', 'Barracks'],
    'sigil_whitelist'                => ['sigil_ember', 'sigil_blood_pact', 'sigil_ash_crown', 'sigil_void_ward'],
    'max_sigil_unlock_per_save'      => 2,
    'max_auto_snapshots'             => 10,
    'max_milestone_snapshots'        => 20,
    'cooldown_enabled'               => (bool) env('COA_COOLDOWN_ENABLED', true),
    'cooldown_threshold'             => (int) env('COA_COOLDOWN_THRESHOLD', 5),
    'cooldown_window_minutes'        => (int) env('COA_COOLDOWN_WINDOW_MINUTES', 10),
    'cooldown_duration_minutes'      => (int) env('COA_COOLDOWN_DURATION_MINUTES', 15),
];
```

**Khi vi phạm:** dừng xử lý, ghi `tamper_logs` (kèm rule vi phạm, `request_id` và `payload_snippet` ≤ 1 KB), kiểm tra ngưỡng kích hoạt `ACCOUNT_COOLDOWN`, trả `403 SANITY_VIOLATION`, `details.rule` cho biết mã lý do.

**Lưu ý đặc biệt về R4 & lần save đầu tiên:**
* `SaveGameRequest` **cố ý** không đặt `min:0` trên `game_data.resources.*` để payload tài nguyên âm đi tới `SanityValidator` (R4), trả `403 NEGATIVE_RESOURCE` và được ghi vào `tamper_logs` thay vì chỉ dừng ở `422`.
* Với lần save đầu tiên (`$current === null`): áp R4, `initial_cap` cho tài nguyên, `initial_max_building_levels` (≤ 6 tổng cấp công trình để chặn hack sản lượng ngay từ turn đầu) và `max_sigil_unlock_per_save` (≤ 2).

### 5.3. Optimistic Locking & Conflict Resolution

**Quy tắc:**
* `game_saves.version` bắt đầu từ 1, tăng 1 mỗi lần ghi thành công.
* Client gửi `base_version` = version của bản nó đã tải.
* `base_version` khớp version hiện tại → ghi; lệch → `409`.

**Cập nhật phải atomic (không dùng "đọc → so sánh → ghi"):**
```sql
UPDATE game_saves
   SET version = version + 1,
       turn_number = :turn,
       r2_path = :new_path,
       checksum = :checksum,
       file_size = :size,
       updated_at = NOW()
 WHERE id = :id
   AND version = :base_version;
-- affected_rows = 1 → thành công
-- affected_rows = 0 → xung đột → 409
```
Laravel: `GameSave::where('id', $id)->where('version', $base)->update([...])` rồi kiểm tra số dòng ảnh hưởng. Hai request song song cùng `base_version` chỉ một cái thành công.

**Response `409`:**
```json
{
  "error": {
    "code": "VERSION_CONFLICT",
    "message": "Save trên server mới hơn bản bạn đang giữ.",
    "details": {
      "client_base_version": 5,
      "server_version": 6,
      "server_turn": 14,
      "server_updated_at": "2026-05-20T09:12:44Z",
      "server_checksum": "ab12…"
    }
  },
  "request_id": "…"
}
```
Client chọn: (a) tải bản server (`GET`), hoặc (b) gửi lại với `force_overwrite = true` và `base_version` = `server_version`.

**`force_overwrite = true`:**
* Vẫn phải qua HMAC, rate limit và Sanity Validator (so với bản server hiện tại).
* Trước khi ghi: tự động tạo snapshot (`note = "Auto: before force_overwrite"`) cho bản server đang bị đè.
* Ghi một dòng audit vào `tamper_logs` với `severity = low`, `reason = "Force Overwrite"`.

### 5.4. Lưu trữ R2 bất biến & thứ tự ghi

**Đặt tên object:** `saves/{user_id}/{slot}/{uuid}.json.gz` (UUID sinh mỗi lần save, tránh hai request song song ghi trùng key).

**Luồng `POST /api/saves/{slot}`:**
1. Qua middleware + validate + sanity.
2. Chuẩn hóa JSON → tính `checksum` (SHA-256, chưa nén) → gzip → **upload lên R2** với key mới.
3. Mở transaction DB: conditional `UPDATE` (mục 5.3); nếu slot mới thì `INSERT` với `version = 1`.
4. `affected_rows = 0` → rollback, **xóa best-effort** object vừa upload, trả `409`.
5. Thành công → commit → `dispatch(CreateSnapshotJob)` (after commit) → lưu response vào idempotency → trả `200`.

**Xử lý lỗi:**
* Upload R2 lỗi → chưa chạm DB → trả `503 STORAGE_UNAVAILABLE`, an toàn để retry.
* DB lỗi sau upload → object mồ côi → dọn bằng `PruneOrphansJob` (scheduler hằng ngày): object trên R2 không được `game_saves` hay `save_snapshots` tham chiếu và cũ hơn 24 giờ thì xóa.

### 5.5. Snapshot & Rollback

**Snapshot (Queue Job `CreateSnapshotJob`):**
* Chạy sau mỗi lần save thành công và ở mốc quan trọng (client gửi `milestone` như `before_boss`, `before_shadow_feast` → lưu vào `note`).
* Job: kiểm tra object tồn tại → tải/đối chiếu checksum → insert `save_snapshots` (unique `game_save_id + version`) → áp retention.
* Vì object bất biến nên snapshot **không cần copy file**, chỉ ghi tham chiếu; việc có giá trị của Job là kiểm tra toàn vẹn và quản lý retention. *(Nếu vẫn muốn minh họa copy: copy sang prefix `snapshots/` bằng server-side copy của S3.)*
* Job idempotent, có `tries = 3`, `backoff = [10, 30, 60]`.

**Retention (`PruneSnapshotsJob`):** giữ 10 snapshot tự động gần nhất mỗi slot + tất cả snapshot có milestone (tối đa 20). Xóa object R2 chỉ khi không còn tham chiếu.

**Rollback `POST /api/saves/{slot}/rollback/{snapshotId}`:**
* Body: `{ "base_version": 7 }` — đi qua locking như save thường.
* Server **tạo version mới** (ví dụ v8) có nội dung của snapshot (server-side copy sang key mới, để mỗi version sở hữu object riêng), **không** ghi lùi version.
* Tự tạo snapshot cho bản hiện tại trước khi rollback (`note = "Auto: before rollback"`).
* Rollback là thao tác hợp lệ của server nên **không** áp rule R1 (cho phép `turn_number` lùi), nhưng ghi audit.

### 5.6. Idempotency
Bảng `idempotency_keys` (mục 6.5): lưu `request_hash`, `status`, `response_status`, `response_body`, `expires_at` (TTL 24 giờ). Unique `(user_id, key)` giúp hai request đồng thời cùng key chỉ một cái chiếm được.
* Nếu key đã tồn tại nhưng quá hạn (`expires_at < now()`): tự động xóa bản ghi cũ trước khi tạo bản ghi mới.
* Không cache response lỗi `5xx` (xóa bản ghi `processing` để client có thể retry an toàn khi R2/DB phục hồi).
* Dọn tự động bằng `PruneExpiredIdempotencyKeysJob` (chạy hằng giờ trong `routes/console.php`).

### 5.7. Rate Limiting & giới hạn tài nguyên

| Endpoint | Giới hạn | Khóa |
|---|---|---|
| `POST /api/auth/login` | 5/phút | IP |
| `POST /api/saves/*` | 10/phút | `user_id` |
| `GET /api/saves/*` & `/leaderboard` | 60/phút | `user_id` |
| Rollback | 3/phút | `user_id` |

* Vượt hạn → `429 RATE_LIMITED` theo schema thống nhất + header `Retry-After`.
* Giới hạn payload 256 KB (kiểm tra bằng `Content-Length` và kích thước raw body thực tế, áp cho cả `store` và `rollback`).
* Giới hạn số slot mỗi user (mặc định 3: `auto_save`, `slot_1`, `slot_2`).

### 5.8. Mô hình Offline-First & Local Checkpoint Queue (Outbox Sync)

Vì *Crown of Ash* là **game chơi được offline** (lưu tức thời xuống ổ đĩa local của người chơi, chỉ đồng bộ lên Cloud khi có mạng), giao thức client ↔ server áp dụng **Offline-First Outbox / Checkpoint Sync Pattern**:

1. **Khi mở game có mạng (Pull):**
   * Client gửi `GET /api/saves/{slot}` kèm header `If-None-Match: <local_checksum>`.
   * Nếu trùng `ETag` → server trả `304 Not Modified` (tiết kiệm băng thông, không giải nén JSON).
   * Nếu khác → so sánh `server_version` với `local_base_version` để cập nhật hoặc mở dialog giải quyết xung đột.
2. **Khi đang chơi offline (Local Checkpoint Queue):**
   * Mọi thao tác nhỏ lưu tức thời trên máy (0 request mạng).
   * Cứ mỗi mốc **≤ 5 lượt** (khuyến nghị gom 3–5 lượt/checkpoint, hoặc tại mỗi mốc `milestone`), client ghi 1 phần tử vào hàng đợi cục bộ `pending_syncs[]` gồm: `{ idempotency_key (UUID v4 cố định), milestone, game_data }`.
   * **Không ký HMAC lúc offline** vì `X-Timestamp` chỉ hợp lệ trong cửa sổ ±60 giây tại thời điểm gửi thật.
3. **Khi có mạng trở lại (Sequential FIFO Flush):**
   * Client đẩy tuần tự từng checkpoint trong `pending_syncs[]` lên `POST /api/saves/{slot}`:
     * Gắn `base_version = local_base_version`, ký HMAC với `X-Timestamp = now()` và giữ nguyên `idempotency_key` cố định của checkpoint đó.
     * **`200 OK`:** cập nhật `local_base_version = response.data.version`, xóa checkpoint khỏi queue, tiếp tục phần tử kế.
     * **Rớt mạng giữa chừng:** retry đúng checkpoint đó với cùng `Idempotency-Key` và `X-Timestamp` mới → không bao giờ bị ghi trùng version.
     * **`409 VERSION_CONFLICT`:** dừng queue, hiện hộp thoại kiểu Steam Cloud để người chơi chọn **Tải bản Cloud** (`GET` + xóa queue) hoặc **Giữ bản máy** (`force_overwrite = true` cho checkpoint đầu tiên → server tự snapshot bản Cloud cũ → tiếp tục đẩy phần còn lại).
     * **`429 RATE_LIMITED`:** đọc header `Retry-After`, tạm dừng rồi flush tiếp phần còn lại.
4. **Đánh giá chi phí R2 & Phương án mở rộng Hybrid (Hot/Cold):**
   * Với gói Free của Cloudflare R2 (**10 GB**, **1.000.000 Class A PUT/tháng**, **10.000.000 Class B GET/tháng**, **0 đồng egress**), kiến trúc Direct-to-R2 + Checkpoint Queue chịu được **> 1.500 DAU hoàn toàn miễn phí** (giả sử 20 save/user/ngày).
   * Nếu tương lai mở rộng thành game online real-time (hàng chục nghìn DAU, lưu mỗi vài giây), có thể nâng cấp thành **Hybrid Hot/Cold**: `auto_save` ghi tạm vào tầng nóng (MySQL/Redis AOF) trả về trong ~15ms, và dùng `FlushHotSavesToR2Job` gom đẩy bất biến lên R2 định kỳ mỗi 5 phút; các mốc `milestone`, `slot_1`, `slot_2` và `logout` vẫn đẩy thẳng lên R2 ngay.

---

## 6. Thiết Kế Database

### 6.1. `users`
`id`, `name`, `email` (unique), `password`, `timestamps`. Bảng `personal_access_tokens` của Sanctum thêm cột `session_secret_encrypted` (text, nullable).

### 6.2. `game_saves`
| Cột | Kiểu | Ghi chú |
|---|---|---|
| `id` | bigint PK | |
| `user_id` | FK users | on delete cascade |
| `slot_name` | enum/string | `auto_save`, `slot_1`, `slot_2` |
| `version` | unsigned int | default 1 |
| `turn_number` | unsigned int | |
| `resources` | json | cache tài nguyên để Sanity Validator không phải đọc R2 |
| `sanity_state` | json (nullable) | cache `buildings` & `unlocked_sigils` cho R5/R7/R8 |
| `r2_path` | string | object hiện hành trên R2/local |
| `checksum` | char(64) | SHA-256 |
| `file_size` | unsigned int | byte (sau nén) |
| `timestamps` | | |

Index: **unique `(user_id, slot_name)`**.

### 6.3. `save_snapshots`
`id`, `game_save_id` (FK), `version`, `turn_number`, `r2_path`, `checksum`, `note` (string, nullable), `is_milestone` (bool), `created_at`.
Index: **unique `(game_save_id, version)`**, index `(game_save_id, created_at)`.

### 6.4. `tamper_logs`
| Cột | Ghi chú |
|---|---|
| `id`, `user_id` (nullable), `slot_name` | |
| `reason` | `Invalid HMAC`, `Stale Timestamp`, `Negative Resource`, `Resource Spike`, `Turn Regression`, `Force Overwrite`… |
| `rule_code` | mã rule Sanity (`RESOURCE_SPIKE`…) |
| `severity` | `low` / `medium` / `high` |
| `action_taken` | `blocked`, `logged`, `cooldown` |
| `ip_address`, `user_agent` | |
| `request_id` | khớp với response |
| `payload_snippet` | ≤ 1 KB, đã cắt/ẩn |
| `created_at` | |

Index: `(user_id, created_at)`, `(severity, created_at)`.

### 6.5. `idempotency_keys`
`id`, `user_id`, `key` (string 64), `request_hash` (char 64), `status` (`processing`/`completed`), `response_status` (smallint), `response_body` (json), `expires_at`, `created_at`.
Index: **unique `(user_id, key)`**, index `expires_at`.

---

## 7. Danh Sách API Endpoints

| Method | Endpoint | Mô tả | Ký HMAC |
|---|---|---|---|
| POST | `/api/auth/login` | Đăng nhập, nhận `token` + `session_secret` | Không |
| POST | `/api/auth/logout` | Thu hồi token | Không |
| POST | `/api/saves/{slot}` | Lưu game | **Có** |
| GET | `/api/saves/{slot}` | Tải save mới nhất | Không (chỉ auth) |
| GET | `/api/saves/{slot}/snapshots` | Danh sách snapshot | Không |
| POST | `/api/saves/{slot}/rollback/{snapshotId}` | Rollback (tạo version mới + auto-snapshot bản cũ) | **Có** |
| GET | `/api/leaderboard` | Top 10 bảng xếp hạng từ Redis Sorted Set (`silver_sigil * 100000 + turn_number`) | Không |

### 7.1. `POST /api/saves/{slot}`

**Request body (ký trên raw body):**
```json
{
  "base_version": 1,
  "force_overwrite": false,
  "milestone": null,
  "game_data": {
    "turn_number": 12,
    "phase": "DAY_KINGDOM",
    "resources": { "wood": 150, "stone": 80, "food": 200, "silver_sigil": 3 },
    "buildings": [
      { "slot": 1, "type": "Farm", "level": 2 },
      { "slot": 2, "type": "Lumberyard", "level": 1 },
      { "slot": 3, "type": "Forge", "level": 1 }
    ],
    "unlocked_sigils": ["sigil_ember", "sigil_blood_pact"]
  }
}
```
* Slot mới: `base_version = 0`.

**Response `200`:**
```json
{
  "data": {
    "slot": "auto_save",
    "version": 2,
    "turn_number": 12,
    "checksum": "ab12…",
    "updated_at": "2026-05-20T09:12:44Z"
  },
  "request_id": "…"
}
```

### 7.2. `GET /api/saves/{slot}`
Trả về metadata + `game_data`; header `ETag` = checksum, hỗ trợ `If-None-Match` → `304`.
```json
{
  "data": {
    "version": 2,
    "turn_number": 12,
    "checksum": "ab12…",
    "updated_at": "…",
    "game_data": { "…": "…" }
  }
}
```
Server giải nén từ R2, so lại checksum; sai → `500 SAVE_CORRUPTED` và gợi ý rollback.

### 7.3. `GET /api/saves/{slot}/snapshots`
```json
{
  "data": [
    { "id": 31, "version": 5, "turn_number": 10, "note": "Before Boss", "is_milestone": true, "created_at": "…" }
  ]
}
```

### 7.4. `POST /api/saves/{slot}/rollback/{snapshotId}`
Body: `{ "base_version": 7 }` → `200` với `version` mới (ví dụ 8).

---

## 8. Validate Schema (FormRequest)

| Trường | Rule |
|---|---|
| `base_version` | bắt buộc, integer ≥ 0 |
| `force_overwrite` | boolean, mặc định false |
| `milestone` | nullable, in: `before_boss`, `before_shadow_feast` |
| `game_data.turn_number` | bắt buộc, integer, 0–100000 |
| `game_data.phase` | bắt buộc, in: `DAY_KINGDOM`, `NIGHT_FEAST`, … |
| `game_data.resources.*` | bắt buộc, integer, 0–1,000,000 |
| `game_data.buildings` | array, tối đa 30 phần tử |
| `game_data.buildings.*.slot` | integer ≥ 1, không trùng |
| `game_data.buildings.*.type` | in whitelist |
| `game_data.buildings.*.level` | integer 1–`max_building_level` |
| `game_data.unlocked_sigils.*` | string, in whitelist, distinct |
| Khóa lạ | Từ chối (hoặc loại bỏ) để tránh nhét dữ liệu rác |

---

## 9. Web Dashboard (Laravel Blade + Tailwind)

Ưu tiên làm theo thứ tự: **Simulator → Inspector → Overview**.

### 9.1. Demo Simulator (Playground) — ưu tiên cao nhất
Các nút gọi API thật (qua controller nội bộ ký HMAC bằng secret của user demo):

| Nút | Hành vi | Kết quả cần hiển thị |
|---|---|---|
| Gửi Save hợp lệ | Gửi payload chuẩn, `turn` +1 | `200`, version tăng |
| Hack chữ ký HMAC | Sửa 1 byte body sau khi ký | `403 INVALID_SIGNATURE` |
| Replay Attack (cũ) | Gửi lại request với timestamp cũ 5 phút | `403 REPLAY_DETECTED` |
| Replay Attack (trong 60s) | Gửi lại nguyên xi | `200` + `Idempotent-Replay: true`, version **không** tăng |
| Hack tài nguyên | Ký đúng nhưng `wood = 99999` | `403 SANITY_VIOLATION` (`RESOURCE_SPIKE`) |
| Lùi lượt | `turn_number` nhỏ hơn hiện tại | `403 TURN_REGRESSION` |
| 2 máy lưu đè | Bắn 2 request song song cùng `base_version` | 1× `200`, 1× `409` |
| Force overwrite | Giải quyết conflict bằng ghi đè | `200`, có snapshot tự động |
| Spam | Gửi 15 request liên tiếp | `429` từ request thứ 11 |
| Rollback | Khôi phục snapshot | Version mới, nội dung cũ |

Mỗi nút hiển thị: request (headers + body rút gọn), response, HTTP status, thời gian, và dòng `tamper_logs` vừa sinh ra.

### 9.2. Cloud Save Inspector & Rollback UI
* Danh sách slot theo user: version, turn, kích thước, checksum, cập nhật lần cuối, số lượng snapshot.
* Modal **Chi tiết / Rollback**: tải & giải nén JSON từ R2/local, hiển thị danh sách Snapshot (phân biệt Milestone và Auto Snapshot) kèm nút **Rollback 1-click** trực tiếp trên UI.
* Tích hợp bảng **Top 10 Leaderboard (Redis ZSET)** và bộ lọc `tamper_logs` theo mức độ (`Tất cả` / `High` / `Low`), tự động làm mới live qua `GET /dashboard/state` mà không cần reload trang.

### 9.3. Overview & Bảo mật Admin
* Bốn chỉ số KPI: tổng số save & dung lượng (KB), tổng số Snapshot (Queue), lượt bị chặn hack (`severity = high`), số `409 Conflict` & `Force Overwrite`.
* Bảo vệ toàn bộ route `/dashboard*` bằng middleware `DashboardAdminAuth` (HTTP Basic Auth, bật/tắt qua `COA_ADMIN_AUTH_ENABLED=true`, cấu hình `COA_ADMIN_USER`/`COA_ADMIN_PASSWORD` trong `.env`); Simulator dùng user demo riêng (`player@test.com`) và tái sử dụng token qua cache.

---

## 10. Kế Hoạch Kiểm Thử

Viết test **ngay sau khi làm xong tính năng**, không dồn vào cuối. Hiện bộ test đã đạt **21 passed (140 assertions)** trên PHPUnit 12 + test concurrency song song thật qua `Http::pool` trên MySQL 8.

### 10.1. Feature Tests (PHPUnit)

**Auth & chữ ký**
- [x] Login trả `token` + `session_secret`, lỗi sai mật khẩu / validation trả đúng error schema thống nhất
- [x] Logout thu hồi token, request sau trả `401 UNAUTHENTICATED` theo schema thống nhất
- [x] Thiếu header → `400 MISSING_HEADER`
- [x] Save hợp lệ → `200`
- [x] Sai chữ ký → `403 INVALID_SIGNATURE` + có dòng `tamper_logs`
- [x] Sửa 1 byte body sau khi ký → `403 INVALID_SIGNATURE`
- [x] Timestamp cũ > 60s & tương lai > 60s → `403 REPLAY_DETECTED`
- [x] Chữ ký của endpoint A không dùng được cho endpoint B (`403`)
- [x] `ACCOUNT_COOLDOWN` tự khóa `403` sau khi đạt ngưỡng lỗi `severity = high`

**Idempotency**
- [x] Gửi 2 lần cùng key + body → 1 lần ghi, lần 2 trả response cũ + `Idempotent-Replay: true`
- [x] Cùng key, khác body → `422 IDEMPOTENCY_KEY_REUSED`
- [x] Retry với timestamp mới, cùng key → trả response cũ

**Optimistic Locking**
- [x] `base_version` đúng → version tăng 1
- [x] `base_version` cũ → `409 VERSION_CONFLICT` kèm metadata server
- [x] `force_overwrite = true` → `200`, tạo auto-snapshot bản bị đè (`Auto: before force_overwrite`), ghi audit log
- [x] **Concurrency thật trên MySQL 8:** 2 request song song cùng `base_version` (`Http::pool`) → đúng 1× `200`, 1× `409`
- [x] Conflict thì object R2 vừa upload bị dọn

**Sanity**
- [x] `turn_number` lùi → `403 TURN_REGRESSION`
- [x] Nhảy lượt > `max_turn_jump` → `403 TURN_JUMP_TOO_LARGE`
- [x] Cùng lượt nhưng tăng tài nguyên → `403 RESOURCE_GAIN_WITHOUT_TURN`
- [x] Tài nguyên âm → `403 NEGATIVE_RESOURCE`
- [x] Tài nguyên / `silver_sigil` tăng vượt trần → `403 RESOURCE_SPIKE`
- [x] Tài nguyên giảm (chi tiêu) → `200`
- [x] Tăng cấp công trình vượt `max_build_per_turn * Δturn` → `403 BUILDING_SPIKE`
- [x] Mất sigil đã mở khóa / mở vượt trần → `403 INVALID_SIGIL`
- [x] Khóa lạ trong payload / `game_data` → `422 VALIDATION_FAILED`

**Snapshot, Rollback & Scheduled Jobs**
- [x] Save thành công → `CreateSnapshotJob` được dispatch (`Queue::fake()`)
- [x] Job verify SHA-256 checksum, idempotent khi chạy lại
- [x] Retention giữ đúng 10 auto snapshot, giữ nguyên milestone, xóa object không còn tham chiếu
- [x] Rollback tạo **version mới**, auto-snapshot bản hiện tại (`Auto: before rollback`), ghi audit log
- [x] Rollback với `base_version` cũ → `409 VERSION_CONFLICT`
- [x] `PruneOrphansJob` dọn đúng object mồ côi quá hạn

**Rate limit, Bảo mật ngang quyền & Storage**
- [x] Request thứ 11 trong 1 phút → `429 RATE_LIMITED` + `Retry-After`
- [x] Payload > 256 KB → `413 PAYLOAD_TOO_LARGE`
- [x] Không thể xem/rollback save của user khác (`404 SAVE_NOT_FOUND`)
- [x] Dashboard `DashboardAdminAuth` chặn `401` khi bật `COA_ADMIN_AUTH_ENABLED=true`
- [x] `GET` phát hiện checksum sai → `500 SAVE_CORRUPTED`; kiểm tra upload/download thật trên Cloudflare R2 bucket `cloudsave`

### 10.2. Chạy test song song
Dùng script hoặc test dùng nhiều process (`Process::pool` / `curl &`) để bắn 2 request cùng lúc vào server thật (không dùng SQLite in-memory cho test concurrency; dùng MySQL/Postgres thật).

---

## 11. Lộ Trình 7 Ngày (Có Buffer & Definition of Done)

| Ngày | Công việc | Definition of Done |
|---|---|---|
| **1** | Khởi tạo Laravel, `.env`, disk `local`/`r2`, migrations (6 bảng), Sanctum login + `session_secret`, error handler thống nhất, cấu hình CI chạy test | Login ra token+secret; `php artisan migrate` sạch; test login xanh |
| **2** | `POST/GET /api/saves/{slot}` + upload R2 bất biến + **optimistic locking atomic** + FormRequest | Test save/get/409 xanh; có test concurrency 2 request |
| **3** | Middleware HMAC + timestamp, Idempotency, `SanityValidator` + config, `tamper_logs` | Mọi case bảo mật trong 10.1 xanh |
| **4** | `CreateSnapshotJob`, `PruneSnapshotsJob`, Rollback API, Rate Limit, payload guard | Snapshot + rollback + 429 + 413 có test xanh |
| **5** | Dashboard: **Simulator** → Inspector → Overview | Mọi nút Simulator chạy được, hiển thị response |
| **6** | **Buffer + hoàn thiện:** sửa bug tồn đọng, bổ sung test còn thiếu, scheduler dọn orphan/idempotency, seed dữ liệu demo, README | `php artisan test` xanh 100%; chạy được từ máy sạch theo README |
| **7 (T6)** | Slide, rehearsal 2 lần, quay video demo dự phòng. **Không làm tính năng mới** | Demo trơn tru; có video backup; có slide threat model |

### Đường cắt khi trễ tiến độ (cắt theo thứ tự)
1. Dashboard Overview → chỉ giữ 3 con số.
2. Inspector → chỉ giữ "Xem JSON".
3. `PruneSnapshotsJob` / cooldown → bỏ, ghi vào "Hướng phát triển".
4. Rollback UI → chỉ demo bằng API/Postman.
5. **Không cắt:** HMAC, replay, sanity, locking, test.

---

## 12. Kịch Bản Demo (≈ 10 phút)

1. **(1′)** Bài toán: itch.io không có Cloud Save → cần hệ thống tự dựng; trình bày threat model (mục 2).
2. **(1′)** Kiến trúc & thứ tự middleware.
3. **(5′)** Demo Simulator theo thứ tự:
   Gửi save hợp lệ → Hack chữ ký → Replay → Hack tài nguyên → 2 máy lưu đè (409) → Force overwrite → Rollback.
   Mỗi bước mở `tamper_logs` / Inspector để thấy kết quả.
4. **(2′)** Chạy `php artisan test` → toàn bộ xanh; nhấn mạnh test concurrency.
5. **(1′)** Hạn chế đã biết & hướng phát triển; Q&A.

**Dự phòng:** video demo; `SAVE_DISK=local` nếu R2/mạng lỗi; DB đã seed sẵn.

---

## 13. Câu Hỏi Dự Kiến & Hướng Trả Lời

| Câu hỏi | Hướng trả lời |
|---|---|
| Secret nằm ở client, hack được thì sao? | Đúng, HMAC chỉ nâng ngưỡng. Dùng per-session secret, và lớp thật là server-side sanity + rate limit + cooldown; thiệt hại bị giới hạn bởi `allowed_gain`. Hướng xa hơn: attestation / server-authoritative cho các hành động quan trọng. |
| Vì sao optimistic chứ không pessimistic lock? | Xung đột hiếm; không muốn giữ khóa trong lúc client chơi/mạng chậm; conditional UPDATE rẻ và atomic. |
| Vì sao lưu R2 thay vì DB? | Save lớn dần, R2 rẻ, không phí egress; DB chỉ giữ metadata nhỏ để truy vấn nhanh. |
| Sao snapshot không copy file? | Object đã bất biến theo version nên chỉ cần tham chiếu; Job dùng để kiểm tra toàn vẹn và retention. |
| Replay trong 60s thì sao? | Request trùng Idempotency-Key trả response cũ, không đổi state. |
| Upload R2 xong mà DB lỗi? | Object mồ côi, dọn bằng `PruneOrphansJob`; ngược lại không xảy ra vì upload trước, commit sau. Tác vụ post-commit (Queue/Redis) tách khỏi `catch` xóa file nên lỗi Redis không bao giờ xóa nhầm bản đã commit. |
| Game chơi offline nhiều lượt rồi mới bật mạng sync thì sao? | Dùng **Local Checkpoint Queue (Outbox)**: client gom mỗi ≤ 5 lượt thành 1 checkpoint kèm `Idempotency-Key` cố định; khi có mạng sẽ ký HMAC mới và đẩy tuần tự FIFO. Vừa không bị chặn oan `TURN_JUMP_TOO_LARGE`, vừa không phải nới lỏng chống gian lận. |
| Mỗi lần save đều ghi R2 có tốn tiền / chậm không? | Game offline-first chỉ sync ở mốc End Turn / Milestone / thoát game. Gói Free R2 (1 triệu PUT/tháng, 0 đồng egress) chịu được > 1.500 DAU miễn phí. Nếu mở rộng lên game online real-time, dùng kiến trúc **Hybrid** (tầng nóng MySQL/Redis AOF + Queue flush định kỳ lên R2). |
| Scale 100k user? | Stateless API scale ngang; Redis cho rate limit/cooldown/leaderboard; queue worker tách riêng; Hybrid Hot/Cold tier giảm 80–90% PUT lên R2; partition theo `user_id`; R2 scale gần như không giới hạn. |

---

## 14. Rủi Ro & Giảm Thiểu

| Rủi ro | Giảm thiểu |
|---|---|
| Lỗi credentials/CORS R2 làm mất cả ngày 1–2 | Dev bằng disk `local` trước, bật R2 sau khi API ổn |
| Chữ ký lệch giữa client và server | Ký trên raw body, có test vector cố định dùng chung |
| Race condition khó tái hiện | Viết test concurrency sớm (ngày 2) trên DB thật |
| Queue worker không chạy lúc demo | Chạy `queue:work` trong supervisor/tab riêng; có fallback `QUEUE_CONNECTION=sync` |
| Trễ tiến độ | Áp dụng "đường cắt" ở mục 11 |

---

## 15. Hướng Phát Triển (Sau Báo Cáo)
* **Client SDK cho Unity 6:** tích hợp **Local Checkpoint Queue (Outbox Sync)**, ký HMAC raw body, retry với `Idempotency-Key`, xử lý `Retry-After` và UI giải quyết xung đột kiểu Steam Cloud.
* **Merch & Digital Supporter Shop tích hợp SePay (VietQR + Webhook):** bán merch vật lý (*Crown of Ash*) và Digital Supporter Pack, áp dụng **Webhook Idempotency** (`sepay_transaction_id` unique), **Atomic Stock Locking** chống bán âm kho, xử lý đơn thiếu tiền / hết hạn QR qua Scheduled Job và cấp quyền lợi tự động vào tài khoản game.
* **Hybrid Storage Tier (Hot/Cold):** bổ sung tầng nóng MySQL/Redis + `FlushHotSavesToR2Job` nếu mở rộng sang chế độ online real-time tần suất cao.
* **Đăng ký/đăng nhập OAuth (itch.io)**, quản lý phiên đăng nhập theo nhiều thiết bị.
* **Mã hóa dữ liệu save at-rest**, ký bằng khóa bất đối xứng, và chuyển sang **Server-authoritative** cho các hành động có giá trị cao (boss, mở khóa sigil).
* **Giám sát:** Prometheus/Grafana, cảnh báo khi tỉ lệ tamper hoặc lỗi R2 tăng bất thường.
