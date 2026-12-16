
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wedding Invitation | Umar & Ria</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Allura&family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/invitation.css') }}">
</head>

<body class="cover-locked">

    <!-- COVER UNDANGAN -->
<section class="cover" id="home">

    <!-- BACKGROUND SLIDESHOW -->
    <div class="cover-slideshow">

        <img src="{{ asset('images/barengan1.jpeg') }}"
             class="cover-slide active" alt="Foto Umar dan Ria">

        <img src="{{ asset('images/barengan6.jpeg') }}"
             class="cover-slide" alt="Foto Umar dan Ria">

        <img src="{{ asset('images/barengan5.jpeg') }}"
             class="cover-slide" alt="Foto Umar dan Ria">

        <img src="{{ asset('images/barengan4.jpeg') }}"
             class="cover-slide" alt="Foto Umar dan Ria">

        <img src="{{ asset('images/barengan2.jpeg') }}"
             class="cover-slide" alt="Foto Umar dan Ria">

    </div>

    <div class="cover-overlay"></div>

        <div class="cover-content">

            <p class="cover-kicker">THE WEDDING OF</p>

            <h1>Umar <span>&</span> Ria</h1>

            <p class="cover-date">03 . 01 . 2027</p>

            <div class="cover-recipient">
                <p>Kepada Yth.</p>
                <p>Bapak/Ibu/Saudara/i</p>

                <strong>
                    {{ request()->query('to', 'Tamu Undangan') }}
                </strong>
            </div>

            <a href="#welcome" class="button button-light" id="openInvitation">
    ✉ Open Invitation
</a>

        </div>

        <p class="cover-bottom">
            Dengan penuh rasa syukur, kami mengundang Anda
        </p>

    </section>


    <main>

        
<!-- =====================================
     WELCOME SECTION - UMAR & RIA
===================================== -->

<section class="welcome-section" id="welcome">

    <!-- FOTO PENGANTIN -->
    <div class="welcome-hero">

        <img
            src="{{ asset('images/barengan6.jpeg') }}"
            alt="Foto Prewedding Umar dan Ria"
            class="welcome-background"
        >

        <div class="welcome-overlay"></div>

        <div class="welcome-heading">
            <p>The Wedding of</p>

            <h1>Umar <span>&</span> Ria</h1>

            <div class="welcome-date">
                03 . 01 . 2027
            </div>
        </div>

    </div>

    <!-- BAGIAN INISIAL DAN KUTIPAN -->
    <div class="welcome-details">

        <div class="welcome-initials">
            <span>U</span>
            <div class="initial-divider"></div>
            <span>R</span>
        </div>

        <div class="welcome-quote">
            <p>
                "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia
                menciptakan untukmu pasangan hidup dari jenismu sendiri,
                supaya kamu merasa tenteram di sampingnya.
                Sesungguhnya pada yang demikian itu benar-benar
                terdapat tanda-tanda kebesaran-Nya bagi kaum yang berpikir."
            </p>

            <span>QS. Ar-Rum: 21</span>
        </div>

        <div class="welcome-decoration">
            ❦
        </div>

    </div>

</section>


<!-- GALERI FOTO PENGANTIN -->
<section class="mini-gallery">
    <div class="gallery-container">

        <div class="gallery-item">
            <img src="{{ asset('images/barengan3.jpeg') }}"
                 alt="Foto Pengantin 1">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('images/barengan1.jpeg') }}"
                 alt="Foto Pengantin 2">
        </div>

        <div class="gallery-item">
            <img src="{{ asset('images/barengan5.jpeg') }}"
                 alt="Foto Pengantin 3">
        </div>

    </div>
</section>


        <!-- PROFIL MEMPELAI -->
        <section class="section couple-section">

            <p class="eyebrow">BRIDE & GROOM</p>

            <h2 class="section-title">The Beloved Couple</h2>

            <div class="couple-grid">

                <article class="person">

                    <div class="portrait">
                        <img src="{{ asset('images/ria.jpeg') }}"
                             alt="Foto Ria">
                    </div>

                    <h3>Ria</h3>

                    <p class="person-fullname">
                        Fitria Ulfia Husna
                    </p>

                    <p>
                        Putri dari Bapak Moch Jayus
                        & Ibu Suprihatin
                    </p>

                <!-- INSTAGRAM RIA -->
