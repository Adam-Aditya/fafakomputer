@extends('layouts.admin', ['title' => 'Kelola Staf - fafakomputer.'])

@section('content')
    <!-- Header -->
    <div class="mb-5 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Kelola Staf</h1>
            <p class="text-xs sm:text-sm text-[#64748B] mt-1">Akun admin &amp; teknisi. Setiap pegawai memakai akun dan aplikasi authenticator di HP-nya sendiri.</p>
        </div>
        <button type="button" data-click="openStaffModal"
                class="self-start sm:self-auto px-4 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs sm:text-sm font-semibold cursor-pointer">
            + Tambah Staf
        </button>
    </div>

    @if (session('temporary_password'))
        {{-- [Indeks KAMI 6.15] Ditampilkan satu kali (flash session), tidak disimpan dalam bentuk asli. --}}
        <div class="mb-5 rounded-2xl bg-amber-50 border border-amber-200 px-4 py-4 text-sm text-amber-900" role="alert">
            <p class="font-semibold">Data login sementara untuk {{ session('temporary_password.name') }}:</p>
            <div class="mt-2 flex flex-wrap gap-2 items-center">
                <span class="text-xs">Username</span>
                <code class="inline-block rounded-lg bg-white border border-amber-200 px-3 py-1.5 font-mono text-sm font-bold select-all">{{ session('temporary_password.username') }}</code>
                <span class="text-xs ml-2">Password</span>
                <code class="inline-block rounded-lg bg-white border border-amber-200 px-3 py-1.5 font-mono text-base font-bold tracking-wide select-all">{{ session('temporary_password.password') }}</code>
            </div>
            <p class="text-xs mt-2 text-amber-800">
                Serahkan langsung ke yang bersangkutan lewat kanal pribadi. Password ini <strong>hanya tampil sekali</strong>.
                Saat login pertama, ia wajib memindai QR 2FA di HP-nya sendiri lalu mengganti password.
            </p>
        </div>
    @endif

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 bg-slate-50/70 text-[11px] font-semibold uppercase tracking-wider text-[#64748B]">
                        <th class="py-3 px-3">Nama</th>
                        <th class="py-3 px-3">Role</th>
                        <th class="py-3 px-3">2FA</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($staff as $member)
                        @php
                            $isSelf = $member->is(auth()->user());
                            $inactive = $member->isDeactivated();
                        @endphp
                        <tr class="transition-colors {{ $inactive ? 'bg-slate-50/80 text-slate-400' : 'hover:bg-slate-50/60' }}">
                            <td class="py-3 px-3">
                                <div class="font-bold {{ $inactive ? 'text-slate-400' : 'text-[#0A1120]' }}">
                                    {{ $member->name }}
                                    @if ($isSelf)
                                        <span class="ml-1 text-[10px] font-semibold text-[#1D4ED8]">(akun Anda)</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-[#64748B]">{{ $member->username }} • {{ $member->email }}</div>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                @if ($isSelf || $inactive)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $member->role === 'admin' ? 'bg-blue-50 text-[#1D4ED8]' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $roles[$member->role] }}
                                    </span>
                                @else
                                    <form action="{{ route('admin.staff.role', $member) }}" method="POST" data-confirm-title="Ubah role {{ $member->name }}?" data-confirm="Hak akses staf ini langsung berubah sesuai role yang dipilih." data-confirm-ok="Ya, ubah role">
                                        @csrf
                                        @method('PUT')
                                        <select name="role" data-autosubmit aria-label="Role {{ $member->name }}"
                                                class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-semibold text-slate-800 focus:border-[#1D4ED8] outline-none">
                                            @foreach ($roles as $value => $label)
                                                <option value="{{ $value }}" @selected($member->role === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @endif
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                @if ($member->hasTwoFactorEnabled())
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-[#10B981]">Aktif</span>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700" title="Akan diminta memindai QR saat login berikutnya">Belum setup</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                @if ($inactive)
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-600">Nonaktif</span>
                                    <div class="text-[10px] mt-0.5">sejak {{ $member->deactivated_at->locale('id')->translatedFormat('d M Y') }}</div>
                                @else
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-[#10B981]">Aktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                @if ($isSelf)
                                    <a href="{{ route('account.password.edit') }}" class="text-[11px] font-semibold text-[#1D4ED8] hover:underline">Ganti password saya</a>
                                @elseif ($inactive)
                                    <form action="{{ route('admin.staff.activate', $member) }}" method="POST" class="inline" data-confirm-title="Aktifkan kembali {{ $member->name }}?" data-confirm="Staf ini bisa login lagi ke panel admin." data-confirm-ok="Ya, aktifkan">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[11px] font-semibold cursor-pointer">Aktifkan</button>
                                    </form>
                                @else
                                    <div class="inline-flex items-center gap-1.5">
                                        <form action="{{ route('admin.staff.reset-two-factor', $member) }}" method="POST" data-confirm-title="Reset 2FA {{ $member->name }}?" data-confirm="Authenticator lama tidak berlaku lagi. Ia harus memindai QR baru di HP-nya saat login berikutnya." data-confirm-ok="Ya, reset 2FA" data-confirm-variant="warning">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-[#0A1120] hover:text-white text-slate-700 text-[11px] font-semibold cursor-pointer">Reset 2FA</button>
                                        </form>
                                        <form action="{{ route('admin.staff.reset-password', $member) }}" method="POST" data-confirm-title="Reset password {{ $member->name }}?" data-confirm="Sesi yang sedang aktif langsung diputus dan password sementara ditampilkan satu kali." data-confirm-ok="Ya, reset password" data-confirm-variant="warning">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 text-[11px] font-semibold cursor-pointer">Reset PW</button>
                                        </form>
                                        <form action="{{ route('admin.staff.deactivate', $member) }}" method="POST" data-confirm-title="Nonaktifkan {{ $member->name }}?" data-confirm="Ia langsung ter-logout dan tidak bisa login lagi. Riwayatnya di audit log tetap tersimpan." data-confirm-ok="Ya, nonaktifkan" data-confirm-variant="danger">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-semibold cursor-pointer">Nonaktifkan</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-14 text-center text-sm text-[#64748B]">Belum ada akun staf</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Staf -->
    <div id="staffModal" class="fixed inset-0 z-50 {{ $errors->hasAny(['name', 'username', 'email', 'phone_wa', 'role', 'password']) ? 'flex' : 'hidden' }} items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xl w-full max-w-md my-8 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-[#0A1120] text-white">
                <div>
                    <h3 class="text-base font-bold">Tambah Staf</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Staf wajib mengganti password &amp; setup 2FA saat login pertama.</p>
                </div>
                <button type="button" data-click="closeStaffModal" class="text-slate-400 hover:text-white text-lg leading-none cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('admin.staff.store') }}" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label for="staff_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama lengkap</label>
                    <input type="text" id="staff_name" name="name" value="{{ old('name') }}" required maxlength="255"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>
                <div>
                    <label for="staff_username" class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                    <input type="text" id="staff_username" name="username" value="{{ old('username') }}" required minlength="3" maxlength="50" autocomplete="off"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>
                <div>
                    <label for="staff_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input type="email" id="staff_email" name="email" value="{{ old('email') }}" required maxlength="255"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>
                <div>
                    <label for="staff_phone" class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input type="text" id="staff_phone" name="phone_wa" value="{{ old('phone_wa') }}" maxlength="20" inputmode="tel"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>
                <div>
                    <label for="staff_role" class="block text-xs font-semibold text-slate-700 mb-1.5">Role</label>
                    <select id="staff_role" name="role" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-[#1D4ED8] outline-none">
                        <option value="technician" @selected(old('role', 'technician') === 'technician')>Teknisi: booking, progres servis, katalog</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin: semua fitur</option>
                    </select>
                </div>

                <div>
                    <label for="staff_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input type="password" id="staff_password" name="password" autocomplete="new-password" maxlength="255"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                    <p class="text-[11px] text-slate-500 mt-1">{{ \App\Support\Security\PasswordPolicy::hint() }} Kosongkan agar sistem membuat password acak.</p>
                    @error('password')
                        <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="staff_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi password</label>
                    <input type="password" id="staff_password_confirmation" name="password_confirmation" autocomplete="new-password" maxlength="255"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2 text-sm focus:bg-white focus:border-[#1D4ED8] outline-none">
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" data-click="closeStaffModal" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#1D4ED8] hover:bg-[#1E40AF] text-white text-xs font-semibold cursor-pointer">Buat Akun</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script nonce="{{ Vite::cspNonce() }}">
    const staffModal = document.getElementById('staffModal');

    function openStaffModal() {
        staffModal.classList.remove('hidden');
        staffModal.classList.add('flex');
        document.getElementById('staff_name').focus();
    }

    function closeStaffModal() {
        staffModal.classList.add('hidden');
        staffModal.classList.remove('flex');
    }
</script>
@endpush
