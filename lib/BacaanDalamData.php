<?php
declare(strict_types=1);

/** Isi tabel Primbon untuk bab tambahan pada hasil lengkap. Nomor di tiap konstanta adalah nomor entri kitab. */
final class BacaanDalamData
{
    /** No. 1 dan 97: [peredaran, warna, kayu, burung, bacaan]. */
    public const HARI = [
        'Ahad' => ['Matahari', 'Abu-abu', 'Beringin', 'Burung hantu', 'Hari lahirmu berada pada peredaran matahari. Primbon menggambarkan anak matahari sebagai orang yang hatinya terang, ikhlas untuk sanak saudara, dan pandai berbicara. Dari kecil ia sudah berani mengatur orang yang lebih tua. Matahari memberi tanpa memilih siapa yang disinari, tetapi ia juga terbit dan tenggelam sendirian. Kebiasaan menerangi orang lain perlu dibarengi waktu untuk pulang dan beristirahat.'],
        'Senin' => ['Bulan', 'Kuning', 'Kunir', 'Kuniran', 'Hari lahirmu berada pada peredaran bulan. Primbon menyebut anak bulan senang pada kebenaran, ikhlas, dan cekatan. Ucapannya tidak bisa dipermainkan. Orang desa dulu menunggu terang bulan untuk bertandang ke rumah tetangga, karena cahayanya cukup untuk melihat jalan dan tidak menyilaukan. Kehadiranmu dibaca mirip seperti itu: menenangkan, tetapi tetap menunjukkan arah.'],
        'Selasa' => ['Api', 'Biru', 'Tangan', 'Bubut', 'Hari lahirmu berada pada peredaran api. Kitab memberi peringatan yang cukup keras untuk hari ini: mudah bosan, cepat meninggalkan pekerjaan, dan persahabatannya sering putus karena berselisih. Api memang begitu kalau dibiarkan. Di tungku dapur, api yang sama memberi makan satu keluarga. Orang tua dulu mengajarkan anak Selasa untuk punya satu tungku, yaitu satu tujuan yang dirawat sampai matang.'],
        'Rabu' => ['Bumi', 'Merah muda', 'Nagasari', 'Ulung', 'Hari lahirmu berada pada peredaran bumi. Primbon menggambarkan orang yang pendiam, tegas kalau berbicara, dan berkecukupan. Kebaikannya kadang berlebihan sampai lupa menghitung akibatnya untuk diri sendiri. Bumi diinjak, dicangkul, dan ditanami tanpa mengeluh. Sifat itu mulia, asalkan kamu tetap memberi waktu bagi tanahmu sendiri untuk pulih.'],
        'Kamis' => ['Angin dan petir', 'Merah', 'Secang', 'Perkutut', 'Hari lahirmu berada pada peredaran angin dan petir. Kitab mencatat ucapan yang membuat orang gentar, hati yang lekas panas, dan kelemahan pada pujian halus. Petir hanya sekejap, tetapi semua orang mengingat suaranya. Kata-katamu punya daya serupa. Kalau dipakai untuk membela orang, ia menjadi kekuatan. Kalau dilepas saat marah, orang bisa mengingatnya jauh lebih lama daripada kamu.'],
        'Jumat' => ['Bintang', 'Hitam', 'Arang', 'Bethet', 'Hari lahirmu berada pada peredaran bintang. Primbon menggambarkan orang yang halus, suka memberi, senang mencari ilmu, dan dicintai banyak sahabat. Nelayan dan petani dulu membaca bintang untuk menentukan arah dan musim tanam. Anak Jumat pun sering dimintai nasihat. Kitab menambahkan bahwa ia bisa kekurangan karena terlalu banyak memberi, jadi sisihkan bagianmu sebelum membagikan sisanya.'],
        'Sabtu' => ['Air', 'Putih', 'Widara', 'Wangan', 'Hari lahirmu berada pada peredaran air. Kitab menyebut orang yang disegani, pandai mencari penghidupan, dan ingin semua pekerjaan segera selesai. Temannya tidak selalu banyak. Air selalu menemukan celah untuk mengalir, dan begitulah caramu mencari rezeki. Air yang terlalu deras bisa mengikis tepinya sendiri, sehingga orang di dekatmu kadang butuh kamu melambat sebentar.'],
    ];

    /** No. 1 dan 99: [sebutan, arah, warna, hewan, bacaan]. */
    public const PASARAN = [
        'Legi' => ['Sumendi', 'Timur', 'Putih', 'Kucing dan tikus', 'Pasaran Legi disebut Sumendi dan diibaratkan raja atau bupati. Hewannya dua dan saling berlawanan. Dari kucing datang sifat awas, jinak, dan mudah bergaul dengan orang kaya maupun miskin. Dari tikus datang kehati-hatian dan ingatan kuat terhadap perbuatan baik atau buruk. Kitab menyebut fitnah sebagai hal yang bisa melukaimu, karena kamu jarang curiga lebih dulu.'],
        'Pahing' => ['Cendana', 'Selatan', 'Merah', 'Harimau', 'Pasaran Pahing disebut Cendana, dan hewannya harimau. Harimau berjalan jauh, duduk sendirian, dan jarang bergantung pada kawanan. Orang Pahing dibaca mandiri dan berbahaya kalau diserang lebih dulu, tetapi tidak mencari masalah tanpa sebab. Kitab mengingatkan soal tertipu dan barang yang hilang. Periksa dulu janji manis sebelum uang berpindah tangan.'],
        'Pon' => ['Somahita', 'Barat', 'Kuning', 'Kambing', 'Pasaran Pon disebut Somahita. Hewannya kambing, yang makan dari tanaman di kebunnya sendiri dan tidak pergi jauh. Orang Pon dibaca suka memberi nasihat, tenteram budinya, dan bangga pada hasil sendiri. Kadang ia berani melawan tuannya, dan keberanian itu sulit dicegah. Di rumah, kitab mengingatkan agar rasa kesal tidak selalu dilampiaskan kepada keluarga terdekat.'],
        'Wage' => ['Prabuanom', 'Utara', 'Hitam', 'Sapi', 'Pasaran Wage disebut Prabuanom, raja muda. Hewannya sapi: jinak, kuat menarik beban, dan menurut selama diperlakukan baik. Kalau terus dicambuk, ia bisa mengamuk dan melanggar apa saja. Orang Wage dibaca sabar cukup lama, lalu marahnya mengejutkan semua orang. Berkata cukup sejak awal akan menyelamatkan banyak hubungan.'],
        'Kliwon' => ['Wisa marta', 'Tengah', 'Abu-abu', 'Kera dan anjing', 'Pasaran Kliwon berada di tengah, dan kitab menyebutnya punya sisi baik sekaligus sisi buruk. Hewannya kera dan anjing. Dari kera datang akal yang banyak dan rasa ingin tahu. Dari anjing datang kesetiaan kepada orang yang dipercaya. Kamu bisa sangat setia dan sangat sulit ditebak dalam satu hari yang sama, sehingga orang butuh waktu untuk benar-benar mengenalmu.'],
    ];

    /** No. 102: [petikan, bacaan]. */
    public const BULAN = [
        'Sura' => ['Pendiam, angan-angannya tinggi, jika pandai, pandai sekali, jika bodoh juga bodoh sekali.', 'Sura adalah bulan pertama, saat orang Jawa mengurangi keramaian dan memilih tirakat. Anak Sura dibaca pendiam dengan cita-cita yang besar. Kitab menyebut kemampuannya cenderung ekstrem: kalau mau belajar ia bisa sangat pandai, kalau malas ia tertinggal jauh.'],
        'Sapar' => ['Pemarah, bekerja tergesa-gesa, tetapi tingkah lakunya serba tenang.', 'Anak Sapar tampak tenang di luar, sementara di dalam ia ingin semua cepat selesai. Orang baru menyadarinya ketika pekerjaan menumpuk. Beri jarak satu tarikan napas sebelum menjawab, karena ketenanganmu memang sudah ada di sana.'],
        'Mulud' => ['Keras dalam segalanya, dapat menjadi priyayi, kaya, dan suka memberi nasihat yang baik.', 'Mulud adalah bulan Sekaten, bulan yang penuh keramaian dan pengajian. Anak Mulud dibaca berkemauan keras dengan peluang mencapai kedudukan. Nasihatnya didengar, terutama ketika ia sendiri sudah menjalankannya.'],
        'Bakda Mulud' => ['Sifatnya luas, segala baik dan buruk dapat ditampung, tangkas, dan jika marah mengkhawatirkan.', 'Anak Bakda Mulud seperti halaman yang luas. Cerita baik dan cerita buruk sama-sama ditampung. Ia tangkas dan jarang mengeluh, tetapi kitab mencatat marahnya mengkhawatirkan ketika tampungan itu penuh.'],
        'Jumadilawal' => ['Bodoh, tetapi setia dan percaya diri sendiri.', 'Kitab menilai anak Jumadilawal lambat menangkap pelajaran, lalu memuji kesetiaan dan kepercayaan dirinya. Dua sifat terakhir itu sering lebih menentukan. Orang yang setia pada satu pekerjaan bisa melampaui orang cerdas yang berpindah-pindah.'],
        'Jumadilakhir' => ['Berani, sopan santun, dan pandai.', 'Jarang ada bulan yang gambarannya seterang Jumadilakhir. Berani, sopan, dan pandai sekaligus. Orang Jawa menghargai gabungan ini karena keberanian tanpa sopan santun mudah menjadi keributan.'],
        'Rejeb' => ['Lahirnya bodoh, batinnya pandai melebihi sesamanya.', 'Anak Rejeb sering diremehkan pada pertemuan pertama. Kitab menyebut kepandaiannya tersimpan di dalam. Kamu tidak harus membuktikannya setiap saat, tetapi sesekali biarkan orang melihat apa yang kamu tahu.'],
        'Ruwah' => ['Pendiam, jika berbicara tepat dan dipuja oleh sesamanya.', 'Ruwah adalah bulan nyadran, saat keluarga membersihkan makam dan mengingat leluhur. Anak Ruwah dibaca sedikit bicara, dan justru karena itu kata-katanya didengar. Satu kalimatnya bisa menutup perdebatan panjang.'],
        'Pasa' => ['Pendiam, baik hati.', 'Lahir di bulan puasa, kamu dibaca pendiam dan baik hati. Orang desa menganggap anak yang lahir pada Pasa membawa sifat menahan diri. Kebaikannya jarang diumumkan, sehingga orang kadang terlambat mengetahuinya.'],
        'Sawal' => ['Keras budinya, kemauannya tidak dapat dibelokkan oleh siapa pun.', 'Anak Sawal sulit dibelokkan. Sekali menetapkan tujuan, ia berjalan walaupun orang serumah tidak setuju. Bulan ini juga bulan saling memaafkan, jadi pasangan yang pas untuk kerasnya kemauan adalah mudahnya meminta maaf.'],
        'Dulkangidah' => ['Selalu akan berbuat kebaikan.', 'Kitab hanya menulis satu hal untuk anak Dulkangidah: selalu ingin berbuat baik. Orang Jawa menamai bulan ini Sela, waktu jeda di antara dua hari raya. Kebaikan yang dikerjakan saat tidak ada perayaan biasanya yang paling tulus.'],
        'Besar' => ['Jika baik kebaikannya melebihi, demikian juga kalau buruk.', 'Anak Besar tidak mengenal setengah-setengah. Baiknya melebihi orang lain, dan begitu juga sisi buruknya. Karena itu, lingkungan sangat berpengaruh untukmu. Pilih teman yang menarikmu ke arah yang kamu inginkan.'],
    ];

