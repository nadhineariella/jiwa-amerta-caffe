@extends('layouts.app')

@section('title', 'Dashboard - Bakery Cafe')

@section('content')
<section class="bg-[#F8F6F2] py-16">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1.3fr_0.9fr]">
            <div class="space-y-8">
                <div class="rounded-[32px] border border-[#E6D3B3] bg-white p-10 shadow-md shadow-[#37301c14]">
                    <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Member Dashboard</p>
                    <h1 class="mt-5 text-4xl font-semibold text-[#4E5B4A] heading-serif">Welcome back, {{ $user->name }}</h1>
                    <p class="mt-4 text-base leading-8 text-[#6B6358]">Your membership is active. Enjoy the benefits of priority booking, automatic member discounts, and a monthly free coffee perk.</p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div class="rounded-[32px] border border-[#E6D3B3] bg-white p-8 shadow-md shadow-[#37301c14]">
                        <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Membership status</p>
                        <p class="mt-4 text-3xl font-semibold text-[#4E5B4A]">{{ $user->isMember() ? 'Member aktif' : ucfirst($user->role) }}</p>
                        <p class="mt-3 text-sm leading-7 text-[#6B6358]">You get 10% automatic discount at checkout and priority reservation status.</p>
                    </div>
                    <div class="rounded-[32px] border border-[#E6D3B3] bg-white p-8 shadow-md shadow-[#37301c14]">
                        <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Monthly perk</p>
                        <p class="mt-4 text-3xl font-semibold text-[#4E5B4A]">Free Coffee</p>
                        <p class="mt-3 text-sm leading-7 text-[#6B6358]">You have one free coffee every month as a member.</p>
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="rounded-[32px] border border-[#E6D3B3] bg-white p-8 shadow-md shadow-[#37301c14]">
                        <div class="flex items-center justify-between">
                            <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Reservation history</p>
                            <span class="rounded-full bg-[#E6D3B3] px-3 py-1 text-xs text-[#4E5B4A]">Priority Booking</span>
                        </div>
                        @if ($reservations->isEmpty())
                            <p class="mt-6 text-sm leading-7 text-[#6B6358]">No reservations found yet.</p>
                        @else
                            <ul class="mt-6 space-y-4">
                                @foreach ($reservations as $reservation)
                                    <li class="rounded-3xl border border-[#E8E0D6] bg-[#F8F6F2] p-4">
                                        <p class="font-semibold text-[#4E5B4A]">{{ \Carbon\Carbon::parse($reservation->tanggal)->format('d M Y') }} • {{ $reservation->jam }}</p>
                                        <p class="mt-1 text-sm text-[#6B6358]">{{ $reservation->jumlah_orang }} guests • {{ ucfirst($reservation->status) }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="rounded-[32px] border border-[#E6D3B3] bg-white p-8 shadow-md shadow-[#37301c14]">
                        <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Payment history</p>
                        @if ($payments->isEmpty())
                            <p class="mt-6 text-sm leading-7 text-[#6B6358]">No payments found yet.</p>
                        @else
                            <ul class="mt-6 space-y-4">
                                @foreach ($payments as $payment)
                                    <li class="rounded-3xl border border-[#E8E0D6] bg-[#F8F6F2] p-4">
                                        <p class="font-semibold text-[#4E5B4A]">Rp{{ number_format($payment->final_total, 0, ',', '.') }}</p>
                                        <p class="mt-1 text-sm text-[#6B6358]">Diskon Rp{{ number_format($payment->diskon, 0, ',', '.') }} • {{ ucfirst($payment->status) }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>

            <aside class="space-y-6">
                <div class="rounded-[32px] border border-[#E6D3B3] bg-[#F8F6F2] p-8 shadow-md shadow-[#37301c14]">
                    <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Member perks</p>
                    <ul class="mt-6 space-y-4 text-[#6B6358]">
                        <li class="rounded-3xl bg-white p-4 shadow-sm">10% discount on every order</li>
                        <li class="rounded-3xl bg-white p-4 shadow-sm">Priority booking and confirmation</li>
                        <li class="rounded-3xl bg-white p-4 shadow-sm">One free coffee per month</li>
                    </ul>
                </div>
                <div class="rounded-[32px] border border-[#E6D3B3] bg-white p-8 shadow-md shadow-[#37301c14]">
                    <p class="text-sm uppercase tracking-[0.32em] text-[#8B7E69]">Quick actions</p>
                    <div class="mt-6 grid gap-4">
                        <a href="{{ route('reservasi') }}" class="rounded-full bg-[#4E5B4A] px-6 py-4 text-sm font-semibold text-white text-center transition hover:scale-105">Reserve a table</a>
                        <a href="{{ route('pembayaran') }}" class="rounded-full border border-[#D2C3A9] px-6 py-4 text-sm font-semibold text-[#4E5B4A] text-center transition hover:scale-105">Checkout order</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
