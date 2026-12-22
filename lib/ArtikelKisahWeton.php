<?php

/**
 * Cerita, kepercayaan lama, dan peristiwa sejarah untuk halaman induk 35 weton.
 * Bagian pertama tampil sebagai pembuka, sisanya setelah bacaan masa kini.
 * Tulisan redaksi, bukan kutipan kitab. Setiap tanggal lengkap di dalamnya harus jatuh
 * pada weton yang bersangkutan (diperiksa di tests/BirthArticleTest.php).
 */
final class ArtikelKisahWeton
{
    /** weton => [[judul bagian, [blok untuk ArticleData::render()]], ...] */
    public const DATA = [
        'Minggu Legi' => [
            ['Juara yang duduk di bangku belakang', [
                'Guru bertanya siapa yang bisa mengerjakan soal di papan. Kelas sunyi. Semua mata akhirnya mencari anak di bangku belakang yang sejak tadi menunduk, karena teman-temannya tahu ia sudah selesai sepuluh menit lalu. Ia sendiri merasa jawabannya biasa saja.',
                'Kitab lama punya gambaran serupa untuk Minggu Legi. Kepandaiannya ada, tersimpan rapi, dan pemiliknya sering lupa di mana menaruhnya. Bagian ini mengajakmu melihat dari mana gambaran itu tumbuh dan apa gunanya sekarang.',
                ['kutip' => ['Cancut taliwanda', 'Menyingsingkan kain dan bersiap bekerja. Orang Jawa memakainya ketika waktunya berhenti berpikir dan mulai bergerak.']],
            ]],
            ['Matahari bertemu rasa manis', [
                'Orang Jawa Kuno menyebut Minggu sebagai Radite, hari matahari. Legi berarti manis dan dalam susunan arah menempati timur, tempat matahari muncul. Pertemuan keduanya mudah dibayangkan sebagai pagi yang cerah: terang tersedia sejak awal, tinggal apakah orangnya mau membuka jendela.',
                'Pada hari pasaran Legi, pasar tua di Kotagede penuh sejak pagi oleh penjual burung, bibit tanaman, dan barang bekas. Banyak pandai perak dahulu tinggal di sekitarnya. Mereka tahu bahwa logam yang bagus tetap kusam selama tidak digosok. Di Bali, Minggu Legi dalam [Wuku Langkir](/artikel/wuku-langkir/) dirayakan sebagai Manis Kuningan, hari untuk bepergian dan mengunjungi keluarga.',
            ]],
            ['Dua peristiwa pada Minggu Legi', [
                'Pangeran Diponegoro datang ke Magelang untuk berunding pada 28 Maret 1830. Hari itu Minggu Legi, dan masih dalam suasana Lebaran. Perundingan berubah menjadi penangkapan, lalu Perang Jawa berakhir.',
                'Lebih dari seabad kemudian, 25 November 1945 juga jatuh pada Minggu Legi. Para guru yang berkongres di Surakarta mendirikan PGRI ketika republik baru berumur tiga bulan. Kedua peristiwa ini tidak membuktikan watak siapa pun. Mereka hanya memberi hari kelahiranmu tetangga yang layak diingat.',
            ]],
            ['Kepandaian yang akhirnya dipakai', [
                'Bakat yang tidak dipakai jarang hilang dengan suara keras. Ia pelan-pelan menjadi kalimat "dulu aku bisa menggambar". Banyak orang membawa kalimat seperti itu sampai tua.',
                'Coba tanyakan kepada tiga orang dekat, "Menurutmu aku paling bisa apa?" Tulis jawabannya. Kalau dua orang menyebut hal yang sama, kamu sudah menemukan tempat mulai. Sediakan satu Minggu pagi untuk mengerjakannya, dengan jendela terbuka.',
            ]],
        ],
        'Minggu Pahing' => [
            ['Orang yang datang terakhir dan melihat semuanya', [
                'Di sebuah hajatan, ada tamu yang duduk di pinggir tenda dan hampir tidak bicara. Orang mengira ia sombong. Setelah acara selesai, ternyata hanya ia yang sadar bahwa ibu pengantin belum makan sejak siang. Ia sudah menyisihkan sepiring nasi.',
                'Begitulah kira-kira Minggu Pahing dalam Primbon. Luarnya terlihat berjarak, sementara perasaannya bekerja diam-diam.',
                ['kutip' => ['Wong Jawa nggone semu', 'Orang Jawa menyampaikan maksud lewat isyarat. Yang tampak di wajah sering baru separuh dari ceritanya.']],
            ]],
            ['Hari air yang menyegarkan', [
                'Di Bali, Minggu Pahing dalam [Wuku Sinta](/artikel/wuku-sinta/) disebut Banyu Pinaruh. Sehari setelah perayaan ilmu pengetahuan, orang pergi ke laut, mata air, atau sungai pada pagi buta. Mereka membasuh diri sambil memohon pikiran yang jernih. Kata pinaruh sering dikaitkan dengan pengetahuan.',
                'Gambaran itu cocok dengan orang yang cerdik dan hati-hati. Kepandaian perlu dibasuh sesekali supaya tidak berubah menjadi rasa paling pintar. Dalam susunan pasaran, Pahing menempati selatan dan berwarna merah, sedangkan Minggu membawa terang matahari. Dua lambang yang hangat ini bertemu pada orang yang wajahnya justru kerap terlihat dingin.',
            ]],
            ['Minggu yang membuat Indonesia berduka', [
                'Jenderal Sudirman wafat di Magelang pada 29 Januari 1950, hari Minggu Pahing. Beberapa tahun sebelumnya ia memimpin gerilya dari atas tandu dengan paru-paru yang sakit. Orang mengenangnya sebagai pemimpin yang sedikit bicara dan sangat memperhatikan anak buahnya.',
                'Sebelum itu, 3 Oktober 1943 juga bertepatan dengan Minggu Pahing. Pada tanggal tersebut dibentuklah PETA, tempat Sudirman dan banyak pemuda belajar menjadi tentara.',
            ]],
            ['Kesan pertama dan isi hati', [
                'Wajah tenang bisa menjadi pelindung. Orang yang perasaannya halus sering memakainya supaya tidak mudah terluka. Masalahnya, orang di seberang meja hanya melihat pelindungnya.',
                'Kamu tidak perlu berubah menjadi orang yang ramai. Satu kalimat sudah cukup, misalnya, "Aku memang pendiam, tapi aku senang kamu datang." Ucapkan kepada satu orang minggu ini, lalu perhatikan bahunya yang mengendur.',
            ]],
        ],
        'Minggu Pon' => [
            ['"Bawa saja dulu, bayarnya besok"', [
                'Kalimat itu ditulis di ingatan, tanpa kuitansi. Pemilik warung menyerahkan beras kepada tetangganya, lalu melanjutkan obrolan. Anak perempuannya menggeleng dari balik etalase. Ibunya terlalu mudah percaya, pikirnya.',
                'Minggu Pon dalam Primbon punya hati seperti pemilik warung itu. Dunia terasa ramah di matanya. Kadang dunia memang membalas dengan ramah, kadang berasnya tidak pernah dibayar.',
                ['kutip' => ['Eling lan waspada', 'Ingat dan waspada. Nasihat yang masyhur dari Ranggawarsita untuk hidup di zaman yang membingungkan.']],
            ]],
            ['Kepercayaan yang menghidupkan desa', [
                'Sebelum ada bank di desa, orang menitipkan hasil panen dan meminjam bibit dengan modal nama baik. Janji diucapkan di depan tetangga. Orang yang ingkar akan sulit duduk di teras siapa pun. Dalam dunia seperti itu, mudah percaya menjadi perekat yang membuat gotong royong berjalan.',
                'Pon menempati barat dan sering diberi warna kuning. Barat adalah arah matahari pulang, ketika orang meletakkan cangkul lalu saling menyapa di jalan. Dalam [Wuku Dukut](/artikel/wuku-dukut/), Minggu Pon membuka pekan yang dua hari kemudian bertemu Anggara Kasih, hari yang namanya menyimpan kata kasih.',
            ]],
            ['Kesepakatan besar pada Minggu Pon', [
                'Para kiai berkumpul di Surabaya pada 31 Januari 1926 dan sepakat membentuk Nahdlatul Ulama. Hari itu Minggu Pon. Organisasi tersebut tumbuh dari jaringan pesantren yang saling percaya jauh sebelum ada telepon di desa.',
                'Dua hari setelah kemerdekaan, 19 Agustus 1945, pasarannya kembali Minggu Pon. PPKI menetapkan delapan provinsi pertama. Negara yang baru lahir itu berjalan dengan perlengkapan seadanya dan kepercayaan yang sangat besar.',
            ]],
            ['Percaya sambil tetap membawa buku catatan', [
                'Menulis perjanjian tidak merusak persahabatan. Catatan justru melindungi kedua pihak ketika ingatan mulai berbeda. Pemilik warung tadi tetap boleh memberi utang, dan anaknya boleh mencatat.',
                'Kalau kamu pernah dikecewakan, jangan buru-buru menutup semua pintu. Naikkan kepercayaan sedikit demi sedikit. Titipkan hal kecil dulu, lihat apakah ia kembali utuh, lalu lanjutkan.',
            ]],
        ],
        'Minggu Wage' => [
            ['Kerbau boleh berhenti, orangnya belum', [
                'Matahari hampir tenggelam dan sawah masih tersisa dua petak. Tetangga sudah pulang. Laki-laki tua itu melepas kerbaunya supaya bisa beristirahat, mengambil cangkul, lalu melanjutkan sendiri. Istrinya di pematang sudah berhenti membujuk sejak belasan tahun lalu.',
                'Orang yang mengenal seseorang seperti ini akan mengangguk membaca watak Minggu Wage. Kalau ia sudah berkata ya kepada dirinya, tidak ada yang mudah menghentikannya.',
                ['kutip' => ['Rawe-rawe rantas, malang-malang putung', 'Semua yang menghalangi akan diterjang. Semboyan Jawa untuk tekad yang sudah bulat.']],
            ]],
            ['Tenang seperti tanah, terang seperti siang', [
                'Wage berada di utara dan sering dilambangkan dengan warna hitam, dekat dengan gambaran tanah. Radite adalah matahari. Petani tahu bahwa benih memerlukan keduanya: gelap di bawah permukaan, lalu cahaya setelah menembus ke atas. Niat orang Minggu Wage bisa dibayangkan seperti itu, tidak terlihat sampai suatu pagi tunasnya sudah tinggi.',
                'Dalam [Wuku Kuningan](/artikel/wuku-kuningan/), umat Hindu Bali mengenal Minggu Wage sebagai Ulihan, saat leluhur yang berkunjung dipercaya kembali pulang. Keluarga menghaturkan bekal dan melepas mereka. Bahkan tekad yang kuat mengenal waktu untuk pulang.',
            ]],
            ['Sumpah yang diucapkan pada Minggu Wage', [
                'Pemuda dari berbagai daerah berkumpul di sebuah rumah di Jalan Kramat Raya, Jakarta. Tanggalnya 28 Oktober 1928 dan harinya Minggu Wage. Mereka menyatakan satu tanah air, satu bangsa, dan menjunjung bahasa persatuan. Kemerdekaan baru datang tujuh belas tahun kemudian.',
                'Peristiwa yang lebih tenang terjadi pada 18 Mei 1817, juga Minggu Wage, ketika Kebun Raya Bogor didirikan. Pohon-pohonnya membuktikan bahwa sesuatu yang ditanam dengan sabar bisa hidup lebih lama daripada penanamnya.',
            ]],
            ['Mengetahui kapan mencangkul lagi', [
                'Keras kepala dan gigih memakai tenaga yang sama. Bedanya sering terletak pada satu kebiasaan: berhenti sebentar untuk memeriksa arah.',
                'Pilih hari istirahat yang tidak boleh diganggu. Duduk di pematangmu sendiri, minum sesuatu yang hangat, lalu tanyakan apakah petak yang tersisa itu memang masih perlu dikerjakan malam ini. Kalau jawabannya ya, silakan ambil lagi cangkulnya.',
            ]],
        ],
        'Minggu Kliwon' => [
            ['Meja penuh rencana yang belum selesai', [
                'Di atas meja ada katalog bibit, brosur kursus, setengah rajutan, dan daftar negara yang ingin dikunjungi. Pemiliknya sedang menelepon teman untuk membicarakan ide yang baru muncul pagi tadi. Matanya berbinar. Rajutannya menunggu sejak bulan lalu.',
                'Minggu Kliwon dibaca sebagai orang dengan keinginan yang melimpah. Rumah orang seperti ini jarang membosankan, meskipun lemarinya mungkin sulit ditutup.',
                ['kutip' => ['Melik nggendhong lali', 'Keinginan memiliki menggendong kelupaan. Orang yang terlalu ingin sering lupa pada batasnya.']],
            ]],
            ['Persimpangan tempat semua arah bertemu', [
                'Kliwon berada di tengah empat pasaran lain dan dilambangkan dengan campuran warna. Orang yang berdiri di pusat bisa melihat semua jalan sekaligus. Pemandangannya memikat, tetapi kakinya hanya bisa melangkah ke satu arah pada satu waktu.',
                'Para penganut kejawen mengenal ajaran tentang empat dorongan dalam diri: mutmainah, amarah, lawwamah, dan sufiyah. Tugas manusia adalah menjadi kusir bagi keempatnya. Sufiyah yang berhubungan dengan keinginan tidak perlu dibunuh. Tanpanya orang tidak akan menanam, membangun, atau jatuh cinta. Kusirnya cukup memegang tali.',
            ]],
            ['Kota yang memilih satu hal paling penting', [
                'Malam 24 Maret 1946, sekitar dua ratus ribu warga Bandung meninggalkan rumah dan membakarnya supaya kota itu tidak dipakai musuh. Siang harinya adalah Minggu Kliwon. Peristiwa tersebut dikenang sebagai Bandung Lautan Api dan hidup dalam lagu Halo-Halo Bandung.',
                'Bayangkan orang yang harus memilih isi buntalannya dalam beberapa jam. Foto, beras, surat, atau selimut bayi. Dalam keadaan paling sulit, daftar keinginan yang panjang menyusut menjadi beberapa hal yang sungguh berarti.',
            ]],
            ['Memilih isi buntalanmu', [
                'Kamu tidak perlu menunggu keadaan genting untuk mencoba latihan yang sama. Kalau hanya boleh membawa tiga rencana ke tahun depan, mana yang kamu masukkan? Tulis di kertas kecil dan tempelkan di dekat pintu.',
                'Rencana lain boleh menunggu di laci. Mungkin beberapa akan memanggilmu lagi, dan sebagian ternyata tidak dirindukan sama sekali. Selesaikan dulu rajutan itu. Dipakai sekali saja, rasanya sudah berbeda.',
            ]],
        ],
        'Senin Legi' => [
            ['Orang yang tidak ikut berteriak', [
                'Rapat RT memanas karena urusan selokan. Tiga orang bicara bersamaan. Di sudut, seorang bapak mengaduk kopinya sampai dingin. Ketika semua lelah, ia bertanya pelan, "Kalau hujan besok, air dari rumah Bu Sri lewat mana?" Ruangan diam, lalu pembicaraan akhirnya sampai pada selokan.',
                'Orang seperti bapak itu mudah terlewat ketika daftar tokoh disusun. Senin Legi memberi nama pada ketenangannya.',
                ['kutip' => ['Wani ngalah, luhur wekasane', 'Berani mengalah, mulia pada akhirnya. Mengalah di sini memerlukan keberanian.']],
            ]],
            ['Bulan yang manis cahayanya', [
                'Senin memiliki nama lama Soma, bulan. Cahaya bulan tidak menyilaukan dan orang bisa menatapnya lama. Legi menambahkan rasa manis. Pada malam terang, anak-anak Jawa dahulu bermain di halaman sambil menyanyikan Padhang Bulan, dan orang tua duduk di lincak menikmati angin.',
                'Pasaran Legi juga menempati timur, arah permulaan. Ketenangan dalam pandangan lama punya tenaga sendiri. Sawah mengering pada siang yang terik, lalu pulih pada malam yang teduh. Pekerjaan bulan jarang dipuji karena berlangsung saat semua orang tidur.',
            ]],
            ['Pujangga yang lahir pada Senin Legi', [
                'Raden Ngabehi Ranggawarsita lahir di Surakarta pada 15 Maret 1802, hari Senin Legi. Ia kemudian menulis Serat Kalatidha, puisi tentang zaman edan yang masih dikutip orang sampai hari ini. Dari meja tulis yang sunyi, kalimatnya berjalan lebih jauh daripada banyak pidato.',
                'Muhammadiyah berdiri di Yogyakarta pada 18 November 1912, dan Universitas Gadjah Mada pada 19 Desember 1949. Keduanya juga bertepatan dengan Senin Legi. Hari tenang ini rupanya sering ditemani orang-orang yang membawa buku.',
            ]],
            ['Memberi suara pada ketenangan', [
                'Orang yang jarang meminta sering dianggap tidak membutuhkan apa-apa. Keluarga membagi kue dan lupa menyisakan satu untuknya. Ia berkata tidak apa-apa, lalu mencuci piring.',
                'Sesekali katakan, "Aku juga mau." Tiga kata itu memberi kesempatan kepada orang lain untuk menyayangimu. Bulan pun perlu muncul dari balik awan supaya orang ingat menengok ke atas.',
            ]],
        ],
        'Senin Pahing' => [
            ['Rumah besar yang baru punya fondasi', [
                'Gambarnya sudah ada sejak lima tahun lalu: dua lantai, teras luas, kolam kecil di samping. Setiap ada tamu, bapak membentangkan kertas itu di meja. Di belakang rumah, fondasinya sudah ditumbuhi rumput. Batu bata pertama masih menunggu.',
                'Senin Pahing dalam Primbon punya keinginan sebesar gambar itu, sementara langkahnya berjalan secukupnya. Banyak dari kita pernah menyimpan kertas serupa.',
                ['kutip' => ['Gliyak-gliyak tumindak, sareh pakoleh', 'Bergerak pelan-pelan dan sabar, akhirnya memperoleh hasil. Kata pentingnya adalah bergerak.']],
            ]],
            ['Bara di bawah cahaya bulan', [
                'Soma adalah bulan yang tenang. Pahing menempati selatan, berwarna merah, dan sering dihubungkan dengan api. Pertemuan keduanya seperti bara di tungku malam hari. Dari jauh terlihat padam, padahal masih menyimpan panas untuk memasak pagi nanti.',
                'Orang dulu menjaga bara dengan menimbunnya memakai abu. Menjelang subuh, ibu meniupnya beberapa kali sampai menyala. Ia tidak perlu mencari api baru setiap hari. Di lereng Gunung Kawi, peziarah masih ramai pada malam Senin Pahing dan [Jumat Legi](/artikel/weton-jumat-legi/) untuk mendoakan Eyang Jugo, tokoh yang dikenang karena menolong orang sakit.',
            ]],
            ['Mimpi besar yang dikirim lewat surat', [
                'Raden Ajeng Kartini lahir di Jepara pada 21 April 1879, hari Senin Pahing. Keinginannya jauh melampaui tembok rumah pingitan. Ia mulai dari alat yang tersedia, yaitu kertas dan pena. Surat demi surat itu dibaca sampai sekarang.',
                'Konferensi Asia Afrika dibuka di Bandung pada 18 April 1955, juga Senin Pahing. Palang Merah Indonesia berdiri pada 17 September 1945 dengan pasaran yang sama. Setiap gagasan besar tersebut sampai kepada kita karena ada orang yang mengurus undangan, kursi, obat, dan daftar hadir.',
            ]],
            ['Memindahkan satu bata', [
                'Jangan malu memiliki gambar yang terlalu besar. Simpan gambarnya di tempat yang terlihat, lalu tanyakan apa yang bisa dipindahkan hari ini dalam dua puluh menit.',
                'Cabut rumput di fondasi. Telepon tukang. Tulis surat pertama. Besok pindahkan satu bata lagi. Mimpi yang besar terasa jauh lebih ramah setelah tanganmu kotor karenanya.',
            ]],
        ],
        'Senin Pon' => [
            ['Penjual yang ingat nama anakmu', [
                'Kamu hanya berniat membeli garam. Penjualnya menanyakan kabar anakmu yang kemarin demam, memuji warna kerudungmu, lalu menyelipkan dua buah cabai sebagai bonus. Kamu pulang membawa garam, tempe, kerupuk, dan perasaan bahwa hari ini menyenangkan.',
                'Kemampuan membuat orang merasa diperhatikan itulah yang dicatat Primbon pada Senin Pon.',
                ['kutip' => ['Kakehan gludhug, kurang udan', 'Terlalu banyak guntur, kurang hujan. Sindiran untuk orang yang bicaranya ramai dan buktinya sedikit.']],
            ]],
            ['Hari untuk menghormati kecukupan', [
                'Dalam [Wuku Sinta](/artikel/wuku-sinta/), umat Hindu Bali mengenal Senin Pon sebagai Soma Ribek. Mereka menghormati Dewi Sri dan tempat menyimpan beras. Ada kebiasaan untuk tidak menumbuk atau menjual beras pada hari itu, seolah lumbung pun berhak beristirahat.',
                'Senin Pon hadir lagi menjelang Galungan sebagai Penyajaan, saat orang membuat jajan untuk persembahan. Dapur penuh tepung, dan anak-anak mencuri potongan yang gagal. Di balik hari ini tersimpan ajaran sederhana: hasil yang datang kepada kita perlu diterima dengan hormat, kemudian dibagikan.',
            ]],
            ['Dua pemimpin yang lekat dengan Senin Pon', [
                'Sudirman lahir di Purbalingga pada 24 Januari 1916. Hari itu Senin Pon. Hampir tiga puluh tahun kemudian, 12 November 1945, para komandan memilihnya sebagai panglima besar. Kalender kembali menunjukkan Senin Pon.',
                'Sri Sultan Hamengku Buwono IX naik takhta pada 18 Maret 1940, dengan hari dan pasaran yang sama. Dalam pidatonya ia mengatakan bahwa meskipun mendapat pendidikan Barat, ia tetap orang Jawa. Kalimatnya sopan dan maksudnya terang. Orang masih mengingatnya karena ia menjalani ucapan itu selama puluhan tahun.',
            ]],
            ['Kata manis yang punya kaki', [
                'Kata yang ramah membuka pintu, dan perbuatan membuat orang mempersilakanmu masuk lagi. Penjual garam tadi dicintai karena timbangannya juga jujur.',
                'Pilih satu janji yang sudah terlanjur kamu ucapkan bulan ini. Mungkin mengirim foto lama, mengembalikan wadah, atau mampir ke rumah bibi. Tepati sebelum minggu berganti. Orang itu mungkin sudah lupa, dan karena itulah ia akan terkejut senang.',
            ]],
        ],
        'Senin Wage' => [
            ['Payung yang ditolak', [
                'Hujan turun deras dan seorang laki-laki tetap mengayuh sepedanya. Pemilik warung berteriak menawarkan payung. "Tidak usah, sudah dekat," jawabnya, padahal rumahnya masih empat kilometer. Ia sampai dengan badan menggigil dan wajah puas.',
                'Di antara semua weton, Senin Wage barangkali yang paling mengenal adegan itu. Primbon memuji keberaniannya menanggung kesulitan sekaligus menyindir telinganya yang sulit menerima saran.',
                ['kutip' => ['Aja rumangsa bisa, nanging bisaa rumangsa', 'Jangan merasa bisa, tetapi bisalah merasa. Pesan untuk tetap peka ketika kemampuan sudah ada.']],
            ]],
            ['Bulan di langit yang gelap', [
                'Soma berarti bulan. Wage menempati utara dan dilambangkan dengan warna hitam. Gabungannya mengingatkan pada malam yang pekat dengan satu cahaya di atas. Pejalan kaki zaman dulu mengenal keadaan ini. Mereka menembus hutan jati dengan obor, bernyanyi keras-keras supaya hatinya tidak ciut.',
                'Neptu Senin Wage adalah 8, salah satu yang kecil dalam hitungan Jawa. Sebagian orang mengira angka kecil berarti orangnya lemah. Watak dalam kitab justru menggambarkan ketahanan. [Neptu](/artikel/neptu-dalam-primbon-jawa/) hanya menjumlahkan hari dan pasaran, sedangkan keberanian dihitung dengan cara lain.',
            ]],
            ['Hari-hari yang menuntut ketahanan', [
                'Belanda melancarkan serangan militer pertamanya terhadap Republik pada 21 Juli 1947, hari Senin Wage. Kota-kota jatuh, penduduk mengungsi, dan para pemuda bertahan di desa. Banyak dari mereka hidup dari nasi yang disisihkan ibu-ibu kampung. Ketangguhan mereka ditopang oleh orang yang mengantar rantang.',
                'Indonesia juga memperingati Hari Musik Nasional dengan mengacu pada 9 Maret 1903, tanggal yang lama dikaitkan dengan kelahiran W.R. Supratman meskipun masih diperdebatkan. Hari itu pun Senin Wage.',
            ]],
            ['Menerima payung', [
                'Menolak bantuan kadang terasa seperti kemenangan kecil. Kita pulang basah tanpa berutang kepada siapa pun. Pemilik warung melihatnya berbeda. Ia ingin menolong, lalu pulang membawa payungnya sendiri.',
                'Lain kali, terimalah payung itu dan kembalikan besok bersama sebungkus gorengan. Kamu tetap orang yang berani. Bedanya, sekarang ada seseorang yang menunggumu mampir.',
            ]],
        ],
        'Senin Kliwon' => [
            ['Anak yang dulu paling sering dihukum', [
                'Reuni sekolah selalu punya kejutan. Anak yang dulu melempar kapur, memanjat pagar, dan membuat guru menghela napas kini datang dengan kemeja rapi dan suara lembut. Ia mengurus panti asuhan di kota kecil. Guru yang sudah pensiun menggenggam tangannya paling lama.',
                'Primbon menulis perjalanan serupa untuk Senin Kliwon: nakal saat muda, halus ketika dewasa.',
                ['kutip' => ['Kebo mulih menyang kandhange', 'Kerbau pulang ke kandangnya. Orang yang pernah pergi jauh akhirnya kembali ke tempat asalnya.']],
            ]],
            ['Gelombang yang perlahan tenang', [
                'Bulan menggerakkan pasang dan surut, sedangkan Kliwon berdiri di pusat pasaran. Pertemuan Soma dan Kliwon enak dibaca sebagai air laut yang bergolak sebelum menemukan garis pantainya. Dalam cerita wayang, banyak kesatria juga harus masuk hutan dulu sebelum pantas memimpin. Bima mencari air kehidupan sampai ke dasar samudra dan pulang sebagai orang yang lebih tenang.',
                'Orang tua Jawa punya kalimat yang menenangkan untuk ibu dengan anak bandel: "Mengko rak dadi dhewe." Nanti juga jadi sendiri. Kalimat itu bekerja kalau di rumah ada seseorang yang terus membuka pintu.',
            ]],
            ['Sekolah yang lahir dari orang buangan', [
                'Ki Hajar Dewantara pernah diasingkan ke Belanda karena tulisannya dianggap terlalu tajam. Sepulangnya, ia memilih jalan yang lebih panjang. Pada 3 Juli 1922, hari Senin Kliwon, Taman Siswa berdiri di Yogyakarta.',
                'Kemarahan masa mudanya berubah bentuk menjadi ruang kelas. Murid duduk sebagai manusia merdeka, dan guru menuntun dari belakang. Cerita ini tidak ada hubungannya dengan ramalan, tetapi sulit menemukan teman yang lebih cocok untuk watak Senin Kliwon.',
            ]],
            ['Berdamai dengan foto lama', [
                'Semua orang punya foto yang ingin disembunyikan, juga keputusan yang membuat pipi panas ketika diingat. Usia memberi kesempatan untuk melihat anak muda dalam foto itu dengan lebih lembut. Ia belum tahu apa yang kini kamu tahu.',
                'Kalau di sekitarmu ada remaja yang sedang sulit, ceritakan satu kebodohanmu dulu. Biarkan ia tertawa. Setelah itu mungkin ia akan bercerita, dan kamu bisa menjadi pintu yang tetap terbuka baginya.',
            ]],
        ],
        'Selasa Legi' => [
            ['Ide bagus yang hanya sampai ke buku catatan', [
                'Rapat hampir ditutup ketika seseorang di ujung meja berdeham. "Mungkin ini kurang penting," katanya, lalu ia menjelaskan cara menghemat separuh biaya. Semua menoleh. Atasannya bertanya sejak kapan ia memikirkan itu. "Dua bulan lalu," jawabnya sambil menutup buku.',
                'Selasa Legi punya banyak halaman seperti itu. Primbon mengakui gagasannya baik, lalu mencatat bahwa ia kurang menghargai dirinya sendiri.',
                ['kutip' => ['Lembah manah, andhap asor', 'Rendah hati dan sopan. Sikap yang mulia selama tidak membuat orang mengecilkan dirinya.']],
            ]],
            ['Api kecil di dalam madu', [
                'Selasa bernama lama Anggara dan dihubungkan dengan api. Legi berarti manis. Orang yang lahir pada pertemuan ini dibayangkan memiliki kehangatan yang tersimpan di balik pembawaan lembut. Tamu merasakan manisnya dulu. Apinya baru terlihat kalau ada yang bertanya dengan sabar.',
                'Neptunya 8, sama seperti [Senin Wage](/artikel/weton-senin-wage/). Dua angka yang sama lahir dari pertemuan yang berbeda, dan wataknya pun berlainan. Yang satu berani menolak pendapat orang, yang lain meragukan pendapatnya sendiri. Kitab lama ternyata tidak memandang neptu sebagai cap yang membuat semua orang serupa.',
            ]],
            ['Ketika suara akhirnya didengar', [
                'Sidang pertama BPUPKI membahas dasar negara mulai 29 Mei 1945. Hari pembukaan pembahasannya jatuh pada Selasa Legi. Orang-orang yang bertahun-tahun menyimpan gagasan tentang Indonesia mendapat giliran berbicara.',
                'Pada 11 September 1945, pasaran yang sama hadir ketika para penyiar mendirikan Radio Republik Indonesia. Kabar dari republik muda itu bisa masuk ke rumah-rumah. Dua peristiwa tentang suara pada hari orang pendiam, sebuah kebetulan yang manis.',
            ]],
            ['Mengucapkannya sebelum terlambat', [
                'Ide tidak harus sempurna ketika keluar dari mulut. Orang lain bisa menambal bagian yang bolong. Kalau kamu menunggu sampai yakin seratus persen, kesempatan mungkin sudah pulang.',
                'Hapus satu kalimat pembuka dari kebiasaanmu: "Mungkin ini kurang penting." Mulailah dengan, "Aku punya usul." Suaramu boleh gemetar. Buku catatan itu sudah terlalu lama menjadi satu-satunya pendengar.',
            ]],
        ],
        'Selasa Pahing' => [
            ['Tamu yang berdiri lama di dekat pagar', [
                'Ia sudah sampai lima menit lalu. Dari luar terdengar tawa, dan ia menghitung berapa pasang sandal di depan pintu. Tangannya sempat mengangkat ponsel untuk menulis alasan. Tepat saat itu tuan rumah keluar membuang sampah dan memanggil namanya.',
                'Selasa Pahing mengenal pagar tersebut. Primbon menggambarkannya pemalu dan tidak cepat berubah hati. Setelah masuk dan merasa nyaman, ia menjadi teman yang bertahan puluhan tahun.',
                ['kutip' => ['Alon-alon waton kelakon', 'Pelan-pelan asalkan terlaksana. Langkah lambat tetap sampai kalau kakinya terus berjalan.']],
            ]],
            ['Gunung yang lama diam', [
                'Anggara membawa unsur api, dan Pahing yang menempati selatan juga berwarna merah. Dua lambang api ini bertemu pada orang yang pembawaannya diam. Orang Jawa yang hidup di kaki Merapi tidak akan heran. Mereka tahu bahwa yang tenang di permukaan bisa menyimpan panas di dalam.',
                'Penduduk lereng menghormati gunung dengan labuhan dan selamatan. Mereka menyebutnya dengan sapaan yang halus. Hubungan dengan sesuatu yang diam membutuhkan kesabaran, perhatian pada perubahan kecil, dan kesediaan menunggu.',
            ]],
            ['Dua Selasa Pahing yang tercatat', [
                'Merapi mulai meletus pada 26 Oktober 2010, hari Selasa Pahing. Ribuan orang turun dari lereng dan tinggal berminggu-minggu di pengungsian. Tetangga yang dulu hanya bertukar anggukan akhirnya tidur di tikar yang bersebelahan.',
                'Pasaran yang sama menandai 8 Agustus 1967, ketika lima negara membentuk ASEAN di Bangkok. Negara-negara itu sempat saling curiga. Mereka memulai dengan satu meja, satu dokumen, dan kesediaan untuk datang.',
            ]],
            ['Lima menit setelah melewati pagar', [
                'Bagian tersulit biasanya selesai dalam lima menit pertama. Setelah segelas air di tangan dan satu wajah yang dikenal, napas mulai teratur. Buat kesepakatan dengan diri sendiri: datang, bertahan lima belas menit, lalu boleh pulang.',
                'Kalau kamu yang menjadi tuan rumah, sesekali lihatlah ke luar. Mungkin ada yang sedang berdiri di dekat pagar. Satu panggilan ringan bisa menghemat seluruh keberanian yang sedang ia kumpulkan.',
            ]],
        ],
        'Selasa Pon' => [
            ['Piring pecah dan suara sapu', [
                'Dua keponakan saling menyalahkan soal piring yang pecah. Suara meninggi, nama masa kecil mulai disebut. Bibi datang membawa sapu dan pengki. Ia membersihkan pecahannya sambil bertanya siapa yang mau es lilin. Lima menit kemudian keduanya duduk bersebelahan.',
                'Orang yang tidak suka membesar-besarkan masalah punya bakat yang jarang dipuji. Primbon memberikannya kepada Selasa Pon.',
                ['kutip' => ['Rukun agawe santosa, crah agawe bubrah', 'Rukun membuat kuat, bertengkar membuat rusak. Pepatah yang sering dipajang di balai desa.']],
            ]],
            ['Hari yang membuka tahun Alip', [
                'Kalender Jawa berputar dalam delapan tahun yang disebut windu. Tahun pertamanya bernama Alip. Dalam hitungan yang dipakai luas sekarang, 1 Sura tahun Alip selalu jatuh pada Selasa Pon. Orang menyingkatnya menjadi Asapon.',
                'Jadi, setiap delapan tahun, hari yang wataknya cinta damai ini mendapat tugas membuka seluruh putaran. Jadwalnya bisa dilihat di halaman [bulan Sura](/artikel/bulan-sura/). Malam sebelumnya orang berkumpul, berdoa, dan memohon tahun yang tenteram. Sulit membayangkan pembuka yang lebih pas.',
            ]],
            ['Dari pertempuran sampai angklung', [
                'Serangan Umum di Yogyakarta berlangsung pada 1 Maret 1949. Hari itu Selasa Pon, dan selama beberapa jam pasukan Republik menduduki kota. Dunia mengetahui bahwa Indonesia masih ada. Beberapa bulan kemudian, pada 23 Agustus 1949, Konferensi Meja Bundar dibuka di Den Haag. Pasarannya kembali Selasa Pon.',
                'Lompat ke 16 November 2010, UNESCO mengakui angklung sebagai warisan budaya. Satu angklung hanya memiliki satu nada. Lagunya baru muncul kalau banyak orang bersedia menunggu giliran.',
            ]],
            ['Damai yang tidak memendam', [
                'Menyapu pecahan adalah awal yang baik. Setelah es lilinnya habis, seseorang tetap perlu bertanya apa yang sebenarnya terjadi. Pertengkaran soal piring kadang menyimpan rasa iri yang sudah lama.',
                'Pilih waktu ketika semua sudah kenyang. Bicaralah pelan dan satu hal saja. Orang yang dikenal cinta damai punya keuntungan besar: ketika ia akhirnya mengatakan ada masalah, semua orang mendengarkan.',
            ]],
        ],
        'Selasa Wage' => [
            ['Resep yang tidak mau diikuti', [
                'Ibu menulis takaran dengan rapi: dua sendok gula, satu jam di atas api kecil. Anaknya mengganti gula dengan madu, membesarkan api, dan menambahkan jeruk. Hasilnya aneh. Minggu berikutnya ia mencoba lagi dengan cara yang juga tidak ditulis ibunya. Pada percobaan ketujuh, seluruh keluarga meminta tambah.',
                'Selasa Wage tidak mudah menuruti nasihat. Jalannya lebih panjang, dan sesekali ia menemukan rasa yang belum pernah ada.',
                ['kutip' => ['Ngeli nanging ora keli', 'Ikut mengalir, tetapi tidak hanyut. Cara menjaga pendirian sambil tetap hidup bersama orang lain.']],
            ]],
            ['Neptu terkecil dan hari seorang sultan', [
                'Selasa bernilai 3 dan Wage 4. Jumlahnya 7, yang paling kecil di antara 35 weton. Orang yang suka membandingkan angka mungkin mengira hari ini tidak istimewa. Di Yogyakarta, ceritanya lain. Selasa Wage adalah weton Sri Sultan Hamengku Buwono X, yang lahir pada 2 April 1946.',
                'Setiap 35 hari, kecuali pada bulan puasa, keraton memperingatinya dengan pergelaran gamelan bernama Uyon-uyon Hadiluhung. Sejak 2017, Selasa Wage juga dikenal sebagai hari Malioboro bersih-bersih. Pedagang libur, jalan disapu bersama, dan orang bisa berjalan di tengah kota dengan santai. Di Bali, Selasa Wage menjelang [Galungan](/artikel/wuku-galungan/) adalah Penampahan, hari dapur bekerja paling keras.',
            ]],
            ['Hari kedaulatan diakui', [
                'Belanda mengakui kedaulatan Indonesia pada 27 Desember 1949, hari Selasa Wage. Bangsa ini sudah lama menolak nasihat untuk tetap diperintah. Pengakuan itu datang setelah empat tahun lebih bertempur dan berunding.',
                'Selasa Wage juga menandai 18 Desember 1945, saat Sudirman dilantik sebagai panglima besar. Ia dipilih oleh para komandan sendiri, bukan ditunjuk dari atas.',
            ]],
            ['Mencicipi nasihat', [
                'Kamu boleh tetap mengubah resep. Sebelum itu, masaklah sekali sesuai catatan ibumu. Dengan begitu kamu tahu persis bagian mana yang ingin diperbaiki.',
                'Orang yang memberi nasihat sering membawa pengalaman gosong yang tidak sempat ia ceritakan. Tanyakan kisahnya. Kamu mungkin tetap memilih jalan sendiri, kali ini sambil tahu di mana lubangnya.',
            ]],
        ],
        'Selasa Kliwon' => [
            ['Lampu yang paling akhir dipadamkan', [
                'Penjaga malam hafal jendela itu. Pukul sebelas lampunya masih menyala, pukul satu juga. Di dalam, seorang anak membaca buku pinjaman yang sampulnya sudah hilang. Dulu guru-gurunya mengira ia tidak akan ke mana-mana. Satu orang meminjaminya buku, lalu semuanya berubah.',
                'Primbon menaruh dua kemungkinan yang jauh pada Selasa Kliwon. Tanpa belajar ia tertinggal, dan dengan ketekunan ia bisa menjadi ahli bahasa atau ilmu.',
                ['kutip' => ['Tekun, teken, tekan', 'Orang yang tekun menemukan tongkat pegangan, lalu sampai. Tiga kata Jawa yang bunyinya bersaudara.']],
            ]],
            ['Hari bernama kasih', [
                'Selasa Kliwon memiliki nama kuno yang indah, [Anggara Kasih](/artikel/anggarakasih-selasa-kliwon/). Kasih adalah sebutan lama untuk Kliwon. Banyak keluarga Jawa menghormati hari ini dengan berpuasa, berziarah, atau membersihkan pusaka.',
                'Di Keraton Surakarta, para penari berlatih Bedhaya Ketawang setiap Selasa Kliwon. Tarian itu dibawakan sembilan perempuan dan dianggap sangat suci. Konon Ratu Kidul ikut hadir di antara mereka. Terlepas dari percaya atau tidak, bayangkan disiplinnya: berlatih pada hari yang sama, setiap 35 hari, dari generasi ke generasi. Keindahan yang membuat orang menahan napas lahir dari pengulangan.',
            ]],
            ['Pembaca yang menjadi proklamator', [
                'Mohammad Hatta lahir di Bukittinggi pada 12 Agustus 1902. Harinya Selasa Kliwon. Ia dikenal membawa berpeti-peti buku ke tempat pembuangan dan memberikan buku sebagai mas kawin.',
                'Hampir satu abad kemudian, pada 4 Agustus 1992, Susi Susanti berdiri di podium Barcelona dengan emas Olimpiade pertama Indonesia. Hari itu juga Selasa Kliwon. Di balik satu pertandingan ada ribuan pagi yang diisi latihan.',
            ]],
            ['Mencari orang yang meminjami buku', [
                'Tidak semua orang bertemu guru yang tepat sejak kecil. Kalau dulu kamu dicap malas atau bodoh, mungkin tidak ada yang pernah menjelaskan pelajaran dengan bahasa yang kamu mengerti.',
                'Mulai lagi dari hal yang membuatmu penasaran. Tonton, baca, bertanya, lalu coba ceritakan kembali. Setelah kamu cukup paham, pinjamkan bukumu kepada seseorang. Siapa tahu lampu di jendelanya ikut menyala sampai larut.',
            ]],
        ],
        'Rabu Legi' => [
            ['Rantang yang tidak pernah pulang kosong', [
                'Tetangga mengirim sayur lodeh dalam rantang. Dua hari kemudian rantang itu kembali berisi pisang. Minggu depannya berisi kolak, lalu sambal, lalu jeruk dari kebun. Tidak ada yang mencatat siapa lebih banyak memberi. Yang jelas, rantangnya selalu berjalan.',
                'Rabu Legi punya watak seperti rantang tersebut. Ia mau memberi dan tidak gengsi menerima.',
                ['kutip' => ['Urip iku urup', 'Hidup itu menyala. Orang hidup sebaiknya memberi terang bagi orang di sekitarnya.']],
            ]],
            ['Manisnya memberi, manisnya menerima', [
                'Rabu bernama lama Buda, hari yang dikaitkan dengan kepandaian dan pertukaran. Legi membawa rasa manis. Dalam kehidupan desa, pertukaran memang jarang berupa uang. Orang menukar tenaga lewat sambatan ketika membangun rumah, lalu makan bersama di sela pekerjaan.',
                'Menerima bantuan juga ada tata kramanya. Tuan rumah menyiapkan minum, mengingat siapa saja yang datang, dan kelak hadir ketika giliran mereka. Orang yang selalu menolak dibantu justru dianggap menjauh. Rabu Legi mengerti bahwa tangan yang terbuka bisa bergerak ke dua arah.',
            ]],
            ['Jamu gendong dan sebuah kerajaan kecil', [
                'Pada 6 Desember 2023, hari Rabu Legi, UNESCO menetapkan budaya sehat jamu sebagai warisan budaya takbenda. Bayangkan perempuan yang berjalan sejak subuh membawa botol beras kencur dan kunyit asam. Ia ingat siapa yang baru melahirkan dan siapa yang sedang batuk. Yang ia gendong adalah minuman sekaligus perhatian.',
                'Lebih jauh ke belakang, 17 Maret 1813 juga Rabu Legi. Kadipaten Pakualaman berdiri di Yogyakarta pada tanggal tersebut. Istana itu kemudian dikenal dekat dengan pendidikan dan kesenian.',
            ]],
            ['Rantang yang perlu beristirahat', [
                'Ada kalanya kamu kelelahan karena semua orang tahu kamu tidak akan menolak. Rantang yang terus dipaksa berjalan akhirnya penyok. Simpan dulu di rak dan makan bersama orang rumahmu sendiri.',
                'Kalau ada yang menawarkan bantuan, sambut dengan terima kasih tanpa tambahan "aduh, merepotkan". Kamu memberi kesempatan orang lain merasakan senangnya mengirim lodeh.',
            ]],
        ],
        'Rabu Pahing' => [
            ['Tepuk tangan yang ditunggu', [
                'Pertunjukan sekolah selesai. Anak itu membungkuk sambil mencari satu wajah di antara penonton. Begitu menemukan ibunya bertepuk tangan paling keras, bahunya naik dan senyumnya pecah. Tepuk tangan orang lain terdengar biasa setelah itu.',
                'Kebutuhan untuk dilihat seperti ini ada pada semua orang. Primbon hanya menuliskannya dengan lebih terus terang pada Rabu Pahing.',
                ['kutip' => ['Aja dumeh', 'Jangan mentang-mentang. Dua kata yang menjaga orang tetap ramah ketika sedang berada di atas.']],
            ]],
            ['Merah di selatan, ramai di pasar', [
                'Pahing menempati arah selatan dengan lambang merah, warna yang mudah menarik mata. Buda, nama lama Rabu, dikenal sebagai hari yang dekat dengan kepandaian. Orang bisa membayangkan penjual di pasar Pahing, seperti yang namanya masih dipakai di Kediri, menata dagangannya setinggi mungkin supaya terlihat dari ujung jalan.',
                'Neptunya 16, termasuk besar. Di beberapa keluarga, angka besar membuat orang berharap banyak. Anak yang tumbuh dengan harapan tinggi belajar tampil rapi dan menghindari kegagalan. Mungkin dari sanalah tumbuh keinginan untuk selalu mendapat pengakuan.',
            ]],
            ['Hari sebuah istana berpindah', [
                'Rombongan Pakubuwono II meninggalkan Keraton Kartasura yang rusak menuju Desa Sala. Tradisi mencatat harinya Rabu Pahing, 17 Sura, bertepatan dengan 17 Februari 1745. Pusaka, gajah, prajurit, dan perlengkapan istana berjalan sekitar dua belas kilometer. Kota Solo merayakannya sebagai hari jadi.',
                'Perpindahan itu lahir dari kekalahan. Istana lama pernah diduduki pemberontak dan dianggap tidak lagi layak. Mereka mulai kembali di tepi rawa, lalu membangun kota yang kini dikenal karena tutur katanya yang halus.',
            ]],
            ['Menjadi penonton yang baik', [
                'Orang yang haus pujian tahu persis bagaimana rasanya ketika pujian itu datang. Pengetahuan tersebut bisa dipakai untuk orang lain. Bertepuk tanganlah paling keras ketika temanmu selesai tampil.',
                'Untuk dirimu sendiri, pilih satu atau dua orang yang penilaiannya benar-benar berarti. Tanyakan pendapat mereka dengan jujur. Selebihnya, pulang dan tidurlah nyenyak meskipun gedungnya sudah sepi.',
            ]],
        ],
        'Rabu Pon' => [
            ['Orang yang datanya selalu lengkap', [
                'Panitia panik karena daftar tamu hilang. Seseorang membuka tas, mengeluarkan salinan yang dilipat rapi, lalu kembali makan. Ia juga membawa peniti, obat sakit kepala, dan nomor telepon tukang tenda cadangan. Tidak ada yang memintanya.',
                'Kitab menyebut Rabu Pon kuat berpikir, suka bekerja, dan tetap pada pendirian. Dalam setiap keluarga, orang seperti ini diam-diam menahan atap supaya tidak runtuh.',
                ['kutip' => ['Sabda pandhita ratu, tan kena wola-wali', 'Ucapan orang yang dihormati tidak boleh berubah-ubah. Kata yang sudah keluar perlu ditepati.']],
            ]],
            ['Pena di tangan pujangga', [
                'Pada pasaran Pon yang menempati barat, matahari turun dan hari diselesaikan. Buda membawa lambang kepandaian. Keduanya cocok bagi orang yang menuntaskan pekerjaan sampai baris terakhir.',
                'Cerita tentang Ranggawarsita sering dihubungkan dengan hari ini. Pujangga besar Surakarta itu wafat pada 24 Desember 1873, hari Rabu Pon. Konon ia sudah menyisipkan hari kepergiannya dalam karya terakhir yang dikenal sebagai Serat Sabda Jati. Para peneliti memperdebatkan ceritanya. Bagi pengagumnya, kisah tersebut menunjukkan seorang penulis yang bekerja sampai titik penutup.',
            ]],
            ['Kebangkitan yang dimulai dari ruang kelas', [
                'Para pelajar sekolah kedokteran di Batavia mendirikan Budi Utomo pada 20 Mei 1908. Hari itu Rabu Pon, dan tanggalnya kini diperingati sebagai Hari Kebangkitan Nasional. Mereka masih muda, terbiasa membaca, dan percaya pendidikan bisa mengubah nasib orang banyak.',
                'Pada 29 Juni 1949, juga Rabu Pon, pasukan Republik masuk kembali ke Yogyakarta setelah kota itu diduduki Belanda. Orang menunggu di pinggir jalan sejak pagi. Kesabaran selama berbulan-bulan akhirnya mendapat hari untuk dirayakan.',
            ]],
            ['Atap juga perlu diperiksa', [
                'Orang yang bisa diandalkan jarang ditanya kabarnya. Semua mengira ia baik-baik saja karena pekerjaannya selesai. Kalau kamu orangnya, katakan kepada seseorang bahwa minggu ini terasa berat.',
                'Biarkan satu hal kecil berantakan. Kaus kaki boleh tidak berpasangan, dan orang lain boleh membuat daftar tamu dengan caranya sendiri. Dunia akan tetap berjalan, dan kamu mendapat satu sore untuk melihat matahari turun di barat.',
            ]],
        ],
        'Rabu Wage' => [
            ['Toko kecil yang bukanya selalu tepat', [
                'Pukul enam kurang lima, pintu kayu itu terbuka. Sudah begitu selama dua puluh tahun. Pemiliknya tidak pernah mengikuti seminar bisnis. Ia menyapu depan toko, menata sabun, dan tahu barang mana yang habis tanpa melihat catatan. Toko yang lebih besar datang dan pergi di seberang jalan.',
                'Rabu Wage dalam Primbon punya peluang maju lewat pekerjaan. Cara pikirnya disebut secukupnya, dan kebiasaannya yang membawanya jauh.',
                ['kutip' => ['Ora obah, ora mamah', 'Tidak bergerak, tidak mengunyah. Ungkapan jenaka tentang rezeki yang datang bersama usaha.']],
            ]],
            ['Hari yang menjaga hitungan lama', [
                'Di Cikakak, Banyumas, ada warga yang masih memakai hitungan Aboge. Namanya singkatan dari Alip Rebo Wage: tahun Alip dimulai pada Rabu Wage. Dengan rumus itu mereka menentukan puasa dan Lebaran, sehingga harinya kadang berbeda dari penetapan pemerintah. Tetangga sudah terbiasa saling menghormati.',
                'Umat Hindu Bali mengenal Rabu Wage sebagai Buda Cemeng. Cemeng berarti hitam, sebutan lama untuk Wage. Pada hari ini sebagian orang menghormati Rambut Sedana, lambang kemakmuran, dan menahan diri dari pengeluaran besar. Dua tradisi itu bertemu pada satu sikap: menghitung dengan teliti dan tidak tergesa.',
            ]],
            ['Hari dengan akibat yang panjang', [
                'Pasukan Belanda mengepung Tegalrejo pada 20 Juli 1825 dan membakar rumah Pangeran Diponegoro. Perang Jawa pun dimulai. Harinya Rabu Wage. Pemicunya terlihat kecil, patok jalan yang ditancapkan di tanah sang pangeran tanpa izin. Dalam lima tahun berikutnya, perang itu mengubah seluruh Jawa.',
                'Pada Rabu Wage lainnya, 19 September 1945, ribuan orang datang ke Lapangan Ikada di Jakarta. Soekarno berpidato singkat dan meminta mereka pulang dengan tenang. Mereka menurut.',
            ]],
            ['Dua puluh tahun, satu pintu setiap hari', [
                'Konsistensi tidak menarik untuk difoto. Tidak ada orang yang bertepuk tangan karena kamu membuka pintu tepat waktu pada hari Selasa. Lalu suatu hari seorang pelanggan berkata bahwa ibunya dulu juga membeli di sini.',
                'Pilih satu kebiasaan yang ingin kamu pertahankan sampai lima tahun ke depan. Buat cukup kecil sehingga masih bisa dilakukan ketika flu. Setelah itu tambahkan satu keterampilan baru, seperti menata sabun di rak yang lebih tinggi.',
            ]],
        ],
        'Rabu Kliwon' => [
            ['Pesan yang diketik pukul dua belas malam', [
                'Ia menulis empat paragraf, menghapus dua, lalu mengirim sisanya. Sepuluh menit kemudian ia menyesal. Paginya hati sudah tenang, dan isi pesan itu terasa seperti ditulis orang lain. Untung temannya menjawab, "Sudah makan belum?"',
                'Rabu Kliwon pandai merangkai kata, dan perasaannya mudah bergerak. Gabungan keduanya bisa melahirkan lagu, pidato, atau pesan yang sebaiknya menunggu sampai pagi.',
                ['kutip' => ['Esuk dhele, sore tempe', 'Pagi masih kedelai, sore sudah menjadi tempe. Sindiran ramah bagi orang yang cepat berubah pikiran.']],
            ]],
            ['Hari kemenangan dan pagar batin', [
                'Rabu Kliwon menempati kedudukan tinggi di Bali. Galungan, perayaan kemenangan kebaikan, selalu jatuh pada Rabu Kliwon dalam [Wuku Galungan](/artikel/wuku-galungan/). Penjor dipasang di depan rumah, melengkung seperti orang yang menunduk.',
                'Ada pula Pagerwesi, Rabu Kliwon dalam Wuku Sinta. Namanya berarti pagar besi. Orang berdoa supaya batinnya terlindung dari pikiran yang mengacaukan. Dalam kebiasaan Jawa, hari-hari Kliwon juga dipakai untuk tirakat. Leluhur di dua pulau seperti sepakat bahwa hati yang mudah bergerak memerlukan hari untuk ditenangkan.',
            ]],
            ['Kata-kata yang menggerakkan orang', [
                'Sri Sultan Hamengku Buwono IX mengeluarkan amanat pada 5 September 1945 bahwa Yogyakarta menjadi bagian dari Republik Indonesia. Hari itu Rabu Kliwon. Beberapa kalimat mengubah kedudukan sebuah kerajaan.',
                'Uang republik yang pertama, ORI, beredar pada 30 Oktober 1946, juga Rabu Kliwon. Lalu gamelan masuk daftar warisan budaya UNESCO pada 15 Desember 2021 dengan pasaran yang sama. Dalam gamelan, kendang mengatur cepat dan lambatnya suasana. Perasaan pun memerlukan seseorang yang memegang kendang.',
            ]],
            ['Menunggu sampai pagi', [
                'Tuliskan semua yang ingin kamu katakan. Jangan pikirkan ejaannya. Setelah selesai, simpan dan tidurlah. Kalau besok pagi isinya masih terasa benar, kirimkan dengan dua atau tiga kalimat saja.',
                'Kepandaian bicaramu bisa menjadi tempat pulang bagi orang lain. Tanyakan apakah temanmu sudah makan. Pertanyaan sependek itu kadang lebih menolong daripada empat paragraf.',
            ]],
        ],
        'Kamis Legi' => [
            ['Orang yang memilih rute sendiri', [
                'Satu mobil sudah sepakat lewat jalan utama. Di kursi depan, seseorang membuka peta dan berkata ada jalan yang lebih indah. Perjalanan bertambah empat puluh menit. Mereka menemukan warung soto di tepi sungai, dan sejak itu selalu lewat sana.',
                'Kamis Legi berpandangan luas dan tidak senang berada di bawah kendali orang. Kalau kamu duduk di mobil bersamanya, siapkan kesabaran dan perut yang lapar.',
                ['kutip' => ['Ing ngarsa sung tuladha, ing madya mangun karsa, tut wuri handayani', 'Di depan memberi teladan, di tengah membangun semangat, di belakang memberi dorongan. Ajaran kepemimpinan yang diwariskan Ki Hajar Dewantara.']],
            ]],
            ['Hari setelah kemenangan', [
                'Nama lama Kamis adalah Respati, yang dikaitkan dengan Wrehaspati, guru para dewa. Legi memberi rasa manis. Di Bali, Kamis Legi sesudah [Galungan](/artikel/wuku-galungan/) disebut Manis Galungan. Orang mengunjungi kerabat, anak-anak bermain, dan jalanan penuh dengan pakaian terbaik.',
                'Urutannya menarik. Hari pertama untuk berdoa, hari berikutnya untuk keluar dan melihat dunia. Guru yang baik juga begitu. Ia memberi bekal di ruang kelas, kemudian membuka pintu supaya muridnya menemukan jalan sendiri.',
            ]],
            ['Para pembuka jalan', [
                'Ki Hajar Dewantara lahir pada 2 Mei 1889, hari Kamis Legi. Dewi Sartika, yang membuka sekolah bagi anak perempuan di Bandung, lahir pada 4 Desember 1884 dengan hari dan pasaran yang sama. Dua orang guru bangsa berbagi weton.',
                'Pemilihan umum pertama Indonesia berlangsung pada 29 September 1955, dan 21 Mei 1998 menandai berakhirnya Orde Baru. Keduanya Kamis Legi. Setiap tanggal itu berbicara tentang orang yang ingin menentukan arahnya sendiri.',
            ]],
            ['Berbagi setir', [
                'Orang yang menyukai kebebasan sering lupa bahwa penumpangnya juga punya keinginan. Mungkin seseorang di kursi belakang sudah lama ingin melihat laut.',
                'Serahkan setir untuk satu perjalanan. Biarkan orang lain memilih jalan, tempat makan, dan lagu. Kamu boleh menahan komentar tentang rutenya. Pandanganmu akan bertambah luas karena untuk pertama kalinya kamu bisa menengok ke samping.',
            ]],
        ],
        'Kamis Pahing' => [
            ['Nama yang tidak disebut di panggung', [
                'Acara itu sukses besar. Ketua panitia mengucapkan terima kasih kepada sponsor, tamu, dan pengisi acara. Di belakang gedung, seseorang sedang menggulung kabel dan menghitung kursi. Esok paginya, atasan yang jeli menelepon orang itu lebih dulu.',
                'Primbon memberi Kamis Pahing neptu 17 dan watak yang pendiam serta sungguh-sungguh. Orang berpengaruh menyukainya karena pekerjaannya bisa dipercaya.',
                ['kutip' => ['Sepi ing pamrih, rame ing gawe', 'Sepi dari pamrih, ramai dalam bekerja. Cita-cita lama tentang orang yang bekerja tanpa mengejar pujian.']],
            ]],
            ['Hari semua orang memakai surjan', [
                'Kalau berkunjung ke Yogyakarta pada Kamis Pahing, kamu mungkin melihat pegawai kantor memakai surjan, blangkon, dan kebaya. Pemerintah daerah mewajibkan pakaian tradisional pada hari ini. Alasannya sejarah: keraton pindah dari Ambarketawang ke tempatnya sekarang pada Kamis Pahing.',
                'Petugas loket, guru, dan sopir yang biasanya berseragam tampil seperti rombongan besar yang sedang mengenang perjalanan leluhurnya. Sebuah hari pasaran lama berhasil masuk ke kantor modern dengan kain batik dan mesin absensi.',
            ]],
            ['Perpindahan dan penyatuan', [
                'Perpindahan keraton tersebut terjadi pada 7 Oktober 1756. Sultan Hamengku Buwono I dikenal sebagai raja yang juga merancang bangunan. Ia ikut memikirkan letak istana di antara Gunung Merapi dan laut selatan. Sumbu yang ia bayangkan masih bisa kamu lalui dari Tugu sampai Panggung Krapyak.',
                'Kamis Pahing hadir lagi pada 17 Agustus 1950, ketika Indonesia resmi kembali menjadi negara kesatuan. Pantun diakui UNESCO pada 17 Desember 2020, juga Kamis Pahing.',
            ]],
            ['Menyebut namamu sendiri', [
                'Bekerja diam-diam terasa mulia, dan sering memang begitu. Hanya saja, orang lain kadang mengira kabel tergulung dengan sendirinya. Kerja yang tidak terlihat mudah dianggap tidak ada.',
                'Kamu bisa menyebutkannya tanpa menyombongkan diri. "Kursinya sudah kuhitung, kurang dua." Kalimat itu cukup. Kalau kamu yang berdiri di panggung, tengoklah ke belakang gedung sebelum mengucapkan terima kasih.',
            ]],
        ],
        'Kamis Pon' => [
            ['Lemari yang isinya tersusun menurut warna', [
                'Teman-temannya datang tanpa memberi tahu, dan rumah itu tetap rapi. Baju tersusun menurut warna, tagihan disimpan dalam map, dan gelas menghadap arah yang sama. "Kamu sedang memikirkan apa?" tanya seorang teman. "Tidak apa-apa," jawabnya. Semua orang tahu jawabannya lebih panjang.',
                'Rapi, hemat, tenang, dan sulit ditebak. Empat kata itu merangkum Kamis Pon dalam Primbon.',
                ['kutip' => ['Gemi, nastiti, ngati-ati', 'Hemat, cermat, dan berhati-hati. Tiga pegangan lama untuk mengurus rumah tangga.']],
            ]],
            ['Hari lahirnya Yogyakarta', [
                'Sebulan setelah Mataram dibagi dua, Pangeran Mangkubumi menyatakan berdirinya Ngayogyakarta Hadiningrat. Sejarah mencatat harinya Kamis Pon, 13 Maret 1755. Istananya belum ada. Sultan masih tinggal di Ambarketawang sambil merencanakan kota barunya dengan teliti.',
                'Kota yang lahir dari perhitungan itu kemudian memiliki alun-alun, jalan lurus, pasar, dan masjid yang diletakkan dengan maksud tertentu. Beberapa cerita menyebut orang Jawa menyimpan pikirannya di balik senyum. Yogyakarta menyimpannya di denah jalan. Perpindahan ke keraton barunya diceritakan di halaman [Kamis Pahing](/artikel/weton-kamis-pahing/).',
            ]],
            ['Putra sang fajar', [
                'Soekarno lahir di Surabaya pada 6 Juni 1901, hari Kamis Pon. Ibunya bercerita bahwa bayi itu datang bersama terbitnya matahari, sehingga ia disebut putra sang fajar. Watak pendiam dalam kitab tentu sulit dipasangkan dengan orator sebesar itu. Contoh ini berguna supaya kita tidak memakai weton untuk menebak seluruh kepribadian orang.',
                'Hari Kebangkitan Nasional pertama kali diperingati pada 20 Mei 1948. Pasarannya juga Kamis Pon.',
            ]],
            ['Membuka satu laci', [
                'Orang yang tenang memberi rasa aman, dan sekaligus membuat penasaran. Pasangan atau sahabatmu mungkin sudah lama menebak-nebak isi pikiranmu. Tebakan mereka sering lebih buruk daripada kenyataannya.',
                'Buka satu laci saja. Ceritakan apa yang membuatmu gelisah hari ini, atau tunjukkan rencana yang belum matang. Kamu tetap boleh menutupnya lagi dan menyusun gelas seperti semula.',
            ]],
        ],
        'Kamis Wage' => [
            ['Anak sulung yang pulang paling malam', [
                'Lampu dapur masih menyala. Ia membuka tudung saji, menemukan sepiring nasi yang ditutup mangkuk, dan makan sambil berdiri. Di meja ada kertas dari adiknya: uang sekolah, minggu depan. Ia melipatnya ke dalam saku, lalu mematikan lampu.',
                'Tanggung jawab adalah kata pertama yang muncul untuk Kamis Wage. Kitab menambahkan bahwa ia tahan menderita. Banyak kakak di negeri ini tidak memerlukan kitab untuk mengerti kalimat tersebut.',
                ['kutip' => ['Mikul dhuwur, mendhem jero', 'Memikul tinggi-tinggi, mengubur dalam-dalam. Pesan untuk menjaga kehormatan orang tua dan menutup kekurangannya.']],
            ]],
            ['Menyucikan dunia sebelum merayakannya', [
                'Enam hari sebelum Galungan, umat Hindu Bali memperingati Sugihan Jawa. Hari itu selalu Kamis Wage dalam [Wuku Sungsang](/artikel/wuku-sungsang/). Orang membersihkan pura, halaman, dan lingkungan sekitarnya. Menurut penjelasan yang umum, Sugihan Jawa ditujukan bagi alam di luar diri. Giliran membersihkan batin datang keesokan harinya.',
                'Urutannya terasa akrab bagi orang yang bertanggung jawab. Ia membereskan rumah, mengurus semua orang, lalu lupa bahwa besok ada bagian untuk dirinya. Tradisi ternyata menyediakan harinya.',
            ]],
            ['Mengambil tempat di antara bangsa-bangsa', [
                'Indonesia diterima sebagai anggota Perserikatan Bangsa-Bangsa pada 28 September 1950, hari Kamis Wage. Negara yang baru lima tahun merdeka itu duduk di samping negara-negara lama. Bersama kursi tersebut datang tanggung jawab yang panjang.',
                'Orang-orang yang mengantar republik ke meja itu sebagian besar pernah dipenjara atau dibuang. Mereka memikulnya lebih dulu supaya anak-anaknya bisa berdiri lebih tegak. Banyak kakak sulung melakukan hal serupa dalam ukuran satu rumah.',
            ]],
            ['Satu piring untuk duduk', [
                'Kamu mungkin tidak bisa meletakkan semua beban besok pagi. Adik tetap harus sekolah dan orang tua tetap perlu diantar. Mulailah dengan makan sambil duduk.',
                'Setelah itu sebutkan satu tugas yang bisa dikerjakan orang lain. Mungkin hasilnya tidak sebaik pekerjaanmu. Biarkan begitu. Orang yang kamu sayangi juga ingin merasa berguna, dan mereka sudah lama melihat lampu dapur itu.',
            ]],
        ],
        'Kamis Kliwon' => [
            ['Murid yang mencatat dengan tiga warna', [
                'Ia tidak pernah menjadi yang pertama mengangkat tangan. Catatannya penuh: biru untuk penjelasan, merah untuk rumus, hijau untuk pertanyaan yang belum terjawab. Seusai pelajaran ia mendatangi guru dengan daftar warna hijau. Tiga tahun kemudian, teman-teman yang dulu lebih cepat meminjam bukunya.',
                'Primbon menilai cara berpikir Kamis Kliwon biasa saja dan memuji kesungguhannya. Hidup punya banyak contoh tentang siapa yang sampai lebih dulu.',
                ['kutip' => ['Jer basuki mawa beya', 'Keberhasilan membutuhkan biaya. Beya bisa berupa uang, waktu, tenaga, dan rasa malu karena sering bertanya.']],
            ]],
            ['Guru para dewa di titik tengah', [
                'Respati, nama lama Kamis, berhubungan dengan guru para dewa. Kliwon menempati pusat. Banyak orang menyebut malam menjelang Jumat sebagai waktu untuk mengaji dan tirakat, sehingga Kamis menjadi hari persiapan. Rumah disapu, kembang dibeli di pasar, dan air wudu ditampung lebih penuh.',
                'Dalam sejarah kalender Jawa ada masa ketika tahun Alip dimulai pada Kamis Kliwon. Orang menyingkatnya Amiswon. Hitungan itu kemudian bergeser ke [Rabu Wage](/artikel/weton-rabu-wage/), lalu ke [Selasa Pon](/artikel/weton-selasa-pon/) yang banyak dipakai sekarang. Para ahli hitung bersedia memperbaiki kalendernya supaya tetap cocok dengan bulan. Mengoreksi diri juga bagian dari kesungguhan.',
            ]],
            ['Dari kerajaan yang terbelah sampai stadion', [
                'Perjanjian Giyanti ditandatangani pada 13 Februari 1755, hari Kamis Kliwon. Mataram terbagi menjadi Surakarta dan Yogyakarta. Hampir dua abad kemudian, 9 September 1948, Pekan Olahraga Nasional pertama dibuka di Solo dengan hari dan pasaran yang sama. Republik sedang dikepung, dan para atlet tetap berlari.',
                'Pembangunan Tugu Monas dimulai pada 17 Agustus 1961, juga Kamis Kliwon. Butuh bertahun-tahun sampai orang bisa naik ke puncaknya.',
            ]],
            ['Bangga pada warna hijau', [
                'Pertanyaan yang belum terjawab menandakan bahwa kamu sedang belajar. Orang yang catatannya hanya berwarna biru mungkin belum benar-benar masuk ke pelajaran.',
                'Kalau dulu seseorang berkata bahwa otakmu biasa saja, simpan kalimat itu di tempat yang tidak sering kamu buka. Ambil topik yang membuatmu penasaran dan ulangi sampai terasa akrab. Suatu hari seseorang akan bertanya bagaimana kamu bisa menguasainya.',
            ]],
        ],
        'Jumat Legi' => [
            ['Foto liburan orang lain', [
                'Kamu sedang makan mi instan ketika foto itu muncul. Pantai biru, meja sarapan yang panjang, senyum teman sekolah yang dulu sebangku. Mi di mangkuk mendadak hambar. Kamu menekan tanda suka, lalu meletakkan ponsel dengan layar menghadap ke bawah.',
                'Jauh sebelum ada ponsel, Primbon sudah menggambarkan perasaan semacam ini pada Jumat Legi. Hatinya mudah goyah ketika melihat orang lain lebih unggul.',
                ['kutip' => ['Urip iku mung sawang sinawang', 'Hidup hanya saling memandang. Orang yang kamu iri mungkin sedang iri kepada hidupmu.']],
            ]],
            ['Jumat pertama dalam kalender Jawa', [
                'Sultan Agung menyatukan penanggalan Saka dan Hijriah pada 1633. Tanggal 1 Sura 1555 bertepatan dengan 8 Juli 1633, hari Jumat Legi. Dari hari itulah kalender Jawa yang kita kenal mulai berjalan. Setiap weton yang kamu hitung hari ini menumpang pada keputusan tersebut.',
                'Di banyak desa, orang berziarah pada Jumat Legi. Mereka membawa bunga, menyapu makam, dan menyebut nama leluhur satu per satu. Gunung Kawi di Jawa Timur ramai pada malam Jumat Legi. Tradisi nyekar juga dibahas dalam artikel [nyadran](/artikel/nyadran-ziarah-kubur/).',
            ]],
            ['Pagi di Pegangsaan Timur', [
                'Soekarno membacakan proklamasi pada 17 Agustus 1945. Hari itu Jumat Legi dan bertepatan dengan bulan puasa. Upacaranya sederhana. Benderanya dijahit Fatmawati, tiangnya dari bambu, dan tidak ada karpet merah. Bangsa-bangsa lain punya istana dan armada. Para pendiri negeri ini memulai dengan yang ada di teras rumah.',
                'Sri Sultan Hamengku Buwono IX juga lahir pada Jumat Legi, 12 April 1912. Keris diakui UNESCO pada 25 November 2005 dengan pasaran yang sama.',
            ]],
            ['Kembali ke mangkuk sendiri', [
                'Rasa iri membawa petunjuk. Mungkin kamu tidak benar-benar menginginkan pantai itu. Mungkin kamu merindukan istirahat, atau teman untuk sarapan. Dengarkan apa yang sebenarnya diminta hatimu.',
                'Setelah tahu, buat versi yang bisa dilakukan minggu ini. Bawa termos ke taman, ajak satu orang, dan tinggalkan ponsel di tas. Mi yang dimakan bersama sambil tertawa punya rasa yang tidak bisa difoto.',
            ]],
        ],
        'Jumat Pahing' => [
            ['Guru yang suaranya paling pelan', [
                'Kelas lain gaduh. Di kelas beliau, murid mencondongkan badan supaya bisa mendengar. Ia jarang marah, dan kalimatnya pendek. Dua puluh tahun kemudian muridnya masih ingat bagaimana beliau memungut sampah di koridor tanpa menyuruh siapa pun.',
                'Jumat Pahing digambarkan pendiam, luas ilmunya, dan pantas diteladani. Kitab juga memperingatkan bahwa kemampuan itu akan tumpul kalau tidak diasah.',
                ['kutip' => ['Ngelmu iku kalakone kanthi laku', 'Ilmu menjadi nyata lewat perbuatan. Pembuka tembang Pocung dalam Serat Wedhatama.']],
            ]],
            ['Laku diam pada malam Jumat', [
                'Orang Jawa mengenal kata laku. Artinya berjalan sekaligus menjalani latihan batin. Sebagian orang berpuasa, mengurangi tidur, atau menahan bicara. Malam Jumat sering dipilih karena suasananya tenang dan banyak rumah mengisinya dengan doa.',
                'Nama lama Jumat adalah Sukra, yang juga menjadi nama guru para raksasa dalam pewayangan. Pahing berlambang merah dan panas. Keduanya bertemu sebagai pengetahuan yang perlu dikendalikan dengan sikap halus. Seorang guru raksasa pun dihormati karena ilmunya, dan pertanyaannya selalu sama: dipakai untuk apa?',
            ]],
            ['Wayang, layar, dan laut', [
                'UNESCO mengakui wayang Indonesia pada 7 November 2003, hari Jumat Pahing. Dalang mengajar semalam suntuk tanpa papan tulis. Penonton pulang subuh membawa cerita tentang janji, keserakahan, dan kesetiaan.',
                'Pada 24 Agustus 1962, juga Jumat Pahing, TVRI menyiarkan pembukaan Asian Games dari Jakarta. Deklarasi Djuanda pada 13 Desember 1957 menyatakan laut di antara pulau-pulau sebagai bagian dari Indonesia. Pasarannya sama. Pengetahuan yang baik memang menghubungkan tempat yang tampak terpisah.',
            ]],
            ['Orang sedang memperhatikan', [
                'Kamu mungkin tidak merasa menjadi teladan siapa pun. Anak di rumah memperhatikan cara kamu berbicara kepada tukang parkir. Rekan baru melihat apakah kamu mengaku ketika salah.',
                'Asah satu pengetahuan setiap minggu, lalu bagikan dengan bahasa yang mudah. Kalau kehabisan kata, pungut saja sampah di koridor. Ada pelajaran yang paling jelas ketika tidak diucapkan.',
            ]],
        ],
        'Jumat Pon' => [
            ['Kursi yang dibiarkan kosong', [
                'Setiap Lebaran ada satu kursi yang tidak lagi diduduki. Dua saudara itu berhenti berbicara karena urusan yang sekarang sulit dijelaskan kepada anak-anak mereka. Masing-masing menanyakan kabar yang lain lewat orang ketiga. Mereka tinggal hanya tiga gang terpisah.',
                'Jumat Pon punya akal panjang untuk hampir semua persoalan. Primbon mencatat satu kesulitannya: ketika hatinya terluka, pintu bisa tertutup sangat lama.',
                ['kutip' => ['Kena iwake, aja nganti buthek banyune', 'Dapatkan ikannya tanpa membuat airnya keruh. Selesaikan masalah sambil menjaga hubungan.']],
            ]],
            ['Malam ketika orang meminta maaf', [
                'Orang Jawa punya kebiasaan nyekar dan berdoa pada malam Jumat. Di depan makam, orang sering teringat pertengkaran yang tidak sempat diselesaikan. Nisan membuat harga diri terasa kecil. Barangkali itulah guna ziarah yang jarang disebut, mengingatkan orang hidup untuk berbaikan selagi bisa.',
                'Pon di barat menandai senja. Dalam [Wuku Dukut](/artikel/wuku-dukut/), Jumat Pon datang tiga hari setelah Anggara Kasih, seolah memberi waktu bagi kasih untuk mengendap. Batin yang terluka juga berjalan dengan jadwal sendiri.',
            ]],
            ['Kain yang ditutup malam', [
                'UNESCO mengakui batik Indonesia pada 2 Oktober 2009, hari Jumat Pon. Sejak itu 2 Oktober diperingati sebagai Hari Batik Nasional. Pembatik menutup sebagian kain dengan malam, yaitu lilin, supaya warna tidak masuk. Setelah pencelupan selesai, kain direbus dan lilinnya luruh.',
                'Prosesnya menyimpan gambaran yang indah tentang orang yang melindungi diri. Lilin dipasang karena ada bagian yang perlu dijaga. Kalau tidak pernah diluruhkan, motifnya juga tidak pernah terlihat.',
            ]],
            ['Tiga gang yang bisa ditempuh', [
                'Ada pintu yang memang perlu tetap tertutup, terutama kalau orang di baliknya terus menyakiti. Kamu tidak wajib membukanya demi terlihat baik.',
                'Ada juga pintu yang tertutup hanya karena tidak ada yang mau mengetuk lebih dulu. Akalmu cukup panjang untuk menemukan caranya. Titipkan makanan, kirim foto lama, atau datang ketika keponakan sakit. Kalimat pertamanya boleh tentang cuaca.',
            ]],
        ],
        'Jumat Wage' => [
            ['Orang yang dipanggil ketika semua bingung', [
                'Surat dari kelurahan itu membuat satu rumah gelisah. Bahasanya berputar dan stempelnya banyak. Paklik datang, membaca dengan kacamata di ujung hidung, lalu menjelaskan dalam tiga kalimat. Semua menarik napas. Setelah itu paklik bercerita satu jam tentang hal lain, dan tidak ada yang keberatan.',
                'Jumat Wage suka bicara, dan ucapannya tepat. Primbon menyebutnya tulus, terang hati, serta sering bertemu rintangan.',
                ['kutip' => ['Ajining dhiri saka lathi, ajining raga saka busana', 'Harga diri terlihat dari ucapan, penampilan terlihat dari pakaian. Pepatah tentang bobot kata-kata.']],
            ]],
            ['Bersiap sebelum hari besar', [
                'Dalam [Wuku Kuningan](/artikel/wuku-kuningan/), Jumat Wage disebut Penampahan Kuningan. Sehari sebelum perayaan, umat Hindu Bali menyiapkan persembahan dan menata pikirannya. Hari persiapan jarang masuk foto keluarga, padahal tanpa hari ini tidak ada yang bisa dirayakan.',
                'Wage di utara berlambang hitam, warna tanah dan tinta. Kata yang tepat juga lahir dari persiapan. Orang yang bicaranya jernih biasanya sudah lama mendengar, membaca, dan pernah salah ucap.',
            ]],
            ['Pangeran dan sebuah pidato', [
                'Pangeran Diponegoro lahir di Keraton Yogyakarta pada 11 November 1785, hari Jumat Wage. Hidupnya penuh rintangan, sampai ia menulis babad panjang tentang dirinya di pengasingan. UNESCO kemudian mengakui Babad Diponegoro sebagai Ingatan Dunia. Orang yang ditangkap itu tetap memiliki kata-katanya.',
                'Pada 1 Juni 1945, juga Jumat Wage, Soekarno berpidato tentang lima dasar negara dan memberinya nama Pancasila. Sulit menemukan hari yang lebih pantas untuk watak "ucapannya tepat".',
            ]],
            ['Tiga kalimat untuk seseorang', [
                'Kemampuan menjelaskan adalah bentuk kasih sayang. Banyak orang malu mengaku tidak mengerti surat rumah sakit, kontrak kerja, atau tugas sekolah anaknya. Duduklah di sampingnya dan sederhanakan.',
                'Setelah itu, giliranmu mendengar. Orang yang pandai bicara sering menerima pertanyaan dan jarang ditanya balik. Kalau ada rintangan yang sedang kamu hadapi, ceritakan juga. Paklik pun sesekali perlu seseorang yang membacakan surat untuknya.',
            ]],
        ],
        'Jumat Kliwon' => [
            ['Bau kembang dari halaman tetangga', [
                'Menjelang magrib, aroma melati dan mawar melewati pagar. Anak kecil merapat ke ibunya. "Malam Jumat Kliwon," bisiknya. Di halaman sebelah, seorang nenek hanya sedang menyiapkan bunga untuk ziarah. Ia melambaikan tangan dan menawarkan kue apem.',
                'Film horor membuat Jumat Kliwon terdengar menyeramkan. Bagi banyak orang Jawa, malam ini justru penuh doa, makam yang disapu, dan makanan yang dibagikan.',
                ['kutip' => ['Empan papan', 'Menyesuaikan diri dengan tempat dan keadaan. Berlaku untuk sikap, pakaian, dan terutama ucapan.']],
            ]],
            ['Mengapa malam ini dianggap keramat?', [
                'Jumat dihormati umat Islam, sedangkan Kliwon menempati pusat pasaran dan sejak lama dipakai untuk tirakat. Ketika keduanya bertemu, orang merasa mendapat malam yang istimewa. Ribuan peziarah datang ke makam Sunan Gunung Jati di Cirebon pada malam Jumat Kliwon. Banyak yang menginap, mengaji, dan makan bersama rombongan yang baru dikenal.',
                'Sebagian keluarga membersihkan keris atau menyalakan dupa. Cerita tentang makhluk halus tumbuh di sela-selanya. Orang yang duduk diam di tengah malam memang lebih peka terhadap suara daun. Di Bali, Jumat Kliwon menjelang Galungan dikenal sebagai [Sugihan Bali](/artikel/wuku-sungsang/), hari untuk membersihkan batin.',
            ]],
            ['Jejak Jumat Kliwon dalam sejarah', [
                'Tentara Keamanan Rakyat dibentuk pada 5 Oktober 1945. Harinya Jumat Kliwon, dan tanggal itu kini menjadi Hari TNI. Satelit Palapa pertama terbang pada 9 Juli 1976 menurut waktu Indonesia, juga Jumat Kliwon. Setelahnya, suara dari Aceh dan Papua bisa bertemu lebih mudah.',
                'Candi Borobudur masuk daftar Warisan Dunia UNESCO pada 13 Desember 1991 dengan pasaran yang sama. Tidak satu pun dari hari itu terasa menyeramkan.',
            ]],
            ['Bicara, diam, dan mencari tempatnya', [
                'Watak Jumat Kliwon dalam kitab berkisar pada cara bicara. Ada yang sangat pendiam, ada yang sangat terbuka. Keduanya memerlukan empan papan. Di rumah sakit, diam sambil memegang tangan bisa lebih berarti. Di rapat yang keliru arah, satu kalimat jujur sangat dibutuhkan.',
                'Kalau malam ini kebetulan Jumat Kliwon, coba matikan televisi sebentar. Sebut nama orang yang sudah mendahuluimu, doakan, lalu bagikan makanan kepada tetangga. Rasa takutmu mungkin berganti dengan rindu.',
            ]],
        ],
        'Sabtu Legi' => [
            ['Amplop yang diselipkan di bawah piring', [
                'Setelah makan, paman pamit lebih dulu. Ketika piringnya diangkat, ada amplop dengan tulisan "untuk seragam". Tidak ada nama pengirim. Semua orang tahu, dan paman akan menyangkal kalau ditanya.',
                'Sabtu Legi digambarkan kokoh pendiriannya, pandai mencari harta, dan suka memberi. Ketiganya hidup rukun di dalam satu orang.',
                ['kutip' => ['Sapa nandur bakal ngundhuh', 'Siapa menanam akan memetik. Kebaikan juga termasuk tanaman, meskipun buahnya kadang dipetik orang lain.']],
            ]],
            ['Hari untuk menghormati ilmu', [
                'Sabtu Legi dalam [Wuku Watugunung](/artikel/wuku-watugunung/) adalah hari Saraswati bagi umat Hindu Bali. Buku, lontar, dan alat tulis dibersihkan lalu diberi persembahan. Anak sekolah datang dengan pakaian adat. Pada hari itu orang mengingat bahwa pengetahuan pun kekayaan, dan jumlahnya bertambah ketika dibagikan.',
                'Pasangan antara harta dan ilmu terasa pas bagi watak Sabtu Legi. Uang bisa habis dibagi. Resep, keterampilan, dan nasihat tetap tinggal pada pemberinya. Orang dermawan yang bijak akan memberikan keduanya.',
            ]],
            ['Pertempuran yang ditopang dapur', [
                'Surabaya bertempur habis-habisan pada 10 November 1945, hari Sabtu Legi. Tanggal itu kita kenal sebagai Hari Pahlawan. Di belakang garis depan, warga membuka dapur umum. Beras, sayur, dan perhiasan dikumpulkan dari rumah-rumah untuk orang yang mungkin tidak mereka kenal.',
                'Pertempuran Ambarawa mencapai kemenangannya pada 15 Desember 1945, lima minggu kemudian, dan pasarannya kembali Sabtu Legi. Tanggal tersebut menjadi Hari Juang Kartika.',
            ]],
            ['Memberi tanpa kehilangan pijakan', [
                'Kemurahan hati memerlukan tanah yang kuat. Paman tadi bisa menyelipkan amplop karena ia mengurus sawah dan catatan uangnya dengan rapi. Menyisihkan jumlah yang tetap membuatmu bisa memberi lebih lama.',
                'Cobalah memberi sesuatu tanpa memberi tahu siapa pun. Bayar makan orang di meja sebelah, atau kirim buku tanpa nama. Perhatikan rasa senang yang muncul diam-diam. Pendirianmu tetap kokoh, dan hatimu sedikit lebih luas.',
            ]],
        ],
        'Sabtu Pahing' => [
            ['Tukang cukur yang tahu semuanya', [
                'Di kursinya, orang bercerita tentang utang, anak yang kabur, dan surat dari rumah sakit. Ia mengangguk sambil merapikan rambut di belakang telinga. Kalau pelanggan berikutnya bertanya, "Tadi si Fulan kenapa?" ia menjawab, "Model rambutnya sama seperti kemarin."',
                'Sabtu Pahing pandai mencari keuntungan dan bisa memegang rahasia. Orang kembali ke kursinya karena keduanya.',
                ['kutip' => ['Tuna satak, bathi sanak', 'Rugi sedikit uang, untung mendapat saudara. Semangat dagang yang masih hidup di pasar-pasar tua.']],
            ]],
            ['Neptu tertinggi dan beban harapan', [
                'Sabtu bernilai 9, begitu pula Pahing. Jumlahnya 18, angka terbesar di antara 35 weton. Banyak cerita menempel padanya. Ada yang menyebut pemiliknya kuat, ada yang segan ketika mendengarnya. Beberapa orang bahkan merasa harus menjadi luar biasa karena angka tersebut.',
                'Padahal kitab hanya menulis dua hal yang sangat membumi: berdagang dan menjaga rahasia. Tidak ada mahkota di sana. Orang bisa bernapas lega. [Neptu](/artikel/neptu-dalam-primbon-jawa/) yang besar tidak menuntut hidup yang besar. Kursi cukur dan telinga yang bisa dipercaya sudah sangat berarti bagi satu kampung.',
            ]],
            ['Hari menulis aturan bersama', [
                'Sehari setelah proklamasi, 18 Agustus 1945, para pendiri bangsa mengesahkan Undang-Undang Dasar serta memilih presiden dan wakilnya. Hari itu Sabtu Pahing. Kegembiraan Jumat pagi langsung disusul pekerjaan menata negara.',
                'Persatuan Sepak Bola Seluruh Indonesia berdiri di Yogyakarta pada 19 April 1930, juga Sabtu Pahing. Kota tambang Sawahlunto masuk daftar Warisan Dunia UNESCO pada 6 Juli 2019 dengan pasaran yang sama.',
            ]],
            ['Siapa yang mendengar si pendengar?', [
                'Menyimpan cerita orang lain membutuhkan ruang di dalam dada. Lama-kelamaan ruang itu penuh, dan ceritamu sendiri tidak kebagian tempat. Tukang cukur pun perlu bercukur.',
                'Cari satu orang yang juga pandai menyimpan rahasia. Ceritakan kekhawatiranmu tanpa membuka milik orang lain. Kalau rahasia yang kamu pegang menyangkut keselamatan seseorang, carilah bantuan. Menjaga kepercayaan juga berarti tahu kapan seseorang harus ditolong.',
            ]],
        ],
        'Sabtu Pon' => [
            ['Radio rusak di meja paman', [
                'Bagian dalamnya dibongkar di atas koran. Ada baut dalam tutup botol, solder yang berasap, dan segelas kopi yang sudah lupa diminum. Keponakannya bertanya apakah radio itu bisa hidup lagi. Paman memutar satu tombol. Suara keroncong keluar, sedikit kemeresek, dan seisi rumah bersorak.',
                'Sabtu Pon dihubungkan dengan keterampilan tangan. Ia tidak gengsi memulai dari pekerjaan kecil dan percaya pada kemampuannya mencari nafkah.',
                ['kutip' => ['Kebo nusu gudel', 'Kerbau menyusu kepada anaknya. Orang tua pun bisa belajar dari yang lebih muda.']],
            ]],
            ['Tangan yang dihormati seperti pusaka', [
                'Dalam kebudayaan Jawa, pembuat benda mendapat tempat istimewa. Empu keris dihormati karena tangannya mengubah besi menjadi pusaka. Sebelum bekerja, konon sang empu berpuasa dan memilih hari yang baik. Pembuat gong pun dipanggil dengan gelar panji ketika menempa, mengikuti tokoh cerita lama.',
                'Kebiasaan itu menunjukkan bahwa kerja tangan pernah dipandang sebagai laku batin. Besi yang salah tempa tidak bisa dibujuk dengan kata-kata. Ia menuntut kesabaran, api yang tepat, dan mata yang jeli. Sosok penempa ini juga bisa kamu temui dalam cerita [Wuku Landep](/artikel/wuku-landep/), wuku tentang ketajaman.',
            ]],
            ['Setelah perayaan, kembali bekerja', [
                'Dalam [Wuku Galungan](/artikel/wuku-galungan/), Sabtu Pon dikenal di Bali sebagai Pemaridan Guru. Tiga hari setelah hari raya, umat memohon keselamatan dan mengantar para leluhur melanjutkan perjalanannya. Sisa persembahan dibereskan, lalu hidup sehari-hari pelan-pelan dimulai lagi.',
                'Nama Pon juga masih hidup di Solo. Orang menyebut satu kawasan di pusat kota sebagai Pasar Pon, meskipun pasarnya sudah lama berubah. Dahulu putaran lima hari mengatur kapan pedagang alat, kain, dan hasil bumi datang.',
            ]],
            ['Mewariskan cara memegang solder', [
                'Keterampilan mudah hilang ketika hanya disimpan di tangan satu orang. Ajak keponakanmu duduk di dekat meja. Biarkan ia salah memasang baut. Ceritakan juga barang yang pernah kamu rusak lebih parah.',
                'Setelah itu mintalah ia mengajarimu sesuatu, mungkin cara menyunting video atau memakai aplikasi. Kopi kalian boleh dingin. Di antara koran dan potongan kabel, dua generasi sedang saling memperbaiki.',
            ]],
        ],
        'Sabtu Wage' => [
            ['Pintu yang dibanting, lalu dibuka lagi', [
                'Pintu kamar berdebum sampai foto di dinding miring. Seisi rumah diam. Tujuh menit kemudian pintu itu terbuka dan pemiliknya bertanya siapa yang mau dibuatkan teh. Ia sudah selesai marah. Adiknya masih duduk di lantai, menahan air mata.',
                'Kitab menulis Sabtu Wage mudah tersulut dan cepat reda. Dua orang yang mengalami tujuh menit yang sama ternyata pulang dengan perasaan berbeda.',
                ['kutip' => ['Sabar, sareh, mesthi bakal pikoleh', 'Sabar dan tenang akan membawa hasil. Kata sareh dekat dengan napas yang diperlambat.']],
            ]],
            ['Hitam yang menyerap panas', [
                'Tumpak, nama lama Sabtu, memiliki nilai 9 yang tinggi. Wage membawa lambang hitam dan utara. Orang dulu memakai kendi tanah untuk mendinginkan air. Kendi itu berpori sehingga panasnya keluar sedikit demi sedikit. Kendi yang rapat tidak bisa mendinginkan apa pun.',
                'Orang yang marahnya cepat keluar punya kelebihan seperti pori-pori kendi. Ia tidak menyimpan dendam sampai bertahun-tahun. Tantangannya adalah membuat celah yang cukup kecil supaya uapnya tidak melukai orang di dekatnya. Dalam pewayangan, Bima yang keras pun sangat berbakti kepada ibunya.',
            ]],
            ['Suara perempuan dan bumi yang bergerak', [
                'Kongres Perempuan Indonesia pertama dibuka di Yogyakarta pada 22 Desember 1928, hari Sabtu Wage. Mereka membicarakan pendidikan, perkawinan, dan nasib anak dengan tegas. Tanggalnya sekarang diperingati sebagai Hari Ibu.',
                'Gempa mengguncang Yogyakarta dan Klaten pada 27 Mei 2006, pagi hari Sabtu Wage. Guncangannya kurang dari satu menit dan akibatnya terasa bertahun-tahun. Warga kemudian membangun kembali ribuan rumah dengan gotong royong, kampung demi kampung.',
            ]],
            ['Memperbaiki foto yang miring', [
                'Marah memberi tahu bahwa ada sesuatu yang penting bagimu. Sampaikan hal penting itu setelah napasmu kembali. Kalau telanjur meledak, jangan berhenti pada tawaran teh.',
                'Duduklah di lantai di samping adikmu. Sebutkan kalimat yang seharusnya tidak kamu ucapkan, lalu minta maaf untuk kalimat itu. Setelahnya, betulkan foto di dinding bersama-sama. Tujuh menit berikutnya bisa menjadi bagian yang ia ingat.',
            ]],
        ],
        'Sabtu Kliwon' => [
            ['"Oh, tentu, saya tahu"', [
                'Kalimat itu keluar terlalu cepat. Sekarang semua menunggunya menjelaskan cara memakai mesin baru, dan ia belum pernah menyentuhnya. Tangannya mencari tombol yang masuk akal. Seorang karyawan muda mendekat dan berbisik, "Saya juga bingung. Kita baca petunjuknya, yuk."',
                'Primbon cukup keras kepada Sabtu Kliwon. Ia disebut pelupa dan ingin terlihat tahu. Lalu kitab yang sama mengakui satu hal: hatinya sungguh-sungguh.',
                ['kutip' => ['Kalah cacak, menang cacak', 'Kalah atau menang, dicoba dulu. Semboyan untuk orang yang bersedia belajar dari hasilnya.']],
            ]],
            ['Tumpek, hari menghormati banyak hal', [
                'Pertemuan Sabtu dan Kliwon di Bali disebut Tumpek. Setiap 35 hari umat Hindu memberi penghormatan kepada bagian kehidupan yang berbeda. Ada Tumpek untuk benda tajam dalam [Wuku Landep](/artikel/wuku-landep/), untuk tumbuhan dalam [Wuku Wariga](/artikel/wuku-warigalit/), untuk hewan dalam [Wuku Uye](/artikel/wuku-wuye/), dan untuk wayang serta kesenian dalam [Wuku Wayang](/artikel/wuku-wayang/).',
                'Hari yang wataknya dinilai kurang tahu ternyata menjadi hari untuk berterima kasih kepada semua guru yang tidak berbicara. Pohon, sapi, pisau, dan boneka kulit mendapat giliran. Orang belajar dari mereka setiap hari tanpa menyadarinya.',
            ]],
            ['Kereta pertama dan sekolah teknik', [
                'Kereta api pertama di Jawa berjalan dari Semarang ke Tanggung pada 10 Agustus 1867, hari Sabtu Kliwon. Jaraknya sekitar 25 kilometer. Bayangkan penduduk desa yang melihat gerobak besi berasap itu lewat. Tentu banyak yang berpura-pura tidak heran.',
                'Sekolah teknik yang kelak menjadi Institut Teknologi Bandung dibuka pada 3 Juli 1920, juga Sabtu Kliwon. Setiap insinyur hebat pernah menjadi mahasiswa baru yang tersesat mencari ruang kelas.',
            ]],
            ['Tiga kata yang melegakan', [
                '"Saya belum tahu." Ucapkan sekali dengan suara biasa. Langit tidak runtuh, dan orang di sebelahmu mungkin ikut lega karena ia juga belum mengerti.',
                'Setelah itu keluarkan buku catatan. Tulis langkahnya, ulangi besok, lalu ajarkan kepada orang berikutnya yang kebingungan. Kesungguhan hatimu akan terlihat tanpa perlu dibungkus dengan kepandaian yang belum ada.',
            ]],
        ],
    ];
}