    /** No. 103 dan 307, urut Kasa sampai Sada: [candra, arti candra, petikan, bacaan]. */
    public const MANGSA = [
        ['Kasa', 'Sotya sinarawedi', 'permata yang dirawat baik-baik', 'Wataknya di tengah-tengah.', 'Di awal kemarau daun mulai gugur dan petani menunggu. Kelahiran Kasa dibaca berada di tengah: tidak mudah terbawa, tidak pula terlalu menahan. Permatanya sudah ada, dan pekerjaanmu adalah merawatnya.'],
        ['Karo', 'Rontoging tarulata', 'daun dan sulur yang berguguran', 'Wataknya ceroboh.', 'Tanah merekah dan daun habis berguguran. Kitab menyebut anak Karo ceroboh. Bacalah sebagai pengingat untuk memeriksa sekali lagi: kunci rumah, angka di kertas, dan janji yang sudah diucapkan.'],
        ['Katelu', 'Wiji tuwuh sinimpenan', 'benih yang tumbuh dalam simpanan', 'Wataknya kikir.', 'Sumur mengering, sehingga orang menyimpan benih dengan hati-hati. Dari situ anak Katelu disebut kikir. Dalam keadaan sulit, kebiasaan menyimpan justru menyelamatkan keluarga. Pastikan saja orang terdekat tahu alasanmu berhemat.'],
        ['Kapat', 'Lung-lungan tumelung', 'sulur yang mulai menjulur', 'Wataknya suci.', 'Sulur muda mulai mencari tempat merambat. Anak Kapat dibaca bersih hatinya. Ia memulai sesuatu dengan niat baik, dan itu membuat orang percaya menitipkan urusan kepadanya.'],
        ['Kalima', 'Pancuran muncar', 'pancuran yang memancar', 'Wataknya juweh (banyak bicara).', 'Hujan pertama turun dan pancuran kembali mengalir. Anak Kalima pun disebut juweh, banyak bicara. Kata-katanya menyegarkan suasana, asalkan sesekali pancurannya ditutup agar orang lain sempat berbicara.'],
        ['Kanem', 'Gentong pecah', 'air yang melimpah dari wadahnya', 'Wataknya pandai dalam segala pekerjaan.', 'Petani membajak dan menyemai, dan semua tangan dibutuhkan. Anak Kanem dibaca pandai di segala pekerjaan. Pilih satu untuk didalami, karena orang yang bisa semuanya sering dimintai semuanya.'],
        ['Kapitu', 'Udan rasa mulya', 'hujan yang terasa mulia', 'Wataknya cengkiling (suka memukul).', 'Hujan lebat dan sungai naik. Kitab memperingatkan anak Kapitu soal tangan yang mendahului pikiran. Tenaga sebesar itu butuh saluran: kerja badan, olahraga, atau urusan yang memang menuntut keberanian.'],
        ['Kawolu', 'Sri rasa mulya', 'padi yang terasa mulia', 'Wataknya blaba (ikhlas memberikan apa-apa kepada orang).', 'Padi mulai mengisi, dan Dewi Sri dihormati di sawah. Anak Kawolu disebut blaba, ikhlas memberi apa saja. Orang akan mengingat kebaikanmu lebih lama daripada barangnya.'],
        ['Kasanga', 'Wedaring wacana', 'kata-kata yang tersampaikan', 'Wataknya rusuh celathune (berbicara kotor).', 'Pada mangsa ini serangga dan burung ramai bersuara. Anak Kasanga dibaca blak-blakan sampai terdengar kasar. Kejujurannya berharga. Dengan nada yang lebih halus, isi yang sama akan lebih mudah diterima.'],
        ['Kasepuluh', 'Wijining locana', 'biji mata, tanda awal kehidupan', 'Wataknya cepat putus asa.', 'Padi menguning dan burung mulai bersarang. Kitab menyebut anak Kasepuluh cepat putus asa. Padahal panen tinggal sebentar lagi. Ingat gambaran ini ketika kamu ingin berhenti di tengah pekerjaan.'],
        ['Desta', 'Sekar lesahing jagad', 'bunga yang bertebaran di bumi', 'Wataknya suka berbuat kesalahan.', 'Musim panen tiba dan orang sibuk di sawah. Anak Desta disebut sering keliru, biasanya karena banyak mencoba. Catat kesalahan yang sudah pernah terjadi, supaya yang berikutnya adalah kesalahan baru yang mengajarkan hal baru.'],
        ['Sada', 'Surya numpang arga', 'matahari yang bertumpu di gunung', 'Wataknya banyak memiliki rasa iba atau belas kasihan.', 'Padi dijemur dan disimpan, udara dini hari terasa dingin. Anak Sada dibaca penuh belas kasihan. Ia sulit menutup pintu bagi orang yang datang meminta tolong, sehingga perlu belajar memilih mana yang benar-benar membutuhkan.'],
    ];

