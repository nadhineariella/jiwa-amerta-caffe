@extends('layouts.app')

@section('title', 'Galeri - Bakery Cafe')

@section('content')
<section class="bg-[#F7F1E7] py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mb-10 text-center">
            <p class="text-sm uppercase tracking-[0.35em] text-[#8D7C67]">Gallery</p>
            <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23] sm:text-5xl">A visual taste of our cafe and pastry world.</h1>
            <p class="mt-4 max-w-2xl mx-auto text-base leading-8 text-[#5F5647]">Soft light, elegant plating, and the textures of coffee moments captured in our signature aesthetic.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1548365328-6d9965983db0?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1517685352821-92cf88aee5a5?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=900&q=80',
            ] as $image)
                <div class="overflow-hidden rounded-[28px] bg-white shadow-soft transition hover:-translate-y-1 hover:shadow-xl">
                    <img src="{{ $image }}" alt="Cafe photo" class="h-96 w-full object-cover transition duration-500 hover:scale-105" />
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
