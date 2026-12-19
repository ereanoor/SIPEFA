# Entity Relationship Diagram (ERD) — SIPEFA

Diagram berikut memodelkan 4 entitas utama pada basis data **SIPEFA (Sistem Pelaporan Fasilitas Rusak)** beserta relasi dan kunci asingnya.

```mermaid
erDiagram
    USERS ||--o{ REPORTS : "membuat (user_id)"
    USERS ||--o{ REPORT_UPDATES : "mencatat (user_id)"
    LOCATIONS ||--o{ REPORTS : "lokasi kejadian (location_id)"
    REPORTS ||--o{ REPORT_UPDATES : "memiliki riwayat (report_id)"
    REPORTS ||--o{ REPORTS : "digabung dari duplikat (duplicate_of)"

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        enum role "pelapor | petugas"
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    LOCATIONS {
        bigint id PK
        string building "UK(building, room)"
        string room "UK(building, room)"
        timestamp created_at
        timestamp updated_at
    }

    REPORTS {
        bigint id PK
        bigint user_id FK
        bigint location_id FK
        string title
        text description
        enum category "listrik | ac | proyektor | furnitur | air | jaringan | lainnya"
        enum priority "rendah | sedang | tinggi"
        enum status "baru | diproses | selesai | ditolak"
        bigint duplicate_of FK "nullable -> reports.id"
        timestamp created_at
        timestamp updated_at
    }

    REPORT_UPDATES {
        bigint id PK
        bigint report_id FK
        bigint user_id FK
        enum status "baru | diproses | selesai | ditolak"
        text note "nullable"
        timestamp created_at
        timestamp updated_at
    }
```

## Ringkasan Relasi & Integritas Data

1. **`users` (1) -> `reports` (N)**
   Setiap pengguna (`pelapor`) dapat membuat banyak laporan (`User::reports()`), dan setiap laporan dimiliki satu pengguna (`Report::user()`).
2. **`locations` (1) -> `reports` (N)**
   Setiap ruangan pada suatu gedung (`unique(building, room)`) dapat memiliki banyak laporan (`Location::reports()`). Foreign key menggunakan `restrictOnDelete()` agar lokasi yang memiliki riwayat laporan tidak dapat terhapus.
3. **`reports` (1) -> `report_updates` (N)**
   Pembuatan laporan serta setiap perubahan status atau penggabungan duplikat oleh petugas otomatis menambah baris kronologis pada `report_updates` (`Report::reportUpdates()`).
4. **`reports` (1) -> `reports` (N) via `duplicate_of`**
   Relasi *self-referencing* untuk menautkan laporan duplikat ke laporan induk (`Report::duplicateOf()` dan `Report::duplicates()`), dengan `nullOnDelete()`.
