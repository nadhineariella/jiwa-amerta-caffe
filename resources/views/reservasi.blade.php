@extends('layouts.app')

@section('title', 'Reservasi - Bakery Cafe')

@section('content')
<section class="bg-[#F4EADB] py-16">
    <div class="mx-auto max-w-5xl px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-[36px] bg-white p-10 shadow-soft shadow-[#84704D1A]">
                <p class="text-sm uppercase tracking-[0.35em] text-[#8A7E69]">Reserve Your Table</p>
                <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23]">Nikmati pengalaman cafe yang nyaman dengan reservasi terlebih dahulu.</h1>
                <p class="mt-5 text-base leading-8 text-[#5D554B]">Isi data reservasi Anda dan dapatkan pengalaman coffee shop premium dengan layanan personal.</p>

                <div class="mt-10 rounded-[32px] bg-[#F5E9D8] p-6 text-sm text-[#5F5343] shadow-sm">
                    <p class="font-semibold text-[#3D362D]">Informasi penting</p>
                    <ul class="mt-4 space-y-3 list-disc pl-5">
                        <li>Reservasi dikenakan DP sebesar 50% dari total pesanan.</li>
                        <li>Pembatalan reservasi akan menghanguskan DP yang telah dibayarkan.</li>
                        <li>Harap datang tepat waktu sesuai jadwal reservasi.</li>
                    </ul>
                </div>

                <div class="mt-10 grid gap-4 rounded-[30px] border border-[#E6D7BE] bg-[#FFF9F2] p-6">
                    <div class="flex items-center justify-between text-sm text-[#5D5243]">
                        <span>Total</span>
                        <span class="font-semibold text-[#2E2A23]">Rp 200.000</span>
                    </div>
                    <div class="flex items-center justify-between text-sm text-[#5D5243]">
                        <span>DP (50%)</span>
                        <span class="font-semibold text-[#2E2A23]">Rp 100.000</span>
                    </div>
                </div>

                @auth
                    <div class="mt-8 rounded-[28px] border border-[#DDD1BF] bg-[#FCF6ED] p-5 text-sm text-[#5B4F3F]">
                        <p class="font-semibold text-[#3B352E]">Priority Booking for Members</p>
                        <p class="mt-2">Sebagai anggota, Anda mendapatkan prioritas reservasi dan layanan lebih cepat.</p>
                    </div>
                @endauth
            </div>

            <div class="rounded-[36px] bg-white p-10 shadow-soft shadow-[#84704D1A]">
                @if (session('success'))
                    <div class="mb-6 rounded-3xl border border-[#D8C4AB] bg-[#FEF8EE] p-5 text-sm text-[#4C4135]">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('reservasi.store') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-[#4D453D]">Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', auth()->user()->name ?? '') }}" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                        @error('nama')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#4D453D]">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                        @error('tanggal')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#4D453D]">Jumlah Orang</label>
                        <input type="number" name="jumlah_orang" min="1" value="{{ old('jumlah_orang', 2) }}" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                        @error('jumlah_orang')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#4D453D]">Catatan</label>
                        <textarea name="catatan" rows="4" placeholder="Masukkan permintaan khusus atau alergi" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50">{{ old('catatan') }}</textarea>
                        @error('catatan')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full rounded-full bg-[#D6B799] px-6 py-4 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Reservasi Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