<a href="https://www.instagram.com/fitriaulfiaas/"
   target="_blank"
   class="instagram-button">
    <i class="fab fa-instagram"></i>
    @fitriaulfiaas
</a>

                </article>


                <div class="ampersand">&</div>


                <article class="person">

                    <div class="portrait">
                        <img src="{{ asset('images/umar.jpeg') }}"
                             alt="Foto Umar">
                    </div>

                    <h3>Umar</h3>

                    <p class="person-fullname">
                        Umar Said
                    </p>

                    <p>
                        Putra dari Bapak Sugeng Wahyono
                        & Ibu Fifien Widya Krisna
                    </p>

                    <!-- INSTAGRAM UMAR -->
<a href="https://www.instagram.com/umar_said/"
   target="_blank"
   class="instagram-button">
    <i class="fab fa-instagram"></i>
    @umar_said
</a>
                </article>

            </div>

        </section>


        <!-- COUNTDOWN -->
        <section class="countdown-section">

            <div class="section-overlay"></div>

            <div class="countdown-content">

<button type="button" id="saveDateBtn" class="save-date-btn">
    <i class="far fa-calendar-check"></i>
    Save The Date
</button>


                <h2>Counting the Days</h2>

                <p class="countdown-date">
                    03 Januari 2027
                </p>

                <div class="countdown">

                    <div>
                        <strong id="days">00</strong>
                        <span>Hari</span>
                    </div>

                    <div>
                        <strong id="hours">00</strong>
                        <span>Jam</span>
                    </div>

                    <div>
                        <strong id="minutes">00</strong>
                        <span>Menit</span>
                    </div>

                    <div>
                        <strong id="seconds">00</strong>
                        <span>Detik</span>
                    </div>

                </div>

            </div>

        </section>


<!-- =====================================
     WEDDING EVENT - UMAR & RIA
===================================== -->

<section class="event-section" id="event">

    <h2 class="event-heading">WEDDING EVENT</h2>

    <div class="event-arch">

        <!-- BACKGROUND FLORAL -->
        <div class="event-background-photo">
            <img src="{{ asset('images/bc.png') }}"
                 alt="Floral Wedding Background">
        </div>

        <div class="event-content">

            <!-- AKAD NIKAH -->
            <article class="event-item">

                <h3>Akad Nikah</h3>

                <p class="event-date">
                    Minggu, 03 Januari 2027
                </p>

                <p class="event-time">
                    <span class="event-symbol">◷</span>
                    07.00 WIB - selesai
                </p>

                <p class="event-place">
                    <span class="event-symbol">⌂</span>
                    Rumah Pribadi
                </p>

                <div class="event-location-row">
                    <div class="event-map-icon">⌖</div>

                    <div class="event-location">
                        <h4>Lokasi Acara</h4>
                        <p>
                            Dsn. Gampengrejo Rt.03 Rw.07,
                            Ds. Ngampel Kec. Papar Kediri
                        </p>
                    </div>
                </div>

                <a href="https://maps.google.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="event-location-button">
                    <span>⌖</span> Lihat Lokasi
                </a>

            </article>

            <div class="event-divider">
                <span>❧</span>
            </div>

            <!-- RESEPSI -->
            <article class="event-item">

                <h3>Resepsi</h3>

                <p class="event-date">
                    Minggu, 03 Januari 2027
                </p>

                <p class="event-time">
                    <span class="event-symbol">◷</span>
                    10.00 WIB - selesai
                </p>

                <p class="event-place">
                    <span class="event-symbol">⌂</span>
                    Rumah Pribadi
                </p>

                <div class="event-location-row">
                    <div class="event-map-icon">⌖</div>

                    <div class="event-location">
                        <h4>Lokasi Acara</h4>
                        <p>
                            Dsn. Gampengrejo Rt.03 Rw.07,
                            Ds. Ngampel Kec. Papar Kediri
                        </p>
                    </div>
                </div>

                <a href="https://maps.google.com/"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="event-location-button">
                    <span>⌖</span> Lihat Lokasi
                </a>

            </article>

            <div class="event-divider">
                <span>❧</span>
            </div>

            <!-- NGUNDUH MANTU -->
            <article class="event-item">

                <h3>Ngunduh Mantu</h3>

                <p class="event-date">
                    Selasa, 05 Januari 2027
                </p>

                <p class="event-time">
                    <span class="event-symbol">◷</span>
                    10.00 WIB - selesai
                </p>

                <p class="event-place">
                    <span class="event-symbol">⌂</span>
                    Rumah Pribadi
                </p>

                <div class="event-location-row">
                    <div class="event-map-icon">⌖</div>

                    <div class="event-location">
                        <h4>Lokasi Acara</h4>
                        <p>
                            Jalan Lembu Sekilan Rt.03 Rw.11,
                            Kejapanan, Gempol, Pasuruan
                        </p>
                    </div>
                </div>

                <a href="https://maps.app.goo.gl/hXVtEvtw3Vz9YBJp7?g_st=ic"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="event-location-button">
                    <span>⌖</span> Lihat Lokasi
                </a>

            </article>

        </div>
    </div>
