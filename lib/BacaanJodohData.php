<?php
declare(strict_types=1);

/**
 * Tabel dan makna untuk Cek Kecocokan Jodoh (Primbon No. 2, 15, 16, 17, 22, 23, 24, 25, dan 35).
 * Nilai: 2 baik, 1 campuran, 0 perlu dijaga. Petikan null berarti kitab menulis kalimat tentang kematian,
 * jadi isinya kami sampaikan sebagai peringatan umum.
 */
final class BacaanJodohData
{
    /** Topik tiap hitungan untuk pembaca: [topik, cara hitung singkat, kemungkinan hasil]. */
    public const TOPIK = [
        15 => ['Nasib hubungan', 'Neptu masing-masing dibagi 9, lalu kedua sisanya dipasangkan', 'Saling mencintai, banyak rezeki, banyak godaan, dan lainnya'],
        16 => ['Anak dan rezeki', 'Jumlah neptu dibagi 4', 'Gonto, Gembili, Sri, atau Punggel'],
        17 => ['Kecocokan hari lahir', 'Hari lahir kalian dicocokkan dalam tabel, tanpa dibagi', 'Kaya, dicintai orang banyak, sering bertengkar, dan lainnya'],
        22 => ['Gambaran rumah tangga', 'Jumlah neptu dibagi 10, atau dibagi 7 kalau sisanya lebih dari 7', 'Dari Wasesa Segara sampai Lebu Katiup Angin'],
        23 => ['Kecukupan dan ketenteraman', 'Jumlah neptu dibagi 5', 'Sri, Dana, Lara, Pati, atau Lungguh'],
        24 => ['Kemantapan pasangan', 'Neptu ditambah tanggal, bulan, dan tahun Jawa, lalu dibagi 9', 'Wali, Penghulu, atau Pengantin'],
        25 => ['Keberuntungan berdua', 'Angka tanggal Jawa yang sama dibagi 3', 'Begja, Lara, atau Pati'],
    ];

    /** No. 15: sisa pembagian sembilan kedua neptu, diurutkan dari yang kecil. */
    public const SEMBILAN = [
        '1-1' => 'cinta', '1-2' => 'baik', '1-3' => 'kuat', '1-4' => 'celaka', '1-5' => 'cerai', '1-6' => 'sulit', '1-7' => 'musuh', '1-8' => 'sengsara', '1-9' => 'lindung',
        '2-2' => 'selamat', '2-3' => 'pergi', '2-4' => 'godaan', '2-5' => 'celaka', '2-6' => 'lekaskaya', '2-7' => 'anak', '2-8' => 'murah', '2-9' => 'banyak',
        '3-3' => 'melarat', '3-4' => 'celaka', '3-5' => 'lekascerai', '3-6' => 'anugerah', '3-7' => 'celaka', '3-8' => 'pergi', '3-9' => 'banyak',
        '4-4' => 'sakit', '4-5' => 'godaan', '4-6' => 'banyak', '4-7' => 'melarat', '4-8' => 'rintangan', '4-9' => 'kalah',
        '5-5' => 'untung', '5-6' => 'murah', '5-7' => 'kerja', '5-8' => 'rintangan', '5-9' => 'murah',
        '6-6' => 'celaka', '6-7' => 'rukun', '6-8' => 'musuh', '6-9' => 'sengsara',
        '7-7' => 'istri', '7-8' => 'diri', '7-9' => 'kekal', '8-8' => 'dicintai', '8-9' => 'celaka', '9-9' => 'susah',
    ];

