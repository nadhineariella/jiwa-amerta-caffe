<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>@yield('title', config('app.name', 'Bakery Cafe'))</title>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body { font-family: 'Poppins', sans-serif; background-color: #F8F6F2; color: #2E2B23; }
            .heading-serif { font-family: 'Playfair Display', serif; }
        </style>
    </head>
    <body class="min-h-screen bg-[#F8F6F2]">
        <div class="min-h-screen flex items-center justify-center px-4 py-10">
            <div class="w-full max-w-md rounded-[32px] border border-[#DED1BF] bg-white p-8 shadow-md shadow-[#37301c14]">
                <div class="mb-10 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-xl font-semibold text-[#4E5B4A] heading-serif">
                        <span class="block h-10 w-10 rounded-full bg-[#E6D3B3] text-center leading-10">☕</span>
                        Bakery Cafe
                    </a>
                    <p class="mt-4 text-sm text-[#6B6358]">A modern cafe system with membership, booking, and premium admin tools.</p>
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
