@extends('layouts.app', ['title' => 'Data Akun Saya - fafakomputer.'])

{{-- [Indeks KAMI 7.11–7.14] Hak subjek data: lihat, ubah, hapus. --}}
@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Data Akun Saya</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Lihat, perbarui, atau hapus data pribadi Anda sesuai <a href="{{ route('privacy.policy') }}" class="font-semibold text-[#1D4ED8] underline">Kebijakan Privasi</a>.</p>
        </div>

        @if (session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 font-medium" role="alert">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ubah data --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-base font-bold text-[#0A1120] mb-4">Profil</h2>
            <form action="{{ route('account.update') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="acc_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input id="acc_name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                    <input type="text" value="{{ $user->username }}" disabled
                           class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-500">
                </div>
                <div>
                    <label for="acc_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input id="acc_email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>
                <div>
                    <label for="acc_wa" class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp</label>
                    <input id="acc_wa" type="text" name="phone_wa" value="{{ old('phone_wa', $user->phone_wa) }}" required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-2.5 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>
                <div class="sm:col-span-2 flex flex-wrap items-center gap-3 pt-1">
                    <button type="submit" class="bg-[#0A1120] hover:bg-black text-white font-semibold py-2.5 px-5 rounded-xl text-xs sm:text-sm cursor-pointer">Simpan Perubahan</button>
                    <a href="{{ route('account.password.edit') }}" class="text-xs font-semibold text-[#1D4ED8] hover:underline">Ganti password →</a>
                </div>
            </form>
            <dl class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                <div><dt class="text-slate-500">Tier</dt><dd class="font-semibold text-[#0A1120]">{{ $user->member_tier }}</dd></div>
                <div><dt class="text-slate-500">Stamp</dt><dd class="font-semibold text-[#0A1120]">{{ $user->service_stamp_count }}/5</dd></div>
                <div><dt class="text-slate-500">Terdaftar</dt><dd class="font-semibold text-[#0A1120]">{{ $user->created_at?->format('d/m/Y') }}</dd></div>
                <div><dt class="text-slate-500">Persetujuan privasi</dt><dd class="font-semibold text-[#0A1120]">{{ $user->privacy_consent_at?->format('d/m/Y H:i') ?? 'Belum tercatat' }}</dd></div>
            </dl>
        </section>

        {{-- Riwayat booking --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-base font-bold text-[#0A1120] mb-3">Riwayat Booking ({{ $bookings->count() }})</h2>
            @forelse ($bookings as $booking)
                <div class="flex items-center justify-between gap-3 py-2.5 border-b border-slate-100 last:border-0 text-xs">
                    <div class="min-w-0">
                        <p class="font-semibold text-[#0A1120]">{{ $booking->ticket_code }} • {{ $booking->laptop_brand_series }}</p>
                        <p class="text-slate-500 truncate">{{ $booking->bookingItems->pluck('item_name_snapshot')->implode(', ') ?: 'Diagnostik' }} • {{ $booking->created_at?->format('d/m/Y') }}</p>
                    </div>
                    <span class="shrink-0 text-[11px] font-semibold text-slate-600">{{ $booking->status }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada booking.</p>
            @endforelse
        </section>

        {{-- Hapus akun --}}
        @unless ($user->isStaff())
            <section class="bg-white rounded-3xl border border-rose-200 p-6 shadow-xs">
                <h2 class="text-base font-bold text-rose-700">Hapus Akun &amp; Data</h2>
                <p class="text-xs text-slate-600 mt-1 mb-4">
                    Akun, stamp &amp; voucher loyalti akan dihapus permanen. Data pribadi pada riwayat booking (nama, WA, alamat, keluhan, foto)
                    dianonimkan; data transaksi tanpa identitas tetap disimpan untuk laporan &amp; garansi. Tindakan ini tidak dapat dibatalkan.
                </p>
                <form action="{{ route('account.destroy') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end"
                      data-confirm-title="Hapus akun Anda?" data-confirm="Akun, stamp, dan voucher loyalti dihapus permanen, dan data pribadi pada riwayat booking dianonimkan. Tindakan ini tidak dapat dibatalkan." data-confirm-ok="Ya, hapus akun saya" data-confirm-variant="danger">
                    @csrf
                    @method('DELETE')
                    <div>
                        <label for="del_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                        <input id="del_password" type="password" name="current_password" required autocomplete="current-password"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-rose-400">
                    </div>
                    <div>
                        <label for="del_confirm" class="block text-xs font-semibold text-slate-700 mb-1.5">Ketik <strong>HAPUS</strong></label>
                        <input id="del_confirm" type="text" name="confirmation" required autocomplete="off"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-rose-400">
                    </div>
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2.5 px-5 rounded-xl text-xs sm:text-sm cursor-pointer">Hapus Akun Saya</button>
                </form>
            </section>
        @endunless
    </div>
@endsection
