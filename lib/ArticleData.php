<?php
require_once __DIR__ . '/ArtikelTopik.php';

class ArticleData
{
    public const ARTICLES = [
        'apa-itu-weton' => [
            'title' => 'Apa Itu Weton? Mengenal Hari, Pasaran, dan Neptu Jawa',
            'description' => 'Panduan sederhana mengenal weton Jawa: arti hari, pasaran, dan nilai neptu dalam tradisi Jawa.',
            'category' => 'Dasar Weton',
            'reading_time' => '4 menit baca',
            'published_at' => '2026-08-17',
            'modified_at' => '2026-12-22',
            'intro' => 'Weton adalah cara tradisi Jawa menandai kelahiran melalui pertemuan hari tujuh harian dan pasaran lima harian.',
            'sections' => [
                ['"Wetonmu apa?"', ['Pertanyaan itu bisa muncul di mana saja: saat berkenalan dengan calon mertua, ketika badan sakit berhari-hari, atau sewaktu simbah memandangi cucunya yang baru pulang. Bagi yang belum mengenalnya, pertanyaan tersebut terdengar seperti kata sandi. Bagi orang Jawa, ia sama akrabnya dengan bertanya, "Kamu anak siapa?"', 'Di banyak keluarga, weton dicatat di balik pintu lemari, di halaman depan kitab, atau hanya disimpan di kepala ibu. Tanggal lahir di dokumen kadang keliru. Wetonnya hampir selalu diingat, sebab ibu menghubungkannya dengan malam, hujan, dan suara orang yang menunggu di luar kamar.', ['kutip' => ['Sangkan paraning dumadi', 'Asal dan tujuan kehidupan. Bagi banyak orang Jawa, mengenal weton menjadi salah satu cara mengingat dari mana hidupnya bermula.']]]],
                ['Weton adalah pertemuan hari dan pasaran', ['Orang Jawa memakai dua putaran hari sekaligus. Yang pertama adalah tujuh hari yang kita kenal, dari Senin sampai Minggu. Yang kedua adalah lima hari pasaran, yaitu Legi, Pahing, Pon, Wage, dan Kliwon.', 'Weton adalah nama untuk pertemuan keduanya. Kalau seseorang lahir pada hari Senin dan pasarannya Wage, maka wetonnya Senin Wage. Kata weton biasanya dihubungkan dengan kata Jawa wetu, yang berarti keluar atau lahir.']],
                ['Kenapa ada 35 weton?', ['Tujuh hari dikalikan lima pasaran menghasilkan 35 kombinasi. Setelah 35 hari, putaran itu kembali ke titik awal. Jadi, orang yang lahir pada Senin Wage akan bertemu Senin Wage lagi setiap 35 hari.', 'Rentang 35 hari ini disebut selapan. Karena itu, selamatan bayi yang berumur 35 hari dikenal sebagai selapanan. Sebagian keluarga juga masih memperingati wetonan, yaitu hari weton kelahiran yang datang setiap selapan.']],
                ['Contoh membaca weton', ['Misalnya seseorang lahir pada 17 Agustus 1998 pukul 10 pagi. Tanggal itu jatuh pada hari Senin dengan pasaran Wage, sehingga wetonnya Senin Wage. Senin bernilai 4 dan Wage bernilai 4, jadi neptunya 8.', 'Kalau orang tersebut lahir pukul 7 malam, hasilnya berbeda. Dalam hitungan Jawa, hari berganti saat matahari terbenam. Kelahiran malam itu mengikuti hari berikutnya, yaitu Selasa Kliwon dengan neptu 11. Penjelasan lengkapnya ada di [artikel kelahiran 17 Agustus 1998](/artikel/weton-17-agustus-1998/).']],
                ['Weton, neptu, dan pasaran: apa bedanya?', ['Tiga istilah ini sering tertukar. Ringkasnya seperti ini:', ['tabel' => [['Istilah', 'Artinya', 'Contoh'], [['Hari', 'Putaran tujuh hari', 'Senin'], ['Pasaran', 'Putaran lima hari', 'Wage'], ['Weton', 'Gabungan hari dan pasaran', 'Senin Wage'], ['Neptu', 'Jumlah nilai hari dan pasaran', '4 + 4 = 8']]]], 'Kalau ingin mendalami angkanya, baca [arti neptu dalam Primbon Jawa](/artikel/neptu-dalam-primbon-jawa/). Untuk lima pasaran, ada [penjelasan Legi sampai Kliwon](/artikel/arti-pasaran-jawa/).']],
                ['Untuk apa weton dipakai?', ['Dalam kehidupan masyarakat Jawa, weton dipakai pada banyak kesempatan:', ['daftar' => ['Menentukan hari selapanan dan wetonan.', 'Mencari hari yang dianggap baik untuk pernikahan, pindah rumah, atau memulai usaha.', 'Melihat gambaran watak kelahiran menurut Primbon.', 'Menjadi bahan pertimbangan keluarga saat membicarakan kecocokan pasangan.']], 'Cara memakainya tidak selalu sama. Tiap daerah, keluarga, dan kitab bisa punya aturan sendiri. Ada yang memegangnya sebagai pedoman, ada juga yang sekadar menghormatinya sebagai warisan orang tua.']],
                ['Wetonan dan bubur yang dibagikan', ['Setiap 35 hari, sebagian ibu membuat bubur merah putih atau nasi dengan urap untuk anaknya. Anak-anak tetangga dipanggil, doa dibaca, lalu makanan habis dalam sekejap. Ulang tahun versi ini tidak memakai lilin. Orang merayakannya dengan berbagi dan mengucapkan harapan supaya badan sehat serta langkahnya selamat.', 'Ada juga yang berpuasa pada hari wetonnya. Mereka memakai rasa lapar untuk menahan diri dan mengingat perjuangan ibu yang melahirkan. Orang tua yang anaknya merantau sering mengerjakan hal serupa diam-diam. Di kota, si anak tidak tahu bahwa hari itu seseorang di rumah sedang menyebut namanya berkali-kali.', 'Mungkin inilah alasan weton bertahan begitu lama. Ia memberi keluarga satu hari yang selalu kembali, tempat menaruh doa untuk orang yang disayangi.']],
                ['Apakah weton menentukan nasib?', ['Tidak ada bukti ilmiah bahwa hari lahir menentukan sifat atau masa depan seseorang. Dua orang dengan weton yang sama bisa menjalani hidup yang sangat berbeda.', 'Nilai weton lebih terasa sebagai bahasa budaya. Lewat weton, orang tua bercerita tentang hari kelahiran anaknya, mendoakannya, dan mengingatkannya untuk menjaga sikap. Keputusan penting tetap sebaiknya diambil dengan pertimbangan yang matang.']],
                ['Cari wetonmu', ['Kalau sudah tahu wetonmu, buka halaman khususnya. Beberapa yang sering ditanyakan adalah [Jumat Kliwon](/artikel/weton-jumat-kliwon/), [Selasa Kliwon](/artikel/weton-selasa-kliwon/), dan [Sabtu Pahing](/artikel/weton-sabtu-pahing/). Di setiap halaman ada daftar ke-35 weton.', 'Kalau belum tahu, ikuti [cara menghitung weton kelahiran](/artikel/cara-menghitung-weton-kelahiran/) atau cari tanggal lahirmu di [daftar artikel](/artikel/).']],
            ],
        ],
        'cara-menghitung-weton-kelahiran' => [
            'title' => 'Cara Menghitung Weton Kelahiran dengan Benar',
            'description' => 'Pelajari langkah menghitung weton kelahiran, termasuk pengaruh waktu lahir malam dalam perhitungan Jawa.',
            'category' => 'Panduan',
            'reading_time' => '4 menit baca',
            'published_at' => '2026-08-17',
            'modified_at' => '2026-12-22',
            'intro' => 'Menghitung weton dimulai dari tanggal lahir, lalu mencocokkannya dengan siklus hari dan pasaran Jawa.',
            'sections' => [
                ['Simbah menghitung dengan ruas jari', ['Ia tidak memerlukan kalkulator. Ibu jari berpindah dari satu ruas ke ruas lain, bibirnya bergerak tanpa suara, dan beberapa detik kemudian jawabannya keluar: Rabu Pahing. Kamu mencocokkannya dengan aplikasi, lalu terdiam karena hasilnya benar.', 'Cara menghitung ini dahulu dipelajari sambil bekerja. Orang menghafal urutan pasaran seperti anak sekarang menghafal lagu. Artikel ini memakai tabel supaya langkahnya lebih mudah diikuti. Setelah mencoba beberapa tanggal, kamu akan mulai merasakan polanya sendiri.', ['kutip' => ['Alah bisa karena biasa', 'Peribahasa Indonesia yang tepat untuk belajar petung: semakin sering dicoba, semakin cepat hasilnya.']]]],
                ['Siapkan tanggal dan jam lahir', ['Yang dibutuhkan adalah tanggal, bulan, tahun, dan perkiraan jam lahir. Jam penting karena dalam hitungan Jawa, hari berganti saat matahari terbenam. Weton Online memakai pukul 18.00 sebagai batasnya.', 'Contohnya, bayi yang lahir pada Senin pukul 20.00 dihitung sebagai kelahiran Selasa. Kalau jamnya tidak diketahui, coba lihat surat keterangan lahir atau tanyakan kepada keluarga.']],
                ['Langkah 1: cari weton 1 Januari di tahun lahir', ['Cara paling mudah untuk menghitung sendiri adalah mulai dari weton tanggal 1 Januari. Pakai tabel ini sebagai patokan:', ['tabel' => [['Tahun', 'Weton 1 Januari', 'Tahun', 'Weton 1 Januari'], [['1990', 'Senin Wage', '2001', 'Senin Pahing'], ['1991', 'Selasa Wage', '2002', 'Selasa Pahing'], ['1992', 'Rabu Wage', '2003', 'Rabu Pahing'], ['1993', 'Jumat Kliwon', '2004', 'Kamis Pahing'], ['1994', 'Sabtu Kliwon', '2005', 'Sabtu Pon'], ['1995', 'Minggu Kliwon', '2006', 'Minggu Pon'], ['1996', 'Senin Kliwon', '2007', 'Senin Pon'], ['1997', 'Rabu Legi', '2008', 'Selasa Pon'], ['1998', 'Kamis Legi', '2009', 'Kamis Wage'], ['1999', 'Jumat Legi', '2010', 'Jumat Wage'], ['2000', 'Sabtu Legi', '', '']]]]]],
                ['Langkah 2: hitung selisih harinya', ['Cari angka bulan lahir di tabel berikut, tambahkan tanggal lahir, lalu kurangi satu. Hasilnya adalah jumlah hari sejak 1 Januari.', ['tabel' => [['Bulan', 'Angka', 'Bulan', 'Angka'], [['Januari', '0', 'Juli', '181'], ['Februari', '31', 'Agustus', '212'], ['Maret', '59', 'September', '243'], ['April', '90', 'Oktober', '273'], ['Mei', '120', 'November', '304'], ['Juni', '151', 'Desember', '334']]]], 'Untuk tahun kabisat, yaitu 1992, 1996, 2000, 2004, dan 2008, tambahkan satu lagi kalau lahir pada bulan Maret sampai Desember.']],
                ['Langkah 3: temukan hari dan pasarannya', ['Bagi selisih tadi dengan 7. Sisanya menunjukkan berapa langkah maju dari hari pada 1 Januari. Setelah itu, bagi selisih yang sama dengan 5. Sisanya menunjukkan berapa langkah maju dari pasarannya.', 'Urutan harinya adalah Senin, Selasa, Rabu, Kamis, Jumat, Sabtu, Minggu. Urutan pasarannya adalah Legi, Pahing, Pon, Wage, Kliwon. Setelah sampai ujung, kembali lagi ke awal.']],
                ['Contoh: lahir 17 Agustus 1998 pagi', [['daftar' => ['Weton 1 Januari 1998 adalah Kamis Legi.', 'Selisih hari: 212 + 17 - 1 = 228.', '228 dibagi 7 bersisa 4. Empat langkah dari Kamis adalah Senin.', '228 dibagi 5 bersisa 3. Tiga langkah dari Legi adalah Wage.', 'Jadi, wetonnya adalah Senin Wage.']], 'Hasil ini bisa dicocokkan dengan [artikel weton 17 Agustus 1998](/artikel/weton-17-agustus-1998/). Kalau lahirnya setelah pukul 18.00, maju satu hari menjadi Selasa Kliwon.']],
                ['Langkah 4: jumlahkan neptunya', ['Setiap hari dan pasaran punya nilai. Senin bernilai 4 dan Wage bernilai 4, sehingga neptu Senin Wage adalah 8. Tabel nilai lengkapnya ada di [arti neptu dalam Primbon Jawa](/artikel/neptu-dalam-primbon-jawa/).']],
                ['Kesalahan yang sering terjadi', [['daftar' => ['Lupa memajukan satu hari untuk kelahiran malam.', 'Lupa menambah satu pada tahun kabisat.', 'Memakai urutan pasaran yang terbalik.', 'Menghitung dari tanggal di dokumen, padahal tanggal lahir aslinya berbeda.']], 'Tidak mau menghitung manual? Cari tanggal lahirmu di [artikel weton menurut tanggal lahir](/artikel/). Untuk kelahiran 1990 sampai 2010, weton dan neptunya sudah tersedia.']],
                ['Kalau tanggal lahir orang tua tidak pasti', ['Banyak orang tua di desa hanya ingat musim dan pasarannya. "Aku lahir Jumat Legi, pas panen," kata mereka. Petunjuk itu sebenarnya sangat berharga. Weton berulang setiap 35 hari, jadi dalam setahun hanya ada sekitar sepuluh tanggal yang mungkin. Bandingkan dengan musim panen, usia kakaknya, atau peristiwa besar pada masa itu.', 'Kegiatan ini bisa menjadi obrolan yang menyenangkan. Siapkan kalender, teh, dan kertas. Tanyakan siapa yang menolong kelahirannya, rumahnya di mana, dan apakah saat itu hujan. Kamu mungkin gagal menemukan tanggal yang pasti, tetapi pulang dengan cerita yang belum pernah kamu dengar.']],
            ],
        ],
        'arti-pasaran-jawa' => [
            'title' => 'Arti 5 Pasaran Jawa: Legi, Pahing, Pon, Wage, dan Kliwon',
            'description' => 'Kenali lima pasaran dalam kalender Jawa, yaitu Legi, Pahing, Pon, Wage, dan Kliwon, lengkap dengan neptu, warna, dan letaknya.',
            'category' => 'Kalender Jawa',
            'reading_time' => '3 menit baca',
            'published_at' => '2026-08-17',
            'modified_at' => '2026-12-22',
            'intro' => 'Pasaran adalah siklus lima hari yang berjalan berdampingan dengan siklus tujuh hari dalam kalender Jawa.',
            'sections' => [
                ['Pasar yang hanya ramai pada harinya', ['Sebelum subuh, jalan desa sudah dipenuhi pikulan. Ada kambing yang mengembik, tumpukan gerabah, dan penjual kain yang mengikat dagangannya di belakang sepeda. Hari ini Wage, dan pasar di desa itu hidup. Besok tempat yang sama kembali lengang karena para pedagang pindah ke desa sebelah.', 'Orang mengatur banyak urusan menurut putaran ini. Utang dibayar pasaran depan, ayam dijual dua pasaran lagi, dan seorang pemuda mungkin sengaja menunggu Kliwon karena tahu siapa yang akan menemani ibunya berbelanja.', ['kutip' => ['Tuna satak, bathi sanak', 'Rugi sedikit uang, untung mendapat saudara. Semangat lama para pedagang di pasar tradisional Jawa.']]]],
                ['Lima nama dan urutannya', ['Urutan pasaran Jawa adalah Legi, Pahing, Pon, Wage, lalu Kliwon. Setelah Kliwon, putarannya kembali ke Legi. Pasaran berganti setiap hari, sama seperti hari biasa.', 'Karena jumlahnya lima, pasaran tidak selalu jatuh pada hari yang sama. Kalau hari ini Senin Legi, Senin minggu depan pasarannya sudah menjadi Pon.']],
                ['Kenapa disebut pasaran?', ['Nama ini berkaitan dengan kebiasaan pasar di Jawa. Dahulu, banyak pasar desa hanya ramai pada pasaran tertentu dan bergiliran dari satu tempat ke tempat lain.', 'Jejaknya masih terlihat pada nama pasar di sejumlah daerah, seperti Pasar Legi, Pasar Pon, Pasar Wage, dan Pasar Kliwon.']],
                ['Neptu, warna, dan letak tiap pasaran', ['Dalam Kitab Primbon Betaljemur Adammakna, setiap pasaran punya nilai, warna, dan letak. Berikut ringkasannya:', ['tabel' => [['Pasaran', 'Neptu', 'Warna', 'Letak'], [['Legi', '5', 'Putih', 'Timur'], ['Pahing', '9', 'Merah', 'Selatan'], ['Pon', '7', 'Kuning', 'Barat'], ['Wage', '4', 'Hitam', 'Utara'], ['Kliwon', '8', 'Abu-abu', 'Tengah']]]], 'Kalau diperhatikan, empat pasaran menempati empat penjuru dan Kliwon berada di tengah. Susunan empat arah dengan satu pusat ini sering muncul dalam cara pandang Jawa.']],
                ['Pasaran Legi', ['Legi berarti manis. Neptunya 5. Karena menjadi awal putaran, Legi enak dipakai sebagai patokan saat menghitung. Contoh wetonnya adalah [Minggu Legi](/artikel/weton-minggu-legi/) dan [Rabu Legi](/artikel/weton-rabu-legi/).']],
                ['Pasaran Pahing', ['Pahing punya nilai paling besar di antara lima pasaran, yaitu 9. Itulah sebabnya [Sabtu Pahing](/artikel/weton-sabtu-pahing/) menjadi weton dengan neptu tertinggi. Sabtu juga bernilai 9, sehingga jumlahnya 18.']],
                ['Pasaran Pon', ['Pon berada di tengah urutan dan bernilai 7. Dalam kitab, letaknya di barat dengan warna kuning. Contohnya adalah [Senin Pon](/artikel/weton-senin-pon/) dan [Rabu Pon](/artikel/weton-rabu-pon/).']],
                ['Pasaran Wage', ['Wage memiliki nilai paling kecil, yaitu 4. Bersama Selasa yang bernilai 3, lahirlah [Selasa Wage](/artikel/weton-selasa-wage/) dengan neptu terendah, yaitu 7. Nilai kecil tidak berarti buruk. Itu hanya angka dalam sistem hitungan.']],
                ['Pasaran Kliwon', ['Kliwon menutup putaran dengan nilai 8 dan letak di tengah. Pasaran ini paling sering dikaitkan dengan cerita mistis, terutama [Jumat Kliwon](/artikel/weton-jumat-kliwon/) dan [Selasa Kliwon](/artikel/weton-selasa-kliwon/).', 'Di luar cerita itu, banyak orang Jawa memandang malam-malam tersebut sebagai waktu untuk berdoa, berziarah, atau menenangkan diri.']],
                ['Pasaran dan weton kelahiran', ['Pasaran baru menjadi weton setelah digabung dengan hari. Karena ada tujuh hari dan lima pasaran, jumlahnya 35. Untuk mengetahui pasaran kelahiranmu, ikuti [cara menghitung weton](/artikel/cara-menghitung-weton-kelahiran/).', 'Makna pasaran bisa berbeda antara satu kitab dan kitab lain. Anggaplah sebagai pengetahuan budaya, bukan kepastian tentang seseorang.']],
                ['Lima warna dalam satu bubur', ['Dalam sebagian selamatan, orang menyajikan makanan dengan beberapa warna yang mewakili arah. Putih di timur, merah di selatan, kuning di barat, hitam di utara, dan campurannya di tengah. Susunannya sama dengan pasaran. Makanan di atas tampah berubah menjadi peta kecil tentang dunia.', 'Orang yang menatanya mengingat bahwa manusia hidup di tengah banyak arah. Ada dorongan untuk marah, menginginkan, bersantai, dan berbuat baik. Pusatnya perlu dijaga supaya tidak ditarik oleh satu sisi saja.', 'Setelah doa, peta itu dimakan bersama. Mungkin tidak semua orang memikirkan maknanya. Mereka duduk melingkar, bahu bertemu bahu, dan untuk sementara semua arah memang terasa berkumpul di tempat yang sama.']],
            ],
        ],
        'neptu-dalam-primbon-jawa' => [
            'title' => 'Apa Arti Neptu dalam Primbon Jawa?',
            'description' => 'Penjelasan tentang neptu hari dan pasaran Jawa, cara menjumlahkannya, serta cara membaca hasilnya dengan bijak.',
            'category' => 'Dasar Weton',
            'reading_time' => '4 menit baca',
            'published_at' => '2026-08-17',
            'modified_at' => '2026-12-22',
            'intro' => 'Neptu adalah nilai angka yang melekat pada hari dan pasaran dalam sistem perhitungan Primbon Jawa.',
            'sections' => [
                ['Dua angka yang membuat ruang tamu tegang', ['Kertas itu hanya berisi dua angka, tetapi semua orang di ruang tamu menatapnya. Pakde menjumlahkan neptu calon pengantin, membaginya, lalu berhenti sebentar. Ia minum teh lebih dulu sebelum menyebut hasilnya. Kedua calon pengantin merasa itu tegukan paling lama di dunia.', 'Neptu memang sering muncul pada saat penting. Karena dipakai untuk jodoh, pindah rumah, dan hajatan, angka yang sebenarnya sederhana memperoleh bobot perasaan yang besar.', ['kutip' => ['Petung', 'Berhitung sebelum melangkah. Bagi orang Jawa, petung mencakup angka, waktu, kemampuan, dan perasaan orang yang terlibat.']]]],
                ['Neptu adalah nilai angka', ['Dalam Primbon Jawa, setiap hari dan pasaran punya nilai yang disebut neptu. Nilai ini tidak dihitung dari urutan harinya. Senin, misalnya, bernilai 4, sedangkan Selasa bernilai 3.', 'Angka-angka itu sudah ditetapkan dalam tradisi dan dipakai turun-temurun. Fungsinya sebagai bahan dasar untuk berbagai hitungan.']],
                ['Tabel neptu hari', [['tabel' => [['Hari', 'Neptu'], [['Minggu', '5'], ['Senin', '4'], ['Selasa', '3'], ['Rabu', '7'], ['Kamis', '8'], ['Jumat', '6'], ['Sabtu', '9']]]]]],
                ['Tabel neptu pasaran', [['tabel' => [['Pasaran', 'Neptu'], [['Legi', '5'], ['Pahing', '9'], ['Pon', '7'], ['Wage', '4'], ['Kliwon', '8']]]], 'Kedua tabel ini sesuai dengan Kitab Primbon Betaljemur Adammakna. Mengenal pasarannya lebih jauh bisa lewat [arti lima pasaran Jawa](/artikel/arti-pasaran-jawa/).']],
                ['Cara menjumlahkan neptu weton', ['Neptu weton didapat dengan menambahkan nilai hari dan nilai pasaran. Beberapa contohnya:', ['daftar' => ['Senin Wage: 4 + 4 = 8', 'Jumat Kliwon: 6 + 8 = 14', 'Rabu Pahing: 7 + 9 = 16', 'Sabtu Pahing: 9 + 9 = 18']], 'Untuk kelahiran setelah pukul 18.00, pakai hari dan pasaran berikutnya. Langkah lengkapnya ada di [cara menghitung weton kelahiran](/artikel/cara-menghitung-weton-kelahiran/).']],
                ['Daftar neptu 35 weton', ['Neptu weton paling kecil adalah 7 dan paling besar adalah 18. Ini daftar lengkapnya:', ['tabel' => [['Neptu', 'Weton'], [['7', 'Selasa Wage'], ['8', 'Senin Wage, Selasa Legi'], ['9', 'Minggu Wage, Senin Legi'], ['10', 'Minggu Legi, Selasa Pon, Jumat Wage'], ['11', 'Senin Pon, Selasa Kliwon, Rabu Wage, Jumat Legi'], ['12', 'Minggu Pon, Senin Kliwon, Selasa Pahing, Rabu Legi, Kamis Wage'], ['13', 'Minggu Kliwon, Senin Pahing, Kamis Legi, Jumat Pon, Sabtu Wage'], ['14', 'Minggu Pahing, Rabu Pon, Jumat Kliwon, Sabtu Legi'], ['15', 'Rabu Kliwon, Kamis Pon, Jumat Pahing'], ['16', 'Rabu Pahing, Kamis Kliwon, Sabtu Pon'], ['17', 'Kamis Pahing, Sabtu Kliwon'], ['18', 'Sabtu Pahing']]]], 'Neptu 12 dan 13 paling sering muncul karena masing-masing dimiliki lima weton. Neptu 7 dan 18 hanya dimiliki satu weton, yaitu [Selasa Wage](/artikel/weton-selasa-wage/) dan [Sabtu Pahing](/artikel/weton-sabtu-pahing/).']],
                ['Dipakai untuk apa saja?', ['Setelah neptu diketahui, Primbon memakainya dalam beberapa hitungan. Contohnya untuk menggambarkan watak, mencari arah yang dianggap baik, melihat fase rezeki, dan menghitung kecocokan pasangan.', 'Setiap hitungan punya rumusnya sendiri. Ada yang memakai jumlahnya langsung, ada yang membagi jumlah dua orang, lalu membaca sisanya. Karena itu, satu angka tidak bisa menjawab semuanya.']],
                ['Apakah neptu besar lebih baik?', ['Tidak. Neptu 18 tidak otomatis lebih beruntung daripada neptu 7. Dalam Primbon, setiap angka punya sisi kuat dan sisi yang perlu dijaga.', 'Nilai yang dipakai pun kadang berbeda antara satu hitungan dan hitungan lain, bahkan dalam kitab yang sama. Jadi, wajar kalau dua sumber memberi hasil yang tidak persis sama.']],
                ['Membaca neptu dengan bijak', ['Neptu adalah bagian dari tradisi, bukan ukuran ilmiah. Pakailah sebagai bahan renungan atau obrolan keluarga. Untuk urusan kesehatan, keuangan, dan pernikahan, keputusan tetap perlu didasarkan pada keadaan yang nyata.']],
                ['Mengapa hari diberi angka?', ['Kitab tidak menjelaskan mengapa Kamis bernilai 8 atau Pahing bernilai 9. Banyak penafsiran berkembang, dan masing-masing guru punya penjelasannya sendiri. Yang jelas, angka membuat waktu bisa dibandingkan. Sebuah hari yang tidak berbentuk mendadak dapat dijumlahkan, dibagi, dan dibicarakan bersama.', 'Manusia di berbagai tempat melakukan hal serupa. Kita memberi nilai rapor kepada anak, bintang kepada restoran, dan persen kepada baterai. Angka menenangkan karena terasa pasti. Kita tetap perlu ingat bahwa rapor tidak memuat seluruh diri seorang anak.', 'Perlakukan neptu dengan cara yang sama. Gunakan untuk memahami tradisi dan membuka percakapan keluarga. Ketika angkanya kecil, jangan mengecilkan orangnya. Ketika angkanya besar, jangan pula mengecilkan orang lain.']],
            ],
        ],
        'godaan-terhadap-bayi-menurut-tradisi-jawa' => [
            'title' => 'Godaan Terhadap Bayi Menurut Tradisi Jawa: Empat Malam dan Maknanya',
            'description' => 'Mengenal catatan tradisi Jawa tentang godaan bayi pada empat malam pertama, perlengkapan ritual, dan makna budayanya.',
            'category' => 'Tradisi Kelahiran',
            'reading_time' => '5 menit baca',
            'published_at' => '2026-08-17',
            'modified_at' => '2026-12-22',
            'intro' => 'Sejumlah teks tradisional Jawa mencatat masa awal kelahiran sebagai waktu ketika bayi dan keluarga mendapat perhatian serta penjagaan khusus.',
            'sections' => [
                ['Tangis yang tidak berhenti pukul dua pagi', ['Bayi sudah disusui, popoknya kering, dan badannya tidak demam. Namun, tangisnya terus naik. Nenek mematikan suara televisi, memeriksa jendela, lalu mengambil seikat dlingo bengle yang disimpan di dekat bantal. Bibirnya berdoa. Ayah berjalan mondar-mandir sambil menggendong, sementara ibu menahan tangisnya sendiri.', 'Pada zaman dulu, malam seperti itu melahirkan banyak cerita tentang makhluk yang mengganggu bayi. Orang tua memerlukan penjelasan. Mereka juga memerlukan sesuatu yang bisa dilakukan ketika semua cara biasa sudah dicoba.', 'Kisah di bawah ini memperlihatkan bagaimana leluhur memberi nama pada ketakutannya, lalu menghadapinya bersama. Untuk bayi yang demam, sulit bernapas, tidak mau menyusu, atau tampak sangat lemas, segera cari pertolongan medis.']],
                ['Memahami “godaan terhadap bayi” dalam konteks tradisi', ['Dalam salah satu catatan tradisional Jawa, bayi yang baru lahir dipandang masih rentan sehingga keluarga melakukan penjagaan rumah dan ritual pada beberapa malam pertama. Teks tersebut menggambarkan adanya “godaan” yang dikaitkan dengan sejumlah tokoh dan wujud binatang.', 'Uraian ini adalah dokumentasi kepercayaan serta praktik budaya masa lalu. Tidak ada dasar ilmiah bahwa bayi mengalami gangguan gaib seperti yang digambarkan di dalamnya. Untuk kesehatan dan keselamatan bayi, perawatan medis serta arahan tenaga kesehatan tetap menjadi yang utama.']],
                ['Malam pertama: Batara Kala dan anjing hutan', ['Pada malam pertama, teks menyebut Batara Kala dalam wujud anjing hutan datang ketika matahari terbenam. Perlindungan yang dicatat antara lain membakar belerang pada pintu dan menyalakan obor belarak, yaitu daun kelapa kering, sebanyak tiga kali dalam semalam.', 'Sajian yang disebut mencakup nasi punar, hati goreng yang disunduk, kinang atau sirih, cermin, kelut, sapu lidi, kendi, serta lampu pelita. Pelita diletakkan di atas kepala bayi, sementara ayah berkeliling rumah sambil melafalkan “Akala nama siwa.”']],
                ['Malam kedua: Batara Brahma dan sapi', ['Pada malam kedua, sosok yang dicatat adalah Batara Brahma berwujud sapi. Gangguan dipercaya datang ketika bayi menjelang tidur. Daun nanas bercoret hitam putih dipasang pada pintu, kulit bawang merah dibakar, dan obor belarak kembali dinyalakan tiga kali.', 'Sajian malam kedua berupa nasi merah, kuluban, sirih, cermin, sapu lidi, alas kendi, dan pelita. Pelita diletakkan dekat kepala bayi. Bacaan yang tercantum dalam teks adalah “Hong brahma mara siayama swa henu.”']],
                ['Malam ketiga: Batara Wisnu dan babi hutan', ['Untuk malam ketiga, teks menyebut Batara Wisnu berwujud babi hutan dan waktunya dikaitkan dengan tengah malam. Di atas pintu diletakkan widara, daun tanjung dibakar, dan obor belarak dinyalakan tiga kali dalam semalam.', 'Nasi hitam, ikan, siring, kemenyan putih atau madu, kembang boreh, bulu ayam, tempat cermin, sapu lidi, dan pelita termasuk perlengkapan yang dicatat. Sapu lidi diletakkan di bawah kaki bayi. Ayah berkeliling rumah dengan bacaan “Oma suy ana manta slano slaha.”']],
                ['Malam keempat: penjagaan yang paling kompleks', ['Malam keempat digambarkan paling kompleks karena melibatkan banyak tokoh: Batara Guru berwujud perkutut, Mahadewa berwujud kambing, Yama berwujud Sang-gira, Brahma berwujud sapi, Kuwera berwujud tikus, Pritanjala berwujud pipit, Langsur berwujud rusa, Kala berwujud anjing, Ludra berwujud Lembu Nandini, Surya berwujud ular, dan Candra berwujud kucing.', 'Sebagai penolak, sekeliling rumah disebut diberi pagar lawe wenang. Penghuni rumah, kerabat, dan kenalan diminta berjaga semalaman; bayi dipangku; dinding rumah disemur dengan dlingo bengle serta bawang putih. Teks juga memuat larangan membunuh binatang kecil, seperti semut, nyamuk, kepindhing, dan walang ataga.']],
                ['Tiga bacaan pada malam keempat', ['Teks tradisional tersebut mencatat tiga bacaan yang diucapkan dengan menyebut Sang Kala Katung: saat matahari terbenam, tengah malam, dan matahari terbit. Isi ketiganya secara umum memohon agar kedatangan maupun kepergian tidak membawa keburukan bagi bayi serta penghuni rumah.', 'Karena memakai ejaan dan istilah Jawa lama, pembacaan dapat berbeda antartransliterasi atau edisi sumber. Saat mempelajarinya, penting untuk membedakan teks sumber dengan penafsiran modern.']],
                ['Saat tali pusar lepas', ['Penjagaan dalam kitab tidak berhenti pada malam keempat. Kitab Primbon Betaljemur Adammakna juga memberi perhatian khusus pada saat tali pusar bayi lepas, yang disebut puput puser. Pada waktu itu, godaan dianggap lebih besar dan dinamai sarap sawan.', 'Sarap sawan digambarkan sebagai saudara halus si bayi. Ada sembilan nama yang disebut, dan asalnya dihubungkan dengan hal-hal yang menyertai kelahiran, seperti air ketuban, ari-ari, dan darah. Bayi kemudian ditimang dengan tembang Dandanggula yang berisi doa perlindungan.', 'Gagasan ini berkaitan dengan kepercayaan sedulur papat lima pancer, yaitu empat saudara yang lahir bersama seseorang dengan dirinya sebagai pusat.', 'Kitab lama juga menyebut bahan yang ditaburkan pada pusar bayi. Bagian itu sebaiknya tidak ditiru, karena dapat menyebabkan infeksi. Tali pusar cukup dijaga tetap bersih dan kering sesuai anjuran bidan atau dokter.']],
                ['Kaitannya dengan selapanan', ['Setelah masa awal itu, banyak keluarga Jawa mengadakan selapanan ketika bayi berumur 35 hari. Pada hari itulah weton kelahirannya datang untuk pertama kali. Penjelasan tentang putaran 35 hari ada di [artikel apa itu weton](/artikel/apa-itu-weton/).']],
                ['Makna budaya yang dapat dibaca hari ini', ['Tradisi ini memperlihatkan besarnya perhatian keluarga pada empat malam awal kelahiran. Rumah, pintu, cahaya, benda sehari-hari, serta kehadiran keluarga menjadi bagian dari bahasa simbolis perlindungan. Peran ayah yang berkeliling rumah juga menunjukkan bahwa penjagaan bayi dipahami sebagai tanggung jawab bersama.', 'Dari sudut pandang masa kini, nilai yang masih dapat direnungkan adalah kepedulian pada ibu, bayi, dan lingkungan keluarga pada masa awal kelahiran. Bayi yang demam, sulit menyusu, sesak napas, tampak sangat lemas, atau mengalami gejala mengkhawatirkan perlu segera ditangani berdasarkan anjuran tenaga kesehatan.']],
                ['Penutup', ['Catatan tentang godaan terhadap bayi adalah bagian menarik dari warisan pengetahuan Jawa mengenai kelahiran. Empat malam pertama dalam teks tersebut memiliki tokoh, perlengkapan, dan cara penjagaan yang berbeda-beda.', 'Membacanya sebagai dokumentasi budaya membantu kita mengenali cara masyarakat masa lalu memberi makna pada masa yang rapuh dan penting dalam kehidupan keluarga, tanpa menjadikannya pengganti perawatan bayi yang aman dan berbasis kesehatan.']],
            ],
        ],
    ];