</section>


<!-- FOTO SEBELUM LOVE STORY -->
<div class="story-photo-collage">

    <div class="story-photo story-photo-left">
        <img src="{{ asset('images/barengan6.jpeg') }}"
             alt="Foto prewedding 6">
    </div>

    <div class="story-photo story-photo-right">
        <img src="{{ asset('images/barengan5.jpeg') }}"
             alt="Foto prewedding 5">
    </div>

</div>

       

<!-- LOVE STORY - BLUE RIBBON DESIGN -->
<section class="section story-section story-ribbon-design">

    <!-- PITA BAGIAN ATAS -->
    <div class="story-top-ribbon" aria-hidden="true">
        <svg viewBox="0 0 360 100" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 38 Q75 72 145 38 Q180 20 215 38 Q285 72 360 38"
                  fill="none" stroke="#8BBFD0" stroke-width="5"/>
            <path d="M180 35 C150 5 125 22 153 48 L180 38 L207 48 C235 22 210 5 180 35Z"
                  fill="#A8D0DC" stroke="#6E9FB3" stroke-width="1.5"/>
            <path d="M177 39 L166 75 L184 63 L190 78 L187 39"
                  fill="#8BBFD0" stroke="#6E9FB3" stroke-width="1"/>
            <circle cx="180" cy="38" r="7" fill="#6E9FB3"/>
        </svg>
    </div>

    <p class="eyebrow story-eyebrow">OUR JOURNEY</p>

    <h2 class="section-title story-main-title">
        Love Story
    </h2>

    <div class="story-divider">
        <span></span>
        <i>♡</i>
        <span></span>
    </div>

    <div class="story-list">

        <!-- 2024 -->
        <article class="story-item">
            <span class="story-year">2024 · THE BEGINNING</span>
            <h3>Awal Bertemu</h3>
            <p>
                Sebuah pertemuan mempertemukan dua hati yang sebelumnya
                berjalan masing masing, berawal dari sapa sederhana dan
                perkenalan sederhana itu di tahun 2024 ternyata menjadi
                awal dari cerita panjang yang tak pernah kami bayangkan.
            </p>
        </article>

        <!-- 2025 -->
        <article class="story-item">
            <span class="story-year">2025 · A SPECIAL MOMENT</span>
            <h3>Menjalin Komitmen</h3>
            <p>
                Dari rekan kerja menjadi teman dekat, seiring berjalannya
                waktu, kedekatan itu tumbuh dengan sendirinya. Dari obrolan
                kecil yang sederhana, perlahan hadir rasa nyaman yang
                membuat kami ingin saling mengenal lebih jauh. Finally
                pada bulan Februari 2025, kami sepakat untuk berjalan
                searah dan tujuan yang sama, hingga akhirnya rasa itu
                tumbuh menjadi keyakinan.
            </p>
        </article>

        <!-- 2026 -->
        <article class="story-item">
            <span class="story-year">2026 · ENGAGEMENT</span>
            <h3>Tunangan</h3>
            <p>
                Dengan keyakinan yang semakin kuat, doa dan restu dukungan
                dari keluarga, 15 April 2026 kami memutuskan untuk
                mengikat janji melangkah menuju kehidupan yang lebih jauh
                untuk kehidupan yang kami impikan.
            </p>
        </article>

        <!-- 2027 -->
        <article class="story-item">
            <span class="story-year">2027 · FOREVER STARTS</span>
            <h3>Hari Bahagia</h3>
            <p>
                Dan kini dengan memohon ridho Allah SWT, 03 Januari 2027
                kami memutuskan untuk menyempurnakan separuh agama dan
                melangkah bersama dalam satu tujuan. Kami bukan pasangan
                yang sempurna, tapi kami saling menyempurnakan. Dan inilah
                janji kami untuk hari ini dan selamanya.
            </p>
        </article>

    </div>

    <!-- GELOMBANG BAGIAN BAWAH -->
    <div class="story-bottom-wave" aria-hidden="true">
        <svg viewBox="0 0 500 100" preserveAspectRatio="none"
             xmlns="http://www.w3.org/2000/svg">
            <path d="M0 40 Q125 0 250 40 T500 40 L500 100 L0 100Z"
                  fill="#DDEEF3"/>
            <path d="M0 57 Q125 17 250 57 T500 57"
                  fill="none" stroke="#A9D1DE" stroke-width="3"/>
            <path d="M0 73 Q125 33 250 73 T500 73"
                  fill="none" stroke="#BFDDE6" stroke-width="2"/>
        </svg>
    </div>