    /** No. 118: [ungkapan, arti menurut kitab, bacaan lambang gedung, air, panji, atau senjata]. */
    public const WUKU = [
        'Sinta' => ['Wulan karahinan', 'bulan yang kesiangan', 'Gedungmu berada di depan dan umbul-umbul ada di tanganmu. Rumah yang tampak dari jalan melambangkan hasil yang mudah dilihat orang, sedangkan umbul-umbul melambangkan kemuliaan. Orang akan tahu ketika kamu berhasil. Mereka juga akan tahu ketika kamu sedang jatuh, jadi siapkan beberapa orang dekat yang bisa kamu temui tanpa harus terlihat kuat.'],
        'Landep' => ['Sinar matahari', 'membuat terang hati manusia', 'Gedungmu di depan dan kakimu terendam air. Dalam bahasa pawukon, kaki di air menandakan perintah yang sejuk dan membawa kebaikan. Orang menuruti kata-katamu karena merasa dibantu. Ketajaman pikiran dan kesejukan cara menyampaikan adalah pasangan yang membuat Landep disegani.'],
        'Wukir' => ['Gunung dari kejauhan', 'indah dilihat dari jauh, terjal ketika didekati', 'Air berada di depanmu dan gedungmu tampak terbuka. Tamu disambut sejuk, lalu baru mengenal watakmu yang kuat setelah masuk lebih jauh. Kitab menyebut Wukir akan memerintah di mana pun ia berada. Orang yang bekerja denganmu perlu tahu sejak awal apa yang kamu harapkan, supaya kekaguman mereka tidak berubah menjadi rasa takut.'],
        'Kurantil' => ['Anggara kasih nuju wogan', 'pendirian yang tidak tetap', 'Gedungmu menengadah seperti tangan yang terbuka, sehingga uang mudah masuk dan mudah pula keluar. Airmu berada di sebelah kiri. Meski begitu, kamu memegang umbul-umbul, tanda kehormatan. Orang menghormatimu karena semangat dan kemurahanmu. Satu kebiasaan sederhana, menyimpan sebagian begitu uang datang, akan mengubah banyak hal dalam hidup orang Kurantil.'],
        'Tolu' => ['Lengkawa kuwung', 'pelangi yang tinggi di langit', 'Gedungmu di depan, tetapi panjimu berada di belakang. Kitab membacanya sebagai kemuliaan yang datang di kemudian hari. Hasilmu mungkin terlihat cepat, sedangkan pengakuan dari orang lain butuh waktu lebih lama. Banyak orang Tolu merasa kerjanya tidak dilihat ketika muda, lalu dihormati setelah usianya matang.'],
        'Gumbreg' => ['Geter pater', 'guruh yang membuat orang segan membantah', 'Gedungmu di sebelah kiri dan kakimu terendam air. Kiri melambangkan keikhlasan. Perintahmu digambarkan panas di belakang dan dingin di depan: cara bicaranya tenang, tetapi semua orang paham bahwa itu harus dilaksanakan. Wibawa seperti ini jarang membutuhkan suara keras.'],
        'Warigalit' => ['Tan nganti sandang pangan', 'sandang dan pangan yang perlu diusahakan terus', 'Kamu digambarkan menghadap candi, tempat orang menyepi dan berdoa. Hatimu mudah berat, dan ketenangan biasanya datang dari hal yang sunyi: berdoa, berkebun, atau berjalan pagi. Sulastri tidak berbunga mencolok, tetapi buahnya menjadi obat. Manfaatmu sering dirasakan orang tanpa mereka tahu asalnya.'],
        'Warigagung' => ['Ketug lindu', 'gemuruh gempa, tanda orang yang sangat memperhatikan kehidupannya', 'Gedungmu ada di muka dan di belakang. Yang di muka untuk dipakai, yang di belakang untuk disimpan. Kitab menyebutmu hemat, dan tetap rela mengeluarkan uang ketika memang perlu. Panjimu berada di belakang, sehingga kemuliaanmu dibaca datang belakangan, setelah simpanan itu cukup kuat.'],
        'Julungwangi' => ['Cempaka yang harum', 'disenangi banyak orang', 'Di depanmu ada pasu berisi air, wadah jernih tempat orang bercermin. Panjimu juga berada di muka. Orang melihat dirinya yang lebih baik ketika bersamamu, dan itu sebabnya mereka datang lagi. Kitab menambahkan bahwa kamu tidak suka menyimpan harta. Titipkan urusan tabungan pada kebiasaan otomatis atau pada orang yang kamu percaya.'],
        'Sungsang' => ['Mega mendung', 'langit yang tertutup awan', 'Pohon dan burungmu sama-sama bercerita tentang tangan: tangan yang bekerja dan tangan yang memberi. Kitab mencatat bahwa kamu ikhlas ketika hartamu diminta, tetapi sering tetap merasa kurang bahagia. Mendung itu biasanya terangkat ketika kamu menyelesaikan sesuatu yang bisa dilihat dan dipegang hasilnya.'],
        'Galungan' => ['Andhap asor', 'merendah, sehingga pendiriannya bisa tampak goyah', 'Kamu digambarkan memangku bokor berisi air. Memangku berarti menjaga di dekat badan, dan air berarti keikhlasan. Dari situ kitab menyebutmu dermawan sekaligus boros. Sikap merendah membuatmu mudah diterima, asalkan kamu tetap berani mengatakan tidak pada permintaan yang memberatkan.'],
        'Kuningan' => ['Pinuteja', 'berhati selamat', 'Kitab memberi Kuningan dua sisi: wajah yang menarik dan tangan yang rapat memegang uang. Hemat ini sering disalahpahami sebagai kikir. Kalau orang terdekat tahu untuk apa kamu menabung, mereka akan melihatnya sebagai tanggung jawab. Inti ungkapanmu tetap keselamatan.'],
        'Langkir' => ['Uripe sarwa oyod', 'hidup yang penuh akar, sulit digeser oleh nasihat', 'Pohonmu ada dua, cemara dan ingas. Cemara berbunyi ketika angin lewat, ingas membuat kulit gatal kalau disentuh sembarangan. Orang belajar menjaga jarak denganmu. Akar yang kuat sebetulnya modal besar: sekali kamu percaya pada satu jalan yang baik, tidak ada yang bisa menggesermu dari sana.'],
        'Mandasiya' => ['Anggara kasih', 'menjadi pelindung', 'Gedungmu di depan dan tertutup. Orang tahu kamu punya, tetapi tidak tahu seberapa banyak. Kitab menyebutmu hemat dan senang ketika pemberianmu dihargai. Itu wajar. Ucapan terima kasih yang kamu tunggu kadang baru datang setelah kamu memberi tahu orang bahwa itu penting bagimu.'],
        'Julungpujut' => ['Lengkawa', 'pelangi yang menyenangkan hati orang', 'Pohon rembuyut tidak berbunga, dan pemandangan di sekitarnya tetap membuat orang datang. Kitab menyebutmu beruntung dan menjadi bahan pembicaraan yang baik. Nama baik adalah gedungmu. Rawat dengan cara sederhana: tepat waktu, menepati ucapan, dan tidak ikut menyebarkan cerita orang.'],
        'Pahang' => ['Ora pinuju ing ati', 'hati yang mudah merasa kurang berkenan', 'Gedungmu di muka, tanda ikhlas soal harta, dan airmu di sebelah kiri. Kitab juga menyebutmu punya kedudukan atau jabatan. Orang dengan kedudukan dan lidah yang panas perlu satu orang jujur di dekatnya, yang boleh berkata pelan bahwa ucapan tadi melukai.'],
        'Kuruwelut' => ['Air jernih di dalam pasu', 'selalu selamat', 'Air di dalam pasu memantulkan wajah siapa pun yang melihatnya. Kamu peka pada perasaan orang, sampai kadang menanggung kesalahan yang bukan milikmu. Kitab menyebut Kuruwelut sering merasa salah dan bersedih, lalu menutupnya dengan kata selamat. Air yang keruh akan bening lagi kalau didiamkan.'],
        'Marakeh' => ['Damar agung marapit', 'pelita besar yang mengapit, selalu ingat', 'Panjimu terbalik dan kitab membacanya sebagai kehormatan yang dekat. Kamu tidak perlu pergi jauh untuk menemukannya. Gedungmu di ujung, terbuka untuk tamu. Bunga trengguli memang jarang dipakai orang, tetapi buahnya dipuji, sehingga hasil kerjamu lebih banyak berbicara daripada penampilanmu.'],
        'Tambir' => ['Anggara kasih upas racun', 'racun yang menuntut kehati-hatian', 'Gedungmu berada di samping, sehingga orang harus menoleh dulu untuk melihatnya. Kitab menulis bahwa di luar kamu tampak baik, sementara di dalam kamu mengharapkan balasan. Tidak ada salahnya berharap. Sampaikan harapan itu di awal, dan orang tidak akan merasa ditagih di belakang.'],
        'Medangkungan' => ['Unen-unen kang mbarung', 'suara yang ramai bersahutan', 'Gedungmu berada di atas, tanda berserah kepada takdir. Kitab menyebut budimu makin baik di usia tua. Orang Medangkungan sering melewati masa muda yang ramai dan berbelok-belok. Belokan itu yang nanti menjadi cerita dan bekal untuk menasihati anak muda.'],
        'Maktal' => ['Pancawarna amor angin', 'lima warna yang menyatu dengan angin, hati yang lapang', 'Panji berkibar di atas gedungmu, dan kitab menyebut kekayaan serta derajat datang bersamaan. Gambaran ini termasuk yang paling cerah di antara 30 wuku. Orang yang mendapat dua hal itu sekaligus biasanya diuji lewat satu pertanyaan: apakah ia masih menyapa teman lamanya dengan cara yang sama.'],
        'Wuye' => ['Kukusing sanjata', 'asap senjata yang bercampur wewangian', 'Gedungmu terbuka dan kedua kakimu terendam air. Kepada orang yang kamu sayangi, kamu ikhlas sepenuhnya. Keris di dekatmu melambangkan pikiran yang tajam. Kitab mengingatkan bahwa semangatmu cepat turun ketika saranmu tidak diikuti. Beri orang waktu tiga hari sebelum menyimpulkan bahwa mereka menolak.'],
        'Manahil' => ['Lintang agung awor mungsuh', 'bintang besar yang bercampur dengan musuh', 'Kamu memangku tombak dan menyibakkan air. Perintahmu dingin, dan harus terlaksana. Orang merasa aman karena kamu berjaga. Beban orang yang berjaga adalah sulit tidur. Sesekali letakkan tombak itu, setidaknya di rumah sendiri.'],
        'Prangbakat' => ['Wesi katen purasani', 'besi pilihan yang keras', 'Kaki depanmu terendam air. Kitab membacanya sebagai perintah yang mula-mula dingin, lalu panas. Kamu memberi kesempatan lebih dulu, dan ketegasan datang setelah kesempatan itu disia-siakan. Pohon kelapamu melambangkan usia panjang dan rezeki yang banyak. Besi terbaik pun perlu ditempa sebelum menjadi alat yang berguna.'],
        'Bala' => ['Sarwa tiba ing sela mangsa', 'datang di sela musim, di luar dugaan', 'Gedungmu di muka dan jiwamu dinaungi Durga, sehingga kitab menyebutmu tidak takut kepada sesama. Kamu sering masuk ke keadaan yang dihindari orang lain. Keributan bisa lahir dari situ, dan perubahan juga. Tanyakan satu hal sebelum maju: siapa yang akan tertolong oleh keberanian ini.'],
        'Wugu' => ['Akasa awang-awang', 'langit yang luas dan terbuka', 'Gedungmu di belakang, jauh dari pandangan tamu. Orang harus kenal cukup lama untuk mengetahui apa yang kamu punya dan apa yang kamu pikirkan. Setelah pintu itu terbuka, hatimu seluas langit. Mereka yang bertahan sampai tahap itu biasanya menjadi teman seumur hidup.'],
        'Wayang' => ['Pradangga pati', 'gamelan yang membuat segalanya jelas', 'Kamu menatap air dan duduk di atas air, dua tanda hati yang tenteram. Benda tajam disebut menjauh darimu. Kitab menulis bahwa jalanmu lancar di awal dan ruwet di akhir, sehingga pekerjaan terbesarmu ada di penyelesaian. Dalam tradisi Jawa, kelahiran wuku ini sering dihubungkan dengan ruwatan, upacara mohon keselamatan yang memakai pertunjukan wayang.'],
        'Kulawu' => ['Bun tiba ing sendhang agung', 'embun yang jatuh ke telaga besar', 'Kamu duduk di atas air dan berwibawa tanpa meminta. Burung nuri melambangkan memberi tanpa mengharapkan balasan. Sadana, dewamu, adalah pasangan Sri dalam cerita rakyat tentang sandang dan pangan. Keduanya dipercaya betah tinggal di rumah yang rukun dan rapi.'],
        'Dukut' => ['Suket tunggal asri', 'rumput yang asri karena tumbuh seragam', 'Dua keris terhunus menjagamu di kanan dan kiri, dan gedungmu tersembunyi di belakang. Kitab menyebut keinginanmu banyak dan perasaanmu halus. Kamu menerima takdir dengan tenang, sambil diam-diam menyiapkan langkah berikutnya. Orang baru tahu setelah semuanya jadi.'],
        'Watugunung' => ['Gerah uripe', 'hidup yang banyak bergerak dan bergejolak', 'Badanmu digambarkan sebagai naga jantan dan betina, dan wajahmu menghadap candi. Dua naga melambangkan dua keinginan dalam satu badan: ingin ramai dan ingin sunyi. Watugunung sendiri adalah raja yang tidak bisa mati oleh senjata, lalu kalah dalam adu teka-teki melawan Wisnu. Kekuatanmu akan bertahan selama kamu mau terus bertanya dan belajar.'],
    ];

    /** No. 104: hari dan pasaran dengan neptu khusus, dibagi tujuh: [nama, kiasan, petikan, bacaan]. */
    public const PANCASUDA = [
        1 => ['Segara wasesa', 'Laut yang berkuasa', 'Banyak rezeki dan segala perbuatannya baik.', 'Laut menerima air dari semua sungai tanpa pernah penuh. Orang dengan perlambang ini dibaca luas rezekinya karena luas pula tempat menampungnya. Orang datang membawa peluang, kabar, dan pertolongan. Kuncinya ada pada kelapangan hati. Laut yang menutup muaranya akan kehilangan airnya sendiri.'],
        2 => ['Tunggak semi', 'Tunggul yang kembali bertunas', 'Selalu mempunyai rezeki.', 'Pohonnya ditebang, lalu tunas baru muncul dari tunggulnya. Orang Jawa menyukai perlambang ini karena bicara tentang rezeki yang patah dan tumbuh lagi. Kamu mungkin pernah kehilangan pekerjaan, uang, atau kesempatan, kemudian mendapat gantinya dari arah yang tidak disangka. Jaga akarnya: keterampilan, nama baik, dan teman lama.'],
        3 => ['Satriya wibawa', 'Kesatria yang berwibawa', 'Selalu menemukan keenakan.', 'Kesatria ini datang dan orang memberi jalan. Kitab menulis bahwa ia selalu menemukan keenakan, artinya hidupnya cenderung dimudahkan oleh sikap hormat orang lain. Kemudahan bisa membuat seseorang lupa berlatih. Wibawa akan bertahan kalau dibayar dengan kerja yang nyata.'],
        4 => ['Sumur sinaba', 'Sumur yang didatangi orang', 'Dapat menjadi tempat pengungsian.', 'Di desa lama, sumur adalah tempat orang bertemu setiap pagi. Kamu dibaca seperti itu: didatangi, dimintai air, dimintai pendapat. Peran ini terhormat dan melelahkan. Sumur yang ditimba terus tanpa hujan akan kering, jadi carilah sumber yang mengisi dirimu kembali, entah ilmu, ibadah, atau istirahat.'],
        5 => ['Bumi kapetak', 'Tanah yang digarap', 'Dapat menjadi petani.', 'Tanah ini dicangkul, dibalik, lalu ditanami. Hasilnya tidak datang dalam semalam. Perlambang ini dekat dengan orang yang tahan bekerja dan mau menunggu musim. Kitab menghubungkannya dengan petani. Dalam hidup sekarang, bacalah sebagai pekerjaan yang hasilnya bertumbuh pelan: usaha kecil, keahlian, atau tabungan jangka panjang.'],
        6 => ['Satriya wirang', 'Kesatria yang menanggung malu', 'Selalu mendapatkan rintangan atau malu.', 'Banyak tokoh besar dalam pewayangan pernah dipermalukan lebih dulu. Pandawa kehilangan kerajaan di meja dadu dan hidup di hutan bertahun-tahun sebelum kembali. Perlambang ini mengingatkan bahwa jalanmu bisa melewati masa yang membuatmu ingin bersembunyi. Orang tua dulu menyarankan prihatin dan selamatan. Pesan sehari-harinya: jangan mempertaruhkan nama baik untuk hal yang belum pasti.'],
        7 => ['Lebu katiup angin', 'Debu yang tertiup angin', 'Selalu berada dalam kekurangan dan sering berpindah tempat.', 'Debu terbang ke mana angin membawanya. Kitab membacanya sebagai hidup yang sering berpindah dan rezeki yang cepat lewat. Banyak perantau merasa dekat dengan gambaran ini. Debu yang sama menjadi tanah subur ketika berhenti di satu tempat. Punya satu hal yang tetap, misalnya tabungan yang tidak disentuh atau rumah untuk pulang, akan mengubah arah perlambang ini.'],
    ];

