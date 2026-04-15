<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> <!-- Menentukan encoding karakter -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Agar tampilan responsif di mobile -->
    <title>Chatbot Gemini</title> <!-- Judul halaman -->

    <style>
        body {
            font-family: Arial, sans-serif; /* Font utama */
            max-width: 800px;              /* Lebar maksimum konten */
            margin: 20px auto;             /* Posisi di tengah dengan margin */
            padding: 20px;                 /* Jarak dalam konten */
        }

        #chat-container {
            border: 1px solid #ccc;        /* Border abu-abu */
            border-radius: 8px;            /* Sudut melengkung */
            padding: 15px;                 /* Jarak dalam */
            height: 400px;                 /* Tinggi area chat */
            overflow-y: auto;              /* Scroll vertikal jika konten penuh */
            margin-bottom: 15px;           /* Jarak bawah */
            background: #fafafa;           /* Warna latar belakang */
        }

        .user-message {
            background-color: #dbeafe;     /* Warna biru muda untuk pesan user */
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            text-align: right;             /* Pesan user rata kanan */
        }

        .bot-message {
            background-color: #f1f5f9;     /* Warna abu muda untuk pesan bot */
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            text-align: left;              /* Pesan bot rata kiri */
        }

        .input-area {
            display: flex;                 /* Input dan tombol sejajar */
            gap: 10px;                     /* Jarak antar elemen */
        }

        #user-input {
            flex: 1;                       /* Input memenuhi ruang tersisa */
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            background: #2563eb;           /* Warna biru tombol */
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;           /* Warna biru lebih gelap saat hover */
        }
    </style>
</head>
<body>

    <h2>Chatbot Gemini API</h2> <!-- Judul halaman -->

    <div id="chat-container"></div> <!-- Area untuk menampilkan percakapan -->

    <div class="input-area">
        <input type="text" id="user-input" placeholder="Tulis pertanyaan Anda..."> <!-- Input user -->
        <button onclick="sendMessage()">Kirim</button> <!-- Tombol kirim -->
    </div>

    <script>
        // Fungsi untuk mencegah XSS dengan meng-escape teks
        function escapeHtml(text) {
            const div = document.createElement("div");
            div.innerText = text;
            return div.innerHTML;
        }

        // Fungsi untuk mengirim pesan ke server
        async function sendMessage() {
            const input = document.getElementById("user-input");
            const container = document.getElementById("chat-container");
            const message = input.value.trim();

            if (!message) return; // Jika kosong, hentikan

            // Tambahkan pesan user ke chat container
            container.innerHTML += `<div class="user-message">${escapeHtml(message)}</div>`;
            input.value = ""; // Kosongkan input
            container.scrollTop = container.scrollHeight; // Scroll ke bawah

            try {
                // Kirim request ke server (gemini-api.php)
                const response = await fetch("gemini-api.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ prompt: message }) // Kirim prompt user
                });

                // Ambil response JSON dari server
                const data = await response.json();
                const reply = data.reply || "Tidak ada jawaban dari server.";

                // Tambahkan jawaban bot ke chat container
                container.innerHTML += `<div class="bot-message">${escapeHtml(reply)}</div>`;
                container.scrollTop = container.scrollHeight;
            } catch (error) {
                // Jika error, tampilkan pesan error
                container.innerHTML += `<div class="bot-message">Terjadi error: ${escapeHtml(error.message)}</div>`;
                container.scrollTop = container.scrollHeight;
            }
        }

        // Event listener: tekan Enter untuk kirim pesan
        document.getElementById("user-input").addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                sendMessage();
            }
        });
    </script>

</body>
</html>
