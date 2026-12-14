@extends('layouts.app', ['title' => 'Kebijakan Privasi - fafakomputer.'])

{{-- [Indeks KAMI 5.14 / 7.10–7.15] Pemberitahuan pemrosesan data pribadi sesuai UU No. 27 Tahun 2022 (PDP). --}}
@section('content')
    @php
        $version = config('security.privacy.policy_version');
        $retention = config('security.privacy.booking_retention_months');
        $wa = config('security.privacy.contact_whatsapp');
        $email = config('security.privacy.contact_email');
    @endphp

    <article class="max-w-3xl mx-auto bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-10 shadow-xs text-sm text-slate-700 leading-relaxed">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Kebijakan Privasi</h1>
        <p class="text-xs text-slate-500 mt-1">Versi {{ $version }} • Berlaku untuk layanan booking servis, katalog, dan akun member fafakomputer.</p>

        <h2 class="text-base font-bold text-[#0A1120] mt-8 mb-2">1. Data pribadi yang kami kumpulkan</h2>
        <ul class="list-disc pl-5 space-y-1">
            <li><strong>Booking servis &amp; pesanan katalog:</strong> nama, nomor WhatsApp, alamat penjemputan/pengiriman (jika memilih kurir), merek/seri laptop, keluhan, catatan, dan foto dokumentasi unit (before-after).</li>
            <li><strong>Akun member:</strong> nama, username, email, nomor WhatsApp, password (disimpan dalam bentuk hash, tidak dapat dibaca siapa pun), dan riwayat stamp loyalti.</li>
            <li><strong>Data teknis keamanan:</strong> alamat IP, jenis peramban, dan waktu akses saat login/logout atau aktivitas admin (audit log).</li>
            <li><strong>Lokasi (opsional):</strong> hanya jika Anda menekan tombol deteksi lokasi pada form penjemputan; koordinat dipakai untuk mengisi alamat dan tidak disimpan terpisah.</li>
        </ul>

        <h2 class="text-base font-bold text-[#0A1120] mt-6 mb-2">2. Tujuan &amp; dasar pemrosesan</h2>
        <ul class="list-disc pl-5 space-y-1">
            <li>Menjalankan layanan yang Anda minta: penjadwalan, penjemputan, pengerjaan, tracking, dan konfirmasi pembayaran (dasar: persetujuan dan pelaksanaan perjanjian).</li>
            <li>Program loyalti member (dasar: persetujuan saat mendaftar).</li>
            <li>Keamanan sistem dan pencegahan penyalahgunaan, termasuk pembatasan percobaan login dan audit log (dasar: kepentingan yang sah).</li>
        </ul>
        <p class="mt-2">Kami tidak menjual data pribadi dan tidak memakainya untuk iklan.</p>

        <h2 class="text-base font-bold text-[#0A1120] mt-6 mb-2">3. Pihak yang ikut memproses data</h2>
        <ul class="list-disc pl-5 space-y-1">
            <li><strong>Vercel</strong> (hosting aplikasi) dan <strong>Supabase</strong> (basis data) sebagai penyedia infrastruktur.</li>
            <li><strong>WhatsApp</strong>, saat Anda memilih mengirim konfirmasi booking/pesanan melalui WhatsApp.</li>
            <li><strong>Google Fonts</strong> (memuat huruf tampilan; menerima alamat IP peramban Anda) dan <strong>OpenStreetMap Nominatim</strong> (hanya bila fitur deteksi lokasi digunakan).</li>
        </ul>

        <h2 class="text-base font-bold text-[#0A1120] mt-6 mb-2">4. Penyimpanan &amp; retensi</h2>
        <p>Data pribadi pada booking/pesanan (nama, nomor WhatsApp, alamat, keluhan, catatan, dan foto) dianonimkan secara otomatis setelah <strong>{{ $retention }} bulan</strong> tanpa aktivitas pada booking tersebut (umumnya dihitung sejak selesai atau dibatalkan). Data transaksi tanpa identitas (kode tiket, layanan, nilai, tanggal) tetap disimpan untuk keperluan laporan dan garansi. Akun member disimpan sampai Anda menghapusnya. Catatan keamanan (audit log: waktu, IP, aktivitas login/admin) disimpan paling lama {{ config('security.privacy.audit_log_retention_months') }} bulan.</p>

        <h2 class="text-base font-bold text-[#0A1120] mt-6 mb-2">5. Hak Anda sebagai subjek data</h2>
        <ul class="list-disc pl-5 space-y-1">
            <li><strong>Mengakses</strong> data akun dan riwayat booking Anda melalui halaman <em>Data Akun Saya</em>, serta <strong>meminta salinan</strong> data tersebut melalui kontak di bawah.</li>
            <li><strong>Memperbaiki</strong> nama, email, dan nomor WhatsApp akun Anda.</li>
            <li><strong>Menghapus akun</strong> beserta data pribadi pada riwayat booking Anda.</li>
            <li><strong>Menarik persetujuan</strong> kapan saja dengan menghapus akun atau menghubungi kami. Untuk booking tanpa akun, ajukan permintaan melalui kontak di bawah dengan menyebutkan kode tiket.</li>
        </ul>

        <h2 class="text-base font-bold text-[#0A1120] mt-6 mb-2">6. Keamanan</h2>
        <p>Kami menerapkan koneksi HTTPS, enkripsi sesi, hash password, verifikasi dua langkah untuk akun admin, pembatasan percobaan login, penyamaran data pada halaman tracking publik, audit log, dan pencadangan basis data terenkripsi. Bila terjadi kegagalan pelindungan data pribadi, kami akan memberitahukannya sesuai ketentuan UU PDP.</p>

        <h2 class="text-base font-bold text-[#0A1120] mt-6 mb-2">7. Kontak</h2>
        <p>Pertanyaan atau permintaan terkait data pribadi: WhatsApp <a class="font-semibold text-[#1D4ED8] underline" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener noreferrer">+{{ $wa }}</a> atau email <a class="font-semibold text-[#1D4ED8] underline" href="mailto:{{ $email }}">{{ $email }}</a>. Kami menanggapi paling lambat 3 x 24 jam kerja.</p>
    </article>
@endsection
