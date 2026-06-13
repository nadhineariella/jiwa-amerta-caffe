@extends('layouts.app')

@section('title', 'Menu - Bakery Cafe')

@section('content')
<section class="bg-[#F7EFE2] py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="max-w-3xl">
            <p class="text-sm uppercase tracking-[0.35em] text-[#8A7E69]">Menu</p>
            <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23] sm:text-5xl">Aesthetic café menu untuk setiap selera.</h1>
            <p class="mt-5 text-base leading-8 text-[#5D564A]">Temukan Espresso, Cupcakes, dan Brunch Toasts.</p>
        </div>

        <div class="mt-14 grid gap-10 xl:grid-cols-3">
            @foreach ($categories as $category)
                <div class="rounded-[28px] border border-[#DED1BF] bg-white p-8 shadow-soft shadow-[#826B4C1A] transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="mb-6">
                        <p class="text-xs uppercase tracking-[0.35em] text-[#A0886E]">{{ $category->nama_kategori }}</p>
                        <h2 class="mt-3 text-2xl font-semibold heading-serif text-[#2E2A23]">{{ $category->nama_kategori }}</h2>
                    </div>
                    <div class="space-y-4">
                        @forelse ($category->menus as $item)
                            <div class="rounded-3xl border border-[#E9E0D3] bg-[#FBF8F3] p-5 transition hover:border-[#D6B799] hover:bg-[#F6EFE6]">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <h3 class="text-base font-semibold text-[#3E382F]">{{ $item->nama_menu }}</h3>
                                        <p class="mt-1 text-sm text-[#706859]">{{ $item->deskripsi }}</p>
                                    </div>
                                    <span class="text-sm font-semibold text-[#3D3A33]">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-3xl border border-[#E9E0D3] bg-[#FBF8F3] p-6 text-sm text-[#706859]">Tidak ada menu untuk kategori ini saat ini.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