</section>



<!-- PEMBATAS GRADASI LOVE STORY KE GALLERY -->
<div class="story-gallery-wave" aria-hidden="true">
    <svg
        viewBox="0 0 1440 180"
        preserveAspectRatio="none"
        xmlns="http://www.w3.org/2000/svg">

        <defs>
            <linearGradient
                id="weddingWaveGradient"
                x1="0"
                y1="0"
                x2="0"
                y2="1">

                <stop offset="0%" stop-color="#dceff8"/>
                <stop offset="55%" stop-color="#edf5f7"/>
                <stop offset="100%" stop-color="#f8f4ed"/>

            </linearGradient>
        </defs>

        <path
            d="M0,65
               C180,115 330,125 500,95
               C690,60 800,20 990,55
               C1160,85 1300,105 1440,45
               L1440,180
               L0,180 Z"
            fill="url(#weddingWaveGradient)"/>

        <path
            d="M0,65
               C180,115 330,125 500,95
               C690,60 800,20 990,55
               C1160,85 1300,105 1440,45"
            fill="none"
            stroke="#a9d5e5"
            stroke-width="2"
            opacity=".7"/>

    </svg>
</div>



        <!-- GALERI FOTO -->
        <section class="section gallery-section">

            <p class="eyebrow">OUR MOMENTS</p>

            <h2 class="section-title">Wedding Gallery</h2>

            <p class="section-copy">
                Beberapa momen perjalanan kisah kami.
            </p>

           
<div class="gallery-grid">

    <img src="{{ asset('images/barengan1.jpeg') }}" alt="Foto Bersama 1">

    <img src="{{ asset('images/barengan2.jpeg') }}" alt="Foto Bersama 2">

    <img src="{{ asset('images/barengan4.jpeg') }}" alt="Foto Bersama 4">

    <img src="{{ asset('images/barengan5.jpeg') }}" alt="Foto Bersama 5">

    <img src="{{ asset('images/barengan6.jpeg') }}" alt="Foto Bersama 6">

    <img src="{{ asset('images/barengan7.jpeg') }}" alt="Foto Bersama 7">

</div>


        </section>


