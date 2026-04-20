# TODO: Tambah Foto Buku - ✅ COMPLETE!

### Step 1: [DONE] Buat migration add_image_to_books_table
### Step 2: [DONE] Update migration + `php artisan migrate`
### Step 3: [DONE] Update app/Models/Book.php +image fillable
### Step 4: [DONE] Update Admin/BookController.php - validate + upload to storage/books
### Step 5: [DONE] Update admin/books/form.blade.php - input file + preview
### Step 6: [DONE] Update views display:
 - user/books/index.blade.php - card image
 - user/books/show.blade.php - hero image
 - admin/books/index.blade.php - table thumbnail
 - admin/books/show.blade.php - detail image
### Step 7: [DONE] `php artisan storage:link` + mkdir public/storage/books

**Test:**
1. `php artisan serve`
2. Admin → Books → Tambah/Edit → Upload foto JPG/PNG (≤2MB)
3. Lihat images di list/show user/admin
4. Path: storage/app/public/books/[timestamp_name.jpg]

**Fitur:**
- Upload auto-save filename timestamped
- Display responsive (card/table/hero)
- Edit preview gambar lama
- Nullable - placeholder auto no image

Foto buku SIAP! 📸 Lihat `/admin/books/create`

