@extends('layouts.app')

@section('title', 'Langganan - Bakery Cafe')

@section('content')
<section class="bg-[#F4EEE4] py-20">
    <div class="mx-auto max-w-4xl px-6 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_0.6fr]">
            <div class="rounded-[40px] border border-[#D8C7B0] bg-white p-12 shadow-soft">
                <p class="text-sm uppercase tracking-[0.35em] text-[#8D7C67]">Subscribe</p>
                <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23] sm:text-5xl">Stay in the loop for seasonal menu drops.</h1>
                <p class="mt-5 text-base leading-8 text-[#5F5647]">Sign up for our membership plan to receive member-only discounts, first access to new items, and event invitations.</p>

                @auth
                    <div class="mt-10 grid gap-6 lg:grid-cols-2">
                        <div class="rounded-3xl border border-[#E6D8C5] bg-[#FBF7F2] p-6">
                            <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Current plan</p>
                            <p class="mt-4 text-2xl font-semibold text-[#4E5B4A]">{{ $subscription ? ucfirst($subscription->paket) : 'No active subscription' }}</p>
                            @if ($subscription)
                                <p class="mt-3 text-sm leading-6 text-[#6B6358]">Your subscription is currently {{ $subscription->status }}.</p>
                            @else
                                <p class="mt-3 text-sm leading-6 text-[#6B6358]">Choose a plan below to enable member benefits.</p>
                            @endif
                        </div>
                        <div class="rounded-3xl border border-[#E6D8C5] bg-[#FBF7F2] p-6">
                            <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Member benefits</p>
                            <ul class="mt-4 space-y-3 text-[#6B6358]">
                                <li>10% discount on every order</li>
                                <li>Priority reservation booking</li>
                                <li>Early access to seasonal menu launches</li>
                            </ul>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('langganan.store') }}" class="mt-10 grid gap-6 lg:grid-cols-2">
                        @csrf
                        <label class="block rounded-3xl border border-[#E6D8C5] bg-[#FBF7F2] p-6">
                            <span class="text-sm font-semibold text-[#4D453D]">Weekly plan</span>
                            <p class="mt-3 text-sm leading-6 text-[#6B6358]">Fresh offers every week for dedicated members.</p>
                            <input type="radio" name="paket" value="mingguan" class="mt-4 text-[#4E5B4A]" {{ old('paket', $subscription->paket ?? '') === 'mingguan' ? 'checked' : '' }}>
                        </label>
                        <label class="block rounded-3xl border border-[#E6D8C5] bg-[#FBF7F2] p-6">
                            <span class="text-sm font-semibold text-[#4D453D]">Monthly plan</span>
                            <p class="mt-3 text-sm leading-6 text-[#6B6358]">Our most popular plan with a steady schedule of perks.</p>
                            <input type="radio" name="paket" value="bulanan" class="mt-4 text-[#4E5B4A]" {{ old('paket', $subscription->paket ?? 'bulanan') === 'bulanan' ? 'checked' : '' }}>
                        </label>

                        <div class="lg:col-span-2">
                            @error('paket')<p class="mb-4 text-sm text-red-600">{{ $message }}</p>@enderror
                            <button type="submit" class="rounded-full bg-[#D6B799] px-8 py-4 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Update subscription</button>
                        </div>
                    </form>
                @else
                    <div class="mt-10 space-y-5 rounded-3xl border border-[#E6D8C5] bg-[#FBF7F2] p-10 text-[#6B6358]">
                        <p class="text-base font-semibold text-[#4E5B4A]">Please sign in to manage subscriptions.</p>
                        <a href="{{ route('login') }}" class="inline-flex rounded-full bg-[#D6B799] px-8 py-4 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Login</a>
                        <a href="{{ route('register') }}" class="inline-flex rounded-full border border-[#D2C3A9] px-8 py-4 text-sm font-semibold text-[#4E5B4A] shadow-sm transition hover:bg-[#F5EEE6]">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