    /** Artikel budaya dan Primbon per tema; isinya di lib/artikel/<tema>.php. */
    public const TEMA = [
        'hari' => ['Hari dan Pasaran', 'Watak tujuh hari dan lima pasaran kelahiran'],
        'neptu' => ['Arti Neptu', 'Watak, tokoh, dan kisah di balik neptu 7 sampai 18'],
        'penanggalan' => ['Kalender Jawa 2027 dan 2028', 'Pasaran, weton, neptu, dan wuku setiap tanggal'],
        'wuku' => ['Wuku', 'Watak 30 wuku, weton di dalamnya, dan jadwalnya'],
        'bulan' => ['Bulan Jawa', 'Tradisi, watak, dan jadwal dari Sura sampai Besar'],
        'mimpi' => ['Arti Mimpi', 'Tafsir mimpi menurut Primbon dan cara menyikapinya'],
        'tubuh' => ['Pertanda Tubuh', 'Kedutan, tahi lalat, telinga berdenging, dan lainnya'],
        'hewan' => ['Pertanda Hewan', 'Kucing, perkutut, gagak, prenjak, dan ular'],
        'alam' => ['Pertanda Alam', 'Gerhana, gempa, cuaca, dan kedatangan tamu'],
        'pengantin' => ['Adat Pengantin', 'Dari lamaran, siraman, midodareni, sampai panggih'],
        'anak' => ['Kelahiran dan Anak', 'Tingkeban, brokohan, selapanan, dan tedak siten'],
        'kalender' => ['Hitungan Kalender', 'Pranata mangsa, windu, Taliwangke, dan Anggarakasih'],
        'rumah' => ['Rumah', 'Arah rumah, hari pindah, tanah, dan sumur'],
        'leluhur' => ['Leluhur dan Bumi', 'Selamatan, ziarah, dan bercocok tanam'],
    ];

