# Changelog API Kasir POS

Semua perubahan penting pada API Kasir POS akan didokumentasikan di file ini.

Formatnya berdasarkan [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
dan proyek ini mengikuti [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-10-10

### Added
- Endpoint autentikasi: login, register, logout
- Endpoint produk: list produk, detail produk
- Endpoint kategori: list kategori
- Endpoint pesanan: buat pesanan, list pesanan customer, update status pesanan (kasir/admin)
- Endpoint transaksi: list transaksi (kasir/admin melihat semua, customer melihat miliknya)
- Autentikasi menggunakan Laravel Sanctum (Bearer Token)
- Dokumentasi OpenAPI v3
- Mock server menggunakan Swagger UI

### Security
- Bearer token authentication untuk semua endpoint kecuali login dan register
- Role-based access control (admin, kasir, customer)