<!-- WEDDING GIFT -->
<section class="section gift-section" id="gift">
    <h2 class="section-title">Wedding Gift</h2>

    <p class="section-copy">
        Doa restu Anda merupakan karunia yang sangat berarti bagi kami.
        Namun, jika memberi adalah ungkapan tanda kasih Anda,
        Anda dapat mengirimkan hadiah melalui rekening berikut.
    </p>

    <button type="button" class="gift-button" id="openGiftDetails"
            aria-expanded="false" aria-controls="giftDetails">
        <span>🎁</span> Kirim Gift
    </button>

    <div class="gift-details" id="giftDetails" hidden>
        <article class="gift-account-card">
            <div class="gift-bank-logo">mandiri</div>
            <p class="gift-account-bank">BANK MANDIRI</p>
            <p class="gift-account-name">Fitria Aulfia Husna</p>
            <p class="gift-account-number">1410022964795</p>
            <button type="button" class="gift-copy-button"
                    data-account="1410022964795">▢ Salin</button>
        </article>

        <article class="gift-account-card">
            <div class="gift-bank-logo">mandiri</div>
            <p class="gift-account-bank">BANK MANDIRI</p>
            <p class="gift-account-name">Umar Said</p>
            <p class="gift-account-number">1400020557220</p>
            <button type="button" class="gift-copy-button"
                    data-account="1400020557220">▢ Salin</button>
        </article>

        <!-- KARTU ALAMAT PENGIRIMAN HADIAH -->
        <article class="gift-address-card">
            <div class="gift-address-icon" aria-hidden="true">
                <i class="fas fa-gift"></i>
            </div>
            <p class="gift-address-name">Umar &amp; Ria</p>
            <p class="gift-address-text">
                Dsn. Gampengrejo Rt.03 Rw.07,
                Ds. Ngampel Kec. Papar Kediri
            </p>
            <button type="button" class="gift-address-copy-button"
                    data-account="Dsn. Gampengrejo Rt.03 Rw.07, Ds. Ngampel Kec. Papar Kediri">
                <i class="far fa-copy" aria-hidden="true"></i> Salin
            </button>
        </article>

        <div class="gift-confirmation">
            <p class="gift-confirmation-title">Konfirmasi Pengiriman</p>
            <p class="gift-confirmation-copy">
                Jika sudah melakukan transfer, silakan konfirmasi melalui WhatsApp.
            </p>
            <a class="gift-whatsapp-button"
               href="https://wa.me/6285546736321?text=Halo%2C%20saya%20ingin%20mengonfirmasi%20pengiriman%20Wedding%20Gift%20untuk%20pernikahan%20Umar%20%26%20Ria.%0ANama%20pengirim%3A%20"
               target="_blank" rel="noopener noreferrer">
                ☏ Klik WhatsApp
            </a>
        </div>

</div>
</section>


<!-- WEDDING WISHES -->
<section class="section wishes-section" id="wishes">

    <p class="eyebrow">SEND YOUR LOVE</p>

    <h2 class="section-title">Wedding Wishes</h2>

    <p class="section-copy">
        Kirimkan doa dan ucapan terbaik untuk kedua mempelai.
    </p>

    <!-- FORM UCAPAN -->
    <form class="wishes-form" id="wishesForm">

        <label for="wishName">Nama</label>
        <input
            type="text"
            id="wishName"
            name="name"
            placeholder="Nama Anda"
            maxlength="80"
            required
        >

        <label for="wishAttendance">
            Konfirmasi Kehadiran
        </label>

        <select
            id="wishAttendance"
            name="attendance"
            required
        >
            <option value="">Pilih konfirmasi</option>
            <option value="Hadir">Hadir</option>
            <option value="Tidak Hadir">Tidak Hadir</option>
        </select>

        <label for="wishMessage">Ucapan &amp; Doa</label>

        <textarea
            id="wishMessage"
            name="message"
            rows="4"
            placeholder="Tuliskan ucapan dan doa..."
            maxlength="1000"
            required
        ></textarea>

        <button type="submit">Kirim Ucapan</button>

        <p
            class="wishes-feedback"
            id="wishesFeedback"
            role="status"
            aria-live="polite"
        ></p>

    </form>

    <!-- DAFTAR UCAPAN TAMU -->
    <div class="wishes-list-wrap">

        <h3>Ucapan &amp; Doa</h3>

        <div class="wishes-list" id="wishesList">
            <p class="wishes-empty">
                Belum ada ucapan. Jadilah yang pertama memberikan doa!
            </p>
        </div>

    </div>

</section>

        <!-- PENUTUP -->
        <section class="closing-section">

            <!-- Background foto pengantin yang berganti otomatis -->
            <div class="closing-slideshow" aria-hidden="true">
                <img src="{{ asset('images/barengan7.jpeg') }}" class="closing-slide active" alt="">
                <img src="{{ asset('images/barengan6.jpeg') }}" class="closing-slide" alt="">
                <img src="{{ asset('images/barengan5.jpeg') }}" class="closing-slide" alt="">
                <img src="{{ asset('images/barengan4.jpeg') }}" class="closing-slide" alt="">
            </div>
            <div class="closing-photo-overlay" aria-hidden="true"></div>

            <div class="closing-content">
                <p class="eyebrow light">WITH LOVE</p>

                <h2>Umar <span>&</span> Ria</h2>

                <p>
                    Terima kasih atas doa, restu,
                    dan kehadiran Anda.
                </p>

                <p class="closing-date">
                    03 . 01 . 2027
                </p>
            </div>

        </section>

    </main>

    <!-- JAVASCRIPT COUNTDOWN -->
    <script>
        