    /** No. 106: neptu dibagi sembilan. */
    public const SEMBILAN = [
        1 => ['Dangu watu', 'Batu yang bertahan lama', 'Kebahagiaannya besar sampai tua.', 'Batu tidak tumbuh cepat, tetapi ia masih ada ketika yang lain sudah lapuk. Kebahagiaanmu dibaca seperti itu: sederhana, kokoh, dan bertahan sampai tua. Jangan gelisah kalau teman seusiamu tampak lebih dulu sampai.'],
        2 => ['Jagur macan', 'Harimau yang gagah', 'Banyak musuh, banyak celaka.', 'Harimau yang gagah menarik perhatian pemburu. Kelebihanmu bisa mengundang saingan, dan kitab mengingatkan soal halangan yang datang karenanya. Simpan sebagian rencana sampai matang, dan pilih sedikit orang yang benar-benar bisa dipercaya.'],
        3 => ['Gigis bumi', 'Bumi yang terkikis', 'Pengaruhnya besar dan ditakuti orang.', 'Air yang mengikis bumi mengubah bentuk tanah sedikit demi sedikit. Pengaruhmu bekerja dengan cara itu. Orang di sekitarmu berubah karena kebiasaanmu, bahkan ketika kamu tidak menyuruh. Pengaruh sebesar ini meminta tanggung jawab yang sama besarnya.'],
        4 => ['Kerangan srengenge', 'Terpapar terik matahari', 'Banyak celaka, meski menjadi priyayi masih menderita kemiskinan.', 'Berdiri di bawah terik membuat orang cepat haus. Kitab menggambarkan hidup yang tampak baik dari luar, padahal di dalamnya ada kekurangan. Pesannya praktis: jangan mengukur kecukupan dari penilaian orang. Bangun tempat teduh berupa simpanan, kesehatan, dan orang yang bisa diajak bicara jujur.'],
        5 => ['Nohan rembulan', 'Bulan yang dilingkari cahaya', 'Banyak beruntung.', 'Lingkaran cahaya di sekeliling bulan dulu membuat orang desa keluar rumah untuk melihatnya. Perlambang ini dibaca sebagai keberuntungan yang menyertai dari sekelilingmu. Keluarga, tetangga, dan teman menjadi jalan datangnya, sehingga merawat hubungan sama artinya dengan merawat rezeki.'],
        6 => ['Wogan uler', 'Ulat di dalam ruas', 'Miskin.', 'Ulat hidup di ruang sempit dan makan sedikit demi sedikit. Kitab menyebutnya miskin, tanpa penjelasan lain. Alam memberi lanjutan yang tidak tertulis: ulat menghabiskan waktunya untuk menjadi sesuatu yang lain. Masa sempit adalah waktu belajar keterampilan yang nanti membukakan jalan keluar.'],
        7 => ['Tulus banyu', 'Air yang mengalir lurus', 'Dalam segala pekerjaan baik.', 'Air yang jernih mengalir tanpa ditahan. Pekerjaanmu dibaca lancar karena niatnya bersih dan caranya sederhana. Orang akan senang menitipkan urusan kepadamu. Tetaplah mengalir, dan tolak permintaan yang membuat airnya keruh.'],
        8 => ['Wurung geni', 'Api yang urung menyala', 'Celaka.', 'Kayunya sudah disusun, tetapi apinya tidak jadi menyala. Kata kitab hanya satu dan terasa berat, tetapi gambarnya berbicara tentang rencana yang tertahan. Biasanya bahan bakarnya belum cukup kering, artinya persiapannya kurang. Mulailah lebih kecil, periksa lagi, lalu nyalakan ketika waktunya tepat.'],
        9 => ['Dadi kayu', 'Tumbuh menjadi kayu', 'Dicintai bangsawan, keberuntungan selamanya.', 'Kayu yang tua dipakai untuk tiang rumah. Kamu dibaca disukai orang yang berkedudukan karena bisa diandalkan menopang sesuatu yang besar. Keberuntungannya panjang, sejalan dengan panjangnya waktu yang dipakai sebuah pohon untuk menjadi kuat.'],
    ];

    /** No. 107: neptu dibagi delapan. */
    public const DELAPAN = [
        1 => ['Ginuron, keringan', 'Tempat berguru dan disegani', 'Dihormati, tempat orang bertanya.', 'Keringan berarti disegani. Orang datang kepadamu membawa pertanyaan, dan mereka pulang dengan perasaan lebih yakin. Menjadi guru di mata orang lain berarti ucapanmu diikuti. Akui dengan ringan ketika kamu tidak tahu, karena kejujuran itu yang membuat orang tetap percaya.'],
        2 => ['Dur, raben, apesan', 'Jalan yang mudah tergelincir', 'Curang, sering beristri, sering celaka.', 'Kata-kata kitab di sini memang keras. Ambil intinya sebagai daftar jebakan. Jalan pintas, janji yang tidak ditepati, dan hubungan yang disembunyikan adalah tiga hal yang paling mudah menjatuhkan. Menjauhinya sejak awal lebih ringan daripada memperbaikinya.'],
        3 => ['Nglampra, mblaur', 'Mengembara ke mana-mana', 'Tempat tinggalnya tidak menentu.', 'Kakimu dibaca ringan melangkah. Pindah kota, pindah rumah, atau pindah pekerjaan bisa datang lebih sering daripada orang lain. Banyak orang menemukan jodoh dan rezekinya di rantau. Simpan satu alamat yang selalu bisa kamu tuju, supaya perjalanan jauh tetap punya arti pulang.'],
        4 => ['Bramapanas', 'Api yang membara', 'Tamak sifatnya.', 'Api membakar apa saja yang disodorkan kepadanya, dan keinginanmu digambarkan sebesar itu. Kitab menyebutnya tamak. Tenaga yang sama bisa membangun usaha dari nol. Tentukan angka cukup sebelum mulai mengejar, karena api tidak tahu kapan harus berhenti.'],
        5 => ['Kuwat kemenangan', 'Kuat dan menang', 'Kuat dan menang.', 'Kitab hanya menulis dua kata untuk perlambang ini: kuat dan menang. Kamu dibaca sanggup bertahan lebih lama daripada lawan atau masalahmu. Orang Jawa punya ungkapan menang tanpa ngasorake, menang tanpa merendahkan. Kemenangan seperti itu tidak menyisakan musuh.'],
        6 => ['Cantula', 'Kasar tutur dan sikapnya', 'Buruk.', 'Kitab menulisnya singkat dan pahit. Cantula menunjuk pada tutur dan sikap yang tidak ditata. Orang mungkin salah menangkap maksud baikmu karena cara menyampaikannya. Ini termasuk hal yang paling bisa dilatih: salam lebih dulu, suara diturunkan, dan mau mendengar sampai kalimat orang selesai.'],
        7 => ['Punjul', 'Melebihi yang lain', 'Dalam segala hal berlebihan.', 'Punjul berarti lebih. Kerjamu lebih keras, sayangmu lebih dalam, dan kecewamu juga lebih lama. Orang mengenalmu sebagai pribadi yang tidak setengah-setengah. Ukuran yang pas membuat kelebihan ini menjadi keunggulan, sedangkan tanpa ukuran ia menguras tenagamu sendiri.'],
        8 => ['Ilmu lantipan', 'Tajam menangkap ilmu', 'Pandai dalam segala ilmu.', 'Lantip berarti cepat menangkap, termasuk hal yang tidak diucapkan. Kamu belajar cepat dan mudah membaca keadaan. Ilmu yang masuk dengan cepat perlu ditulis atau diajarkan supaya menetap. Orang yang lantip biasanya paling berkembang ketika punya murid.'],
    ];

    /** No. 91: [petikan, bidang, bacaan]. */
    public const KERJA_HARI = [
        'Ahad' => ['Sebaiknya bercocok tanam dan bertukang.', ['tani', 'karya'], 'Hari Minggu menunjuk pekerjaan yang dikerjakan dengan tangan dan terlihat wujudnya. Petani menanam, tukang membangun. Keduanya memulai dari bahan mentah lalu pulang dengan sesuatu yang bisa dipegang.'],
        'Senin' => ['Sebaiknya bekerja pada pemerintahan.', ['negeri'], 'Hari Senin menunjuk pemerintahan. Pembawaan Senin yang pantas dan bisa menempatkan diri cocok dengan pekerjaan yang berurusan dengan aturan, pelayanan, dan banyak orang.'],
        'Selasa' => ['Sebaiknya menjadi tentara atau pelaut.', ['lapangan'], 'Hari Selasa menunjuk tentara dan pelaut, dua pekerjaan yang menuntut nyali serta tahan jauh dari rumah. Api pada peredaran Selasa menemukan tempatnya di pekerjaan yang bergerak dan berisiko.'],
        'Rabu' => ['Sebaiknya di pengadilan atau seni suara.', ['negeri', 'kata'], 'Hari Rabu menunjuk pengadilan dan seni suara. Kelihatannya jauh, padahal sama-sama hidup dari ucapan yang ditimbang. Yang satu memutus perkara, yang lain menggerakkan perasaan.'],
        'Kamis' => ['Sebaiknya menjadi pujangga dan bertani.', ['kata', 'tani'], 'Hari Kamis menunjuk pujangga dan petani. Watak Kamis disebut ahli surasa, pandai mengartikan sesuatu. Orang seperti ini hidup dari kata-kata, lalu mencari ketenangan di tanah dan tanaman.'],
        'Jumat' => ['Sebaiknya berdagang dan bertani.', ['dagang', 'tani'], 'Hari Jumat menunjuk dagang dan tani. Anak Jumat punya banyak sahabat, dan jaringan itu adalah pasar pertama. Barang yang ditanam atau dibuat sendiri paling mudah ia tawarkan dengan jujur.'],
        'Sabtu' => ['Sebaiknya menjadi pujangga dan bertani.', ['kata', 'tani'], 'Hari Sabtu menunjuk pujangga dan petani. Kitab juga menyebut anak Sabtu pandai mencari penghidupan dan ingin semua cepat selesai. Pekerjaan menulis dan mengolah tanah memberinya irama yang lebih sabar.'],
    ];

