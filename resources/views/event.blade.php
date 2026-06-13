@extends('layouts.app')

@section('title', 'Event - Bakery Cafe')

@section('content')
<section class="bg-[#F7F1E7] py-16">
    <div class="mx-auto max-w-6xl px-6 lg:px-8">
        <div class="mb-10 text-center">
            <p class="text-sm uppercase tracking-[0.35em] text-[#8D7C67]">Upcoming Events</p>
            <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23] sm:text-5xl">Join our seasonal cafe experiences.</h1>
            <p class="mt-4 max-w-2xl mx-auto text-base leading-8 text-[#5F5647]">From tasting menus to slow mornings, our events are designed for cozy social gatherings and memorable bites.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $events = [
                    ['title' => 'Morning Brew Workshop', 'date' => 'June 28, 2026', 'image' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80'],
                    ['title' => 'Weekend Brunch Tasting', 'date' => 'July 3, 2026', 'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80'],
                    ['title' => 'Pastry & Coffee Pairing', 'date' => 'July 15, 2026', 'image' => 'https://images.unsplash.com/photo-1517685352821-92cf88aee5a5?auto=format&fit=crop&w=900&q=80'],
                ];
            @endphp
            @foreach ($events as $event)
                <article class="group overflow-hidden rounded-[32px] bg-white shadow-soft transition hover:-translate-y-1">
                    <div class="overflow-hidden">
                        <img src="{{ $event['image'] }}" alt="{{ $event['title'] }}" class="h-64 w-full object-cover transition duration-700 group-hover:scale-105" />
                    </div>
                    <div class="space-y-3 p-6">
                        <p class="text-sm uppercase tracking-[0.28em] text-[#8A7E69]">{{ $event['date'] }}</p>
                        <h2 class="text-2xl font-semibold text-[#2F2A23] heading-serif">{{ $event['title'] }}</h2>
                        <p class="text-sm leading-7 text-[#5D564A]">Enjoy curated coffee rituals and seasonal pastries in a relaxed, modern cafe environment.</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