// TANGGAL PERNIKAHAN
// 3 Januari 2027 pukul 08.00 WIB

const weddingDate = new Date(
    '2027-01-03T08:00:00+07:00'
).getTime();

function updateCountdown() {

    const now = new Date().getTime();

    const distance = weddingDate - now;

    const daysElement = document.getElementById('days');
    const hoursElement = document.getElementById('hours');
    const minutesElement = document.getElementById('minutes');
    const secondsElement = document.getElementById('seconds');

    if (distance <= 0) {

        daysElement.textContent = '00';
        hoursElement.textContent = '00';
        minutesElement.textContent = '00';
        secondsElement.textContent = '00';

        return;
    }

    // Menghitung hari
    const days = Math.floor(
        distance / (1000 * 60 * 60 * 24)
    );

    // Menghitung jam
    const hours = Math.floor(
        (distance % (1000 * 60 * 60 * 24))
        / (1000 * 60 * 60)
    );

    // Menghitung menit
    const minutes = Math.floor(
        (distance % (1000 * 60 * 60))
        / (1000 * 60)
    );

    // Menghitung detik
    const seconds = Math.floor(
        (distance % (1000 * 60))
        / 1000
    );

    daysElement.textContent = days;
    hoursElement.textContent = hours;
    minutesElement.textContent = minutes;
    secondsElement.textContent = seconds;
}

// Jalankan pertama kali
updateCountdown();

// Perbarui setiap satu detik
setInterval(updateCountdown, 1000);

    </script>


<script>

// BACKGROUND SLIDESHOW

const coverSlides = document.querySelectorAll('.cover-slide');

let currentSlide = 0;

function changeCoverSlide() {

    coverSlides[currentSlide].classList.remove('active');

    currentSlide++;

    if (currentSlide >= coverSlides.length) {
        currentSlide = 0;
    }

    coverSlides[currentSlide].classList.add('active');

}

// Ganti foto setiap 4 detik

setInterval(changeCoverSlide, 4000);

</script>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const openButton = document.getElementById('openInvitation');
    const welcomeSection = document.getElementById('welcome');

    // Kunci halaman saat pertama kali dibuka
    document.body.classList.add('cover-locked');

    // Pastikan posisi kembali ke paling atas
    window.scrollTo(0, 0);

    if (openButton && welcomeSection) {

        openButton.addEventListener('click', function (e) {

            e.preventDefault();

            // Buka kunci scroll
            document.body.classList.remove('cover-locked');

            // Arahkan ke halaman isi undangan
            setTimeout(function () {
                welcomeSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 100);

        });

    }

});
</script>

<script>
document.getElementById('saveDateBtn').addEventListener('click', function () {

    const event = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//Wedding Invitation//ID',
        'CALSCALE:GREGORIAN',
        'BEGIN:VEVENT',
        'UID:wedding-umar-ria-2027@example.com',
        'DTSTAMP:20261214T000000Z',
        'DTSTART;VALUE=DATE:20270103',
        'DTEND;VALUE=DATE:20270104',
        'SUMMARY:Pernikahan Ria & Umar',
        'DESCRIPTION:Save the Date - Pernikahan Ria & Umar',
        'END:VEVENT',
        'END:VCALENDAR'
    ].join('\r\n');

    const blob = new Blob([event], {
        type: 'text/calendar;charset=utf-8'
    });

    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');

    link.href = url;
    link.download = 'Wedding-Ria-Umar.ics';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    URL.revokeObjectURL(url);
});