    /** No. 92, tiga pekan weton dibagi lima: [nama, sebutan, dewa, burung, kayu, petikan, bidang, bacaan]. */
    public const WIJI = [
        1 => ['Wiji Timur', 'Wijining kaprayayen', 'Batara Endra', 'Atat kembang', 'Nagasari', 'Kabegjanira saking suwita jalaranipun.', ['negeri'], 'Benihmu jatuh di timur, benih para priyayi. Tembangnya menyebut keberuntungan datang lewat suwita, mengabdi. Pada masa itu artinya bekerja untuk keraton atau pemerintah. Sekarang bacalah sebagai bekerja di dalam lembaga yang tertata: kantor, dinas, rumah sakit, atau perusahaan. Kamu dibaca naik karena kepercayaan atasan.'],
        2 => ['Wiji Selatan', 'Wijining saudagar', 'Batara Brama', 'Urang-urangan', 'Ingas', 'Amerdagang cari untung.', ['dagang'], 'Benihmu jatuh di selatan, benih saudagar. Burungnya urang-urangan, yang tidak ragu menyelam untuk mengejar mangsa. Tembangnya terang: rezeki datang dari berdagang. Kamu dibaca berani masuk ke tempat yang belum dicoba orang, dan keberanian menyelam itu yang membedakan saudagar dari orang yang hanya menghitung.'],
        3 => ['Wiji Barat', 'Wijining kapanditan', 'Hyang Mahadewa', 'Kuntul', 'Wijayamulya', 'Kabegjane mijil saking pamicara.', ['guru'], 'Benihmu jatuh di barat, benih para pandita. Burungnya kuntul yang mencari air sepi. Tembang kitab menyebut keberuntungan yang keluar dari ucapan. Mengajar, memberi nasihat, merawat batin orang, atau berbicara di depan umum menjadi jalan rezekinya. Orang membayar kejernihan yang kamu bawa.'],
        4 => ['Wiji Utara', 'Wijining patanen', 'Batara Wisnu', 'Gagak', 'Asem', 'Kayane ulah bumi.', ['tani'], 'Benihmu jatuh di utara, benih petani. Tembangnya menyebut sawah, ladang, umbi, dan buah yang merambat di tanah. Kitab menambahkan wajahmu akan tampak muda lebih lama. Rezeki dari bumi datang menurut musim, jadi kamu dibaca cocok dengan usaha yang ditanam sekarang dan dipanen nanti.'],
        5 => ['Wiji Tengah', 'Wijining paugeran', 'Hyang Guru', 'Burung dewata', 'Gurda (beringin)', 'Nora pilih ing samubarang pakaryan.', ['bebas'], 'Benihmu jatuh di tengah, di bawah pohon beringin tempat orang berteduh. Kitab menulis bahwa pekerjaan apa pun bisa memberimu kebahagiaan, dan orang mudah menyayangimu. Kebebasan sebesar ini justru membuat orang sulit memilih. Lihat dua hitungan lain di bab ini sebagai penunjuk arahnya.'],
    ];

    /** No. 314: [benih, petikan, bidang, bacaan]. */
    public const KERJA_PASARAN = [
        'Legi' => ['Benih priyayi', 'Keras, kuat budinya, bersih, dan bekerja di pemerintah.', ['negeri'], 'Pasaran Legi membawa benih priyayi. Kitab menekankan kata bersih, dan itu cocok dengan pekerjaan yang menyangkut kepercayaan publik.'],
        'Pahing' => ['Benih saudagar', 'Keras, panas baran, sentosa, berdagang di darat, berlayar dan menyeberangi lautan.', ['dagang'], 'Pasaran Pahing membawa benih saudagar yang berani menyeberangi lautan. Pasarmu dibaca bisa berada jauh dari tempat kelahiran.'],
        'Pon' => ['Benih narakarti', 'Pamer, banyak bicara, dapat pandai berbahasa, jika berdagang dihormati orang.', ['dagang', 'kata'], 'Pasaran Pon membawa benih saudagar yang pandai berbahasa. Kekuatannya ada pada cara menjelaskan, sehingga pembeli merasa dihargai sebelum memutuskan.'],
        'Wage' => ['Benih petani', 'Sabar, tenang, tawakal, jika bertani dapat sukses.', ['tani'], 'Pasaran Wage membawa benih petani. Sabar, tenang, dan tawakal adalah tiga kata dari kitab. Ketiganya berguna di pekerjaan apa pun yang hasilnya harus ditunggu.'],
        'Kliwon' => ['Benih ratu', 'Tinggi, angkuh, sepadan, segala macam pekerjaan dapat dikerjakan.', ['bebas'], 'Pasaran Kliwon membawa benih ratu. Kitab menyebut segala macam pekerjaan bisa dikerjakan. Biasanya ia paling berkembang ketika diberi wewenang untuk mengatur.'],
    ];

    /** Bidang kerja dan bacaannya untuk masa sekarang. */
    public const BIDANG = [
        'tani' => ['pertanian', 'Bidang ini mencakup pertanian, peternakan, tanaman hias, pangan olahan, sampai usaha yang memang tumbuh menurut musim.'],
        'dagang' => ['perdagangan', 'Bidang ini mencakup toko, usaha rumahan, penjualan, pemasaran, dan jual beli lewat internet.'],
        'negeri' => ['pemerintahan', 'Bidang ini mencakup pegawai negeri, administrasi, hukum, kesehatan, dan pekerjaan kantor yang melayani banyak orang.'],
        'kata' => ['tulis dan seni', 'Bidang ini mencakup menulis, musik, desain, media, penelitian, dan pekerjaan yang hidup dari gagasan.'],
        'guru' => ['pengajaran', 'Bidang ini mencakup guru, pelatih, konselor, pendakwah, dan siapa pun yang dibayar karena penjelasannya.'],
        'karya' => ['pertukangan', 'Bidang ini mencakup bangunan, perbengkelan, mebel, jahit, dan teknik.'],
        'lapangan' => ['kerja lapangan', 'Bidang ini mencakup keamanan, pelayaran, logistik, olahraga, dan pekerjaan yang jauh dari meja.'],
    ];

    /** No. 94, tiap dua belas tahun. sa dan pa baik; ha, na, wa kurang baik. */
    public const YAMA = [
        7 => ['ha', 'wa', 'na', 'sa', 'pa'], 8 => ['wa', 'na', 'sa', 'pa', 'ha'], 9 => ['sa', 'wa', 'na', 'ha', 'pa'],
        10 => ['sa', 'wa', 'na', 'pa', 'ha'], 11 => ['pa', 'sa', 'ha', 'wa', 'na'], 12 => ['pa', 'ha', 'wa', 'na', 'sa'],
        13 => ['pa', 'ha', 'wa', 'na', 'sa'], 14 => ['ha', 'na', 'wa', 'sa', 'pa'], 15 => ['sa', 'na', 'pa', 'wa', 'ha'],
        16 => ['pa', 'ha', 'wa', 'na', 'sa'], 17 => ['ha', 'pa', 'sa', 'na', 'wa'], 18 => ['pa', 'na', 'sa', 'ha', 'wa'],
    ];

    /** No. 95, tiap dua belas tahun menurut hari. */
    public const ILADUNI = [
        'Ahad' => ['tuna', 'harja', 'kaget', 'harja', 'celaka'], 'Senin' => ['celaka', 'harja', 'kaget', 'gede', 'celaka'],
        'Selasa' => ['tuna', 'harja', 'kaget', 'gede', 'celaka'], 'Rabu' => ['susah', 'harja', 'eling', 'gede', 'kaget'],
        'Kamis' => ['tuna', 'susah', 'gede', 'celaka', 'tuna'], 'Jumat' => ['harja', 'sanak', 'eling', 'tuna', 'harja'],
        'Sabtu' => ['susah', 'harja', 'eling', 'harja', 'harja'],
    ];

    /** Sebutan Pal Iladuni: [nama, arti singkat, terang?, bacaan, bacaan lain bila tandanya berulang...]. */
    public const ARTI_ILADUNI = [
        'tuna' => ['Tuna', 'rezeki berkurang', false, 'Kitab menyebut masa ini tuna, saat rezeki terasa berkurang. Orang Jawa menjalaninya dengan hidup hemat dan tidak memulai utang baru.', 'Tanda tuna muncul kembali. Bekal dari babak sebelumnya akan terasa gunanya di sini.'],
        'harja' => ['Harja', 'sejahtera', true, 'Kitab menyebut masa ini harja, sejahtera. Usaha yang dirawat cenderung berjalan, dan waktu ini baik untuk menabung maupun membangun.', 'Masa harja datang lagi. Yang dulu ditanam mulai memberi hasil, sehingga kamu bisa memilih pekerjaan yang benar-benar kamu sukai.', 'Tanda harja berlanjut di babak ini. Kelapangan seperti ini enak dibagi, misalnya dengan membantu saudara yang baru memulai.'],
        'gede' => ['Harja gede', 'sejahtera besar', true, 'Kitab menyebutnya harja gede, kesejahteraan yang besar. Ini masa paling terang dalam Pal Iladuni. Pakai untuk menyelesaikan rencana besar sekaligus menyiapkan bekal masa berikutnya.'],
        'kaget' => ['Kaget', 'banyak kejutan', false, 'Kitab menyebutnya kaget, masa yang sering diselingi halangan mendadak. Dana cadangan dan jadwal yang longgar akan sangat menolong.'],
        'celaka' => ['Celaka', 'perlu lebih hati-hati', false, 'Kitab memakai kata celaka, peringatan paling tegas dalam hitungan ini. Orang tua dulu menanggapinya dengan sedekah, doa, dan mengurangi perjalanan yang tidak perlu. Jaga kesehatan dan keselamatan lebih dulu.', 'Kata celaka muncul lagi pada putaran ini. Periksa kesehatan secara teratur dan biarkan orang yang lebih muda mengerjakan bagian yang berat.'],
        'susah' => ['Susah', 'banyak beban', false, 'Kitab menyebutnya susah. Bebannya terasa, tetapi biasanya juga menempa. Mintalah bantuan lebih awal dan jangan memikul semuanya sendiri.'],
        'sanak' => ['Akeh sanak takon', 'banyak sanak datang bertanya', true, 'Kitab menyebutnya akeh sanak takon, banyak saudara datang bertanya. Kamu dicari orang, dan lingkaran pertemananmu melebar. Banyak jalan rezeki terbuka dari perkenalan pada masa ini.'],
        'eling' => ['Masa eling', 'ajakan mendekat kepada Tuhan', false, 'Untuk masa ini kitab memakai sebutan yang sangat keras, musuh Allah. Kami membacanya sebagai peringatan agar tidak lupa diri ketika sedang sibuk mengejar dunia. Banyak orang menjawabnya dengan memperbaiki ibadah dan hubungan dengan orang tua.'],
    ];