    /** Arti No. 15: [judul, nilai, petikan, makna, saran]. */
    public const ARTI_SEMBILAN = [
        'cinta' => ['Saling mencintai', 2, 'Baik, saling mencintai.', 'Kitab memberi tanda yang paling hangat di tabel ini. Rasa sayang datang dari dua arah, sehingga tidak ada pihak yang terus-menerus mengejar. Hubungan seperti ini kuat menghadapi hari biasa, ketika tidak ada pesta dan tidak ada yang melihat.', 'Rawat kebiasaan kecil yang membuat kalian jatuh hati dulu. Rasa yang besar pun bisa pudar kalau tidak pernah diucapkan.'],
        'baik' => ['Pasangan yang baik', 2, 'Baik.', 'Kitab hanya menulis satu kata, dan satu kata itu cukup. Pertemuan sisa neptu kalian tidak membawa peringatan apa pun. Orang tua dulu senang dengan hasil sependek ini, karena berarti tidak ada syarat yang perlu dipenuhi.', 'Gunakan jalan yang lapang ini untuk menyusun rencana jangka panjang, selagi tidak ada yang perlu dibereskan lebih dulu.'],
        'kuat' => ['Kuat, rezeki perlu dikejar', 1, 'Kuat tetapi rejekinya jauh.', 'Ikatan kalian dibaca kuat, sedangkan rezeki harus dijemput dengan perjalanan lebih panjang. Pasangan seperti ini jarang goyah karena masalah uang, sebab mereka sudah terbiasa berjuang bersama.', 'Cari penghasilan dari lebih dari satu tempat, dan jangan takut merantau atau mencoba pasar yang baru.'],
        'celaka' => ['Jalan yang perlu hati-hati', 0, 'Banyak celakanya.', 'Kitab memberi peringatan keras di sini. Orang dulu membacanya sebagai tanda untuk tidak tergesa-gesa: urusan rumah, perjalanan, dan uang perlu diperiksa dua kali. Peringatan seperti ini dimaksudkan supaya kalian lebih waspada bersama.', 'Biasakan saling mengingatkan sebelum mengambil keputusan besar. Siapkan juga tabungan darurat sejak awal.'],
        'cerai' => ['Ikatan yang perlu dijaga', 0, 'Bercerai.', 'Kitab mengingatkan bahwa ikatan ini mudah renggang kalau dibiarkan. Biasanya jarak dimulai dari hal kecil yang tidak pernah dibicarakan, lalu menumpuk menjadi diam yang panjang.', 'Sepakati satu waktu tetap setiap pekan untuk bicara berdua tanpa ponsel. Masalah yang keluar lebih awal lebih mudah dibereskan.'],
        'sulit' => ['Hidup yang perlu diperjuangkan', 0, 'Sulit kehidupannya.', 'Tahun-tahun awal dibaca berat, terutama dalam urusan kebutuhan sehari-hari. Banyak pasangan tua di desa memulai dari keadaan seperti ini, lalu menceritakannya dengan bangga setelah berhasil melewatinya.', 'Mulailah dengan hidup sederhana dan hindari utang untuk pesta. Beban pertama yang ringan membuat langkah berikutnya lebih mudah.'],
        'musuh' => ['Banyak yang ikut campur', 0, 'Banyak musuh.', 'Kitab membaca gangguan yang datang dari luar: omongan orang, saingan, atau keluarga yang tidak setuju. Rumah tangga kalian menjadi bahan pembicaraan, dan itu bisa melelahkan.', 'Selesaikan masalah di dalam rumah sebelum menceritakannya keluar. Pilih satu atau dua orang tua yang bisa dipercaya sebagai penasihat.'],
        'sengsara' => ['Ujian yang panjang', 0, 'Sengsara.', 'Kitab memakai kata yang berat, seperti kebiasaannya. Orang Jawa menanggapi tanda ini dengan prihatin: mengurangi yang berlebihan, memperbanyak doa, dan saling menguatkan sampai masa berat itu lewat.', 'Bagi beban secara terbuka. Kesusahan yang ditanggung berdua terasa jauh lebih ringan daripada yang disembunyikan.'],
        'lindung' => ['Tempat berlindung', 2, 'Tempat berlindung.', 'Rumah kalian dibaca sebagai tempat orang mencari teduh. Saudara, tetangga, atau teman akan datang untuk meminta nasihat dan bantuan. Kitab menganggapnya sebagai kedudukan yang terhormat.', 'Tentukan batas waktu dan uang yang siap kalian berikan. Pohon peneduh juga perlu menjaga akarnya sendiri.'],
        'selamat' => ['Selamat dan banyak rezeki', 2, 'Selamat, rejeki banyak.', 'Dua hal yang paling didoakan orang tua hadir bersamaan: keselamatan dan rezeki. Kitab membaca perjalanan kalian relatif lancar, dengan kebutuhan yang tercukupi.', 'Sisihkan sebagian untuk orang tua dan sedekah. Orang Jawa percaya rezeki yang dibagi akan menemukan jalan kembali.'],
        'pergi' => ['Peringatan untuk saling menjaga', 0, null, 'Kitab menulis peringatan tentang kehilangan di baris ini. Kami menyampaikannya sebagai pesan untuk menghargai waktu, karena tabel angka tidak mengetahui umur siapa pun. Orang tua dulu menanggapinya dengan doa keselamatan setiap kali weton tiba.', 'Rawat kesehatan berdua, dan jangan menunda kata maaf atau terima kasih.'],
        'godaan' => ['Banyak godaan', 0, 'Banyak mengalami godaan.', 'Godaan di sini bisa berupa orang ketiga, ajakan untung cepat, atau pekerjaan yang menyita perhatian. Kitab mengingatkan bahwa ujiannya datang dengan wajah yang menyenangkan, sehingga sering terlambat disadari.', 'Buat kesepakatan yang jelas tentang batas pergaulan dan keputusan uang. Kejujuran kecil setiap hari lebih kuat daripada janji besar.'],
        'lekaskaya' => ['Cepat menjadi kaya', 2, 'Cepat menjadi kaya.', 'Kitab membaca usaha kalian cepat menghasilkan. Hasil ini cocok menjadi bekal bagi pasangan yang berdagang atau membangun usaha bersama.', 'Pisahkan uang usaha dan uang rumah sejak hari pertama. Kekayaan yang datang cepat perlu wadah yang rapi.'],
        'anak' => ['Peringatan soal keluarga', 0, null, 'Baris ini dalam kitab memuat peringatan berat tentang anak. Kitab ditulis pada masa ketika penyakit anak sulit diobati, jadi kami tidak menyalin kalimatnya. Pesan yang masih berlaku adalah menjaga kesehatan keluarga dengan sungguh-sungguh.', 'Rencanakan kehamilan bersama dokter atau bidan, dan jangan ragu memeriksakan diri sejak awal.'],
        'murah' => ['Murah rezeki', 2, 'Murah rejeki.', 'Murah berarti mudah datang. Kitab membaca kebutuhan kalian selalu menemukan jalan, walaupun tidak selalu dalam jumlah besar. Pasangan seperti ini jarang benar-benar kehabisan.', 'Catat pemasukan kecil. Rezeki yang mudah datang sering lewat begitu saja karena dianggap sepele.'],
        'banyak' => ['Banyak rezeki', 2, 'Banyak rejeki.', 'Kitab membaca pintu rezeki terbuka dari lebih dari satu arah. Pekerjaan salah satu pihak bisa membuka jalan bagi yang lain, dan kenalan kalian ikut membawa peluang.', 'Tentukan tujuan bersama untuk uang yang masuk, supaya hasilnya terlihat setelah beberapa tahun.'],
        'melarat' => ['Harta sulit terkumpul', 0, 'Melarat.', 'Kitab memperingatkan bahwa uang mudah keluar dari rumah ini. Penyebabnya bisa gaya hidup, pinjaman keluarga, atau usaha yang dimulai tanpa hitungan.', 'Pilih satu orang yang lebih teliti sebagai pemegang catatan uang, dan periksa bersama setiap akhir bulan.'],
        'lekascerai' => ['Mudah renggang', 0, 'Cepat bercerai.', 'Kitab memberi peringatan untuk masa awal pernikahan. Dua orang yang belum saling mengenal kebiasaan masing-masing mudah salah paham, dan keputusan yang diambil ketika marah sulit ditarik kembali.', 'Buat janji untuk tidak membicarakan perpisahan ketika sedang bertengkar. Tunggu sampai kepala dingin, lalu bicarakan pokok masalahnya.'],
        'anugerah' => ['Mendapat anugerah', 2, 'Mendapat anugerah.', 'Kitab membaca kebaikan yang datang tanpa diduga: pertolongan pada saat genting, kabar gembira, atau orang yang membuka jalan. Anugerah biasanya lewat orang lain, jadi hubungan baik menjadi kuncinya.', 'Jaga nama baik keluarga dan tepati janji, sekecil apa pun.'],
        'sakit' => ['Tenaga yang perlu dijaga', 0, 'Sering sakit.', 'Orang dulu membaca tanda ini sebagai pengingat bahwa rumah tangga juga butuh badan yang sehat. Terlalu banyak bekerja dan kurang istirahat membuat suasana rumah ikut panas. Tabel ini tidak menilai kesehatan kalian yang sebenarnya.', 'Atur jam istirahat dan makan bersama. Kalau ada keluhan, periksakan ke dokter.'],
        'rintangan' => ['Banyak rintangan', 0, 'Mengalami banyak rintangan.', 'Rencana kalian dibaca sering tertahan di tengah jalan: izin yang lama, biaya tambahan, atau restu yang belum turun. Rintangan membuat perjalanan lebih panjang, dan pasangan yang sabar biasanya tetap sampai.', 'Siapkan rencana kedua untuk setiap urusan besar, dan beri jarak waktu yang longgar.'],
        'kalah' => ['Salah satu mengalah', 1, 'Salah satu kalah.', 'Kitab membaca satu suara yang lebih kuat daripada yang lain. Rumah bisa tetap tenang selama yang kuat mau mendengar. Kalau tidak, pihak yang selalu mengalah akan menyimpan kecewa.', 'Bagi wilayah keputusan. Masing-masing memegang urusan yang paling ia kuasai.'],
        'untung' => ['Untung terus-menerus', 2, 'Mengalami keberuntungan terus menerus.', 'Ini salah satu tanda terbaik dalam tabel. Kitab membaca keberuntungan yang berulang, seperti sawah yang panen setiap musim. Usaha berdua cenderung menemukan jalannya.', 'Keberuntungan yang panjang mudah membuat orang lengah. Tetap siapkan cadangan pada masa yang baik.'],
        'kerja' => ['Pencaharian yang tetap', 2, 'Mata pencahariannya tetap terus ada.', 'Kitab membaca pekerjaan yang tidak terputus. Hasilnya mungkin tidak meledak, tetapi selalu ada yang bisa dibawa pulang. Orang tua dulu lebih menyukai tanda ini daripada kaya mendadak.', 'Bangun kebiasaan menabung dengan jumlah tetap. Penghasilan yang ajek adalah modal yang paling bisa diandalkan.'],
        'rukun' => ['Rukun dan tenteram', 2, 'Rukun damai/Tenteram.', 'Rumah yang rukun adalah cita-cita semua orang tua Jawa. Kitab membaca kalian mudah berdamai setelah berbeda pendapat, dan suasana rumah membuat orang betah.', 'Ketenangan bisa membuat masalah kecil tidak pernah dibahas. Tanyakan kabar hati pasanganmu secara berkala.'],
        'istri' => ['Istri memegang kendali', 1, 'Terhukum oleh istrinya.', 'Kitab memakai bahasa zamannya untuk suami yang tunduk kepada istri. Dengan mata sekarang, tanda ini bisa dibaca sebagai istri yang lebih tegas mengatur rumah. Banyak keluarga justru berjalan rapi dengan pembagian seperti ini.', 'Pastikan setiap keputusan besar tetap dibicarakan berdua, siapa pun yang memimpin.'],
        'diri' => ['Rintangan dari diri sendiri', 0, 'Terhalang karena dirinya sendiri.', 'Kitab menunjuk ke dalam. Hambatan terbesar kalian datang dari kebiasaan sendiri: menunda, gengsi meminta maaf, atau terburu-buru. Kabar baiknya, penyebab yang ada di dalam rumah bisa diperbaiki dari dalam rumah juga.', 'Pilih satu kebiasaan yang paling sering memicu pertengkaran, lalu perbaiki bersama selama sebulan.'],
        'kekal' => ['Perjodohan yang kekal', 2, 'Perjodohannya kekal.', 'Kitab membaca ikatan kalian awet sampai tua. Perselisihan tetap ada, tetapi tidak sampai memutus tali. Inilah hasil yang paling diharapkan orang tua dari sebuah pernikahan.', 'Hubungan yang panjang tetap butuh kejutan. Sempatkan mengulang hal-hal yang dulu kalian lakukan berdua.'],
        'dicintai' => ['Disukai banyak orang', 2, 'Dicintai oleh orang lain.', 'Kehadiran kalian sebagai pasangan disukai lingkungan. Orang senang mengundang, membantu, dan mempercayakan urusan. Kitab menganggap kasih sayang orang banyak sebagai kekayaan.', 'Pasangan yang disukai banyak orang mudah kehabisan waktu untuk diri sendiri. Simpan satu hari khusus untuk berdua.'],
        'susah' => ['Rezeki perlu diusahakan', 0, 'Susah rejeki.', 'Kitab membaca jalan rezeki yang sempit di awal. Hasil datang pelan dan meminta tenaga lebih. Pasangan yang tahan pada masa ini biasanya menjadi sangat teliti mengatur uang.', 'Tambah satu keterampilan yang bisa menghasilkan, dan hindari menanggung utang orang lain.'],
    ];

