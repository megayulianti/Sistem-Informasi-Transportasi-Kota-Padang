# 🚌 Sistem Informasi Transportasi Umum Trans Padang

Sistem Informasi Transportasi Umum Trans Padang adalah aplikasi berbasis website yang dirancang untuk **memudahkan masyarakat dalam memperoleh informasi mengenai transportasi umum Trans Padang**.

Sistem ini menyediakan informasi mengenai **halte, rute perjalanan bus, serta posisi bus secara real-time** sehingga pengguna dapat mengetahui rute yang tersedia dan merencanakan perjalanan dengan lebih mudah.

## 🎯 Tujuan Sistem

Sistem ini dikembangkan untuk:

* Memudahkan pengguna mendapatkan informasi transportasi Trans Padang.
* Menampilkan daftar halte yang tersedia.
* Menampilkan rute perjalanan bus.
* Membantu pengguna mengetahui posisi bus secara real-time.
* Mempermudah pengguna dalam merencanakan perjalanan.
* Membantu admin memperbarui informasi halte dan rute secara efisien.

## 👥 Hak Akses Pengguna

### 🧑 Pengguna

Pengguna dapat menggunakan sistem untuk:

* 📍 Melihat daftar halte Trans Padang.
* 🚌 Melihat rute bus yang tersedia.
* 🗺️ Melihat informasi lokasi/pergerakan bus secara real-time.
* 🧭 Mengetahui rute perjalanan yang dapat digunakan.
* 📅 Merencanakan perjalanan berdasarkan informasi transportasi yang tersedia.

### 👨‍💼 Admin

Admin memiliki akses khusus untuk mengelola informasi transportasi, seperti:

* Mengelola data halte.
* Menambahkan data halte baru.
* Mengubah informasi halte.
* Menghapus data halte.
* Mengelola data rute bus.
* Menambahkan rute baru.
* Mengubah informasi rute.
* Menghapus rute.
* Memastikan informasi transportasi yang ditampilkan tetap akurat dan terkini.

## 🚌 Fitur Utama

| Fitur                 | Deskripsi                                                  |
| --------------------- | ---------------------------------------------------------- |
| 📍 Data Halte         | Menampilkan informasi halte Trans Padang                   |
| 🚌 Data Rute          | Menampilkan rute bus yang tersedia                         |
| 🗺️ Google Maps       | Menampilkan informasi lokasi melalui integrasi Google Maps |
| 📡 Real-Time Tracking | Membantu pengguna mengetahui posisi bus secara real-time   |
| 👨‍💼 Admin Dashboard | Mengelola data halte dan rute bus                          |
| 🔐 Authentication     | Membatasi akses fitur pengelolaan kepada admin             |

## 🔄 Alur Sistem

```text
                    USER
                      │
                      ▼
             Membuka Website
                      │
          ┌───────────┴───────────┐
          ▼                       ▼
     Melihat Halte            Melihat Rute
          │                       │
          └───────────┬───────────┘
                      ▼
              Google Maps API
                      │
                      ▼
           Posisi Bus Real-Time
                      │
                      ▼
            Merencanakan Perjalanan


                    ADMIN
                      │
                      ▼
               Login Admin
                      │
          ┌───────────┴───────────┐
          ▼                       ▼
     Kelola Halte             Kelola Rute
          │                       │
          └───────────┬───────────┘
                      ▼
             Data Transportasi
                Ter-update
```

## 🔌 Integrasi REST API

Sistem ini memanfaatkan **REST API dan Google Maps** untuk mendukung penyajian informasi lokasi dan membantu pengguna mengetahui posisi bus secara real-time.

Integrasi API memungkinkan sistem untuk menghubungkan aplikasi dengan layanan eksternal sehingga informasi lokasi dapat digunakan sebagai bagian dari fitur transportasi.

## 🛠️ Teknologi yang Digunakan

* **PHP**
* **Laravel**
* **MySQL**
* **HTML**
* **CSS**
* **JavaScript**
* **Bootstrap**
* **REST API**
* **Google Maps API**
* **Git & GitHub**

## 📊 Manfaat Sistem

### Untuk Pengguna

Sistem membantu pengguna mendapatkan informasi transportasi dengan lebih cepat, mengetahui halte dan rute yang tersedia, serta membantu merencanakan perjalanan berdasarkan informasi posisi bus.

### Untuk Admin

Admin dapat mengelola dan memperbarui data halte serta rute bus melalui sistem sehingga informasi transportasi yang tersedia dapat tetap **akurat, terstruktur, dan terkini**.

## 💡 Project Highlights

Beberapa aspek yang menjadi fokus dalam project ini:

* **Web-based Transportation Information System**
* **CRUD Data Halte & Rute**
* **REST API Integration**
* **Google Maps Integration**
* **Real-Time Bus Location**
* **Role-Based Access**
* **Database Management**
* **Responsive Web Interface**

## 🚀 Project Goal

> **Membangun sistem informasi transportasi berbasis website yang menghubungkan informasi halte, rute, dan lokasi bus secara real-time sehingga pengguna dapat merencanakan perjalanan dengan lebih mudah dan pengelola dapat mengelola informasi transportasi secara efisien.**

---

### 👩‍💻 Developer

**Mega Yulianti**
Web Developer | PHP & Laravel Developer

**Focus:**
`PHP` • `Laravel` • `MySQL` • `REST API` • `JavaScript` • `Google Maps API`

⭐ Jika project ini menarik, jangan lupa memberikan **Star ⭐** pada repository ini.
