PANDUAN SINGKAT UJI COBA

1. Letakkan folder v1 dan v2 di dalam project lokal Anda.
2. Contoh struktur:
   htdocs/training_api/topic_versioning/v1/
   htdocs/training_api/topic_versioning/v2/

3. Contoh endpoint:
   V1 GET semua:
   http://localhost/training_api/topic_versioning/v1/index.php/books

   V1 GET detail:
   http://localhost/training_api/topic_versioning/v1/index.php/books/1

   V2 GET semua:
   http://localhost/training_api/topic_versioning/v2/index.php/books

   V2 GET detail:
   http://localhost/training_api/topic_versioning/v2/index.php/books/1

4. V1 hanya memiliki field:
   id, title, author

5. V2 menambahkan field:
   price, isbn

6. Body request POST/PUT/PATCH menggunakan raw JSON.
