@extends('layouts.app')

@section('title', 'Login - Bakery Cafe')

@section('content')
<section class="bg-[#F5E7D3] py-20">
    <div class="mx-auto max-w-3xl px-6 lg:px-8">
        <div class="rounded-[36px] bg-white p-10 shadow-soft shadow-[#8A7A5E29]">
            <div class="mb-8 text-center">
                <p class="text-sm uppercase tracking-[0.35em] text-[#9B8B6B]">Welcome back</p>
                <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23]">Login ke akun Anda</h1>
                <p class="mt-4 text-base leading-8 text-[#5D554B]">Masuk untuk mengelola reservasi, melihat menu eksklusif, dan menikmati fitur member.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-3xl border border-[#E5D4BB] bg-[#FFF6EA] p-5 text-sm text-[#6B5640]">
                    <p class="font-semibold">Terjadi kesalahan saat login.</p>
                    <ul class="mt-3 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="text-sm font-semibold text-[#4D453D]">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-4 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                </div>
                <div>
                    <label for="password" class="text-sm font-semibold text-[#4D453D]">Password</label>
                    <input id="password" name="password" type="password" required class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-4 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                </div>
                <div class="flex items-center justify-between text-sm text-[#6B5F51]">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-[#C4B49C] text-[#8A7E69] focus:ring-[#8A7E69]" />
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-[#7A6B55] hover:text-[#5A4C3D]">Forgot password?</a>
                    @endif
                </div>
                <button type="submit" class="w-full rounded-full bg-[#D6B799] px-6 py-4 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Login</button>
            </form>
        </div>
    </div>
</section>
@endsection