</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const openGiftButton = document.getElementById('openGiftDetails');
    const giftDetails = document.getElementById('giftDetails');

    if (openGiftButton && giftDetails) {
        openGiftButton.addEventListener('click', function () {
            const shouldOpen = giftDetails.hidden;
            giftDetails.hidden = !shouldOpen;
            openGiftButton.setAttribute('aria-expanded', String(shouldOpen));

            if (shouldOpen) {
                setTimeout(function () {
                    giftDetails.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 100);
            }
        });
    }

    // Wedding Wishes berada di luar gift-details, tepat setelahnya.
    const wishesForm = document.getElementById('wishesForm');
    const wishesList = document.getElementById('wishesList');
    const wishesFeedback = document.getElementById('wishesFeedback');
    const wishesStorageKey = 'umarRiaWeddingWishes';

    function loadWeddingWishes() {
        if (!wishesList) return;

        let wishes = [];
        try {
            wishes = JSON.parse(localStorage.getItem(wishesStorageKey) || '[]');
        } catch (error) {
            wishes = [];
        }

        wishesList.replaceChildren();

        if (!wishes.length) {
            const empty = document.createElement('p');
            empty.className = 'wishes-empty';
            empty.textContent = 'Belum ada ucapan. Jadilah yang pertama memberikan doa!';
            wishesList.appendChild(empty);
            return;
        }

        wishes.slice().reverse().forEach(function (wish) {
            const item = document.createElement('article');
            item.className = 'wish-item';

            const name = document.createElement('h4');
            name.textContent = wish.name;

            const attendance = document.createElement('p');
            attendance.className = 'wish-attendance';
            attendance.textContent = 'Konfirmasi: ' + wish.attendance;

            const message = document.createElement('p');
            message.className = 'wish-message';
            message.textContent = wish.message;

            item.append(name, attendance, message);
            wishesList.appendChild(item);
        });
    }

    if (wishesForm) {
        loadWeddingWishes();

        wishesForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const name = document.getElementById('wishName').value.trim();
            const attendance = document.getElementById('wishAttendance').value;
            const message = document.getElementById('wishMessage').value.trim();

            if (!name || !attendance || !message) {
                wishesFeedback.textContent = 'Mohon lengkapi semua kolom.';
                return;
            }

            let wishes = [];
            try {
                wishes = JSON.parse(localStorage.getItem(wishesStorageKey) || '[]');
            } catch (error) {
                wishes = [];
            }

            wishes.push({
                name: name,
                attendance: attendance,
                message: message,
                createdAt: new Date().toISOString()
            });

            localStorage.setItem(wishesStorageKey, JSON.stringify(wishes));
            wishesForm.reset();
            wishesFeedback.textContent = 'Terima kasih! Ucapan Anda berhasil ditambahkan.';
            loadWeddingWishes();
        });
    }

    // Menu Wishes hanya mengarahkan ke section Wedding Wishes.
    // Tidak membuka atau mengubah tampilan detail Wedding Gift.
    const wishesNavLink = document.querySelector('.bottom-nav a[href="#wishes"]');
    if (wishesNavLink) {
        wishesNavLink.addEventListener('click', function (event) {
            event.preventDefault();
            const target = document.getElementById('wishes');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    document.querySelectorAll('.gift-copy-button, .gift-address-copy-button').forEach(function (button) {
        button.addEventListener('click', async function () {
            const number = button.getAttribute('data-account');
            const oldLabel = button.innerHTML;

            try {
                await navigator.clipboard.writeText(number);
                button.textContent = 'Berhasil Disalin';
            } catch (error) {
                const field = document.createElement('textarea');
                field.value = number;
                field.style.position = 'fixed';
                field.style.opacity = '0';
                document.body.appendChild(field);
                field.select();
                try {
                    document.execCommand('copy');
                    button.textContent = 'Berhasil Disalin';
                } catch (copyError) {
                    button.textContent = 'Gagal Menyalin';
                }
                document.body.removeChild(field);
            }

            setTimeout(function () {
                button.innerHTML = oldLabel;
            }, 1800);
        });
    });
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.closing-slideshow .closing-slide');
    if (slides.length < 2) return;

    let currentSlide = 0;
    window.setInterval(function () {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 4500);
});
</script>

<audio id="weddingAudio" loop preload="auto" autoplay playsinline>
    <source src="{{ asset('audio/wedding-background.mpeg') }}" type="audio/mpeg">
</audio>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const audio = document.getElementById('weddingAudio');
    const openInvitation = document.getElementById('openInvitation');
    if (!audio) return;

    // Coba putar saat halaman dibuka. Browser yang membatasi autoplay
    // akan mulai memutar setelah tamu menekan Open Invitation.
    audio.play().catch(function () {});

    if (openInvitation) {
        openInvitation.addEventListener('click', function () {
            audio.play().catch(function () {});
        });
    }
});
</script>

</body>
</html>