    /** No. 16: sisa pembagian empat dari jumlah neptu berdua: [nama, artinya, nilai, petikan, makna, saran]. */
    public const EMPAT = [
        1 => ['Gonto', 'hasil pertama dari empat', 1, 'Jarang memiliki anak.', 'Kitab membaca rumah yang sepi dari suara anak, atau anak yang datang lebih lama dari harapan. Hitungan ini tidak mengetahui apa pun tentang kesuburan kalian. Pesannya adalah kesabaran, dan rumah tetap bisa hangat dengan banyak cara.', 'Bicarakan harapan tentang anak sejak awal, termasuk kapan dan berapa. Untuk urusan kesehatan, tanyakan kepada dokter.'],
        2 => ['Gembili', 'umbi yang beranak banyak', 2, 'Banyak anak.', 'Gembili adalah umbi yang tumbuh bergerombol di dalam tanah. Orang dulu memakainya sebagai lambang keluarga yang ramai. Kitab membaca rumah kalian penuh suara, dengan anak atau saudara yang sering berkumpul.', 'Rumah yang ramai membutuhkan pembagian tugas yang jelas. Rencanakan jumlah anak sesuai kemampuan kalian.'],
        3 => ['Sri', 'Dewi Sri, dewi padi', 2, 'Banyak rejeki.', 'Dewi Sri menjaga lumbung supaya tidak kosong. Kitab membaca kebutuhan rumah kalian selalu ada yang mencukupi. Tanda ini paling disukai keluarga petani, karena berarti dapur tetap mengepul.', 'Jaga dapur dan tabungan dengan kesungguhan yang sama. Orang Jawa percaya Sri betah di rumah yang rukun.'],
        4 => ['Punggel', 'dahan yang patah di ujung', 0, null, 'Punggel berarti patah. Kitab menulis peringatan tentang kehilangan salah satu pihak, dan kami menyampaikannya sebagai pesan untuk saling menjaga. Dahan yang patah masih bisa bertunas di tempat lain selama akarnya sehat.', 'Tentukan sejak awal siapa yang bisa kalian mintai tolong ketika keadaan sulit, baik keluarga maupun sahabat.'],
    ];

