{{-- [Indeks KAMI 5.14 / 7.10] Persetujuan pemrosesan data pribadi (UU No. 27/2022 tentang PDP). --}}
<div class="rounded-2xl border {{ $errors->has('privacy_consent') ? 'border-rose-300 bg-rose-50/60' : 'border-slate-200 bg-slate-50/70' }} px-4 py-3">
    <label class="flex items-start gap-2.5 text-[11px] sm:text-xs text-slate-700 leading-relaxed cursor-pointer">
        <input type="checkbox" name="privacy_consent" value="1" required @checked(old('privacy_consent'))
               class="mt-0.5 rounded border-slate-300 text-[#1D4ED8] focus:ring-[#1D4ED8] shrink-0">
        <span>
            Saya menyetujui fafakomputer memproses data pribadi saya ({{ $dataList ?? 'nama, nomor WhatsApp, dan alamat' }})
            untuk {{ $purpose ?? 'keperluan layanan servis' }} sesuai
            <a href="{{ route('privacy.policy') }}" target="_blank" rel="noopener" class="font-semibold text-[#1D4ED8] underline">Kebijakan Privasi</a>.
        </span>
    </label>
    @error('privacy_consent')
        <p class="text-[11px] text-rose-600 font-medium mt-1.5 pl-6">{{ $message }}</p>
    @enderror
</div>
