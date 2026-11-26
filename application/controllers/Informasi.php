<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Informasi extends CI_Controller
{
    // Halaman Utama Daftar Berita
    public function berita()
    {
        $data['content'] = $this->load->view('informasi/berita', [], true);
        $data['title']   = 'Berita Sekolah';
        $this->load->view('layouts/main', $data);
    }

    // 📄 🔥 SATU FUNGSI UNTUK SEMUA DETAIL BERITA (DINAMIS)
    public function detail_berita($id = null)
    {
        // Jika parameter ID kosong, kembalikan ke halaman daftar berita
        if ($id == null) {
            redirect('informasi/berita');
        }

        // Inisialisasi struktur data kosong
        $detail = [];

        // Pemetaan data manual berdasarkan ID yang dikirim dari link VIEW
        if ($id == 1) {
            $detail = [
                'category' => 'Kegiatan',
                'date'     => '12 Maret 2026',
                'judul'    => 'Ramadhan Penuh Berkah, SMK Muhammadiyah 1 Klaten Utara Salurkan Zakat 3 Ton Beras Kepada Masyarakat',
                'gambar'   => 'assets/img/berita1.png',
                'teks'     => '<p><strong>Klaten Utara</strong> — SMK Muhammadiyah 1 Klaten Utara sukses menyalurkan zakat fitrah berupa beras seberat 3 ton kepada warga masyarakat sekitar lingkungan sekolah yang membutuhkan pada bulan Ramadhan ini.</p>
                               <p>Kegiatan rutin tahunan ini digerakkan oleh seluruh elemen sekolah mulai dari para guru, karyawan, hingga siswa-siswi. Tujuannya adalah untuk mengasah rasa kepedulian sosial dan menanamkan karakter mulia gemar berbagi sejak dini kepada para peserta didik.</p>'
            ];
        } elseif ($id == 2) {
            $detail = [
                'category' => 'Kegiatan',
                'date'     => '12 Maret 2026', // Diubah menjadi Maret sesuai data view berita
                'judul'    => 'Pondok Ramadhan SMK Muhammadiyah 1 Klaten Utara 1447 H : Menumbuhkan Kesadaran Beribadah dalam Semangat Fastabiqul Khairat',
                'gambar'   => 'assets/img/berita2.png',
                'teks'     => '<p>Tidak dapat dipungkiri saat bulan Ramadhan tiba, ia selalu menjadi momen yang sangat spesial bagi umat Islam. Bulan yang penuh berkah ini menghadirkan kesempatan besar bagi setiap hamba untuk meningkatkan kualitas diri, karena setiap amal kebaikan yang dilakukan akan dilipatgandakan pahalanya oleh Allah SWT. Oleh karena itu, sangat penting memberikan pemahaman kepada generasi muda mengenai makna, keutamaan, dan pentingnya memperbanyak ibadah selama bulan suci Ramadhan.
                               <p>Berangkat dari semangat tersebut, SMK Muhammadiyah 1 Klaten Utara menyelenggarakan kegiatan Pondok Ramadhan dengan tema “Pondok Ramadhan Menumbuhkan Kesadaran Beribadah dalam Semangat Fastabiqul Khairat.” Kegiatan ini dihadirkan sebagai sarana pembinaan spiritual bagi para siswa agar mampu meningkatkan keimanan serta memperkuat karakter religius selama bulan Ramadhan</p>
                               <p>Pondok Ramadhan ini ditujukan bagi para pelajar yang sedang berada dalam fase pencarian jati diri. Masa muda memang dikenal sebagai masa yang paling indah, di mana sering kali seseorang lebih memprioritaskan hal-hal yang bersifat kesenangan duniawi dan kurang memberikan perhatian pada amal ibadah. Melalui kegiatan ini, para siswa diajak untuk sejenak berhenti dari rutinitas duniawi dan lebih mendekatkan diri kepada Allah SWT. Program ini diharapkan mampu mendorong serta memotivasi siswa untuk meningkatkan kualitas ibadah selama bulan Ramadhan, sehingga tercipta keseimbangan antara kebutuhan jasmani dan rohani.</p>
                               <p>Dengan mengikuti kegiatan Pondok Ramadhan di SMK Muhammadiyah 1 Klaten Utara, para siswa diharapkan tidak hanya sekadar menjalankan ibadah secara rutinitas, tetapi juga memiliki kesadaran yang lebih mendalam tentang pentingnya berbuat kebaikan dan berlomba-lomba dalam kebaikan (fastabiqul khairat). Hal ini menjadi bekal penting agar generasi muda tidak hanya fokus pada urusan duniawi, tetapi juga mempersiapkan “tabungan” amal untuk kehidupan di akhirat kelak.</p>
                               <p>Adapun tujuan utama dari kegiatan Pondok Ramadhan ini adalah sebagai ajang transformasi dan penguatan ilmu agama. Kita menyadari bahwa ilmu agama merupakan ilmu yang sangat penting untuk diajarkan dan diwariskan agar tidak hilang seiring perkembangan zaman. Transformasi ilmu ini menjadi upaya untuk memberikan pemahaman yang benar sekaligus melestarikan nilai-nilai serta tuntunan agama dalam kehidupan sehari-hari.</p>
                               <p>Melalui kegiatan ini, diharapkan setiap siswa yang mengikuti Pondok Ramadhan dapat memahami ajaran agama dengan lebih baik, menata kehidupan dengan nilai-nilai keislaman, serta mampu mengamalkan ilmu yang diperoleh dalam kehidupan sehari-hari. Dengan demikian, kegiatan Pondok Ramadhan di SMK Muhammadiyah 1 Klaten Utara tidak hanya menjadi program tahunan semata, tetapi juga menjadi langkah nyata dalam membentuk generasi muda yang berakhlak mulia, berilmu, serta senantiasa berlomba-lomba dalam kebaikan.</p>'
            ];
        } elseif ($id == 3) {
            $detail = [
                'category' => 'Kegiatan',
                'date'     => '28 Maret 2026',
                'judul'    => 'Pondok Ramadhan 1447 H di SMK Muhammadiyah 1 Klaten Utara: Menumbuhkan Generasi Emas Melalui Pendidikan Karakter oleh Ustadzah Linda Rahmawati S.Pd',
                'gambar'   => 'assets/img/berita3.png',
                'teks'     => '<p>Membangun generasi emas dengan pendekatan pendidikan karakter yang disampaikan oleh Ustadzah Linda Rahmawati, S.Pd dalam rangka mengisi kegiatan Pondok Ramadhan 1447 H di SMK Muhammadiyah 1 Klaten Utara menjadi momen yang sarat makna. Kegiatan ini tidak hanya menjadi ajang menambah ilmu, tetapi juga menjadi ruang refleksi bagi para siswa untuk memperkuat iman, akhlak, dan semangat berbuat kebaikan di bulan suci Ramadhan. Dalam suasana yang penuh kekhidmatan, para peserta diajak memahami bahwa keberhasilan seorang pelajar tidak hanya diukur dari prestasi akademik, tetapi juga dari sikap dan perilaku yang mencerminkan nilai-nilai Islami.</p>
                               <p>Pendidikan bukan hanya tentang transfer ilmu pengetahuan, tetapi juga tentang pembentukan karakter. Di era globalisasi yang penuh tantangan, pendidikan karakter menjadi semakin penting untuk membangun generasi emas bangsa, yaitu generasi yang tidak hanya cerdas secara intelektual, tetapi juga memiliki integritas, moral, dan etika yang kuat. Melalui penyampaian materi yang inspiratif dan penuh motivasi, Ustadzah Linda Rahmawati mengajak para siswa untuk menanamkan nilai kejujuran, tanggung jawab, disiplin, serta semangat berlomba-lomba dalam kebaikan (fastabiqul khairat) dalam kehidupan sehari-hari.</p>
                               <p>Para siswa SMK Muhammadiyah 1 Klaten Utara tampak sangat antusias mengikuti setiap materi yang disampaikan. Hal ini terlihat dari perhatian mereka saat menyimak penjelasan, keaktifan dalam sesi tanya jawab, serta semangat mereka dalam berdiskusi mengenai nilai-nilai karakter yang dapat diterapkan dalam kehidupan sehari-hari. Suasana pembelajaran berlangsung hangat dan interaktif, sehingga materi yang disampaikan dapat diterima dengan baik oleh para peserta.</p>
                               <p>Pendidikan karakter harus dimulai sejak dini, baik di lingkungan keluarga maupun sekolah. Orang tua dan guru memiliki peran penting dalam menanamkan nilai-nilai luhur kepada anak-anak, seperti kejujuran, tanggung jawab, disiplin, dan gotong royong. Selain itu, sekolah juga dapat menyelenggarakan kegiatan-kegiatan yang mendukung pembentukan karakter, seperti kegiatan ekstrakurikuler, kegiatan sosial, dan program-program yang menanamkan nilai-nilai kebangsaan.</p>
                               <p>Melalui kegiatan Pondok Ramadhan ini, para siswa juga diajak untuk memperkuat kesadaran beribadah, memperbanyak amal kebaikan, serta membangun kebiasaan positif yang dapat terus dijaga setelah bulan Ramadhan berakhir. Harapannya, kegiatan ini mampu menumbuhkan pribadi-pribadi muda yang tidak hanya unggul dalam ilmu pengetahuan, tetapi juga memiliki akhlak mulia dan kepedulian terhadap sesama.</p>'
            ];
        } elseif ($id == 4) {
            $detail = [
                'category' => 'Prestasi',
                'date'     => '15 April 2026',
                'judul'    => 'Siap Bersaing di Tingkat Nasional, SMK Muhammadiyah 1 Klaten Utara Berangkatkan Siswa ke Olympicad VIII',
                'gambar'   => 'assets/img/berita4.png',
                'teks'     => '<p>SMK Muhammadiyah 1 Klaten Utara kembali menorehkan langkah strategis dalam pengembangan prestasi siswa dengan mengirimkan lima peserta terbaik untuk mengikuti Olimpiade Ahmad Dahlan (OlympicAD) VIII tingkat nasional. Ajang bergengsi yang diikuti oleh pelajar Muhammadiyah dari seluruh Indonesia tersebut akan digelar di Makassar, Sulawesi Selatan, pada 12–14 Februari 2026.</p>
                               <p>Dalam kompetisi tersebut, SMK Muhammadiyah 1 Klaten Utara akan berpartisipasi pada lima cabang lomba, yakni Matematika, News Reading English, Dakwah Digital, Story Telling, dan Karya Ilmiah. Keikutsertaan pada berbagai kategori ini menjadi bukti keseriusan sekolah dalam mengembangkan potensi akademik, literasi bahasa, kreativitas digital, serta kemampuan berpikir kritis dan ilmiah para siswa.</p>
                               <p>Kepala SMK Muhammadiyah 1 Klaten Utara, Tugiran, S.Ag., M.Pd., menyampaikan bahwa para peserta telah menjalani persiapan secara matang dan berkelanjutan. Ia menegaskan bahwa OlympicAD yang diselenggarakan dua tahunan oleh Majelis Pendidikan Dasar dan Menengah (Dikdasmen) Pimpinan Pusat Muhammadiyah memiliki peran strategis dalam dunia pendidikan, khususnya dalam pembinaan karakter peserta didik.</p>
                               <p>Tugiran mengatakan OlympicAD bukan hanya ajang kompetisi, tetapi juga sarana pembentukan karakter, sportivitas, dan penguatan nilai-nilai Islami. Kami berharap para siswa mampu tampil percaya diri, bekerja keras, serta tetap rendah hati dalam setiap proses yang dijalani.</p>
                               <p>Selama mengikuti OlympicAD VIII, kontingen SMK Muhammadiyah 1 Klaten Utara akan didampingi oleh dua guru pembimbing, Endro Gunawan, M.Pd. dan Frimmayanti, S.Pd. Keduanya tidak hanya berperan dalam pendampingan teknis lomba, tetapi juga aktif memberikan motivasi dan penguatan mental kepada para peserta.</p>
                               <p>Guru pembimbing menekankan pentingnya menjaga semangat juang, fokus, serta menjunjung tinggi nilai kejujuran dan sportivitas selama kompetisi berlangsung. Mereka juga mendorong para siswa agar menjadikan OlympicAD sebagai pengalaman berharga untuk mengasah kemampuan, memperluas wawasan, serta membangun kepercayaan diri di tingkat nasional.</p>
                               <p>Menjelang keberangkatan ke Makassar, seluruh kontingen SMK Muhammadiyah 1 Klaten Utara turut memohon doa restu dan dukungan dari seluruh guru dan karyawan sekolah. Dukungan tersebut diharapkan menjadi penyemangat agar para siswa diberikan kelancaran selama mengikuti rangkaian lomba serta mampu meraih hasil maksimal yang membanggakan sekolah, daerah, dan Persyarikatan Muhammadiyah.</p>'
            ];
        } elseif ($id == 5) {
            $detail = [
                'category' => 'Agenda',
                'date'     => '02 Mei 2026',
                'judul'    => 'Makrab Hizbul Wathan sebagai Wadah Pembinaan Mental dan Spiritual',
                'gambar'   => 'assets/img/berita5.png',
                'teks'     => '<p>Makrab Hizbul Wathan (HW) merupakan Malam Keakraban, yaitu kegiatan kebersamaan yang diselenggarakan sebagai sarana untuk mempererat tali silaturahmi, menumbuhkan rasa persaudaraan, serta memperkuat solidaritas antar anggota Hizbul Wathan. Kegiatan ini dilaksanakan di SMK Muhammadiyah 1 Klaten Utara pada tanggal 7 sampai dengan 8 Februari 2026, dengan rangkaian acara yang dirancang secara terstruktur, edukatif, serta dikemas secara menarik sehingga berlangsung dengan sangat seru dan menggembirakan bagi seluruh peserta.</p>
                               <p>Kegiatan Makrab Hizbul Wathan ini diisi dengan berbagai bentuk kegiatan seperti perkemahan, latihan kepanduan, orientasi organisasi, serta aktivitas luar ruangan yang bertujuan untuk melatih kedisiplinan, kepemimpinan, kemandirian, dan tanggung jawab peserta. Seluruh rangkaian kegiatan tersebut tidak hanya memberikan nilai pendidikan, tetapi juga menciptakan suasana kebersamaan yang hangat, penuh keceriaan, dan mampu meningkatkan semangat serta antusiasme peserta. Kegiatan ini dilandasi oleh nilai-nilai keislaman sebagaimana firman Allah SWT dalam Al-Qur’an:</p>
                               <p>“Dan tolong-menolonglah kamu dalam (mengerjakan) kebajikan dan takwa, dan jangan tolong-menolong dalam berbuat dosa dan permusuhan.” (QS. Al-Māidah: 2)</p>
                               <p>Ayat tersebut menjadi landasan utama dalam menumbuhkan semangat kebersamaan, kerja sama, dan kepedulian antar anggota Hizbul Wathan sebagai bagian dari pembinaan karakter Islami dan jiwa kepanduan yang berakhlakul karimah serta berjiwa sosial.</p>
                               <p>Acara Makrab dibuka secara resmi oleh pembina Hizbul Wathan dengan penyampaian sambutan yang menekankan pentingnya kegiatan Makrab sebagai momentum pembinaan mental, spiritual, dan organisatoris bagi anggota Hizbul Wathan. Hal ini sejalan dengan firman Allah SWT:</p>
                               <p>“Sesungguhnya orang-orang mukmin itu bersaudara.” (QS. Al-Hujurāt: 10)</p>
                               <p>Dalam sambutannya, ditekankan agar seluruh peserta dapat mengikuti kegiatan dengan penuh kesungguhan, menjaga kedisiplinan, serta menjadikan Makrab ini sebagai sarana untuk mempererat ukhuwah Islamiyah dan menumbuhkan rasa tanggung jawab sebagai kader Hizbul Wathan, tanpa menghilangkan suasana ceria dan menyenangkan selama kegiatan berlangsung.</p>
                               <p>Pada kesempatan tersebut juga dilaksanakan pengukuhan pengurus baru Hizbul Wathan. Prosesi pengukuhan ini merupakan bentuk amanah kepemimpinan yang harus dijalankan dengan penuh tanggung jawab, sebagaimana sabda Rasulullah SAW:</p>
                               <p>“Setiap kalian adalah pemimpin, dan setiap pemimpin akan dimintai pertanggungjawaban atas kepemimpinannya.” (HR. Bukhari dan Muslim)</p>
                               <p>Dengan dikukuhkannya pengurus baru, diharapkan Hizbul Wathan SMK Muhammadiyah 1 Klaten Utara semakin solid, amanah, dan istiqamah dalam menjalankan roda organisasi, serta mampu melahirkan kader-kader yang berjiwa kepemimpinan, berakhlak Islami, dan siap mengabdikan diri kepada agama, bangsa, dan Persyarikatan Muhammadiyah sebagai wujud nyata peran Hizbul Wathan sebagai “Pembela Tanah Air.”</p>'
            ];
        } elseif ($id == 6) {
            $detail = [
                'category' => 'Kegiatan',
                'date'     => '09 Mei 2026',
                'judul'    => 'Gerakan Edukatif, Senam Lantai Warnai Pembelajaran Olahraga',
                'gambar'   => 'assets/img/berita7.png',
                'teks'     => '<p>Pembelajaran Pendidikan Jasmani di SMK Muhammadiyah 1 Klaten Utara berlangsung dengan penuh antusias dan suasana yang seru. Pada kegiatan kali ini, siswa mengikuti praktik senam lantai dengan materi rol depan dan rol belakang, yang dilaksanakan di ruang terbuka sekolah guna mendukung kenyamanan dan keselamatan belajar. Udara segar dan area yang luas membuat siswa lebih leluasa bergerak, sehingga pembelajaran terasa gak kaku dan jauh dari kesan membosankan. Banyak siswa yang bilang, “Wih, asik banget, bisa gerak bebas sambil belajar!”</p>
                               <p>Kegiatan dipandu langsung oleh guru olahraga, Bp. Puan, yang memberikan arahan mulai dari pemanasan, penjelasan teknik dasar, hingga praktik gerakan secara bertahap. Penjelasan disampaikan dengan bahasa yang mudah dipahami, sehingga siswa bisa langsung mempraktikkan gerakan tanpa rasa takut atau ragu. Dengan pendampingan intensif, siswa dibimbing agar mampu melakukan gerakan rol depan dan rol belakang dengan teknik yang benar, aman, serta penuh percaya diri. Seorang siswa terlihat berkomentar sambil tersenyum, “Gak nyangka, rol depan itu gampang-gampang susah, tapi seru parah!”</p>
                               <p>“Selain meningkatkan kebugaran jasmani, pembelajaran senam lantai juga melatih keberanian, kedisiplinan, dan ketekunan siswa,” ujar Bp. Puan. Ia menambahkan bahwa senam lantai merupakan salah satu materi penting untuk membangun kekuatan fisik sekaligus mental, karena menuntut fokus, keberanian mencoba, dan konsistensi dalam berlatih. Beberapa siswa bahkan sempat tertawa bersama ketika mencoba gerakan baru dan gagal di awal, “Gapapa gagal dulu, yang penting nyoba terus, biar skill naik level!”</p>
                               <p>Antusiasme siswa terlihat jelas selama kegiatan berlangsung. Meski beberapa gerakan terasa menantang, siswa tetap semangat mencoba dan tidak sungkan untuk saling memberi dukungan. Suasana latihan pun terasa positif dan penuh energi, karena siswa belajar bahwa gagal itu wajar, yang penting berani mencoba dan terus berproses. Beberapa siswa bahkan menunjukkan kemampuan yang menonjol dalam melakukan gerakan senam lantai, sehingga berpotensi untuk dikembangkan melalui kegiatan ekstrakurikuler di bidang olahraga. “Senam lantai tuh bikin badan lebih fleksibel dan mood auto naik, seru banget pokoknya!”</p>
                               <p>Melalui pembelajaran yang aktif, seru, dan menyenangkan ini, diharapkan siswa SMK Muhammadiyah 1 Klaten Utara semakin termotivasi untuk menerapkan pola hidup sehat. Tidak hanya fokus pada akademik, siswa juga diajak untuk peduli pada kebugaran tubuh, membangun mental yang kuat, serta mengembangkan potensi diri agar siap menghadapi tantangan masa depan dengan lebih percaya diri. Banyak siswa yang mengakui, “Kelas olahraga hari ini vibes-nya dapet banget, energy positif nonstop!”</p>'
            ];
        } elseif ($id == 7) {
            $detail = [
                'category' => 'Pengumuman',
                'date'     => '12 Maret 2026',
                'judul'    => 'Siap Kuliah! SMK Muhammadiyah 1 Klaten Utara Dampingi Siswa Hadapi SNBP–SNBT 2026',
                'gambar'   => 'assets/img/berita6.png',
                'teks'     => '<p>SMK MUHAMMADIYAH 1 KLATEN UTARA menyelenggarakan kegiatan Sosialisasi Seleksi Nasional Berdasarkan Prestasi (SNBP) dan Seleksi Nasional Berdasarkan Tes (SNBT) Tahun 2026 pada Selasa, 3 Februari 2026. Kegiatan ini dilaksanakan mulai pukul 07.00 hingga 09.30 WIB dan diikuti oleh seluruh peserta didik kelas XII dari berbagai kompetensi keahlian sebagai bagian dari persiapan menghadapi seleksi masuk perguruan tinggi negeri.</p>
                               <p>Kegiatan sosialisasi ini dipimpin langsung oleh Kepala Sekolah SMK Muhammadiyah 1 Klaten Utara, Bp. Tugiran, S.Ag., M.Pd, yang dalam arahannya menekankan pentingnya perencanaan studi lanjutan secara matang serta kesiapan siswa dalam menghadapi persaingan seleksi masuk perguruan tinggi. Dalam kesempatan tersebut, beliau juga menyampaikan kebijakan sekolah terkait pendampingan siswa kelas XII agar proses seleksi SNBP dan SNBT dapat diikuti secara optimal oleh seluruh peserta didik.</p>
                               <p>Dalam pelaksanaan kegiatan ini, Kepala Sekolah didampingi oleh Operator Sekolah, Bp. Saiful Azam, S.T, yang berperan aktif dalam memberikan penjelasan teknis terkait sistem pendataan siswa, pengelolaan data pada pangkalan data sekolah, serta mekanisme administrasi yang harus dipenuhi oleh siswa dalam proses pendaftaran SNBP dan SNBT Tahun 2026. Peran operator sekolah sangat penting untuk memastikan seluruh data siswa telah valid, akurat, dan sesuai dengan ketentuan yang ditetapkan oleh panitia seleksi nasional.</p>
                               <p>Selain itu, Guru Bimbingan dan Konseling, Ibu Aulia Rohmah, S.Pd, turut memberikan pendampingan kepada siswa dengan menyampaikan arahan terkait pemilihan program studi yang sesuai dengan minat, bakat, dan potensi akademik masing-masing peserta didik. Beliau juga memberikan motivasi serta bimbingan agar siswa mampu mengenali peluang dan tantangan yang akan dihadapi dalam melanjutkan pendidikan ke jenjang yang lebih tinggi.</p>
                               <p>Kegiatan sosialisasi ini juga melibatkan Staf Kesiswaan, Bp. Sholikin Dalil, S.Pd.I, yang berperan dalam mengoordinasikan kehadiran siswa, menjaga ketertiban selama kegiatan berlangsung, serta mendukung kelancaran pelaksanaan kegiatan dari sisi tata kelola dan administrasi kesiswaan. Sinergi antara unsur pimpinan sekolah, guru, dan tenaga kependidikan menjadi faktor penting dalam menciptakan suasana sosialisasi yang kondusif dan efektif.</p>
                               <p>Melalui kegiatan sosialisasi SNBP dan SNBT Tahun 2026 ini, pihak sekolah berharap seluruh siswa kelas XII SMK Muhammadiyah 1 Klaten Utara memiliki pemahaman yang komprehensif dan menyeluruh mengenai jalur seleksi masuk perguruan tinggi negeri, baik dari segi persyaratan, tahapan seleksi, maupun strategi yang perlu dipersiapkan sejak dini. Dengan sosialisasi yang terarah, terstruktur, dan didukung oleh seluruh unsur sekolah, diharapkan semakin banyak lulusan SMK Muhammadiyah 1 Klaten Utara yang mampu melanjutkan pendidikan ke perguruan tinggi sesuai dengan cita-cita dan rencana masa depan mereka.</p>'
            ];
        } else {
            // Jika ID tidak ada dalam daftar di atas, lempar ke halaman 404
            show_404();
        }

        // Bungkus data untuk dikirim ke view
        $data['title']   = 'Detail Berita - ' . $detail['judul'];
        $data['content'] = $this->load->view('informasi/detail_berita', $detail, true);

        $this->load->view('layouts/main', $data);
    }

    public function galeri_sekolah()
    {
        $data['content'] = $this->load->view('informasi/galeri-sekolah', [], true);
        $data['title']   = 'Galeri Sekolah';
        $this->load->view('layouts/main', $data);
    }
}