    /** No. 17: pertemuan hari lahir, urut Ahad sampai Sabtu: [petikan, nilai, makna]. */
    public const HARI = [
        'Ahad-Ahad' => ['Sering sakit.', 0, 'Dua matahari terbit di langit yang sama. Kalian sama-sama terang dan ingin memimpin, sehingga panasnya mudah berlebihan. Yang dijaga adalah tenaga: bergantianlah menjadi yang menyinari dan yang beristirahat.'],
        'Ahad-Senin' => ['Banyak penyakitnya.', 0, 'Matahari bertemu bulan. Yang satu ramai pada siang hari, yang lain hidup ketika suasana tenang. Kitab memperingatkan soal kelelahan karena irama kalian berbeda. Carilah waktu senja, saat keduanya bisa terlihat bersama.'],
        'Ahad-Selasa' => ['Miskin.', 0, 'Matahari bertemu api. Semangat kalian besar, dan pengeluarannya juga bisa besar. Kitab mengingatkan soal harta yang cepat habis terbakar. Tentukan batas belanja sebelum semangat itu menyala.'],
        'Ahad-Rabu' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Matahari bertemu bumi. Yang satu memberi terang, yang lain memberi tempat tumbuh. Kitab membaca kalian selamat, bahkan ketika ada omongan buruk dari luar. Ini pertemuan yang saling membutuhkan.'],
        'Ahad-Kamis' => ['Bertengkar.', 0, 'Matahari bertemu angin dan petir. Cuaca di rumah kalian mudah berubah, dari cerah menjadi badai dalam satu sore. Kitab mengingatkan soal pertengkaran. Beri jeda sebelum menjawab, karena petir selalu datang lebih dulu daripada hujannya.'],
        'Ahad-Jumat' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Matahari bertemu bintang. Keduanya sumber cahaya dengan waktu yang berbeda, sehingga rumah tidak pernah benar-benar gelap. Kitab membaca kalian selamat dan tahan terhadap omongan orang.'],
        'Ahad-Sabtu' => ['Miskin.', 0, 'Matahari bertemu air. Air yang terus terkena panas akan menguap pelan-pelan, begitu juga tabungan yang tidak dijaga. Kitab mengingatkan soal harta. Simpanlah di tempat yang tidak mudah diambil.'],
        'Senin-Senin' => ['Tidak baik.', 0, 'Dua bulan dalam satu malam. Kalian sama-sama halus dan memendam, jadi masalah bisa lama tidak terucap. Kitab menandainya kurang baik karena rumah menjadi terlalu sunyi. Salah satu perlu berani bicara lebih dulu.'],
        'Senin-Selasa' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Bulan bertemu api. Yang tenang meredakan yang panas, dan yang panas membangunkan yang terlalu diam. Kitab membaca kalian selamat, selama perbedaan itu dipakai untuk saling mengisi.'],
        'Senin-Rabu' => ['Anaknya wanita.', 1, 'Bulan bertemu bumi. Bulan mengatur pasang, bumi menampungnya. Kitab hanya menyebut anak perempuan, tanpa pujian maupun peringatan. Suasana rumah kalian dibaca lembut dan telaten.'],
        'Senin-Kamis' => ['Dicintai orang banyak.', 2, 'Bulan bertemu angin. Malam terang dengan angin sejuk membuat orang betah duduk di luar rumah. Kitab membaca kalian disukai banyak orang, dan rumah kalian menjadi tempat berkumpul.'],
        'Senin-Jumat' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Bulan bertemu bintang, pasangan yang paling serasi di langit malam. Keduanya halus dan suka memberi. Kitab membaca kalian selamat, dan pertengkaran jarang sampai terdengar keluar.'],
        'Senin-Sabtu' => ['Berekat: selalu cukup, meskipun pendapatannya sedikit.', 2, 'Bulan bertemu air. Bulan menggerakkan pasang, dan air selalu kembali. Kitab memberi kata berekat: penghasilan boleh kecil, kebutuhan tetap tertutup. Banyak orang tua menganggap tanda ini lebih berharga daripada kaya.'],
        'Selasa-Selasa' => ['Tidak baik.', 0, 'Dua api dalam satu tungku. Kehangatannya besar, dan mudah pula menghanguskan masakan. Kitab menandainya kurang baik karena kalian sama-sama cepat panas. Sepakati siapa yang mundur lebih dulu setiap kali suara mulai meninggi.'],
        'Selasa-Rabu' => ['Kaya.', 2, 'Api bertemu bumi. Tanah liat yang dibakar menjadi kendi yang kuat. Kitab membaca kekayaan, karena semangat yang satu diolah oleh kesabaran yang lain. Pertemuan ini cocok untuk usaha yang menghasilkan barang.'],
        'Selasa-Kamis' => ['Kaya.', 2, 'Api bertemu angin. Angin yang pas membuat api menyala besar, dan kitab membacanya sebagai kekayaan. Usaha kalian bisa berkembang cepat. Jaga arahnya, karena angin yang terlalu kencang juga bisa menyebarkan api ke tempat yang salah.'],
        'Selasa-Jumat' => ['Bercerai.', 0, 'Api bertemu bintang. Api ingin dekat dan menghangatkan, bintang senang menjaga jarak. Kitab memperingatkan soal kerenggangan. Tanyakan langsung apa yang diinginkan pasanganmu, karena tebakan kalian sering meleset.'],
        'Selasa-Sabtu' => ['Sering bertengkar.', 0, 'Api bertemu air. Keduanya kuat, dan masing-masing bisa memadamkan yang lain. Kitab mengingatkan soal pertengkaran. Air dan api tetap bisa bekerja sama di dapur, asalkan ada panci di antaranya: aturan yang disepakati berdua.'],
        'Rabu-Rabu' => ['Tidak baik.', 0, 'Dua bumi yang sama kokohnya. Kalian teguh pendirian, dan tidak ada yang mau bergeser lebih dulu. Kitab menandainya kurang baik karena masalah bisa berhenti di tempat. Latih kebiasaan mengalah secara bergantian.'],
        'Rabu-Kamis' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Bumi bertemu angin. Angin membawa kabar dan benih, bumi menumbuhkannya. Kitab membaca kalian selamat. Yang satu mencari peluang, yang lain membuatnya menjadi nyata.'],
        'Rabu-Jumat' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Bumi bertemu bintang. Petani dulu melihat bintang untuk tahu kapan harus menanam. Kitab membaca kalian selamat: yang satu memberi arah, yang lain mengerjakannya.'],
        'Rabu-Sabtu' => ['Baik.', 2, 'Bumi bertemu air. Tidak ada sawah tanpa keduanya. Kitab menulis satu kata, baik, dan orang desa langsung memahami alasannya. Kalian dibaca saling menghidupi.'],
        'Kamis-Kamis' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Dua angin yang bertemu. Hari Kamis menjadi satu-satunya hari yang dinilai selamat ketika bertemu dirinya sendiri. Kalian sama-sama bergerak cepat dan mudah memahami kegelisahan masing-masing.'],
        'Kamis-Jumat' => ['Yuwana: selamat, meskipun difitnah orang.', 2, 'Angin bertemu bintang. Angin menyingkirkan awan, sehingga bintang terlihat jelas. Kitab membaca kalian selamat, karena yang satu membantu yang lain tampil dengan kemampuan terbaiknya.'],
        'Kamis-Sabtu' => ['Bercerai.', 0, 'Angin bertemu air. Permukaan yang tenang berubah menjadi ombak begitu angin datang. Kitab memperingatkan soal kerenggangan. Jangan membahas dua masalah sekaligus, dan tunggu ombaknya turun sebelum mengambil keputusan.'],
        'Jumat-Jumat' => ['Miskin.', 0, 'Dua bintang di langit yang sama. Kalian sama-sama suka memberi, dan kitab mengingatkan bahwa harta bisa habis karena tidak ada yang menahan. Kebaikan kalian perlu ditemani satu buku catatan uang.'],
        'Jumat-Sabtu' => ['Celaka.', 0, 'Bintang bertemu air. Bayangan bintang di air tampak dekat, tetapi tidak bisa diambil. Kitab memperingatkan soal harapan yang tidak sesuai kenyataan. Periksa janji dan rencana bersama sebelum melangkah.'],
        'Sabtu-Sabtu' => ['Tidak baik.', 0, 'Dua aliran air yang sama derasnya. Kalian pekerja keras dan sama-sama ingin segera selesai. Kitab menandainya kurang baik karena arus yang bertemu bisa menjadi pusaran. Bagi jalurnya, supaya masing-masing punya wilayah sendiri.'],
    ];