    /** Gambaran umum tiap rentang dua belas tahun. */
    public const TAHAP = [
        'Masa ini lebih banyak dirasakan oleh orang tuamu daripada olehmu sendiri.',
        'Ini masa belajar, mencari teman, dan mengenal pekerjaan pertama.',
        'Ini masa banyak orang memilih pekerjaan, pasangan, dan tempat tinggal.',
        'Ini masa tanggung jawab bertambah, baik di rumah maupun di pekerjaan.',
        'Ini masa memetik hasil sekaligus menata ulang tenaga.',
        'Hitungan kembali ke awal, seperti orang yang memulai satu putaran hidup baru.',
        'Ini masa mewariskan cerita, doa, dan nasihat.',
    ];

    /** No. 96: [nama, artinya, tingkat, makna, saran] untuk tiap nilai Pal Srigati. Gambaran sawahnya tafsir kami; kitab hanya menyebut angka besar dan kecil. */
    public const SRIGATI = [
        1 => ['Bera', 'sawah yang sedang diistirahatkan', 'Paling sempit',
            'Petani membiarkan sawahnya bera supaya tanah pulih sebelum ditanami lagi. Angka 1 kami baca seperti itu. Uang terasa pas-pasan, kabar baik jarang lewat, dan hasil kerja belum sebanding dengan tenaga yang keluar. Orang Jawa menyebut cara menjalaninya prihatin: hidup secukupnya, menahan keinginan, dan memperbanyak doa.',
            'Jaga pengeluaran tetap dan tunda keputusan besar yang memakai uang pinjaman. Pakai waktunya untuk belajar satu keterampilan, karena tanah yang cukup istirahat akan lebih subur ketika ditanami.'],
        2 => ['Nyebar', 'benih yang baru disebar', 'Sempit',
            'Benih sudah ada di tanah, tetapi belum ada yang bisa dimakan. Angka 2 menggambarkan rezeki kecil yang datang sedikit demi sedikit. Kebutuhan pokok bisa tertutup kalau diatur, sedangkan kesenangan masih harus menunggu. Rasa lelah mudah muncul karena orang lain belum melihat hasil usahamu.',
            'Pilih satu atau dua usaha, lalu rawat sampai jadi. Terlalu banyak benih yang disebar membuat airnya tidak cukup untuk semua.'],
        3 => ['Tandur', 'bibit yang mulai ditanam', 'Mulai bergerak',
            'Orang menanam padi sambil berjalan mundur, selangkah demi selangkah, sampai satu petak penuh. Angka 3 menggambarkan jalan rezeki yang mulai terbuka, tetapi setiap langkahnya meminta tenaga. Ada hasil kecil yang memberi semangat, dan masih banyak petak yang harus ditanami.',
            'Buat jadwal kerja yang tetap, lalu simpan sebagian kecil setiap ada pemasukan. Menanam lebih cepat selesai kalau dikerjakan bersama, jadi terima ajakan orang yang bisa kamu percaya.'],
        4 => ['Ijo', 'sawah yang mulai menghijau', 'Cukup',
            'Sawah yang hijau membuat pemiliknya tenang. Angka 4 menggambarkan hidup yang cukup: kebutuhan terpenuhi, kenalan bertambah, dan rencana yang dulu tertunda mulai bisa dijalankan. Padi muda juga mengundang hama, jadi waspadai godaan belanja dan janji untung cepat.',
            'Perbaiki alat kerja, rumah, atau kesehatanmu selagi keadaan longgar. Sisihkan cadangan sebelum menaikkan gaya hidup.'],
        5 => ['Meteng', 'padi yang mulai berisi', 'Baik',
            'Petani menyebut padi yang mulai berisi sedang meteng, hamil. Di beberapa desa, keluarga petani mengadakan selamatan keleman pada masa ini. Angka 5 dalam tabel Pal Srigati sudah termasuk tinggi, karena sebagian besar angkanya berada di bawah itu. Usaha yang kamu rawat mulai menampakkan isi, dan orang mulai berani menitipkan kepercayaan.',
            'Selesaikan yang sudah kamu mulai sebelum membuka yang baru. Ingat siapa saja yang membantumu, lalu balas kebaikannya selagi kamu mampu.'],
        6 => ['Kuning', 'padi yang menguning', 'Lapang',
            'Padi yang menguning merunduk karena berisi. Angka 6 menggambarkan masa yang lapang: hasil kerja terlihat, peluang datang dari orang yang mengenalmu, dan hati lebih senang. Burung juga datang ketika padi menguning, jadi akan ada orang yang mendekat karena hasilmu.',
            'Simpan hasilnya dalam bentuk yang tahan lama, misalnya tabungan, alat kerja, atau pendidikan. Tetaplah merunduk seperti padinya, supaya orang ikut senang melihatmu berhasil.'],
        8 => ['Panen', 'saat padi dipotong', 'Sangat lapang',
            'Angka 8 jarang muncul. Dalam tabel Pal Srigati hanya pemilik neptu 8 dan 16 yang mendapatkannya. Panen dikerjakan beramai-ramai, dan yang ikut bekerja pulang membawa bagian. Masa ini dibaca sebagai waktu menerima hasil dari kerja bertahun-tahun dengan hati yang ringan.',
            'Berani mengambil kesempatan yang sudah lama kamu siapkan. Bagi hasilnya kepada orang yang ikut bekerja, dan sisihkan benih untuk musim berikutnya.'],
        9 => ['Lumbung kebak', 'lumbung yang penuh', 'Paling lapang',
            'Ini angka tertinggi, dan hanya pemilik neptu 11 yang mendapatkannya. Lumbung yang penuh membuat satu keluarga tenang sampai musim berikutnya. Masa ini dibaca sebagai puncak keberuntungan dan kegembiraan, ketika banyak pintu terbuka dalam waktu berdekatan.',
            'Isi lumbung dipakai untuk hidup sampai panen berikutnya. Sesudah masa ini angkanya turun ke 2, jadi simpan sebagian besar hasilnya dan bantu orang yang dulu menolongmu.'],
    ];

    /** No. 154: arah hidup menurut hari. */
    public const HARI_HIDUP = ['Ahad' => ['Selatan', 'Timur'], 'Senin' => ['Selatan'], 'Selasa' => ['Utara'], 'Rabu' => ['Utara', 'Timur'], 'Kamis' => ['Selatan', 'Timur'], 'Jumat' => ['Utara'], 'Sabtu' => ['Barat']];

    /** No. 157: jam baik dan jam sial menurut hari, tanpa keterangan siang atau malam dalam kitab. */
    public const JAM = ['Ahad' => ['8 dan 2', '6, 7, 12, dan 1'], 'Senin' => ['6 dan 12', '4, 5, 10, dan 11'], 'Selasa' => ['5 dan 1', '3, 4, 8, dan 9'], 'Rabu' => ['4 dan 8', '2, 3, 6, dan 7'], 'Kamis' => ['2 dan 6', '12, 1, 4, dan 5'], 'Jumat' => ['12 dan 5', '10, 11, 3, dan 4'], 'Sabtu' => ['10 dan 8', '8, 9, 6, dan 7']];

    /** No. 159: weton yang jatuh pada Sri. */
    public const SRI = ['Ahad Pon', 'Senin Kliwon', 'Selasa Pahing', 'Rabu Wage', 'Kamis Pahing', 'Jumat Wage', 'Sabtu Legi'];

    /** No. 160 (arah Sri lalu Sadana), urut Legi, Pahing, Pon, Wage, Kliwon. */
    public const SRI_SADANA = [
        'Ahad' => ['SB', 'BT', 'BT', 'BT', 'TB'], 'Senin' => ['US', 'BS', 'US', 'SS', 'TS'], 'Selasa' => ['BU', 'BS', 'BS', 'TS', 'TS'],
        'Rabu' => ['US', 'BT', 'US', 'SU', 'TU'], 'Kamis' => ['UT', 'TB', 'BT', 'BT', 'TB'], 'Jumat' => ['UB', 'TB', 'BT', 'SB', 'TB'],
        'Sabtu' => ['TS', 'US', 'BS', 'SU', 'BS'],
    ];

    /** No. 161 (arah keberhasilan), urut Legi, Pahing, Pon, Wage, Kliwon. G = tenggara. */
    public const BERHASIL = [
        'Ahad' => ['TB', 'UT', 'SB', 'BU', 'UT'], 'Senin' => ['S', 'S', 'UB', 'UT', 'UB'], 'Selasa' => ['TB', 'TS', 'B', 'GU', 'BU'],
        'Rabu' => ['T', 'ST', 'U', 'T', 'UT'], 'Kamis' => ['UT', 'UB', 'UT', 'BU', 'TB'], 'Jumat' => ['SB', 'BT', 'TB', 'UT', 'UB'],
        'Sabtu' => ['SB', 'SU', 'SB', 'US', 'UT'],
    ];

    /** No. 3 dan 4: weton yang dihindari untuk bepergian, dipakai juga untuk pindah rumah. */
    public const HINDARI_PERGI = ['Ahad Pahing', 'Sabtu Pon', 'Jumat Wage', 'Selasa Kliwon', 'Senin Legi', 'Kamis Wage', 'Rabu Legi', 'Kamis Pon', 'Selasa Wage', 'Sabtu Kliwon'];

    /** No. 5 dan 6: hari sengkala menurut wuku. */
    public const TALIWANGKE = ['Wuye' => 'Senin Kliwon', 'Wayang' => 'Selasa Legi', 'Landep' => 'Rabu Pahing', 'Warigalit' => 'Kamis Pon', 'Kuningan' => 'Jumat Wage', 'Kuruwelut' => 'Sabtu Kliwon'];
    public const SAMPARWANGKE = ['Warigalit' => 'Senin Kliwon', 'Bala' => 'Senin Legi', 'Langkir' => 'Senin Pahing', 'Sinta' => 'Senin Pon', 'Tambir' => 'Senin Wage'];

    /** No. 14 dan 32: hari Taliwangke menurut bulan Jawa, urut Sura sampai Besar. */
    public const TALIWANGKE_BULAN = ['Rabu Pahing', 'Kamis Pon', 'Jumat Wage', 'Sabtu Kliwon', 'Senin Kliwon', 'Selasa Legi', 'Rabu Pahing', 'Kamis Pon', 'Jumat Wage', 'Sabtu Kliwon', 'Senin Kliwon', 'Selasa Legi'];

