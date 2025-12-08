@extends('layouts.app')

{{-- Font Poppins & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
    /* VARS */
    :root {
        --theme-primary: #198754;
        --theme-dark: #105c36;
        --theme-light: #e6ffe6;
        --bg-soft: #f7fcf8;
    }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-soft);
    }

    /* HEADER CARD STYLE */
    .header-card {
        background: #ffffff;
        border-radius: 25px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
        padding: 40px;
    }
    .header-deco {
        position: absolute;
        right: -20px;
        top: -30px;
        font-size: 12rem;
        color: var(--theme-primary);
        opacity: 0.05;
        transform: rotate(15deg);
    }

    /* INFO CARD */
    .info-box {
        background: white;
        border-radius: 25px;
        padding: 30px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.02);
        display: block;
        text-decoration: none;
    }
    .info-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(25, 135, 84, 0.15);
        border-bottom: 5px solid var(--theme-primary);
    }
    .icon-wrapper {
        width: 70px;
        height: 70px;
        background: var(--theme-light);
        color: var(--theme-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 1.8rem;
        transition: 0.3s;
    }
    .info-box:hover .icon-wrapper {
        background: var(--theme-primary);
        color: white;
    }

    /* FORM CARD */
    .form-card {
        background: white;
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: none;
        height: 100%;
    }

    /* INPUT FIELDS */
    .form-control {
        border-radius: 15px;
        padding: 15px 20px;
        border: 1px solid #eee;
        background-color: #fcfcfc;
        margin-bottom: 20px;
        transition: all 0.3s;
    }
    .form-control:focus {
        border-color: var(--theme-primary);
        box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
        background-color: white;
    }
    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 10px;
    }

    /* BUTTON */
    .btn-wa-send {
        background-color: #25D366;
        color: white;
        font-weight: 700;
        padding: 15px 40px;
        border-radius: 50px;
        border: none;
        transition: all 0.3s;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 1.1rem;
        box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
    }
    .btn-wa-send:hover {
        background-color: #1ebe57;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(37, 211, 102, 0.4);
        color: white;
    }

    /* MAP */
    .map-container {
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
        min-height: 400px;
        width: 100%;
        border: 5px solid white;
    }
</style>

@section('content')

<div class="container my-5">

    {{-- 1. HEADER SECTION --}}
    <div class="card header-card mb-5">
        <i class="fas fa-headset header-deco"></i>

        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-8">
                <h1 class="fw-bold text-dark mb-2" style="font-weight: 900; font-size: 2.5rem;">
                    Hubungi <span class="text-success">Kami</span>
                </h1>
                <p class="text-muted mb-0 fs-5">
                    Punya pertanyaan seputar bibit, perawatan, atau pesanan? Tim ahli kami siap membantu Anda.
                </p>
            </div>
        </div>
    </div>

    {{-- 2. INFO CARDS --}}
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="info-box">
                <div class="icon-wrapper">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h5 class="fw-bold text-dark">Lokasi Kebun</h5>
                <p class="text-muted small mb-0">
                    Jln. Masjid Hidayatulloh RT 03 RW 06 Dusun Ngrawan Desa Tempursari Kec. Tempursari, Kab. Lumajang
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <a href="https://wa.me/6281216410012" target="_blank" class="info-box">
                <div class="icon-wrapper">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h5 class="fw-bold text-dark">Layanan Pelanggan</h5>
                <p class="text-muted small mb-0">
                    +62 812 1641 0012 (WhatsApp)<br>
                    <span class="text-success fw-bold">Klik untuk Chat</span>
                </p>
            </a>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <div class="icon-wrapper">
                    <i class="fas fa-envelope"></i>
                </div>
                <h5 class="fw-bold text-dark">Email </h5>
                <p class="text-muted small mb-0">
                    sunarsokht@gmail.com
                </p>
            </div>
        </div>
    </div>

    {{-- 3. FORM & MAP SECTION --}}
    <div class="row g-5">

        {{-- FORMULIR --}}
        <div class="col-lg-6">
            <div class="form-card">
                <h3 class="fw-bold text-dark mb-4">Kirim Pesan via WhatsApp</h3>

                {{-- Input ID untuk JavaScript --}}
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" id="waName" class="form-control" placeholder="Nama Anda">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email (Opsional)</label>
                        <input type="email" id="waEmail" class="form-control" placeholder="email@anda.com">
                    </div>
                </div>

                <label class="form-label">Subjek</label>
                <input type="text" id="waSubject" class="form-control" placeholder="Topik pertanyaan...">

                <label class="form-label">Pesan</label>
                <textarea id="waMessage" class="form-control" rows="5" placeholder="Tulis pesan atau pertanyaan Anda di sini..."></textarea>

                {{-- Tombol Trigger JS --}}
                <button type="button" onclick="sendToWhatsapp()" class="btn-wa-send mt-2">
                    <i class="fab fa-whatsapp fa-lg"></i> Kirim ke WhatsApp
                </button>
            </div>
        </div>

        {{-- PETA --}}
        <div class="col-lg-6">
            <div class="map-container">
                {{-- Google Maps Embed (Lokasi Malang) --}}
                <iframe
                    src= "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d359.8919971777649!2d112.981369591145!3d-8.28384650144532!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd612c1924415a7%3A0x3bbf91e0e0d491a9!2sMasjid%20Hidayatulah%20Langkapan!5e0!3m2!1sid!2sid!4v1764219681560!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            {{-- Social Media Links (Bawah Peta) --}}
            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="https://wa.me/6281216410012" target="_blank" class="btn btn-outline-success rounded-circle shadow-sm" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-whatsapp fs-4"></i>
                </a>
                <a href="#" class="btn btn-outline-success rounded-circle shadow-sm" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-instagram fs-4"></i>
                </a>
                <a href="#" class="btn btn-outline-success rounded-circle shadow-sm" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <i class="fab fa-facebook-f fs-4"></i>
                </a>
            </div>
        </div>

    </div>

</div>

{{-- SCRIPT PERBAIKAN UNTUK WHATSAPP --}}
<script>
    function sendToWhatsapp() {
        // 1. Ambil nilai dari input
        var name = document.getElementById('waName').value;
        var email = document.getElementById('waEmail').value;
        var subject = document.getElementById('waSubject').value;
        var message = document.getElementById('waMessage').value;

        // 2. Validasi sederhana
        if(name == "" || message == "") {
            alert("Harap isi Nama dan Pesan terlebih dahulu.");
            return;
        }

        // 3. Nomor WA Admin (Tanpa + atau 0 di depan, gunakan 62)
        var phoneNumber = "6281216410012";

        // 4. Format Pesan
        // \n digunakan untuk baris baru di dalam variabel string JavaScript
        var fullMessage = "Halo Admin AgroSeed, saya ingin bertanya.\n\n" +
                          "*Nama:* " + name + "\n" +
                          "*Email:* " + (email ? email : '-') + "\n" +
                          "*Topik:* " + (subject ? subject : '-') + "\n\n" +
                          "*Pesan:* \n" + message;

        // 5. Encode URI Component (PENTING: Agar spasi dan enter terbaca di URL)
        var encodedMessage = encodeURIComponent(fullMessage);

        // 6. Buka Link WhatsApp
        var url = "https://wa.me/" + phoneNumber + "?text=" + encodedMessage;

        window.open(url, '_blank');
    }
</script>

@endsection