    /** No. 22: [artinya, nilai, petikan, makna, saran, penolak]. */
    public const TUJUH = [
        'Wasesa Segara' => ['Berkuasa seperti samudra', 2, 'Sudi memberi maaf, baik budi, berwibawa, lapang dada.', 'Samudra menerima air dari semua sungai tanpa memilih. Kitab membaca rumah tangga kalian punya kelapangan seperti itu. Kesalahan bisa dimaafkan, dan orang luar melihat kalian sebagai pasangan yang berwibawa.', 'Setelah berdamai, sepakati juga apa yang akan diubah, supaya kesalahan yang sama tidak terulang.', null],
        'Tunggak Semi' => ['Tunggul kayu yang bertunas lagi', 2, 'Banyak rejeki.', 'Pohon yang sudah ditebang ternyata menumbuhkan tunas baru. Kitab memakainya untuk rezeki yang selalu tumbuh kembali. Kalian mungkin pernah jatuh, tetapi hampir selalu ada jalan untuk memulai lagi.', 'Simpan sebagian hasil pada masa baik, supaya tunas berikutnya punya cukup air.', null],
        'Satriya Wibawa' => ['Kesatria yang berwibawa', 2, 'Kemuliaan serta keluhuran diperolehnya.', 'Kitab membaca kehormatan yang tumbuh dari cara kalian membawa diri. Keluarga besar mendengar pendapat kalian, dan anak-anak punya teladan di rumah.', 'Jaga cara kalian bertengkar. Wibawa pasangan paling cepat luntur ketika saling merendahkan di depan orang.', null],
        'Sumur Sinaba' => ['Sumur yang didatangi orang', 2, 'Sebagai sumber pengetahuan, tempat bertanya.', 'Orang datang ke sumur setiap pagi, dan pulang membawa air. Kitab membaca kalian sebagai pasangan yang dimintai nasihat. Di dalam rumah, kalian juga senang belajar satu sama lain.', 'Sumur yang terus ditimba perlu waktu untuk penuh lagi. Tolak permintaan orang ketika kalian sendiri sedang lelah.', null],
        'Satriya Wirang' => ['Kesatria yang menanggung malu', 0, 'Menanggung susah, … malu.', 'Banyak kesatria dalam pewayangan pernah dipermalukan sebelum menang. Kitab membaca kalian akan melewati masa ketika nama baik diuji. Pasangan yang saling membela pada masa itu biasanya menjadi lebih erat.', 'Jangan menyembunyikan kegagalan dari pasangan sendiri. Malu yang dibagi berdua lebih cepat hilang.', 'Kitab menyebut penolaknya menyembelih hewan. Kalian bisa menjalankannya sebagai selamatan sederhana, misalnya memasak ayam lalu membagikan makanannya kepada tetangga.'],
        'Bumi Kapetak' => ['Tanah yang dicangkul', 0, 'Hatinya kalut, rajin bekerja, tahan menderita sengsara, selalu menjaga kebersihan.', 'Tanah yang dicangkul tampak rusak, padahal sedang disiapkan untuk ditanami. Kitab membaca kalian rajin dan tahan susah, dengan pikiran yang sering berat. Kerja keras kalian ada hasilnya kalau tidak dijalani sambil memendam.', 'Tentukan hari libur yang tidak boleh diisi pekerjaan. Hati yang kalut lebih cepat reda dengan istirahat dan cerita.', 'Kitab menyebut penolaknya menanam tanah. Kalian bisa menjalankannya dengan menanam pohon di halaman rumah, lalu merawatnya berdua.'],
        'Lebu Katiup Angin' => ['Debu yang tertiup angin', 0, 'Tidak terkabul keinginannya, sering berpindah rumah, sengsara.', 'Debu tidak pernah lama di satu tempat. Kitab membaca kalian sering berpindah, baik rumah, pekerjaan, maupun rencana. Pasangan muda di kota mungkin mengenali keadaan ini, dan perpindahan bisa menjadi pengalaman kalau tujuannya jelas.', 'Tentukan satu hal yang tidak ikut berubah, misalnya tabungan rumah atau kota tujuan akhir.', 'Kitab menyebut penolaknya menyebar tanah. Kalian bisa menjalankannya saat menempati rumah baru, sambil berdoa supaya betah dan menetap.'],
    ];

