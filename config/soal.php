<?php

// Format tiap soal: [pertanyaan, [4 pilihan], nomor urut jawaban benar (mulai 0), penjelasan (boleh kosong), pesan kalau benar (boleh kosong)]
return [
    'matematika' => [
        'pemula' => [
            [['Angka setelah 7 adalah?', [6, 8, 9, 10], 1], ['Mana angka yang paling besar?', [3, 9, 5, 7], 1]],
            [['8 + 5 = ?', [12, 13, 14, 15], 1, 'Pecah 5 menjadi 2 dan 3. Tambahkan 2 ke 8 agar menjadi 10, lalu tambahkan 3.', 'Benar! Kamu sudah menambahkan lima satuan.'], ['13 - 4 = ?', [7, 8, 9, 10], 2, 'Kurangi 13 dengan 3 dulu agar menjadi 10. Kurangi 1 lagi, hasilnya 9.', 'Benar! Kamu sudah mengurangi empat satuan.']],
        ],
        'menengah' => [
            [['6 × 4 = ?', [20, 22, 24, 28], 2], ['35 ÷ 5 = ?', [5, 6, 7, 8], 2]],
            [['Setengah ditulis?', ['1/2', '1/3', '1/4', '2/1'], 0], ['1/4 + 2/4 = ?', ['1/4', '2/4', '3/4', '4/4'], 2]],
        ],
        'lanjutan' => [
            [['KPK dari 4 dan 6 = ?', [10, 12, 18, 24], 1], ['FPB dari 12 dan 18 = ?', [2, 3, 6, 9], 2]],
            [['1 meter = ... cm', [10, 100, 1000, 60], 1], ['Luas persegi bersisi 5 cm (cm²)?', [10, 20, 25, 30], 2]],
        ],
    ],
    'bahasa-indonesia' => [
        'pemula' => [
            [['Huruf pertama kata "bola"?', ['a', 'b', 'd', 'o'], 1], ['Manakah huruf vokal?', ['k', 'm', 'i', 's'], 2]],
            [['Aku ... buku.', ['baca', 'minum', 'tidur', 'lari'], 0], ['Ibu memasak di ...', ['dapur', 'langit', 'sepatu', 'pensil'], 0]],
        ],
        'menengah' => [
            [['"Siti menyiram bunga." Siapa yang menyiram?', ['Ibu', 'Siti', 'Budi', 'Ayah'], 1], ['Ide utama paragraf disebut?', ['Judul', 'Gagasan pokok', 'Tanda baca', 'Sampul'], 1]],
            [['Kalimat diakhiri dengan tanda?', ['Titik', 'Koma', 'Hubung', 'Petik'], 0], ['Penulisan yang benar?', ['saya di bandung.', 'Saya di Bandung.', 'saya Di bandung', 'Saya di bandung'], 1]],
        ],
        'lanjutan' => [
            [['Teks berisi langkah membuat sesuatu disebut?', ['Narasi', 'Prosedur', 'Puisi', 'Deskripsi'], 1], ['Teks yang menggambarkan suatu benda?', ['Deskripsi', 'Prosedur', 'Pantun', 'Surat'], 0]],
            [['Kata untuk menyampaikan pendapat?', ['Menurut saya', 'Pada suatu hari', 'Pertama, potong', 'Halo'], 0], ['Saat teman berpendapat, kita sebaiknya?', ['Memotong', 'Mendengarkan', 'Mengejek', 'Pergi'], 1]],
        ],
    ],
    'ipas' => [
        'pemula' => [
            [['Manakah makhluk hidup?', ['Batu', 'Kucing', 'Meja', 'Sepatu'], 1], ['Manakah benda tak hidup?', ['Pohon', 'Ikan', 'Kursi', 'Ayam'], 2]],
            [['Kita melihat dengan?', ['Mata', 'Hidung', 'Lidah', 'Telinga'], 0], ['Indra pengecap adalah?', ['Kulit', 'Lidah', 'Mata', 'Hidung'], 1]],
        ],
        'menengah' => [
            [['Bagian tumbuhan yang menyerap air?', ['Daun', 'Bunga', 'Akar', 'Buah'], 2], ['Ikan bernapas dengan?', ['Paru-paru', 'Insang', 'Kulit', 'Hidung'], 1]],
            [['Awan gelap menandakan akan?', ['Hujan', 'Cerah', 'Panas', 'Malam'], 0], ['Air berubah jadi uap disebut?', ['Membeku', 'Menguap', 'Mencair', 'Mengembun'], 1]],
        ],
        'lanjutan' => [
            [['Sumber energi terbesar bagi bumi?', ['Bulan', 'Matahari', 'Lampu', 'Lilin'], 1], ['Magnet dapat menarik?', ['Kayu', 'Kertas', 'Besi', 'Plastik'], 2]],
            [['Orang yang membeli barang disebut?', ['Produsen', 'Konsumen', 'Penjual', 'Distributor'], 1], ['Sikap terhadap budaya berbeda?', ['Menghargai', 'Mengejek', 'Melarang', 'Menjauhi'], 0]],
        ],
    ],
    'bahasa-inggris' => [
        'pemula' => [
            [['"Selamat pagi" in English?', ['Good night', 'Good morning', 'Goodbye', 'Thank you'], 1], ['"My ... is Budi."', ['name', 'book', 'color', 'age'], 0]],
            [['What number is "five"?', [4, 5, 9, 15], 1], ['"Merah" in English?', ['Blue', 'Green', 'Red', 'Yellow'], 2]],
        ],
        'menengah' => [
            [['My mother\'s husband is my ...', ['uncle', 'father', 'brother', 'sister'], 1], ['The opposite of "tall" is?', ['short', 'big', 'long', 'thin'], 0]],
            [['07.00 is ... o\'clock.', ['five', 'six', 'seven', 'eight'], 2], ['I ... my teeth every morning.', ['brush', 'eat', 'read', 'sleep'], 0]],
        ],
        'lanjutan' => [
            [['Where do we borrow books?', ['Bank', 'Library', 'Market', 'Station'], 1], ['"Belok kiri" in English?', ['Turn left', 'Turn right', 'Go straight', 'Stop'], 0]],
            [['She ... to school every day.', ['go', 'goes', 'going', 'gone'], 1], ['The sun ... in the east.', ['rise', 'rises', 'rising', 'risen'], 1]],
        ],
    ],
];