    /** @return array<string, array> */
    public static function tema(string $tema): array
    {
        static $isi = [];
        return $isi[$tema] ??= array_map(static fn(array $a): array => $a + ['category' => self::TEMA[$tema][0], 'tema' => $tema], require __DIR__ . '/artikel/' . $tema . '.php');
    }

    /** @return array<string, array> semua artikel tema */
    public static function artikelTema(): array
    {
        return array_merge(...array_map([self::class, 'tema'], array_keys(self::TEMA)));
    }

    public static function temaFromSlug(string $slug): ?string
    {
        $tema = str_starts_with($slug, 'topik-') ? substr($slug, 6) : '';
        return isset(self::TEMA[$tema]) ? $tema : null;
    }

    public static function temaPath(string $tema): string
    {
        return self::path('topik-' . $tema);
    }

    /** @return array<string, array> artikel sesudahnya dalam tema yang sama, berputar ke awal */
    public static function terkait(array $article, int $jumlah = 4): array
    {
        $semua = self::tema($article['tema']);
        $i = array_search($article['slug'], array_keys($semua), true);
        return array_slice(array_slice($semua, $i + 1) + array_slice($semua, 0, $i), 0, $jumlah);
    }

    /**
     * Isi satu blok artikel: teks (boleh memuat [teks](/alamat/) untuk link internal),
     * ['daftar' => [...]], ['tabel' => [[judul kolom], [[baris], ...]]],
     * ['lambang' => [label => isi]], ['tanya' => [pertanyaan => jawaban]], ['kutip' => [ungkapan, makna]], atau ['hitung' => [jenis, isi]] dari ArtikelHitung.
     */
    public static function render(string|array $block): string
    {
        $e = static fn(string $v): string => preg_replace('~\[([^\]]+)\]\((/[a-z0-9/.-]*)\)~', '<a href="$2">$1</a>', htmlspecialchars($v, ENT_QUOTES, 'UTF-8'));
        if (is_string($block)) return '<p>' . $e($block) . '</p>';
        if (isset($block['hitung'])) {
            require_once __DIR__ . '/ArtikelHitung.php';
            return implode('', array_map([self::class, 'render'], ArtikelHitung::blok(...$block['hitung'])));
        }
        if (isset($block['daftar'])) {
            return '<ul>' . implode('', array_map(static fn(string $v): string => '<li>' . $e($v) . '</li>', $block['daftar'])) . '</ul>';
        }
        if (isset($block['lambang'])) {
            static $ikonLambang = null;
            $ikonLambang ??= (static function (): Closure { require __DIR__ . '/../templates/hasil/alat.php'; return $ikon; })();
            $gambar = ['Burung' => 'angin', 'Pohon' => 'pohon', 'Dewa' => 'mahkota', 'Arah' => 'kompas', 'Arah kala' => 'kompas', 'Warna' => 'bintang', 'Peredaran' => 'matahari', 'Binatang' => 'mata', 'Neptu' => 'wuku', 'Arti' => 'bicara'];
            return '<dl class="ar-lambang">' . implode('', array_map(static fn(string $k, string $v): string => '<div>' . $ikonLambang($gambar[$k] ?? 'lampu') . '<dt>' . $e($k) . '</dt><dd>' . $e($v) . '</dd></div>', array_keys($block['lambang']), $block['lambang'])) . '</dl>';
        }
        if (isset($block['kutip'])) {
            return '<blockquote class="article-quote"><strong>' . $e($block['kutip'][0]) . '</strong><p>' . $e($block['kutip'][1]) . '</p></blockquote>';
        }
        if (isset($block['tanya'])) {
            return '<div class="ar-tanya">' . implode('', array_map(static fn(string $k, string $v): string => '<details><summary>' . $e($k) . '</summary><p>' . $e($v) . '</p></details>', array_keys($block['tanya']), $block['tanya'])) . '</div>';
        }
        [$kolom, $baris] = $block['tabel'];
        // Kata penilaian dan angka neptu tampil sebagai lencana agar cepat dipindai.
        $sel = static fn(string $v, int $i): string => match (true) {
            in_array($v, ['Baik', 'Boleh', 'Dihindari'], true) => '<b class="ar-tanda ar-tanda-' . strtolower($v) . '">' . $v . '</b>',
            ctype_digit($v) && str_contains($kolom[$i] ?? '', 'eptu') => '<b class="ar-nilai">' . $v . '</b>',
            default => $e($v),
        };
        return '<div class="ar-tabel kolom-' . count($kolom) . (count(array_unique($kolom)) < count($kolom) ? ' ar-tabel-pasang' : '') . '" tabindex="0"><table><thead><tr>' . implode('', array_map(static fn(string $v): string => $v === '' ? '<td></td>' : '<th scope="col">' . $e($v) . '</th>', $kolom)) . '</tr></thead><tbody>'
            . implode('', array_map(static fn(array $r): string => '<tr>' . implode('', array_map(static fn(string $v, int $i): string => '<td' . (count($kolom) === 5 && $i > 0 ? ' data-kolom="' . $e($kolom[$i] ?? '') . '"' : '') . '>' . $sel($v, $i) . '</td>', $r, array_keys($r))) . '</tr>', $baris)) . '</tbody></table></div>';
    }

    /** Bagian pendek berisi paragraf saja; tampil sebagai subjudul agar bacaan mengalir. */
    public static function ringkas(array $blocks): bool
    {
        return !array_filter($blocks, 'is_array') && str_word_count(strip_tags(implode(' ', $blocks))) < 60;
    }

    public static function find(string $slug): ?array
    {
        $article = self::ARTICLES[$slug] ?? self::artikelTema()[$slug] ?? null;
        return $article === null ? null : $article + ['slug' => $slug];
    }

    public static function path(string $slug): string
    {
        return '/artikel/' . rawurlencode($slug) . '/';
    }

    public static function canonicalPath(string $slug): string
    {
        return self::path($slug);
    }

    public static function listingPath(): string
    {
        return '/artikel/';
    }
}
