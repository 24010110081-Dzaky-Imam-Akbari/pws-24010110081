# Web Service Wilayah (Province, City, District)

- **Nama**: Dzaky Imam Akbari
- **NIM**: 24010110081

## Perhitungan nomor provinsi

Nomor provinsi = (dua digit terakhir NIM mod 38) + 1
81 mod 38 = 5, lalu 5 + 1 = 6, yaitu **Sumatera Selatan** (kode 16).

## Menjalankan project

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve

Semua request memakai header `Accept: application/json`.

## Endpoint City

| GET | /api/cities | Daftar kota, paginasi 10, urut code | 200 |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi | 200 / 404 |
| GET | /api/cities/{city} | Detail kota beserta province | 200 / 404 |
| POST | /api/cities | Tambah kota | 201 / 422 |
| PUT / PATCH | /api/cities/{city} | Ubah kota | 200 / 422 |
| DELETE | /api/cities/{city} | Hapus kota (soft delete) | 204 / 409 |

## Endpoint District

| GET | /api/districts | Daftar kecamatan, paginasi 10, urut code | 200 |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota | 200 / 404 |
| GET | /api/districts/{district} | Detail kecamatan beserta city | 200 / 404 |
| POST | /api/districts | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | /api/districts/{district} | Ubah kecamatan | 200 / 422 |
| DELETE | /api/districts/{district} | Hapus kecamatan (soft delete) | 204 |

## Aturan hapus

- DELETE /api/provinces/{id} mengembalikan 409 "Province still has cities."
- DELETE /api/cities/{id} mengembalikan 409 "City still has districts."
