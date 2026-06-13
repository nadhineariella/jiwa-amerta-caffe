@extends('layouts.app')

@section('title', 'Home - Bakery Cafe')

@section('content')
<section class="relative overflow-hidden bg-[#3D4A34] text-[#F5EFE4]">
    <div class="absolute inset-x-0 top-0 h-72 bg-[radial-gradient(circle_at_top_left,_rgba(255,255,255,0.16),transparent_30%)]"></div>
    <div class="mx-auto max-w-7xl px-6 py-20 lg:px-8 lg:py-24">
        <div class="grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="relative">
                <span class="inline-flex rounded-full bg-[#E5D7B0]/90 px-4 py-1.5 text-xs uppercase tracking-[0.32em] text-[#3D4A34]">Premium Cafe & Pastries</span>
                <h1 class="mt-8 max-w-2xl text-4xl font-semibold leading-tight tracking-[-0.03em] sm:text-5xl lg:text-6xl heading-serif">Fresh Coffee & Pastries, Every Day</h1>
                <p class="mt-8 max-w-xl text-base leading-8 text-[#F4EADD]/[0.95] sm:text-lg">Discover warm brunch moments, carefully roasted coffee, and soft pastries baked every morning in a modern, nature-inspired cafe atmosphere.</p>
                <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                    <a href="{{ route('reservasi') }}" class="inline-flex items-center justify-center rounded-full bg-[#E6D5B0] px-8 py-3 text-sm font-semibold text-[#3F382B] shadow-soft transition hover:bg-[#D6B99E]">Order Online</a>
                    <a href="{{ route('menu') }}" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-8 py-3 text-sm font-semibold text-[#F6EEE5] transition hover:bg-white/20">View Menu</a>
                </div>
                <div class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-4">
                    <div class="rounded-3xl bg-white/10 p-4 backdrop-blur-xl">
                        <p class="text-xs uppercase tracking-[0.22em] text-[#D6C5AB]">Est.</p>
                        <p class="mt-3 text-2xl font-semibold">200+</p>
                        <p class="mt-2 text-sm text-[#E8DFD2]">Daily servings</p>
                    </div>
                    <div class="rounded-3xl bg-white/10 p-4 backdrop-blur-xl">
                        <p class="text-xs uppercase tracking-[0.22em] text-[#D6C5AB]">Brew</p>
                        <p class="mt-3 text-2xl font-semibold">Specialty</p>
                        <p class="mt-2 text-sm text-[#E8DFD2]">Coffee blends</p>
                    </div>
                    <div class="rounded-3xl bg-white/10 p-4 backdrop-blur-xl">
                        <p class="text-xs uppercase tracking-[0.22em] text-[#D6C5AB]">Fresh</p>
                        <p class="mt-3 text-2xl font-semibold">Bakery</p>
                        <p class="mt-2 text-sm text-[#E8DFD2]">Daily pastries</p>
                    </div>
                    <div class="rounded-3xl bg-white/10 p-4 backdrop-blur-xl">
                        <p class="text-xs uppercase tracking-[0.22em] text-[#D6C5AB]">Mood</p>
                        <p class="mt-3 text-2xl font-semibold">Relaxed</p>
                        <p class="mt-2 text-sm text-[#E8DFD2]">Cafe interior</p>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -left-10 top-10 h-28 w-28 rounded-full bg-[#E6D5B0]/20 blur-2xl"></div>
                <div class="rounded-[36px] border border-white/10 bg-[#2f392d] shadow-soft overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1200&q=80" alt="Aesthetic coffee cup on table" class="h-full w-full min-h-[420px] object-cover transition duration-700 hover:scale-105" />
                </div>
                <div class="pointer-events-none absolute -bottom-6 right-6 h-20 w-20 rounded-full border border-[#F7EFE2]/40 bg-white/10 blur-sm"></div>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-14 lg:px-8">
    <div class="grid gap-6 md:grid-cols-4">
        @foreach (['Specialty Coffee', 'Morning Bakery', 'All-day Breakfast', 'Fast Pickup'] as $item)
            <div class="rounded-3xl border border-[#DECCB8] bg-white/90 p-6 shadow-soft transition hover:-translate-y-1 hover:shadow-xl">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-3xl bg-[#ECE5D7] text-xl text-[#4C442F]">•</span>
                <h3 class="mt-5 text-lg font-semibold text-[#363228] heading-serif">{{ $item }}</h3>
                <p class="mt-3 text-sm leading-7 text-[#6F675B]">Enjoy carefully selected flavors, soft textures, and premium specialty service in every order.</p>
            </div>
        @endforeach
    </div>
</section>

<section class="bg-[#F2ECE2] py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 max-w-2xl">
            <p class="text-sm uppercase tracking-[0.35em] text-[#837964]">Signature collection</p>
            <h2 class="mt-4 text-3xl font-semibold tracking-tight text-[#2F2A23] heading-serif sm:text-4xl">Menu Highlights</h2>
            <p class="mt-4 text-base leading-7 text-[#5F574A]">Explore the standout menu moments curated to feel elegant, warm, and delightfully modern.</p>
        </div>
        <div class="grid gap-6 lg:grid-cols-3">
            @php
                $highlights = [
                    ['title' => 'Espresso Creations', 'desc' => 'Bold and smooth espresso crafted for every season.', 'image' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=900&q=80'],
                    ['title' => 'Signature Cupcakes', 'desc' => 'Soft, layered cupcakes that taste as beautiful as they look.', 'image' => 'https://images.unsplash.com/photo-1548365328-6d9965983db0?auto=format&fit=crop&w=900&q=80'],
                    ['title' => 'Brunch Toasts', 'desc' => 'Comforting toasts topped with luxe ingredients and fresh herbs.', 'image' => 'https://images.unsplash.com/photo-1481931715705-36f16b4d35b0?auto=format&fit=crop&w=900&q=80'],
                ];
            @endphp
            @foreach ($highlights as $menu)
                <article class="group overflow-hidden rounded-[32px] bg-white shadow-soft transition hover:-translate-y-1">
                    <div class="relative overflow-hidden">
                        <img src="{{ $menu['image'] }}" alt="{{ $menu['title'] }}" class="h-72 w-full object-cover transition duration-700 group-hover:scale-105" />
                        <div class="absolute inset-x-0 bottom-0 rounded-b-[32px] bg-gradient-to-t from-black/60 via-black/15 to-transparent px-5 py-6 text-white">
                            <p class="text-sm uppercase tracking-[0.28em] text-[#E8DCC5]">Featured</p>
                            <h3 class="mt-3 text-2xl font-semibold heading-serif">{{ $menu['title'] }}</h3>
                            <p class="mt-2 text-sm text-[#F0E6DB]">{{ $menu['desc'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
        <div class="rounded-[36px] overflow-hidden shadow-soft">
            <img src="https://images.unsplash.com/photo-1493809842364-78817add7ffb?auto=format&fit=crop&w=1000&q=80" alt="Cafe interior" class="h-full w-full object-cover" />
        </div>
        <div>
            <p class="text-sm uppercase tracking-[0.36em] text-[#8B7D6B]">About Our Bakery & Cafe</p>
            <h2 class="mt-5 text-4xl font-semibold leading-tight tracking-tight text-[#2B2A23] heading-serif sm:text-5xl">A calm space for every coffee and brunch moment.</h2>
            <p class="mt-6 max-w-xl text-base leading-8 text-[#5B5548]">We combine premium beans, freshly baked pastries, and a soft interior to create a calm cafe experience that feels curated and elegant.</p>
            <ul class="mt-8 space-y-4 text-[#5B5548]">
                <li class="flex gap-3 text-sm leading-7"><span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-[#3D4A34]"></span>In-house bakery</li>
                <li class="flex gap-3 text-sm leading-7"><span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-[#3D4A34]"></span>Premium beans</li>
                <li class="flex gap-3 text-sm leading-7"><span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full bg-[#3D4A34]"></span>Calm atmosphere</li>
            </ul>
            <div class="mt-10">
                <a href="{{ route('about') }}" class="inline-flex rounded-full bg-[#E6D5B0] px-8 py-3 text-sm font-semibold text-[#3F382B] shadow-soft transition hover:bg-[#cfb18d]">Read Our Story</a>
            </div>
        </div>
    </div>
</section>
@endsection
