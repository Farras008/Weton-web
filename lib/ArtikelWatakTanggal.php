<?php

/**
 * Isi artikel tanggal lahir: uraian watak menurut angka tanggal.
 * Ditulis ulang dengan bahasa sendiri berdasarkan Primbon Betaljemur Adammakna No. 101,
 * yang hanya memuat tanggal 1 sampai 30.
 */
final class ArtikelWatakTanggal
{
    public const DATA = [
        1 => ['ringkas' => 'Kemauannya besar, tetapi mudah patah semangat saat gagal.', 'kuat' => 'kemauan yang besar', 'ujian' => 'rasa putus asa ketika rencana gagal', 'uraian' => [
            'Tanggal 1 dikaitkan dengan orang yang punya kemauan besar. Ia suka memulai dan ingin berada di depan. Ketika keinginannya tidak tercapai, Primbon menyebut ia mudah putus asa dan sulit dibujuk.',
            'Nasihat yang cocok adalah memisahkan kegagalan dari harga diri. Rencana yang gagal hanya berarti caranya perlu diganti. Beri waktu untuk kecewa, lalu coba lagi dengan langkah yang lebih kecil.']],
        2 => ['ringkas' => 'Dikelilingi banyak teman dan keluarga, tetapi kadang lupa memberi perhatian.', 'kuat' => 'pergaulan yang luas', 'ujian' => 'perhatian yang tidak merata', 'uraian' => [
            'Lahir tanggal 2 dikaitkan dengan banyak sahabat dan keluarga besar. Namun, tidak semuanya mendapat perhatian yang sama. Primbon juga menyebut sifat pelupa dan cepat menyerah.',
            'Punya banyak kenalan memang menyenangkan, tetapi hubungan tetap perlu dirawat. Mengingat hari penting atau sekadar mengirim kabar bisa berarti besar bagi orang terdekat.']],
        3 => ['ringkas' => 'Sederhana, berwajah manis, tegas, tetapi penyayang.', 'kuat' => 'kasih sayang di balik ketegasan', 'ujian' => 'hati yang kadang terlalu keras', 'uraian' => [
            'Tanggal 3 digambarkan sederhana dan menyenangkan dipandang. Hatinya keras, tetapi mudah menyayangi. Perpaduan ini membuatnya tegas tanpa kehilangan kehangatan.',
            'Orang terdekat mungkin perlu waktu untuk mengenal sisi lembutnya. Ucapan sayang yang disampaikan langsung akan melengkapi perhatian yang selama ini ia tunjukkan lewat tindakan.']],
        4 => ['ringkas' => 'Ingatannya kuat, pandai bicara, dan berpikiran baik.', 'kuat' => 'ingatan yang kuat', 'ujian' => 'kenangan lama yang sulit dilepas', 'uraian' => [
            'Tanggal 4 punya gambaran yang cerah: ingatan kuat, pandai berbicara, dan banyak memikirkan hal baik. Ini bekal bagus untuk belajar, mengajar, atau bekerja dengan banyak informasi.',
            'Ingatan yang kuat juga berarti kejadian buruk ikut tersimpan. Pilih mana yang layak diingat sebagai pelajaran dan mana yang boleh dilepaskan.']],
        5 => ['ringkas' => 'Pandai bicara dan suka memberi, tetapi ucapannya bisa melukai saat marah.', 'kuat' => 'kemurahan hati', 'ujian' => 'kata-kata tajam ketika emosi', 'uraian' => [
            'Tanggal 5 dikaitkan dengan kepandaian berbicara, sifat suka memberi, dan hidup yang tidak boros. Di sisi lain, ia mudah marah dan ucapannya kadang menyakiti.',
            'Sebenarnya hatinya peduli. Kalau ia menunda bicara sampai emosinya turun, orang lain akan lebih mudah melihat kebaikan yang sering ia lakukan diam-diam.']],
        6 => ['ringkas' => 'Perlu melatih ketelitian dan kebiasaan yang teratur.', 'kuat' => 'ruang tumbuh yang luas', 'ujian' => 'sifat pelupa dan ceroboh', 'uraian' => [
            'Untuk tanggal 6, bahasa Primbon terasa keras: pelupa, ceroboh, dan malas. Catatan seperti ini lebih berguna kalau dibaca sebagai pengingat, bukan cap untuk seseorang.',
            'Kebiasaan bisa diubah. Taruh barang di tempat yang sama, pakai pengingat di ponsel, dan selesaikan tugas kecil lebih dulu. Perubahan sederhana sering memberi hasil yang paling terasa.']],
        7 => ['ringkas' => 'Pandai bicara, dengan pesan untuk berhati-hati dalam hubungan.', 'kuat' => 'kepandaian berbicara', 'ujian' => 'pilihan yang kurang hati-hati dalam asmara', 'uraian' => [
            'Lahir tanggal 7 dikaitkan dengan kepandaian berbicara. Primbon juga memberi peringatan agar tidak salah memilih dalam urusan asmara.',
            'Kata-kata yang lancar mudah menarik perhatian orang. Karena itu, kejujuran menjadi penting. Kenali dulu sifat seseorang dari tindakannya sebelum mengambil keputusan besar.']],
        8 => ['ringkas' => 'Pikirannya baik, banyak sahabat, dan penuh pertimbangan.', 'kuat' => 'pertimbangan yang matang', 'ujian' => 'terlalu lama menimbang', 'uraian' => [
            'Tanggal 8 digambarkan punya buah pikiran yang baik, banyak sahabat, dan selalu menghitung baik buruknya sesuatu. Ia jarang bertindak gegabah.',
            'Teman-temannya mungkin sering meminta pendapat. Hanya saja, terlalu banyak menimbang bisa membuat kesempatan lewat. Untuk hal kecil, tidak apa-apa memutuskan dengan cepat.']],
        9 => ['ringkas' => 'Berhati keras dan mudah marah, tetapi cepat tenang dan ikhlas memberi.', 'kuat' => 'keikhlasan saat memberi', 'ujian' => 'emosi yang cepat naik', 'uraian' => [
            'Tanggal 9 dikaitkan dengan hati yang keras dan emosi yang cepat naik, tetapi juga cepat tenang. Yang menonjol adalah keikhlasannya. Kalau barangnya diminta, ia rela memberikannya.',
            'Orang yang bisa kembali tenang punya modal besar untuk menjaga hubungan. Tinggal menambah satu kebiasaan: meminta maaf lebih dulu setelah suasana reda.']],
        10 => ['ringkas' => 'Pandai meski pelupa, dan perlu menjaga pembicaraan tentang orang lain.', 'kuat' => 'kecerdasan alami', 'ujian' => 'kebiasaan membicarakan orang lain', 'uraian' => [
            'Tanggal 10 digambarkan pandai meskipun pelupa. Primbon juga mencatat kegemaran bercerita tentang baik dan buruknya orang lain.',
            'Kemampuan mengamati orang sebenarnya berguna. Arahkan untuk hal yang membangun, misalnya memberi masukan langsung kepada orangnya. Cerita yang tidak perlu sebaiknya berhenti di kita.']],
        11 => ['ringkas' => 'Berpikir luas dan sopan, tetapi suka terlihat pandai.', 'kuat' => 'wawasan yang luas', 'ujian' => 'keinginan terlihat paling tahu', 'uraian' => [
            'Tanggal 11 dikaitkan dengan pikiran yang luas dan sopan santun yang baik. Ada pula kecenderungan ingin diakui sebagai orang pandai.',
            'Ingin diakui itu wajar. Pengakuan biasanya datang sendiri ketika seseorang mau berbagi ilmu dan mengakui hal yang belum ia ketahui.']],
        12 => ['ringkas' => 'Ucapannya tepat dan mampu menyelesaikan urusan, tetapi sulit dibaca niatnya.', 'kuat' => 'kemampuan menyelesaikan urusan lewat kata', 'ujian' => 'niat yang tidak diungkapkan', 'uraian' => [
            'Tanggal 12 punya gambaran unik. Saat diam ia tampak kurang ramah, tetapi saat berbicara ucapannya tepat dan bisa menyelesaikan masalah. Primbon juga menyebut ia suka menyimpan niat.',
            'Supaya tidak menimbulkan curiga, sampaikan tujuan sejak awal. Orang akan lebih mudah percaya, dan kemampuan bicaranya bisa bekerja dengan lebih baik.']],
        13 => ['ringkas' => 'Pandai bicara dan banyak akal, marahnya hanya sebentar.', 'kuat' => 'kecepatan berpikir', 'ujian' => 'kemarahan sesaat', 'uraian' => [
            'Banyak orang menganggap angka 13 membawa sial. Primbon Jawa punya pandangan lain: kelahiran tanggal 13 digambarkan pandai berbicara, tepat, dan banyak akal.',
            'Hatinya bisa keras dan mudah marah, tetapi cepat hilang. Dengan sedikit kesabaran, kecepatan berpikirnya akan lebih sering menghasilkan jalan keluar daripada perdebatan.']],
        14 => ['ringkas' => 'Percaya diri dan suka membicarakan hal baik.', 'kuat' => 'rasa percaya diri', 'ujian' => 'keyakinan yang menutup masukan', 'uraian' => [
            'Tanggal 14 dikaitkan dengan rasa percaya diri. Ia suka membicarakan hal baik dan mengerti pentingnya hidup yang bersih lahir batin.',
            'Kepercayaan diri seperti ini bisa menular kepada orang di sekitarnya. Agar tetap seimbang, sisakan ruang untuk bertanya apakah ada cara yang lebih baik.']],
        15 => ['ringkas' => 'Pikirannya jernih dan berbakat dalam bahasa.', 'kuat' => 'bakat bahasa', 'ujian' => 'rasa cukup yang membuat berhenti belajar', 'uraian' => [
            'Tanggal 15 digambarkan berpikiran jernih dan banyak mengucapkan hal baik. Primbon bahkan menyebut ia bisa menjadi sastrawan.',
            'Bakat ini tidak harus berakhir menjadi buku. Menulis catatan, membuat konten, mengajar, atau menyampaikan presentasi juga termasuk jalannya. Yang penting, kata-katanya memberi manfaat.']],
        16 => ['ringkas' => 'Perlu membangun rasa yakin dan ketelitian dalam bekerja.', 'kuat' => 'kesempatan membuktikan diri', 'ujian' => 'rasa ragu dan kurang teliti', 'uraian' => [
            'Untuk tanggal 16, Primbon mencatat sifat ceroboh, pelupa, dan malu bekerja. Penilaian ini keras, dan tentu tidak menggambarkan semua orang yang lahir pada tanggal tersebut.',
            'Kata "malu" menarik untuk direnungkan. Kadang orang terlihat malas, padahal takut salah. Mulai dari tugas yang dikuasai, lalu naikkan perlahan, akan menumbuhkan rasa yakin.']],
        17 => ['ringkas' => 'Didukung banyak sahabat dan selalu menimbang baik buruk.', 'kuat' => 'dukungan banyak sahabat', 'ujian' => 'ketergantungan pada persetujuan orang', 'uraian' => [
            'Tanggal 17 dikaitkan dengan banyak sahabat yang sejalan dengan pendapatnya. Ia digambarkan baik, berniat bersih, dan suka menimbang baik buruk.',
            'Dukungan teman adalah kekuatan besar. Namun, ada kalanya keputusan yang benar tidak langsung disetujui semua orang. Di saat seperti itu, pertimbangan yang jernih menjadi pegangan.']],
        18 => ['ringkas' => 'Banyak akal dan pandai bicara, dengan pesan menjaga hubungan.', 'kuat' => 'kecerdikan dan kepandaian bicara', 'ujian' => 'godaan dalam urusan hubungan', 'uraian' => [
            'Tanggal 18 digambarkan banyak akal dan pandai berbicara. Primbon menyelipkan pesan untuk berhati-hati dalam memilih hubungan.',
            'Kecerdikan bisa dipakai untuk banyak tujuan. Ketika dibarengi tanggung jawab kepada perasaan orang lain, ia menjadi pasangan dan teman yang menyenangkan sekaligus bisa dipercaya.']],
        19 => ['ringkas' => 'Keras hati dan cepat marah, tetapi suka membantu.', 'kuat' => 'kesediaan membantu', 'ujian' => 'amarah yang datang tiba-tiba', 'uraian' => [
            'Tanggal 19 dikaitkan dengan hati yang keras dan marah yang hanya sebentar. Ia juga suka menyumbangkan pikiran, makanan, maupun uang kepada orang lain.',
            'Orang yang mengenalnya lama tahu bahwa marahnya tidak berarti benci. Bagi yang baru kenal, nada bicara yang lebih lembut akan membantu mereka melihat kebaikannya.']],
        20 => ['ringkas' => 'Mudah lupa, tetapi mau mendengarkan cerita orang.', 'kuat' => 'kesediaan mendengarkan', 'ujian' => 'mudah percaya cerita sepihak', 'uraian' => [
            'Tanggal 20 digambarkan pelupa dan tidak suka berpikir rumit. Menariknya, ia senang menerima cerita dan keluhan dari orang lain.',
            'Menjadi pendengar adalah kelebihan yang langka. Cukup diingat bahwa setiap cerita punya dua sisi. Dengarkan sampai selesai, dan jangan buru-buru menyimpulkan.']],
        21 => ['ringkas' => 'Luas pikirannya, sopan, dan mengerti tabiat orang.', 'kuat' => 'kemampuan membaca tabiat orang', 'ujian' => 'keinginan terlihat pandai', 'uraian' => [
            'Tanggal 21 dikaitkan dengan pikiran luas, sopan santun, dan kemampuan mengenali tabiat baik atau buruk. Ada juga kecenderungan suka bergaya dan mengaku pandai.',
            'Kemampuan membaca orang sangat berguna dalam pekerjaan dan pertemanan. Kerendahan hati akan membuat orang lebih nyaman menerima pendapatnya.']],
        22 => ['ringkas' => 'Suka berpikir dan perkataannya banyak yang tepat.', 'kuat' => 'pengetahuan yang bisa dipercaya', 'ujian' => 'terlalu lama menyimpan pendapat', 'uraian' => [
            'Tanggal 22 digambarkan senang berpikir. Saat diam ia baik, dan saat banyak bicara pun perkataannya banyak yang benar.',
            'Orang seperti ini sering menyimpan pendapat karena merasa belum waktunya. Padahal, orang lain bisa terbantu. Kalau yakin dan ada dasarnya, sampaikan saja dengan tenang.']],
        23 => ['ringkas' => 'Banyak akal, bicaranya tepat, dan cepat kembali tenang.', 'kuat' => 'kemampuan kembali tenang', 'ujian' => 'reaksi pertama yang meledak', 'uraian' => [
            'Tanggal 23 dikaitkan dengan kepandaian berbicara, ketepatan, dan akal yang banyak. Ia bisa marah, tetapi hanya sebentar sebelum kembali berpikir jernih.',
            'Kemampuan kembali tenang adalah kunci. Untuk keputusan penting, biasakan menunggu sampai reaksi pertama lewat. Hasilnya hampir selalu lebih baik.']],
        24 => ['ringkas' => 'Hatinya bersih, bicaranya baik, dan pengetahuannya luas.', 'kuat' => 'hati yang bersih dan ilmu yang luas', 'ujian' => 'menganggap semua orang bermaksud sama baiknya', 'uraian' => [
            'Tanggal 24 mendapat salah satu gambaran terbaik dalam bagian ini: hatinya bersih lahir batin, bicaranya banyak yang baik, dan pengetahuannya luas.',
            'Gambaran sebaik ini lebih tepat dianggap sebagai harapan yang perlu dijaga. Tetap belajar, tetap ramah, dan tetap waspada karena tidak semua orang datang dengan niat yang sama.']],
        25 => ['ringkas' => 'Ucapannya baik dan terang, dekat dengan dunia sastra.', 'kuat' => 'kejelasan menyampaikan gagasan', 'ujian' => 'pengetahuan yang perlu terus ditambah', 'uraian' => [
            'Tanggal 25 dikaitkan dengan ucapan yang baik dan segala sesuatu yang terang. Seperti tanggal 15, Primbon menyebutnya bisa menjadi sastrawan.',
            'Pengetahuannya disebut sedang, sehingga membaca dan berdiskusi akan sangat membantu. Semakin banyak bahan yang dimiliki, semakin kuat pula apa yang ia sampaikan.']],
        26 => ['ringkas' => 'Perlu menjaga ketelitian, semangat, dan niat baik.', 'kuat' => 'kesempatan memperbaiki diri setiap hari', 'ujian' => 'rasa malas dan kurang teliti', 'uraian' => [
            'Tanggal 26 mendapat catatan yang paling keras, yaitu pelupa, ceroboh, dan malas. Perlu diingat bahwa ini bahasa lama yang memang lugas, bukan kepastian tentang siapa pun.',
            'Ambil bagian yang berguna saja. Tidur cukup, membuat daftar tugas, dan memeriksa ulang pekerjaan adalah kebiasaan yang baik untuk siapa saja. Watak terbentuk dari yang dilakukan berulang kali.']],
        27 => ['ringkas' => 'Dekat dengan keluarga dan suka bekerja bersama.', 'kuat' => 'semangat gotong royong', 'ujian' => 'sulit menolak permintaan keluarga', 'uraian' => [
            'Tanggal 27 dikaitkan dengan banyak saudara, suka bekerja bersama, dan selalu menimbang baik buruk. Semangat gotong royong terasa kuat di sini.',
            'Ia cocok berada dalam tim atau usaha keluarga. Supaya hubungan tetap sehat, bicarakan pembagian tugas dan uang secara terbuka sejak awal.']],
        28 => ['ringkas' => 'Banyak bicara dan perlu menjaga perasaan orang lain.', 'kuat' => 'keberanian berbicara apa adanya', 'ujian' => 'ucapan yang kurang enak didengar', 'uraian' => [
            'Tanggal 28 digambarkan banyak bicara, dengan ucapan yang kadang kurang menyenangkan. Primbon juga mengingatkan soal pilihan dalam hubungan.',
            'Berani bicara apa adanya adalah kelebihan kalau caranya tepat. Sampaikan maksud yang sama dengan kalimat yang lebih halus, dan pilih waktu ketika orang lain siap mendengar.']],
        29 => ['ringkas' => 'Berhati keras, cepat tenang, dan suka memberi.', 'kuat' => 'sifat suka memberi', 'ujian' => 'hati yang keras saat berselisih', 'uraian' => [
            'Tanggal 29 dikaitkan dengan hati yang keras dan mudah marah, tetapi lekas tenang. Ia juga suka memberi uang atau makanan kepada orang lain.',
            'Kebaikan seperti ini sering lebih diingat daripada marahnya. Tetap saja, memberi akan terasa lebih tulus ketika disertai kata-kata yang hangat.']],
        30 => ['ringkas' => 'Banyak untung dan tidak gentar menghadapi rintangan besar.', 'kuat' => 'ketahanan menghadapi rintangan', 'ujian' => 'rasa tinggi hati saat berhasil', 'uraian' => [
            'Tanggal 30 digambarkan banyak untungnya. Rintangan besar pun tidak dianggap masalah. Di sisi lain, ada catatan tentang sikap angkuh.',
            'Keberhasilan yang datang berkali-kali memang bisa membuat orang lupa diri. Mengingat siapa saja yang pernah membantu adalah cara sederhana untuk tetap rendah hati.']],
    ];

    /** @return array{ringkas: string, kuat: string, ujian: string, uraian: list<string>}|null null untuk tanggal 31 */
    public static function get(int $tanggal): ?array
    {
        return self::DATA[$tanggal] ?? null;
    }
}