    /** No. 23: [artinya, nilai, makna, saran]. */
    public const LIMA = [
        'Sri' => ['Dewi padi', 2, 'Sri menandakan lumbung yang tidak pernah kosong. Rumah tangga kalian dibaca berkecukupan dan tenteram, terutama kalau kalian mau mengelola rezeki dengan telaten.', 'Makan bersama di rumah lebih sering. Nama Sri dekat dengan padi dan dapur yang tetap mengepul.'],
        'Dana' => ['Harta', 2, 'Dana berarti harta. Kitab membaca kalian pandai mengumpulkan dan membelanjakan pada tempatnya. Tanda ini cocok untuk pasangan yang ingin membangun usaha atau punya cita-cita membeli rumah.', 'Buka semua catatan uang sebelum menikah, termasuk utang. Dana yang jujur lebih tahan lama.'],
        'Lara' => ['Sakit atau kesusahan', 0, 'Lara berarti sakit, dan kitab memakainya untuk kesusahan yang datang dalam rumah tangga. Orang dulu menanggapinya dengan lebih banyak saling merawat. Hitungan ini tidak menilai kesehatan kalian.', 'Belajarlah mengenali tanda ketika pasanganmu lelah, sebelum ia harus mengatakannya.'],
        'Pati' => ['Berhenti atau putus', 0, 'Kata pati berarti mati, dan orang dulu juga memakainya untuk rezeki atau rencana yang terhenti. Kitab menaruhnya di golongan yang jelek. Bacalah sebagai peringatan supaya tidak ada urusan penting yang dibiarkan menggantung.', 'Selesaikan urusan lama sebelum memulai hidup baru: utang, janji, dan hubungan yang belum tuntas.'],
        'Lungguh' => ['Duduk, punya kedudukan', 2, 'Lungguh berarti duduk. Kitab membaca kalian mendapat tempat yang mantap, baik di pekerjaan maupun di lingkungan. Rumah tangga yang lungguh jarang goyah oleh kabar dari luar.', 'Kedudukan membawa kesibukan. Pastikan pasanganmu mendapat waktu terbaik, tidak hanya sisa tenaga.'],
    ];

    /** Gambaran sehari-hari untuk hasil No. 22 dan No. 23. */
    public const SEHARI_HARI = [
        'Wasesa Segara' => 'Salah satu lupa menjemput. Di jalan pulang suasananya dingin, lalu di rumah ada teh hangat dan urusannya selesai malam itu juga.',
        'Tunggak Semi' => 'Usaha pertama tutup pada tahun kedua. Beberapa bulan kemudian, pelanggan lama datang meminta dibuatkan lagi, dan kalian mulai dari dapur sendiri.',
        'Satriya Wibawa' => 'Saat keluarga besar berselisih soal warisan, kalian yang diminta duduk di tengah dan berbicara paling akhir.',
        'Sumur Sinaba' => 'Adik, tetangga, dan teman kantor bergantian mampir untuk bercerita. Malam Minggu kalian sering berakhir di ruang tamu bersama orang lain.',
        'Satriya Wirang' => 'Ada kabar tidak enak tentang kalian di grup keluarga. Yang satu ingin membalas, yang lain menahan, lalu kalian datang menjelaskan bersama.',
        'Bumi Kapetak' => 'Rumah selalu rapi dan tagihan selalu lunas, tetapi sudah berbulan-bulan kalian tidak pergi berdua tanpa membicarakan pekerjaan.',
        'Lebu Katiup Angin' => 'Kontrakan ketiga dalam empat tahun. Barang yang sama dibungkus lagi, dan kalian mulai bertanya kapan bisa menanam pohon di halaman sendiri.',
        'Sri' => 'Gaji tidak besar, tetapi beras tidak pernah habis dan selalu ada lauk lebih untuk tamu yang datang mendadak.',
        'Dana' => 'Setiap akhir bulan kalian membuka catatan bersama. Ada pos untuk rumah, orang tua, dan satu amplop kecil untuk bersenang-senang.',
        'Lara' => 'Salah satu pulang dengan wajah kusut dan berkata tidak apa-apa. Yang lain mematikan televisi, lalu duduk menunggu sampai ia mau bercerita.',
        'Pati' => 'Rencana membeli rumah berhenti di brosur selama tiga tahun. Begitu kalian menulis satu langkah kecil, urusannya mulai bergerak lagi.',
        'Lungguh' => 'Orang tahu kalian bisa dipercaya memegang uang arisan. Rumah kalian menjadi tempat rapat warga tanpa perlu diumumkan.',
    ];

