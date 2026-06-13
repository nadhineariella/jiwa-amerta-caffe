@extends('layouts.app')

@section('title', 'Pembayaran - Bakery Cafe')

@section('content')
<section class="bg-[#F6EEE3] py-16">
    <div class="mx-auto max-w-5xl px-6 lg:px-8">
        <div class="mb-10 text-center">
            <p class="text-sm uppercase tracking-[0.35em] text-[#8D7C67]">Checkout</p>
            <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23] sm:text-5xl">Simple payment flow for your order.</h1>
            <p class="mt-4 max-w-2xl mx-auto text-base leading-8 text-[#5F5647]">Pick your favorite menu items and complete your purchase in a modern, polished checkout experience.</p>
        </div>

        @if (session('success'))
            <div class="mb-8 rounded-[32px] border border-[#D8C4AB] bg-white p-6 text-sm text-[#3E3A33] shadow-soft">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-10 lg:grid-cols-[0.95fr_0.65fr]">
            <div class="rounded-[36px] border border-[#E6D8C5] bg-white p-8 shadow-soft">
                <h2 class="text-2xl font-semibold heading-serif text-[#2E2A23]">Menu Preview</h2>
                <p class="mt-3 text-sm leading-7 text-[#6D645A]">Choose from our current café menu. Enter the total amount below to process payment.</p>
                <div class="mt-8 space-y-4">
                    @forelse ($menus as $item)
                        <div class="flex items-center justify-between rounded-3xl border border-[#EFE2D2] bg-[#FBF7F2] px-5 py-4">
                            <div>
                                <p class="font-semibold text-[#332F28]">{{ $item->nama_menu }}</p>
                                <p class="text-sm text-[#6D645A]">{{ $item->deskripsi }}</p>
                            </div>
                            <p class="font-semibold text-[#3D3A33]">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        </div>
                    @empty
                        <div class="rounded-3xl border border-[#EFE2D2] bg-[#FBF7F2] p-5 text-[#6E675D]">No menu items are available right now.</div>
                    @endforelse
                </div>
            </div>

            <aside class="rounded-[36px] border border-[#E6D8C5] bg-white p-8 shadow-soft">
                <h2 class="text-2xl font-semibold heading-serif text-[#2E2A23]">Payment</h2>
                <p class="mt-3 text-sm leading-7 text-[#6D645A]">Enter the total charge and choose your payment method.</p>

                <form method="POST" action="{{ route('pembayaran.store') }}" class="mt-8 space-y-6">
                    @csrf

                    <div>
                        <label class="text-sm font-semibold text-[#4D453D]">Total Amount</label>
                        <div class="mt-3 rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3">
                            <input name="total" type="number" min="0" value="{{ old('total') }}" placeholder="Enter total in IDR" class="w-full bg-transparent text-sm text-[#3C372F] outline-none" />
                        </div>
                        @error('total')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-[#4D453D]">Payment Method</label>
                        <select name="metode" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50">
                            <option value="transfer" {{ old('metode') === 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                        </select>
                        @error('metode')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>

                    @if ($user && $user->isMember())
                        <div class="rounded-3xl border border-[#D8C4AB] bg-[#F7F1E7] p-4 text-sm text-[#65593F]">
                            Member discount: 10% will be applied automatically when payment is processed.
                        </div>
                    @endif

                    <button type="submit" class="w-full rounded-full bg-[#D6B799] px-8 py-4 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Proceed to Payment</button>
                </form>

                @if ($subscription)
                    <div class="mt-8 rounded-3xl border border-[#E6D8C5] bg-[#FBF7F2] p-5 text-sm text-[#6D645A]">
                        <p class="font-semibold text-[#332F28]">Subscription</p>
                        <p class="mt-2">Current plan: {{ ucfirst($subscription->paket) }} · Status: {{ ucfirst($subscription->status) }}</p>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</section>
@endsection
