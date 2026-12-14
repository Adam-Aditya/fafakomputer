@extends('layouts.admin', ['title' => 'Audit Log - fafakomputer.'])

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0A1120]">Audit Log</h1>
        <p class="text-xs sm:text-sm text-[#64748B] mt-1">Jejak aktivitas keamanan: login, logout, lockout, serta perubahan data oleh admin &amp; teknisi. Catatan bersifat read-only.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs mb-6">
        <form action="{{ route('admin.audit-logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
            <div>
                <label for="f_event" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Aktivitas</label>
                <select id="f_event" name="event" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm bg-white outline-none focus:border-[#1D4ED8]">
                    <option value="">Semua</option>
                    @foreach ($eventLabels as $key => $label)
                        <option value="{{ $key }}" @selected(request('event') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="f_role" class="block text-xs font-semibold text-slate-700 mb-1.5">Pelaku</label>
                <select id="f_role" name="role" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm bg-white outline-none focus:border-[#1D4ED8]">
                    <option value="">Semua</option>
                    <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                    <option value="technician" @selected(request('role') === 'technician')>Teknisi</option>
                    <option value="customer" @selected(request('role') === 'customer')>Member</option>
                    <option value="guest" @selected(request('role') === 'guest')>Tanpa login</option>
                </select>
            </div>
            <div>
                <label for="f_q" class="block text-xs font-semibold text-slate-700 mb-1.5">Cari</label>
                <input id="f_q" type="text" name="q" value="{{ request('q') }}" placeholder="username / deskripsi / objek"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm outline-none focus:border-[#1D4ED8]">
            </div>
            <div>
                <label for="f_ip" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat IP</label>
                <input id="f_ip" type="text" name="ip" value="{{ request('ip') }}" placeholder="mis. 203.0.113.7"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm outline-none focus:border-[#1D4ED8]">
            </div>
            <div>
                <label for="f_from" class="block text-xs font-semibold text-slate-700 mb-1.5">Dari</label>
                <input id="f_from" type="date" name="from_date" value="{{ request('from_date') }}"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm outline-none focus:border-[#1D4ED8]">
            </div>
            <div>
                <label for="f_to" class="block text-xs font-semibold text-slate-700 mb-1.5">Sampai</label>
                <input id="f_to" type="date" name="to_date" value="{{ request('to_date') }}"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs sm:text-sm outline-none focus:border-[#1D4ED8]">
            </div>
            <div class="sm:col-span-2 lg:col-span-6 flex items-center gap-3">
                <button type="submit" class="bg-[#0A1120] hover:bg-black text-white font-semibold py-2.5 px-5 rounded-xl text-xs sm:text-sm cursor-pointer">Terapkan Filter</button>
                @if (request()->query())
                    <a href="{{ route('admin.audit-logs.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
                @endif
                <span class="ml-auto text-xs text-slate-500">{{ number_format($logs->total(), 0, ',', '.') }} catatan</span>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-3 px-4 whitespace-nowrap">Waktu</th>
                        <th class="py-3 px-4">Aktivitas</th>
                        <th class="py-3 px-4">Pelaku</th>
                        <th class="py-3 px-4">Objek</th>
                        <th class="py-3 px-4">Deskripsi &amp; Perubahan</th>
                        <th class="py-3 px-4 whitespace-nowrap">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        @php
                            $badge = match (true) {
                                in_array($log->event, ['login_failed', 'lockout', 'deleted', 'account_deleted'], true) => 'bg-rose-50 text-rose-600',
                                in_array($log->event, ['login_success', 'logout'], true) => 'bg-slate-100 text-slate-600',
                                $log->event === 'created' => 'bg-emerald-50 text-[#10B981]',
                                default => 'bg-blue-50 text-[#1D4ED8]',
                            };
                        @endphp
                        <tr class="align-top">
                            <td class="py-3 px-4 whitespace-nowrap text-slate-600">{{ $log->created_at?->timezone(config('app.timezone'))->format('d/m/Y H:i:s') }}</td>
                            <td class="py-3 px-4 whitespace-nowrap"><span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badge }}">{{ $eventLabels[$log->event] ?? $log->event }}</span></td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                <div class="font-semibold text-[#0A1120]">{{ $log->user_name ?? '—' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $log->user_role ?? 'tanpa login' }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap text-slate-600">{{ $log->auditable_type ? $log->auditable_type.' #'.$log->auditable_id : '—' }}</td>
                            <td class="py-3 px-4 text-slate-700 max-w-md">
                                <div>{{ $log->description }}</div>
                                @if ($log->old_values || $log->new_values)
                                    <details class="mt-1.5">
                                        <summary class="cursor-pointer text-[11px] font-semibold text-[#1D4ED8]">Lihat perubahan</summary>
                                        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                            <pre class="text-[10px] bg-rose-50/60 border border-rose-100 rounded-lg p-2 overflow-x-auto whitespace-pre-wrap break-all">{{ $log->old_values ? json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '—' }}</pre>
                                            <pre class="text-[10px] bg-emerald-50/60 border border-emerald-100 rounded-lg p-2 overflow-x-auto whitespace-pre-wrap break-all">{{ $log->new_values ? json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '—' }}</pre>
                                        </div>
                                    </details>
                                @endif
                                <div class="text-[10px] text-slate-400 mt-1">{{ $log->method }} {{ $log->path }}</div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap font-mono text-[11px] text-slate-600">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-500">Belum ada catatan audit yang sesuai filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $logs->links() }}</div>
    </div>
@endsection