    /** No. 24: Wali 1, 4, 7; Penghulu 2, 5, 8; Pengantin 3, 6, 9: [nilai, petikan, makna]. */
    public const TIGA_WALI = [
        1 => ['Wali', 0, 'Jatuh pada Wali, itu tidak baik.', 'Hitungan ini memakai seluruh tanggal lahir Jawa kalian. Hasilnya jatuh pada Wali, orang yang mengantar pengantin. Tugasnya selesai begitu akad berlangsung, dan karena itu kitab menganggapnya belum mantap. Hubungan kalian membutuhkan restu dan pendampingan orang tua lebih lama.'],
        2 => ['Penghulu', 1, 'Jatuh pada Penghulu, itu sedang.', 'Hitungan ini memakai seluruh tanggal lahir Jawa kalian. Hasilnya jatuh pada Penghulu, orang yang menikahkan. Kitab menilainya sedang: tidak ada halangan, dan kebahagiaannya bergantung pada usaha kalian sesudah akad.'],
        0 => ['Pengantin', 2, 'Jatuh pada Pengantin, itulah yang baik.', 'Hitungan ini memakai seluruh tanggal lahir Jawa kalian. Hasilnya jatuh pada Pengantin, hasil terbaik dari tiga kemungkinan. Kitab membaca kalian memang duduk di tempat yang semestinya: berdampingan.'],
    ];

    /** No. 25: [nama, nilai, petikan, makna]. */
    public const TIGA_BEGJA = [
        1 => ['Begja', 2, 'Jatuh pada Begja, berarti baik.', 'Begja berarti beruntung. Angka yang sama dibagi tiga, dan sisanya jatuh pada tempat terbaik. Ranggawarsita pernah menulis bahwa seberuntung-beruntungnya orang yang lupa, masih lebih beruntung orang yang ingat dan waspada.'],
        2 => ['Lara', 0, 'Jatuh pada Lara, berarti tidak baik.', 'Angka yang sama dibagi tiga, dan sisanya jatuh pada Lara, kesusahan. Kitab mengingatkan kalian untuk tidak kaget kalau ada masa berat. Pasangan yang sudah menyiapkan diri biasanya melewatinya lebih cepat.'],
        0 => ['Pati', 0, 'Jatuh pada Pati, ini sangat jelek.', 'Angka yang sama dibagi tiga tanpa sisa, dan kitab menyebutnya Pati, hasil yang paling dihindari. Orang dulu menanggapinya dengan memilih hari akad yang benar-benar bersih dan mengadakan selamatan. Tabel tanggal baik di bawah bisa kalian pakai untuk itu.'],
    ];

    /** No. 2: neptu bulan urut Sura sampai Besar, dan neptu tahun. */
    public const NEPTU_BULAN = [7, 2, 3, 5, 6, 1, 2, 4, 5, 7, 1, 3];
    public const NEPTU_TAHUN = ['Alip' => 1, 'Ehe' => 5, 'Jimawal' => 3, 'Je' => 7, 'Dal' => 4, 'Be' => 2, 'Wawu' => 6, 'Jimakir' => 3];

    /** No. 35: jam akad menurut pasaran: [saat Slamet, saat Rejeki]. */
    public const JAM_AKAD = [
        'Legi' => ['10.48 sampai 13.11', '08.24 sampai 10.47'], 'Pahing' => ['08.24 sampai 10.47', '06.00 sampai 08.23'], 'Pon' => ['06.00 sampai 08.23', '15.36 sampai 17.59'],
        'Wage' => ['15.36 sampai 17.59', '13.12 sampai 15.35'], 'Kliwon' => ['13.12 sampai 15.35', '10.48 sampai 13.11'],
    ];

    /** Sifat baik yang bisa menolong sisi yang perlu dijaga: [sifat penolong, kalimat]. */
    public const PENOLONG = [
        'marah' => ['tenang', 'Ketika %1$s mulai panas, pembawaan tenang %2$s bisa menurunkan suhu rumah. Cukup dengan tidak ikut menaikkan suara.'],
        'goyah' => ['tekun', 'Ketika semangat %1$s turun, ketekunan %2$s menjaga rencana tetap berjalan sampai semangat itu kembali.'],
        'gengsi' => ['murah', 'Ketika %1$s sulit mengakui kesalahan, kemurahan hati %2$s membuka jalan untuk berdamai tanpa ada yang merasa kalah.'],
        'loba' => ['tenang', 'Ketika keinginan %1$s sedang banyak, perhitungan %2$s yang tenang membantu memilih mana yang benar-benar perlu.'],
        'curiga' => ['bicara', 'Ketika %1$s mulai ragu, kepandaian %2$s menjelaskan sesuatu dengan jernih bisa mengembalikan rasa percaya.'],
        'lupa' => ['tekun', 'Ketika %1$s melewatkan hal kecil, ketelatenan %2$s menutup celahnya.'],
        'rintang' => ['teguh', 'Ketika jalan %1$s tersendat, kemauan keras %2$s menjadi pegangan untuk terus maju.'],
    ];

    /** Kesepakatan rumah untuk tiap sisi yang perlu dijaga. */
    public const SEPAKAT = [
        'marah' => ['Aturan saat marah', 'Berhenti bicara selama dua puluh menit ketika suara mulai meninggi, lalu kembali membahas satu masalah saja.'],
        'goyah' => ['Rencana yang dipecah kecil', 'Tulis satu tujuan bersama untuk tiga bulan ke depan, dan periksa kemajuannya setiap akhir pekan.'],
        'gengsi' => ['Cara meminta maaf', 'Sepakati tanda berdamai yang sederhana, misalnya membuatkan teh. Kata maaf menyusul setelah suasana hangat.'],
        'loba' => ['Batas belanja', 'Tentukan jumlah yang boleh dibelanjakan sendiri. Di atas angka itu, bicarakan berdua lebih dulu.'],
        'curiga' => ['Keterbukaan', 'Sebutkan rencana pergi dan pulang tanpa diminta. Tanyakan hal yang mengganjal pada hari yang sama.'],
        'lupa' => ['Catatan rumah', 'Simpan tagihan, janji, dan tanggal penting di satu tempat yang bisa dilihat berdua.'],
        'rintang' => ['Dana cadangan', 'Kumpulkan simpanan darurat sedikit demi sedikit sebelum mengambil cicilan besar.'],
    ];