    /** Tanggal Jawa yang dihindari, urut Sura sampai Besar: No. 14 untuk segala keperluan, No. 29 sampai 31 untuk pernikahan. */
    public const SANGAR = [
        14 => [[17, 27, 11, 14], [12, 22, 1, 20], [13, 23, 10, 15], [15, 25, 10, 20], [16, 26, 10, 11], [11, 21, 3, 14], [2, 22, 11, 2], [14, 24, 19, 28], [15, 25, 10, 20], [17, 27, 2, 20], [11, 21, 6, 12], [13, 23, 1, 20]],
        29 => [[11, 6], [1, 20], [10, 20], [10, 20], [1, 11], [10, 14], [2, 14], [12, 13], [9, 20], [10, 20], [12, 13], [6, 10]],
        30 => [[18], [10], [8], [28], [28], [18], [18], [26], [24], [2], [28], []],
        31 => [[11], [20], [1, 15], [10, 20], [10, 11], [10, 14], [13, 27], [4, 28], [7, 20], [10], [2, 22], [6, 20]],
    ];

    /** No. 9 dan 10: hari rahayu dan sarju untuk tiga bulan berturut-turut mulai Besar, Mulud, Jumadilakhir, dan Pasa. */
    public const RAHAYU = [['Rabu', 'Kamis'], ['Jumat'], ['Sabtu', 'Ahad'], ['Senin', 'Selasa']];
    public const SARJU = [['Jumat'], ['Sabtu', 'Ahad'], ['Senin', 'Selasa'], ['Rabu', 'Kamis']];

    /** No. 33: bulan yang baik untuk menikah. No. 11 dan 13: bulan yang dihindari menurut nama tahun. */
    public const BULAN_NIKAH = [6, 7, 8, 12];
    public const BULAN_HINDAR = [
        'Alip' => [9, 11, 6], 'Ehe' => [4, 9, 11, 12, 3], 'Jimawal' => [1, 2, 3, 5, 12], 'Je' => [1, 2, 3, 10, 11],
        'Dal' => [2, 3, 8, 11], 'Be' => [1, 2, 7], 'Wawu' => [1, 10, 11, 12, 5], 'Jimakir' => [1, 11],
    ];

    /** No. 151 dan 179: jatuhnya hari pindah rumah yang baik. */
    public const PINDAH_ENAM = [3 => 'Satriya pinayungan', 4 => 'Mantri sinaroja'];
    public const PINDAH_EMPAT = [1 => 'Kerta', 2 => 'Yasa'];

    /** No. 152: arah yang dihindari menurut neptu hari pindah. */
    public const PINDAH_HINDAR = [7 => 'barat', 8 => 'utara', 9 => 'timur', 10 => 'selatan', 11 => 'timur', 12 => 'barat', 13 => 'utara', 14 => 'selatan', 15 => 'barat', 16 => 'selatan', 17 => 'barat', 18 => 'utara'];

    /** No. 173: jam memulai pekerjaan. */
    public const JAM_MULAI = ['Ahad' => '6, 7, 11, 1, atau 5', 'Senin' => '8, 10, 1, 3, atau 5', 'Selasa' => '7, 10, 12, 2, atau 5', 'Rabu' => '7, 9, 11, 2, atau 4', 'Kamis' => '8, 11, 1, 3, atau 4', 'Jumat' => '8, 10, 12, 3, atau 4', 'Sabtu' => '7, 9, 12, 2, atau 4'];

    /** No. 165: jam mulai, jam selesai, lalu nama saat, dari pukul 6 sampai 18. */
    public const SAAT = [
        'Ahad' => [[6, 8, 'ratu'], [8, 10, 'tangguh'], [10, 11, 'lara'], [11, 13, 'tresna'], [13, 15, 'pandita'], [15, 17, 'cidra'], [17, 18, 'pati']],
        'Senin' => [[6, 8, 'tangguh'], [8, 9, 'lara'], [9, 11, 'tresna'], [11, 13, 'pandita'], [13, 15, 'cidra'], [15, 16, 'pati'], [16, 18, 'ratu']],
        'Selasa' => [[6, 7, 'lara'], [8, 9, 'tresna'], [9, 11, 'pandita'], [11, 13, 'cidra'], [13, 14, 'pati'], [14, 16, 'ratu'], [16, 17, 'tangguh']],
        'Rabu' => [[6, 8, 'tresna'], [8, 10, 'pandita'], [10, 12, 'cidra'], [12, 13, 'pati'], [13, 15, 'ratu'], [15, 17, 'tangguh'], [17, 18, 'lara']],
        'Kamis' => [[6, 8, 'pandita'], [8, 10, 'cidra'], [10, 11, 'pati'], [11, 13, 'ratu'], [13, 15, 'tangguh'], [15, 16, 'lara'], [16, 18, 'tresna']],
        'Jumat' => [[6, 8, 'cidra'], [8, 9, 'pati'], [9, 11, 'ratu'], [11, 13, 'tangguh'], [13, 14, 'lara'], [14, 16, 'tresna'], [16, 18, 'pandita']],
        'Sabtu' => [[6, 7, 'pati'], [7, 9, 'ratu'], [9, 11, 'tangguh'], [11, 12, 'lara'], [12, 14, 'tresna'], [14, 16, 'pandita'], [16, 18, 'cidra']],
    ];
    /** Nama saat: [penilaian kitab, tanda, arti]. */
    public const ARTI_SAAT = [
        'ratu' => ['Terbaik', 'terang', 'Seperti raja yang didengar. Cocok untuk keputusan besar.'],
        'pandita' => ['Sedang', 'campur', 'Seperti orang bijak yang dimintai nasihat. Cocok untuk berunding.'],
        'tresna' => ['Sedang', 'campur', 'Tresna berarti kasih. Cocok untuk bertamu dan berdamai.'],
        'tangguh' => ['Tidak dinilai', 'jaga', 'Tangguh berarti menunda. Pakai untuk bersiap.'],
        'cidra' => ['Tidak baik', 'jaga', 'Cidra berarti ingkar. Tahan dulu janji penting.'],
        'lara' => ['Sangat jelek', 'jaga', 'Lara berarti sakit. Waktu untuk beristirahat.'],
        'pati' => ['Sangat jelek', 'jaga', 'Pati berarti berhenti. Jangan memulai apa pun.'],
    ];

    /** Sifat yang dicari di semua hitungan: [nama, bacaan, ungkapan, arti ungkapan, saran]. */
    public const KEKUATAN = [
        'tekun' => ['Tekun bekerja', 'Kitab menyebut kesungguhanmu saat bekerja. Orang mungkin tidak langsung melihatnya, karena ketekunan jarang menimbulkan suara. Hasilnya baru terbaca setelah orang lain berhenti dan kamu masih berjalan.', 'Sepi ing pamrih, rame ing gawe', 'Sedikit pamrih, banyak bekerja.', 'Pilih satu pekerjaan yang hasilnya bisa kamu hitung tiga bulan lagi, lalu kerjakan sedikit setiap hari.'],
        'gaul' => ['Mudah diterima orang', 'Kamu digambarkan mudah disukai dan pandai menempatkan diri. Pintu sering terbuka karena orang merasa nyaman lebih dulu, baru kemudian menilai kemampuanmu. Bagi orang Jawa dulu, kepandaian membawa diri dianggap bekal yang sama pentingnya dengan ilmu.', 'Tepa slira', 'Mengukur perasaan orang lain dengan perasaan sendiri.', 'Hubungi satu teman lama bulan ini tanpa keperluan apa pun. Hubungan yang dirawat akan menjadi jalan ketika kamu membutuhkannya.'],
        'pikir' => ['Tajam berpikir', 'Akal dan pengetahuan menjadi tanda yang jelas pada hitunganmu. Kamu dibaca cepat menangkap maksud dan bisa melihat sebab di balik sebuah kejadian. Pikiran seperti ini membutuhkan bahan, dan ia menjadi gelisah kalau hanya diberi pekerjaan yang itu-itu saja.', 'Ngelmu iku kalakone kanthi laku', 'Ilmu baru menjadi milikmu setelah dijalankan.', 'Ambil satu ilmu yang sudah lama ingin kamu dalami, lalu terapkan pada satu urusan nyata dalam minggu yang sama.'],
        'bicara' => ['Kuat dalam kata-kata', 'Kepandaian berbicara menjadi bekal yang disebut kitab untukmu. Penjelasanmu membuat orang paham, dan nasihatmu cenderung diingat. Karena itu pula, ucapan yang keluar saat hati panas akan diingat sama lamanya.', 'Ajining dhiri saka lathi', 'Harga diri seseorang terletak pada ucapannya.', 'Pakai kepandaian ini untuk satu hal yang membawa hasil: mengajar, menjual, menulis, atau mendamaikan dua orang yang berselisih.'],
        'murah' => ['Murah hati', 'Kitab menggambarkanmu ringan memberi dan mudah memaafkan. Orang mengingatmu karena pertolongan kecil yang mungkin sudah kamu lupakan. Dalam kepercayaan lama, pemberian yang tulus akan kembali lewat pintu yang tidak kamu duga.', 'Tuna satak, bathi sanak', 'Rugi sedikit uang, untung mendapat saudara.', 'Tetapkan jumlah yang siap kamu bagikan setiap bulan. Kebaikanmu akan bertahan lebih lama kalau ada takarannya.'],
        'teguh' => ['Berkemauan kuat', 'Kitab menyebut pendirian yang keras dan niat yang sulit dihalangi. Kamu bisa bertahan pada satu keputusan ketika orang lain sudah ragu. Kemauan sekuat ini paling berguna kalau arahnya sudah dipikirkan matang sejak awal.', 'Rawe-rawe rantas, malang-malang putung', 'Segala yang menghalangi akan disingkirkan.', 'Tulis satu tujuan besar tahun ini beserta alasannya. Baca lagi alasan itu setiap kali kamu tergoda memaksakan hal kecil.'],
        'tenang' => ['Pembawaan tenang', 'Kitab menggambarkanmu sebagai orang yang tenang dan penuh perhitungan. Kamu mengamati lebih dulu sebelum ikut bergerak. Di tengah orang yang panik, sikap seperti ini terasa seperti tempat berpegangan.', 'Alon-alon waton kelakon', 'Pelan-pelan asalkan terlaksana.', 'Sampaikan pendapatmu lebih awal dalam satu pertemuan minggu ini. Orang sering menunggu suara dari yang paling tenang.'],
        'rezeki' => ['Jalan rezeki yang terbuka', 'Kitab membaca kelahiranmu sebagai orang yang didatangi peluang. Peluang tetap membutuhkan tangan yang siap menerima dan kebiasaan menyimpan setelahnya.', 'Jer basuki mawa beya', 'Setiap keberhasilan membutuhkan biaya dan pengorbanan.', 'Pisahkan uang untuk hidup, untuk disimpan, dan untuk modal. Rezeki yang mudah datang juga mudah lewat.'],
        'ayom' => ['Dihormati orang', 'Hitunganmu menggambarkan orang yang dihormati, dimintai pendapat, atau menjadi tempat berlindung. Peran itu biasanya datang tanpa dilamar. Orang merasa aman lebih dulu, lalu menganggapmu sebagai tetua walaupun usiamu masih muda.', 'Urip iku urup', 'Hidup itu menyala, memberi terang bagi sekitarnya.', 'Pilih satu orang yang benar-benar ingin kamu bantu tumbuh tahun ini, dan jadwalkan juga waktu untuk mengurus dirimu sendiri.'],
    ];

