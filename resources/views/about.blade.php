@extends('layouts.app')

@section('title', 'About - Bakery Cafe')

@section('content')
<section class="bg-[#F8F0E6] py-16">
    <div class="mx-auto max-w-6xl px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
            <div>
                <p class="text-sm uppercase tracking-[0.35em] text-[#8D7C67]">About Our Cafe</p>
                <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23] sm:text-5xl">A modern bakery and coffee house shaped by warmth and craft.</h1>
                <p class="mt-6 max-w-2xl text-base leading-8 text-[#5F5647]">We bring together premium beans, handcrafted pastries, and calm interiors to create a destination for everyday indulgence and slow mornings.</p>
                <div class="mt-10 space-y-4 text-[#5F5446]">
                    <div class="flex gap-4 rounded-3xl border border-[#E5D8C4] bg-white/90 p-6 shadow-soft">
                        <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-[#3D4A34]"></span>
                        <p class="text-sm leading-7">Locally roasted coffee blends sourced from trusted growers.</p>
                    </div>
                    <div class="flex gap-4 rounded-3xl border border-[#E5D8C4] bg-white/90 p-6 shadow-soft">
                        <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-[#3D4A34]"></span>
                        <p class="text-sm leading-7">Daily freshly baked pastries with seasonal flavors.</p>
                    </div>
                    <div class="flex gap-4 rounded-3xl border border-[#E5D8C4] bg-white/90 p-6 shadow-soft">
                        <span class="mt-1 inline-flex h-3 w-3 rounded-full bg-[#3D4A34]"></span>
                        <p class="text-sm leading-7">A relaxing atmosphere designed for lingering over food and drink.</p>
                    </div>
                </div>
            </div>
            <div class="rounded-[36px] overflow-hidden shadow-soft">
                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1000&q=80" alt="Interior cafe" class="h-full w-full object-cover" />
            </div>
        </div>
    </div>
</section>
@endsection
