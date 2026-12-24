<?php

// Bank soal kuis AKSARA.
// Struktur: [mapel][level][lesson ke-1 = indeks 0, lesson ke-2 = indeks 1] => daftar soal.
// Format tiap soal:
//   [0] pertanyaan
//   [1] 4 pilihan jawaban
//   [2] nomor urut jawaban benar (mulai dari 0 = A)
//   [3] penjelasan (boleh kosong)
//   [4] pesan kalau jawaban benar (boleh kosong)
//   [5] pesan kalau jawaban salah (boleh kosong)
// Lesson 1 : dari dokumen "AKSARA Bank Soal dan Review Kuis Lesson 1" (5 soal x 20 poin).
// Lesson 2 : masih soal sementara, ganti kalau dokumen Lesson 2 sudah ada.
return [
    'matematika' => [
        'pemula' => [
            // Lesson 1
            [
                [
                    'Lambang bilangan dari kata tujuh adalah ...',
                    ['5', '6', '7', '8'],
                    2,
                    'Tujuh ditulis dengan angka 7.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Bilangan setelah 14 adalah ...',
                    ['13', '15', '16', '17'],
                    1,
                    'Urutan bilangan setelah 14 adalah 15.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Bilangan terbesar dari 12, 18, 15, dan 10 adalah ...',
                    ['12', '18', '15', '10'],
                    1,
                    'Di antara bilangan tersebut, 18 paling besar.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Ada 5 apel, lalu ditambah 3 apel. Jumlahnya adalah ...',
                    ['7', '9', '8', '6'],
                    2,
                    'Lima ditambah tiga sama dengan delapan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Pernyataan yang benar adalah ...',
                    ['9 lebih kecil dari 6', '9 lebih besar dari 6', '9 sama dengan 6', '6 lebih besar dari 9'],
                    1,
                    'Nilai 9 lebih besar daripada 6.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    '8 + 5 = ?',
                    [12, 13, 14, 15],
                    1,
                    'Pecah 5 menjadi 2 dan 3. Tambahkan 2 ke 8 agar menjadi 10, lalu tambahkan 3.',
                    'Benar! Kamu sudah menambahkan lima satuan.',
                ],
                [
                    '13 - 4 = ?',
                    [7, 8, 9, 10],
                    2,
                    'Kurangi 13 dengan 3 dulu agar menjadi 10. Kurangi 1 lagi, hasilnya 9.',
                    'Benar! Kamu sudah mengurangi empat satuan.',
                ],
            ],
        ],
        'menengah' => [
            // Lesson 1
            [
                [
                    'Bentuk penjumlahan berulang dari 4 × 3 adalah ...',
                    ['4 + 3', '3 + 3 + 3 + 3', '4 + 4 + 4', '3 + 4 + 3'],
                    1,
                    'Empat kelompok berisi 3 ditulis 3 + 3 + 3 + 3.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Hasil dari 7 × 6 adalah ...',
                    ['36', '40', '42', '48'],
                    2,
                    'Tujuh dikali enam sama dengan 42.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Hasil dari 56 ÷ 8 adalah ...',
                    ['6', '7', '8', '9'],
                    1,
                    'Karena 8 × 7 = 56, maka 56 ÷ 8 = 7.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Hasil dari 36 ÷ 6 adalah ...',
                    ['5', '6', '7', '8'],
                    1,
                    'Tiga puluh enam dibagi enam sama dengan enam.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Kebalikan dari 45 ÷ 9 = 5 adalah ...',
                    ['45 + 9 = 54', '9 × 5 = 45', '45 − 9 = 36', '45 × 9 = 405'],
                    1,
                    'Perkalian 9 × 5 = 45 membuktikan pembagian tersebut.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'Setengah ditulis?',
                    ['1/2', '1/3', '1/4', '2/1'],
                    0,
                ],
                [
                    '1/4 + 2/4 = ?',
                    ['1/4', '2/4', '3/4', '4/4'],
                    2,
                ],
            ],
        ],
        'lanjutan' => [
            // Lesson 1
            [
                [
                    'Salah satu faktor dari 24 adalah ...',
                    ['5', '7', '8', '10'],
                    2,
                    'Delapan adalah faktor 24 karena 24 dapat dibagi 8 tanpa sisa.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Tiga kelipatan positif pertama dari 6 adalah ...',
                    ['6, 12, 18', '1, 2, 3', '6, 10, 14', '12, 18, 24'],
                    0,
                    'Kelipatan 6 pertama adalah 6, 12, dan 18.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'FPB dari 18 dan 24 adalah ...',
                    ['3', '6', '9', '12'],
                    1,
                    'Faktor persekutuan terbesar 18 dan 24 adalah 6.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'KPK dari 4 dan 6 adalah ...',
                    ['8', '10', '12', '24'],
                    2,
                    'Kelipatan persekutuan terkecilnya adalah 12.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Lampu berkedip tiap 4 dan 6 menit. Bersama lagi setelah ...',
                    ['6 menit', '8 menit', '12 menit', '24 menit'],
                    2,
                    'KPK dari 4 dan 6 adalah 12 menit.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    '1 meter = ... cm',
                    [10, 100, 1000, 60],
                    1,
                ],
                [
                    'Luas persegi bersisi 5 cm (cm²)?',
                    [10, 20, 25, 30],
                    2,
                ],
            ],
        ],
    ],
    'bahasa-indonesia' => [
        'pemula' => [
            // Lesson 1
            [
                [
                    'Berikut yang termasuk huruf vokal adalah ...',
                    ['B', 'K', 'A', 'T'],
                    2,
                    'A termasuk huruf vokal.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Jumlah huruf vokal dalam bahasa Indonesia adalah ...',
                    ['3', '4', '5', '6'],
                    2,
                    'Huruf vokal adalah A, I, U, E, dan O.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Huruf pertama pada kata BOLA adalah ...',
                    ['O', 'B', 'L', 'A'],
                    1,
                    'Kata BOLA diawali huruf B.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Gabungan bunyi huruf B dan A membentuk suku kata ...',
                    ['BA', 'AB', 'BE', 'BO'],
                    0,
                    'B digabung A dibaca BA.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Kelompok yang semuanya huruf vokal adalah ...',
                    ['B, C, D, E, F', 'A, I, U, E, O', 'A, B, I, K, U', 'O, P, Q, R, S'],
                    1,
                    'A, I, U, E, O adalah lima huruf vokal.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'Aku ... buku.',
                    ['baca', 'minum', 'tidur', 'lari'],
                    0,
                ],
                [
                    'Ibu memasak di ...',
                    ['dapur', 'langit', 'sepatu', 'pensil'],
                    0,
                ],
            ],
        ],
        'menengah' => [
            // Lesson 1
            [
                [
                    'Teks: “Rani menyiram tanaman setiap Minggu pagi.” Siapa yang menyiram tanaman?',
                    ['Ibu', 'Rani', 'Ayah', 'Adik'],
                    1,
                    'Tokoh yang menyiram tanaman adalah Rani.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Kapan Rani menyiram tanaman?',
                    ['Senin pagi', 'Sabtu sore', 'Minggu pagi', 'Jumat malam'],
                    2,
                    'Teks menyebut Minggu pagi.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Apa yang dilakukan Rani?',
                    ['Membeli tanaman', 'Menyiram tanaman', 'Memetik buah', 'Membersihkan kelas'],
                    1,
                    'Kegiatan Rani adalah menyiram tanaman.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Mengapa tanaman perlu disiram?',
                    ['Agar mendapat air', 'Agar jadi batu', 'Agar tidak terkena cahaya', 'Agar berhenti tumbuh'],
                    0,
                    'Tanaman membutuhkan air untuk hidup dan tumbuh.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Sikap Rani menunjukkan bahwa ia ...',
                    ['Tidak peduli', 'Suka merusak', 'Peduli lingkungan', 'Takut tanaman'],
                    2,
                    'Merawat tanaman menunjukkan kepedulian terhadap lingkungan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'Kalimat diakhiri dengan tanda?',
                    ['Titik', 'Koma', 'Hubung', 'Petik'],
                    0,
                ],
                [
                    'Penulisan yang benar?',
                    ['saya di bandung.', 'Saya di Bandung.', 'saya Di bandung', 'Saya di bandung'],
                    1,
                ],
            ],
        ],
        'lanjutan' => [
            // Lesson 1
            [
                [
                    'Teks berisi langkah-langkah melakukan sesuatu disebut ...',
                    ['Narasi', 'Deskripsi', 'Prosedur', 'Puisi'],
                    2,
                    'Teks prosedur menjelaskan tahapan melakukan sesuatu.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Teks yang menggambarkan ciri-ciri objek disebut ...',
                    ['Deskripsi', 'Prosedur', 'Persuasi', 'Berita'],
                    0,
                    'Teks deskripsi menggambarkan objek.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Cerita dengan tokoh dan rangkaian peristiwa termasuk teks ...',
                    ['Laporan', 'Narasi', 'Prosedur', 'Petunjuk'],
                    1,
                    'Teks narasi menyampaikan cerita melalui rangkaian peristiwa.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Kalimat ajakan menjaga kebersihan paling sesuai dengan teks ...',
                    ['Deskripsi', 'Persuasi', 'Narasi', 'Prosedur'],
                    1,
                    'Teks persuasi bertujuan mengajak pembaca.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Tujuan teks eksposisi adalah ...',
                    ['Menghibur dengan tokoh khayalan', 'Menjelaskan langkah memasak', 'Menyampaikan informasi atau pendapat disertai alasan', 'Menggambarkan benda saja'],
                    2,
                    'Teks eksposisi menyampaikan gagasan atau informasi beserta alasan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'Kata untuk menyampaikan pendapat?',
                    ['Menurut saya', 'Pada suatu hari', 'Pertama, potong', 'Halo'],
                    0,
                ],
                [
                    'Saat teman berpendapat, kita sebaiknya?',
                    ['Memotong', 'Mendengarkan', 'Mengejek', 'Pergi'],
                    1,
                ],
            ],
        ],
    ],
    'ipas' => [
        'pemula' => [
            // Lesson 1
            [
                [
                    'Berikut yang termasuk makhluk hidup adalah ...',
                    ['Batu', 'Meja', 'Kucing', 'Pensil'],
                    2,
                    'Kucing memiliki ciri-ciri makhluk hidup.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Salah satu ciri makhluk hidup adalah ...',
                    ['Tidak membutuhkan apa pun', 'Tumbuh', 'Tidak bergerak sama sekali', 'Tidak berubah sepanjang hidup'],
                    1,
                    'Makhluk hidup mengalami pertumbuhan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Kelompok yang seluruhnya makhluk hidup adalah ...',
                    ['Kucing, pohon, manusia', 'Batu, meja, kucing', 'Air, manusia, kursi', 'Buku, pohon, pensil'],
                    0,
                    'Kucing, pohon, dan manusia adalah makhluk hidup.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Tanaman termasuk makhluk hidup karena dapat ...',
                    ['Berkarat', 'Tumbuh', 'Menjadi kaca', 'Bersuara seperti manusia'],
                    1,
                    'Tanaman dapat tumbuh dan berkembang.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Benda tak hidup adalah ...',
                    ['Ayam', 'Rumput', 'Ikan', 'Batu'],
                    3,
                    'Batu tidak melakukan proses kehidupan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'Kita melihat dengan?',
                    ['Mata', 'Hidung', 'Lidah', 'Telinga'],
                    0,
                ],
                [
                    'Indra pengecap adalah?',
                    ['Kulit', 'Lidah', 'Mata', 'Hidung'],
                    1,
                ],
            ],
        ],
        'menengah' => [
            // Lesson 1
            [
                [
                    'Bagian tumbuhan yang menyerap air dan mineral adalah ...',
                    ['Bunga', 'Daun', 'Akar', 'Buah'],
                    2,
                    'Akar menyerap air dan mineral dari tanah.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Tempat utama fotosintesis pada tumbuhan adalah ...',
                    ['Daun', 'Akar', 'Bunga', 'Buah'],
                    0,
                    'Daun mengandung klorofil untuk fotosintesis.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Batang tumbuhan berfungsi untuk ...',
                    ['Mendengar suara', 'Menopang dan menyalurkan air', 'Menyerap cahaya dengan mata', 'Mengunyah makanan'],
                    1,
                    'Batang menopang tumbuhan dan menyalurkan air.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Ikan menggunakan ... untuk membantu berenang.',
                    ['Sayap', 'Sirip', 'Tanduk', 'Kaki'],
                    1,
                    'Sirip membantu ikan bergerak di air.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Burung menggunakan ... untuk terbang.',
                    ['Sayap', 'Sirip', 'Insang', 'Akar'],
                    0,
                    'Sayap membantu burung terbang.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'Awan gelap menandakan akan?',
                    ['Hujan', 'Cerah', 'Panas', 'Malam'],
                    0,
                ],
                [
                    'Air berubah jadi uap disebut?',
                    ['Membeku', 'Menguap', 'Mencair', 'Mengembun'],
                    1,
                ],
            ],
        ],
        'lanjutan' => [
            // Lesson 1
            [
                [
                    'Matahari merupakan sumber energi ...',
                    ['Bunyi', 'Cahaya dan panas', 'Kimia dari baterai', 'Magnet'],
                    1,
                    'Matahari menghasilkan energi cahaya dan panas.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Kipas angin mengubah energi listrik menjadi energi ...',
                    ['Gerak', 'Kimia', 'Bunyi saja', 'Cahaya saja'],
                    0,
                    'Energi listrik menggerakkan baling-baling kipas.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Mendorong meja merupakan contoh pemberian ...',
                    ['Cahaya', 'Panas', 'Gaya', 'Bunyi'],
                    2,
                    'Dorongan merupakan salah satu bentuk gaya.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Buah jatuh dari pohon karena gaya ...',
                    ['Magnet', 'Gravitasi', 'Pegas', 'Gesek'],
                    1,
                    'Gaya gravitasi menarik benda ke bumi.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Gaya gesek pada rem sepeda membantu ...',
                    ['Mempercepat tanpa batas', 'Menghilangkan massa', 'Memperlambat atau menghentikan sepeda', 'Membuat sepeda melayang'],
                    2,
                    'Gaya gesek membantu memperlambat atau menghentikan sepeda.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'Orang yang membeli barang disebut?',
                    ['Produsen', 'Konsumen', 'Penjual', 'Distributor'],
                    1,
                ],
                [
                    'Sikap terhadap budaya berbeda?',
                    ['Menghargai', 'Mengejek', 'Melarang', 'Menjauhi'],
                    0,
                ],
            ],
        ],
    ],
    'bahasa-inggris' => [
        'pemula' => [
            // Lesson 1
            [
                [
                    'Ungkapan untuk menyapa pada pagi hari adalah ...',
                    ['Good night', 'Good morning', 'Goodbye', 'Good evening'],
                    1,
                    'Good morning digunakan pada pagi hari.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Arti “My name is Budi” adalah ...',
                    ['Nama teman saya Budi', 'Saya tinggal bersama Budi', 'Nama saya Budi', 'Budi guru saya'],
                    2,
                    'My name is Budi berarti nama saya Budi.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Pertanyaan untuk menanyakan nama adalah ...',
                    ['How old are you?', 'What is your name?', 'Where are you?', 'How are you?'],
                    1,
                    'What is your name? digunakan untuk menanyakan nama.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Arti “Nice to meet you” adalah ...',
                    ['Selamat malam', 'Sampai jumpa', 'Senang bertemu denganmu', 'Apa kabarmu?'],
                    2,
                    'Ungkapan ini digunakan saat berkenalan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Kalimat untuk menyebut usia delapan tahun adalah ...',
                    ['I am eight name', 'I am eight years old', 'My eight is old', 'I eight years'],
                    1,
                    'I am eight years old berarti saya berusia delapan tahun.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'What number is "five"?',
                    [4, 5, 9, 15],
                    1,
                ],
                [
                    '"Merah" in English?',
                    ['Blue', 'Green', 'Red', 'Yellow'],
                    2,
                ],
            ],
        ],
        'menengah' => [
            // Lesson 1
            [
                [
                    'The mother of your mother or father is your ...',
                    ['Sister', 'Grandmother', 'Cousin', 'Aunt'],
                    1,
                    'Grandmother berarti nenek.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'The word “friendly” means ...',
                    ['Pemarah', 'Ramah', 'Malas', 'Sedih'],
                    1,
                    'Friendly berarti ramah.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Which sentence describes a tall father?',
                    ['My father is tall.', 'My father are tall.', 'My father am tall.', 'My father tall is.'],
                    0,
                    'My father is tall berarti ayah saya tinggi.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'The correct sentence for a girl with long hair is ...',
                    ['He has long hair.', 'She has long hair.', 'She have long hair.', 'They has long hair.'],
                    1,
                    'She has long hair berarti dia perempuan berambut panjang.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'The word “helpful” means ...',
                    ['Suka menolong', 'Suka marah', 'Pendiam', 'Ceroboh'],
                    0,
                    'Helpful berarti suka membantu atau menolong.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    '07.00 is ... o\'clock.',
                    ['five', 'six', 'seven', 'eight'],
                    2,
                ],
                [
                    'I ... my teeth every morning.',
                    ['brush', 'eat', 'read', 'sleep'],
                    0,
                ],
            ],
        ],
        'lanjutan' => [
            // Lesson 1
            [
                [
                    'A place where we can read or borrow books is a ...',
                    ['Hospital', 'Library', 'Market', 'Station'],
                    1,
                    'Library berarti perpustakaan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'The instruction “turn right” means ...',
                    ['Belok kiri', 'Jalan lurus', 'Belok kanan', 'Berhenti'],
                    2,
                    'Turn right berarti belok kanan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'The word “between” means ...',
                    ['Di antara', 'Di belakang', 'Di atas', 'Di seberang'],
                    0,
                    'Between berarti di antara dua tempat atau benda.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'Which question asks for directions to the library?',
                    ['What is your name?', 'How old is the library?', 'How can I get to the library?', 'What time is it?'],
                    2,
                    'Pertanyaan ini menanyakan cara menuju perpustakaan.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
                [
                    'The phrase “across from” means ...',
                    ['Di samping', 'Di seberang', 'Di dalam', 'Di belakang'],
                    1,
                    'Across from berarti di seberang.',
                    'Hebat! Jawaban kamu tepat.',
                    'Tidak apa-apa, ayo belajar lagi.',
                ],
            ],
            // Lesson 2 (sementara)
            [
                [
                    'She ... to school every day.',
                    ['go', 'goes', 'going', 'gone'],
                    1,
                ],
                [
                    'The sun ... in the east.',
                    ['rise', 'rises', 'rising', 'risen'],
                    1,
                ],
            ],
        ],
    ],
];