    /** Sisi yang perlu dijaga: [nama, bacaan, saran]. */
    public const JAGA = [
        'marah' => ['Hati yang cepat panas', 'Kitab mencatat hati yang mudah panas. Biasanya panas itu cepat reda, sedangkan orang yang melihatnya belum tentu cepat lupa. Setelah kamu tenang, mereka mungkin masih menyimpan kalimatmu.', 'Tunda balasan selama satu malam untuk urusan yang membuatmu panas. Kalau esok paginya masih terasa penting, sampaikan dengan suara biasa.'],
        'goyah' => ['Semangat yang mudah turun', 'Kitab menyebut pendirian yang berubah atau rasa putus asa yang datang terlalu cepat. Awalnya menyala, lalu redup ketika hasil belum terlihat. Banyak rencana baik berhenti hanya beberapa langkah sebelum selesai.', 'Pecah rencana menjadi bagian yang bisa selesai dalam sepekan, dan ceritakan kepada satu orang yang akan menanyakan kabarnya.'],
        'gengsi' => ['Gengsi', 'Kitab mencatat keinginan untuk tidak dilampaui, senang dipuji, atau menjaga kesan. Dorongan itu bisa membuatmu maju. Ia mulai merugikan ketika kamu menolak nasihat yang benar hanya karena siapa yang mengucapkannya.', 'Tanyakan pendapat satu orang yang lebih muda minggu ini, dan jalankan kalau memang baik.'],
        'loba' => ['Keinginan yang besar', 'Kitab menyebut keinginan yang banyak atau harta yang sulit tertahan. Keinginan adalah bahan bakar yang baik. Tanpa batas, ia membuatmu merasa kurang walaupun sudah punya cukup banyak.', 'Tentukan dulu berapa yang cukup, lalu tunggu tiga hari sebelum membeli barang yang tidak kamu rencanakan.'],
        'curiga' => ['Rasa percaya yang mudah retak', 'Cemburu, iri, atau curiga ikut disebut dalam hitunganmu. Sifat waspada pernah melindungimu, dan karena itu sulit dilepaskan. Orang yang tulus bisa menjauh ketika terus-menerus diminta membuktikan diri.', 'Tanyakan langsung hal yang mengganggu pikiranmu sebelum menyusun kesimpulan sendiri.'],
        'lupa' => ['Kurang teliti', 'Kitab menyebut kebiasaan lupa, ceroboh, atau malas memulai. Biasanya itu terjadi ketika pikiranmu sudah berlari ke urusan berikutnya. Kesalahan kecil yang berulang bisa menutupi kemampuan yang sebetulnya besar.', 'Tulis tiga hal terpenting setiap malam, dan periksa sekali lagi sebelum menyerahkan pekerjaan.'],
        'rintang' => ['Jalan yang tidak selalu lurus', 'Perlambangmu menyebut rintangan, rezeki yang tersendat, atau rencana yang tertahan. Orang Jawa menanggapinya dengan prihatin: mengurangi yang berlebihan, memperbanyak doa, dan menunggu waktu yang tepat.', 'Siapkan rencana kedua dan dana cadangan sebelum memulai sesuatu yang besar.'],
    ];

    /** Sifat yang disebut tiap hitungan, dipakai untuk mencari benang merah. */
    public const TANDA = [
        'hari' => ['Ahad' => 'gaul goyah', 'Senin' => 'gaul tenang', 'Selasa' => 'curiga', 'Rabu' => 'teguh gaul', 'Kamis' => 'pikir gengsi', 'Jumat' => 'gengsi', 'Sabtu' => 'loba gengsi'],
        'pasaran' => ['Legi' => 'murah gaul', 'Pahing' => 'loba murah', 'Pon' => 'gengsi', 'Wage' => 'teguh', 'Kliwon' => 'bicara murah'],
        'weton' => [
            'Ahad Legi' => 'lupa', 'Ahad Pahing' => 'pikir tenang gengsi', 'Ahad Pon' => '', 'Ahad Wage' => 'teguh', 'Ahad Kliwon' => 'loba',
            'Senin Legi' => 'tenang', 'Senin Pahing' => 'loba', 'Senin Pon' => 'bicara gaul rezeki', 'Senin Wage' => 'teguh gengsi', 'Senin Kliwon' => 'tenang',
            'Selasa Legi' => 'tenang pikir', 'Selasa Pahing' => 'lupa', 'Selasa Pon' => 'tenang', 'Selasa Wage' => 'gengsi', 'Selasa Kliwon' => 'pikir',
            'Rabu Legi' => 'murah tenang', 'Rabu Pahing' => 'gengsi teguh', 'Rabu Pon' => 'tekun teguh', 'Rabu Wage' => 'tekun', 'Rabu Kliwon' => 'bicara',
            'Kamis Legi' => 'pikir gengsi', 'Kamis Pahing' => 'tekun tenang ayom', 'Kamis Pon' => 'tenang gengsi', 'Kamis Wage' => 'teguh', 'Kamis Kliwon' => 'tekun',
            'Jumat Legi' => 'goyah', 'Jumat Pahing' => 'pikir ayom tenang', 'Jumat Pon' => 'pikir curiga', 'Jumat Wage' => 'bicara murah rintang', 'Jumat Kliwon' => '',
            'Sabtu Legi' => 'teguh rezeki murah', 'Sabtu Pahing' => 'rezeki', 'Sabtu Pon' => 'pikir rezeki', 'Sabtu Wage' => 'lupa marah', 'Sabtu Kliwon' => 'lupa gengsi',
        ],
        'neptu' => [7 => 'tenang gengsi', 8 => 'marah', 9 => 'goyah', 10 => 'tenang pikir', 11 => 'teguh murah', 12 => 'rezeki loba', 13 => 'bicara gaul marah', 14 => 'pikir murah lupa', 15 => 'teguh gaul rezeki', 16 => 'rezeki bicara', 17 => 'tenang goyah', 18 => 'teguh marah'],
        'tanggal' => [1 => 'gengsi goyah', 2 => 'gaul lupa goyah', 3 => 'tenang murah', 4 => 'pikir bicara', 5 => 'bicara marah murah', 6 => 'lupa', 7 => 'bicara', 8 => 'pikir gaul tenang', 9 => 'marah murah', 10 => 'pikir lupa', 11 => 'pikir gengsi', 12 => 'bicara', 13 => 'bicara pikir marah', 14 => 'teguh bicara', 15 => 'pikir bicara', 16 => 'lupa', 17 => 'gaul tenang', 18 => 'pikir bicara', 19 => 'marah murah', 20 => 'lupa', 21 => 'pikir gengsi', 22 => 'pikir tenang', 23 => 'bicara pikir marah', 24 => 'pikir bicara', 25 => 'bicara pikir', 26 => 'lupa', 27 => 'gaul tenang', 28 => 'bicara', 29 => 'marah murah', 30 => 'gengsi rezeki teguh'],
        'bintang' => [7 => 'rezeki rintang', 8 => 'murah gaul rezeki', 9 => 'ayom murah', 10 => 'rezeki teguh rintang', 11 => 'gaul bicara', 12 => 'rezeki marah curiga', 13 => 'tekun gaul ayom', 14 => 'ayom bicara tekun', 15 => 'tekun murah goyah', 16 => 'marah curiga', 17 => 'tenang murah tekun', 18 => 'pikir rezeki'],
        'wuku' => ['Sinta' => 'ayom rintang', 'Landep' => 'ayom pikir', 'Wukir' => 'teguh gaul gengsi', 'Kurantil' => 'marah loba goyah', 'Tolu' => 'goyah gengsi', 'Gumbreg' => 'ayom murah teguh', 'Warigalit' => 'curiga rintang', 'Warigagung' => 'bicara rezeki gengsi', 'Julungwangi' => 'gaul bicara murah', 'Sungsang' => 'tekun loba', 'Galungan' => 'tekun murah goyah', 'Kuningan' => 'gaul tenang', 'Langkir' => 'teguh marah', 'Mandasiya' => 'tekun ayom gengsi', 'Julungpujut' => 'gaul rezeki', 'Pahang' => 'bicara ayom curiga', 'Kuruwelut' => 'tenang', 'Marakeh' => 'pikir ayom', 'Tambir' => 'teguh gengsi', 'Medangkungan' => 'bicara murah', 'Maktal' => 'gaul bicara rezeki', 'Wuye' => 'pikir goyah curiga', 'Manahil' => 'teguh curiga', 'Prangbakat' => 'teguh rezeki gengsi', 'Bala' => 'bicara teguh', 'Wugu' => 'curiga', 'Wayang' => 'gaul tenang ayom', 'Kulawu' => 'murah tenang', 'Dukut' => 'tenang loba', 'Watugunung' => 'tenang'],
        'bulan' => ['Sura' => 'tenang', 'Sapar' => 'marah', 'Mulud' => 'teguh rezeki', 'Bakda Mulud' => 'murah marah', 'Jumadilawal' => 'teguh', 'Jumadilakhir' => 'teguh pikir gaul', 'Rejeb' => 'pikir', 'Ruwah' => 'tenang bicara', 'Pasa' => 'tenang murah', 'Sawal' => 'teguh', 'Dulkangidah' => 'murah', 'Besar' => 'murah'],
        'mangsa' => ['Kasa' => 'tenang', 'Karo' => 'lupa', 'Katelu' => 'loba', 'Kapat' => 'tenang', 'Kalima' => 'bicara', 'Kanem' => 'pikir', 'Kapitu' => 'marah', 'Kawolu' => 'murah', 'Kasanga' => 'marah', 'Kasepuluh' => 'goyah', 'Desta' => 'lupa', 'Sada' => 'murah'],
        'tujuh' => [1 => 'rezeki', 2 => 'rezeki', 3 => 'rezeki', 4 => 'ayom', 5 => 'tekun', 6 => 'rintang', 7 => 'rintang'],
        'sembilan' => [1 => 'rezeki', 2 => 'rintang', 3 => 'ayom', 4 => 'rintang', 5 => 'rezeki', 6 => 'rintang', 7 => 'tekun', 8 => 'rintang', 9 => 'gaul rezeki'],
        'delapan' => [1 => 'ayom', 2 => 'rintang', 3 => 'goyah', 4 => 'loba', 5 => 'teguh', 6 => 'marah', 7 => 'loba', 8 => 'pikir'],
    ];
}