    /** Pertemuan nilai Pal Srigati berdua: [nama, bacaan]. */
    public const REZEKI = [
        'lapang' => ['Sama-sama lapang', 'Dua lumbung terisi pada waktu yang sama. Masa ini baik untuk langkah besar seperti rumah, usaha, atau pendidikan.'],
        'topang' => ['Saling menopang', 'Satu pihak sedang lapang ketika yang lain sempit. Yang lapang menanggung lebih banyak tanpa mengungkitnya, karena giliran bisa berbalik.'],
        'pelan' => ['Berjalan pelan', 'Hasil datang sedikit demi sedikit. Jaga pengeluaran tetap, dan pakai masa ini untuk menambah keterampilan.'],
        'sempit' => ['Sama-sama sempit', 'Dua sawah sedang beristirahat bersamaan. Hindari utang baru, hidup lebih sederhana, dan andalkan simpanan dari masa sebelumnya.'],
    ];

    /** Watak hari kelahiran sebagai pasangan, tafsir dari No. 97 dan 99: [cara menyayangi, yang dibutuhkan]. */
    public const SAYANG_HARI = [
        'Ahad' => ['Ia menyayangi dengan cara menerangi: memberi arahan, membela keluarga, dan memastikan semua orang kebagian. Hatinya ikhlas untuk sanak saudara, dan ia pandai mencairkan suasana dengan ucapan.', 'Ia butuh dihargai di depan orang dan diberi waktu sendiri sesudah lelah mengurus banyak hal.'],
        'Senin' => ['Ia menyayangi dengan tenang. Perhatiannya terlihat dari hal kecil yang ia ingat, dan kata-katanya bisa dipegang. Kehadirannya menenangkan tanpa menyilaukan.', 'Ia butuh ditanya lebih dulu, karena perasaannya sering disimpan sampai terlalu lama.'],
        'Selasa' => ['Ia menyayangi dengan hangat dan terang-terangan. Kalau sudah yakin, ia bergerak cepat dan berani berkorban. Rasa bosannya juga cepat datang ketika hari-hari berjalan sama.', 'Ia butuh tujuan bersama yang jelas, supaya panasnya terpakai untuk memasak dan tidak membakar.'],
        'Rabu' => ['Ia menyayangi lewat perbuatan. Bicaranya sedikit, dan pekerjaan rumah selesai tanpa diminta. Kebaikannya kadang berlebihan sampai lupa menghitung untuk diri sendiri.', 'Ia butuh ucapan terima kasih, dan pasangan yang peka ketika ia mulai kelelahan.'],
        'Kamis' => ['Ia menyayangi dengan melindungi. Ucapannya berwibawa dan membuat orang segan. Hatinya lekas panas, dan juga lekas luluh oleh kata-kata halus.', 'Ia butuh didengarkan sampai selesai, lalu diajak bicara dengan suara pelan.'],
        'Jumat' => ['Ia menyayangi dengan halus dan suka memberi. Ia senang belajar hal baru bersama, dan sahabatnya banyak. Kadang orang luar mendapat bagian yang seharusnya untuk rumah.', 'Ia butuh pasangan yang ikut menjaga takaran antara memberi keluar dan menyimpan untuk rumah.'],
        'Sabtu' => ['Ia menyayangi dengan bekerja keras. Pandai mencari penghidupan, disegani, dan ingin semua urusan segera selesai. Arusnya deras, sehingga orang di dekatnya bisa merasa tertinggal.', 'Ia butuh diajak melambat, dan pasangan yang tidak gentar melihat sikap tegasnya.'],
    ];

    /** Watak pasaran kelahiran di dalam rumah, tafsir dari No. 1. */
    public const SAYANG_PASARAN = [
        'Legi' => 'Pasaran Legi membuatnya mudah bergaul dan punya ingatan kuat. Kebaikan dan luka sama-sama ia simpan lama, jadi permintaan maaf yang jujur sangat berarti baginya.',
        'Pahing' => 'Pasaran Pahing membuatnya mandiri seperti harimau. Ia tidak suka dikekang dan jarang meminta tolong, sehingga bantuan sebaiknya ditawarkan tanpa menunggu diminta.',
        'Pon' => 'Pasaran Pon membuatnya betah di rumah dan bangga pada hasil sendiri. Ia senang memberi nasihat, dan rasa kesalnya paling sering keluar kepada orang terdekat.',
        'Wage' => 'Pasaran Wage membuatnya sabar dan kuat memikul beban. Kesabarannya ada batasnya. Kalau ia mendadak diam, tanyakan kabarnya hari itu juga.',
        'Kliwon' => 'Pasaran Kliwon membuatnya setia dan banyak akal, sekaligus sulit ditebak. Beri waktu untuk mengenalnya, karena ia membuka diri sedikit demi sedikit.',
    ];

    /** Bahan obrolan sebelum akad, juga berguna untuk yang sudah menikah. */
    public const OBROLAN = [
        ['Uang', 'Berapa penghasilan, utang, dan tanggungan kita masing-masing? Siapa yang memegang catatan rumah?'],
        ['Tempat tinggal', 'Kita akan tinggal di mana selama dua tahun pertama, dan bagaimana kalau pekerjaan meminta pindah?'],
        ['Orang tua', 'Seberapa sering kita pulang, dan bantuan apa yang sanggup kita berikan setiap bulan?'],
        ['Anak', 'Kapan kita ingin punya anak, dan apa rencana kita kalau kenyataannya berbeda?'],
        ['Pekerjaan rumah', 'Tugas apa yang paling tidak kita sukai, dan bagaimana membaginya dengan adil?'],
        ['Saat berselisih', 'Apa yang membuat kita merasa aman kembali sesudah bertengkar?'],
    ];
}
