@extends('layouts.app')

@section('title', 'Contact - Bakery Cafe')

@section('content')
<section class="bg-[#F4EFE5] py-16">
    <div class="mx-auto max-w-6xl px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-start">
            <div class="rounded-[36px] border border-[#E6D3B9] bg-white p-8 shadow-soft">
                <p class="text-sm uppercase tracking-[0.35em] text-[#8D7C67]">Contact Us</p>
                <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23] sm:text-5xl">Get in touch for seating, catering, or questions.</h1>
                <p class="mt-4 text-base leading-8 text-[#5F5647]">Send us a message and we’ll reply quickly with details about our menu, events, and private bookings.</p>
                <div class="mt-10 space-y-6 text-[#5D564A]">
                    <div>
                        <p class="font-semibold text-[#3D3A33]">Address</p>
                        <p class="mt-2">Jl. Simatupang No. 12, Jakarta</p>
                    </div>
                    <div>
                        <p class="font-semibold text-[#3D3A33]">Phone</p>
                        <p class="mt-2">+62 812 3456 7890</p>
                    </div>
                    <div>
                        <p class="font-semibold text-[#3D3A33]">Email</p>
                        <p class="mt-2">hello@bakerycafe.example</p>
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div class="rounded-[36px] overflow-hidden shadow-soft">
                    <iframe class="h-96 w-full border-0" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126915.56571980643!2d106.72911868217397!3d-6.201648241642895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3ce2669307d%3A0x2e7fcb5d32ec7a73!2sJakarta!5e0!3m2!1sid!2sid!4v0000000000000" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <form class="rounded-[36px] border border-[#E6D3B9] bg-white p-8 shadow-soft">
                    <div class="grid gap-6 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-sm font-semibold text-[#4D453D]">Name</span>
                            <input type="text" placeholder="Your name" class="mt-3 w-full rounded-3xl border border-[#E7D9C6] bg-[#FBF6EE] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                        </label>
                        <label class="block">
                            <span class="text-sm font-semibold text-[#4D453D]">Email</span>
                            <input type="email" placeholder="hello@example.com" class="mt-3 w-full rounded-3xl border border-[#E7D9C6] bg-[#FBF6EE] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                        </label>
                    </div>
                    <label class="mt-6 block">
                        <span class="text-sm font-semibold text-[#4D453D]">Message</span>
                        <textarea rows="5" placeholder="Your message" class="mt-3 w-full rounded-3xl border border-[#E7D9C6] bg-[#FBF6EE] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50"></textarea>
                    </label>
                    <div class="mt-6 text-right">
                        <button type="submit" class="inline-flex rounded-full bg-[#D6B799] px-8 py-3 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Send Message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
