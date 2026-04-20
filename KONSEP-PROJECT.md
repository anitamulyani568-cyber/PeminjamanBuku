# Konsep Sistem Peminjaman Buku Nita

## 🎯 Overview
Sistem manajemen perpustakaan digital untuk SMK Mutiara Bandung dengan fitur lengkap CRUD, limit peminjaman, denda otomatis, dan cetak laporan.

## 👥 User Roles
```
Admin: CRUD buku/user/pinjam, approve/return, cetak laporan
User: Lihat buku, ajukan pinjam, request return, lihat history
```

## 📚 Core Features

### 1. **Book Management** (Admin)
| Action | Status |
|--------|--------|
| Tambah/Edit/Hapus Buku | ✅ Image upload, validation |
| Stock management | ✅ Auto decrement/increment |
| Search & Pagination | ✅ |

### 2. **User Management** (Admin)
| Action | Status |
|--------|--------|
| CRUD Users | ✅ Show detail + active count |
| Role (admin/user) | ✅ Middleware protected |

### 3. **Peminjaman Flow**
```
1. User → Lihat buku → Ajukan pinjam (max 3 active)
2. Admin → Approve (check stock + max 3) → Status: borrowed  
3. User → Request return → Admin process → Calculate denda → returned
```

### 4. **Denda System**
```
Denda = hari telat × Rp2000
Auto calculated saat admin proses return
Saved di DB + shown di table/detail
```

### 5. **UI/UX**
- Bootstrap responsive
- Status badges rapih w/ descriptions
- Action buttons consistent
- Print-friendly laporan

## 🔧 Tech Stack
```
Laravel 11 + Blade
MySQL
Laragon (local)
Vite + Bootstrap 5
```

## 🚀 Production Ready Checklist
- [x] CRUD complete
- [x] Max 3 books validation
- [x] Denda working
- [x] Print laporan
- [x] Search/filter/pagination
- [x] Auth & roles
- [x] Image upload
- [x] Responsive UI

**Live: http://peminjamanbuku.test/admin**

**Next steps (optional):**
1. Email notifications
2. SMS via phone field
3. PDF export (DomPDF)
4. Dashboard charts
