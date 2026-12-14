@extends('layouts.admin', ['title' => 'Member & Loyalty 5x - fafakomputer.'])

@section('content')
    <!-- Header -->
    <div class="mb-5">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Member &amp; Loyalty 5x</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">Daftar member terdaftar pada program 5x Servis Gratis 1x Perawatan Deep Clean.</p>
    </div>

    @if (session('temporary_password'))
        {{-- [Indeks KAMI 6.15] Ditampilkan satu kali (flash session), tidak disimpan dalam bentuk asli. --}}
        <div class="mb-5 rounded-2xl bg-amber-50 border border-amber-200 px-4 py-4 text-sm text-amber-900" role="alert">
            <p class="font-semibold">Password sementara untuk {{ session('temporary_password.name') }}:</p>
            <p class="mt-2"><code class="inline-block rounded-lg bg-white border border-amber-200 px-3 py-1.5 font-mono text-base font-bold tracking-wide select-all">{{ session('temporary_password.password') }}</code></p>
            <p class="text-xs mt-2 text-amber-800">Kirimkan langsung ke member lewat kanal pribadi (WhatsApp). Password ini <strong>hanya tampil sekali</strong> dan member wajib menggantinya saat login berikutnya.</p>
        </div>
    @endif

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs mb-5">
        <form action="{{ route('admin.members.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama member, email, atau nomor WA..."
                   class="flex-1 rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-xs sm:text-sm text-slate-900 focus:bg-white focus:border-[#1D4ED8] outline-none">
            <select name="tier" class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs sm:text-sm text-slate-800 focus:border-[#1D4ED8] outline-none">
                <option value="all" @selected(request('tier', 'all') === 'all')>Semua Tier</option>
                <option value="Basic Tier" @selected(request('tier') === 'Basic Tier')>Basic Tier</option>
                <option value="Pro Gamer" @selected(request('tier') === 'Pro Gamer')>Pro Gamer</option>
                <option value="Workstation" @selected(request('tier') === 'Workstation')>Workstation</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#0A1120] hover:bg-black text-white text-xs font-semibold cursor-pointer">Cari</button>
                @if (request()->filled('q') || (request()->filled('tier') && request('tier') !== 'all'))
                    <a href="{{ route('admin.members.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Nama Member</th>
                        <th class="py-3 px-3">No. WA</th>
                        <th class="py-3 px-3">Stamp</th>
                        <th class="py-3 px-3">Voucher</th>
                        <th class="py-3 px-3">Servis</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($members as $index => $member)
                        @php
                            $stamps = (int) $member->service_stamp_count;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="py-3 px-3 font-semibold text-slate-500">{{ $members->firstItem() + $index }}</td>
                            <td class="py-3 px-3">
                                <div class="font-bold text-[#0A1120]">{{ $member->name }}</div>
                                <div class="text-[11px] text-[#64748B]">{{ $member->member_tier }} • {{ $member->email }}</div>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap font-medium text-slate-700">
                                {{ $member->phone_wa ?? '-' }}
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center gap-1">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <span class="w-2 h-2 rounded-full {{ $i <= $stamps ? ($stamps >= 5 ? 'bg-[#10B981]' : 'bg-[#1D4ED8]') : 'bg-slate-200' }}"></span>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-bold {{ $stamps >= 5 ? 'text-[#10B981]' : 'text-[#0A1120]' }}">
                                        {{ $stamps }}/5
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                @if ($member->free_service_voucher > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-[#10B981]">
                                        {{ $member->free_service_voucher }} Free
                                    </span>
                                @else
                                    <span class="text-xs text-[#64748B]">0</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap font-bold text-[#0A1120]">
                                {{ $member->bookings_count }}x
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            data-click="openLoyaltyLogsModal" data-args="[{{ (int) $member->id }}]"
                                            class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#0A1120] hover:text-white text-slate-700 text-[11px] font-semibold transition-all cursor-pointer">
                                        Riwayat
                                    </button>
                                    <form action="{{ route('admin.members.reset-password', $member) }}" method="POST" data-confirm-title="Reset password {{ $member->name }}?" data-confirm="Password acak baru akan ditampilkan satu kali. Member wajib menggantinya saat login berikutnya." data-confirm-ok="Ya, reset" data-confirm-variant="warning">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-semibold transition-all cursor-pointer">
                                            Reset PW
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.members.destroy', $member) }}" method="POST" data-confirm-title="Hapus member {{ $member->name }}?" data-confirm="Akun member beserta stamp dan vouchernya akan dihapus permanen." data-confirm-ok="Ya, hapus" data-confirm-variant="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-semibold transition-all cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-14 text-center text-sm text-[#64748B]">
                                Belum ada member terdaftar
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $members->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Riwayat Loyalty Logs -->
    <div id="loyaltyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-xl my-8 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-[#0A1120] text-white">
                <div>
                    <h3 class="text-base font-bold">Riwayat Loyalty Stamp</h3>
                    <p id="lm_member_info" class="text-xs text-slate-400 mt-0.5"></p>
                </div>
                <button type="button" data-click="closeLoyaltyModal" class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer">&times;</button>
            </div>

            <div class="p-6 max-h-[65vh] overflow-y-auto">
                <div id="lm_loading" class="py-8 text-center text-xs text-[#64748B]">Memuat riwayat...</div>
                <div id="lm_empty" class="hidden py-8 text-center text-xs text-[#64748B]">Belum ada mutasi loyalty stamp untuk member ini.</div>
                <div id="lm_list" class="space-y-3"></div>
            </div>

            <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                <button type="button" data-click="closeLoyaltyModal" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700 cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script nonce="{{ Vite::cspNonce() }}">
    const loyaltyModal = document.getElementById('loyaltyModal');

    async function openLoyaltyLogsModal(userId) {
        document.getElementById('lm_loading').classList.remove('hidden');
        document.getElementById('lm_empty').classList.add('hidden');
        document.getElementById('lm_list').innerHTML = '';
        document.getElementById('lm_member_info').textContent = '';

        loyaltyModal.classList.remove('hidden');
        loyaltyModal.classList.add('flex');

        try {
            const res = await fetch(`/admin/members/${userId}/logs`);
            const data = await res.json();

            document.getElementById('lm_member_info').textContent =
                `${data.member.name} (${data.member.member_tier}) • Stamp: ${data.member.service_stamp_count}/5 • Voucher: ${data.member.free_service_voucher}`;

            document.getElementById('lm_loading').classList.add('hidden');

            if (!data.logs.length) {
                document.getElementById('lm_empty').classList.remove('hidden');
                return;
            }

            const list = document.getElementById('lm_list');
            data.logs.forEach(log => {
                const isPositive = log.stamps_delta > 0;
                const badgeClass = isPositive ? 'bg-emerald-50 text-[#10B981]' : 'bg-blue-50 text-[#1D4ED8]';
                const deltaText = isPositive ? `+${log.stamps_delta}` : `${log.stamps_delta}`;

                // [Indeks KAMI 6.26] Data dari server dimasukkan lewat textContent, bukan HTML.
                const row = document.createElement('div');
                row.className = 'flex items-start justify-between gap-4 p-3.5 rounded-2xl border border-slate-200/80 bg-slate-50/50';

                const info = document.createElement('div');
                const desc = document.createElement('p');
                desc.className = 'text-xs font-semibold text-[#0A1120]';
                desc.textContent = log.description ?? '';
                const time = document.createElement('p');
                time.className = 'text-[11px] text-[#64748B] mt-0.5';
                time.textContent = log.created_at ?? '-';
                info.append(desc, time);

                const badge = document.createElement('span');
                badge.className = `px-2.5 py-1 rounded-full text-xs font-bold shrink-0 ${badgeClass}`;
                badge.textContent = `${deltaText} Stamp`;

                row.append(info, badge);
                list.appendChild(row);
            });
        } catch (err) {
            document.getElementById('lm_loading').textContent = 'Gagal memuat riwayat.';
        }
    }

    function closeLoyaltyModal() {
        loyaltyModal.classList.add('hidden');
        loyaltyModal.classList.remove('flex');
    }
</script>
@endpush
