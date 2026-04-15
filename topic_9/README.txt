PANDUAN UJI COBA

1. Simpan file index.php dan books.php di folder:
   htdocs/training_api/topic_9/v1/

2. Endpoint dasar:
   GET semua data:
   http://localhost/training_api/topic_9/v1/index.php/books

   GET detail:
   http://localhost/training_api/topic_9/v1/index.php/books?id=1

3. Untuk POST / PUT / PATCH gunakan Body -> x-www-form-urlencoded

Contoh POST:
URL:
http://localhost/training_api/topic_9/v1/index.php/books

Body:
title = Pemrograman PHP
author = Abdul Kadir

4. Contoh error yang bisa diuji:
- POST tanpa body -> 400
- PUT tanpa id -> 400
- GET id tidak ada -> 404
- Akses endpoint salah -> 404
- Method tidak didukung -> 405

5. Catatan:
- Kode ini masih memakai data dummy array, jadi perubahan data tidak disimpan permanen.
- Tujuannya untuk latihan penanganan error dan exception.
