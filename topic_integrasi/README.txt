PANDUAN SINGKAT

1. Simpan folder ini di:
   htdocs/training_api/topic_integrasi/

2. Struktur folder:
   topic_integrasi/
   ├── books_api/
   ├── inventory_api/
   └── integrator/

3. URL pengujian:
   - Books API:
     http://localhost/training_api/topic_integrasi/books_api/index.php?request=books

   - Inventory API:
     http://localhost/training_api/topic_integrasi/inventory_api/index.php?request=inventory

   - Hasil integrasi:
     http://localhost/training_api/topic_integrasi/integrator/combine.php

4. Jika hasil integrasi error, cek:
   - Apache/XAMPP sudah jalan
   - Folder project sudah benar
   - URL di combine.php sudah sesuai lokasi project Anda
