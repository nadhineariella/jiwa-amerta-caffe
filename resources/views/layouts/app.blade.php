<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>@yield('title', config('app.name', 'Bakery Cafe'))</title>

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Cormorant:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet" />
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            body {
                font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background-color: #F7EFE2;
                color: #2C2A24;
            }

            .heading-serif {
                font-family: 'Playfair Display', 'Cormorant', Georgia, serif;
            }

            .shadow-soft {
                box-shadow: 0 18px 60px rgba(21, 36, 24, 0.12);
            }
        </style>
    </head>
    <body class="min-h-screen">
        <div class="min-h-screen flex flex-col">
            <header class="sticky top-0 z-50 border-b border-[#DBD0BF] bg-white/90 backdrop-blur">
                <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-6 py-4 md:px-8">
                    <a href="{{ route('home') }}" class="text-sm font-semibold uppercase tracking-[0.25em] text-[#44402E]">Bakery / Cafe</a>

                    <nav class="hidden items-center gap-8 text-sm font-medium text-[#635C53] md:flex">
                        <a href="{{ route('home') }}" class="hover:text-[#3D4A34] {{ request()->routeIs('home') ? 'text-[#3D4A34]' : '' }}">Home</a>
                        <a href="{{ route('menu') }}" class="hover:text-[#3D4A34] {{ request()->routeIs('menu') ? 'text-[#3D4A34]' : '' }}">Menu</a>
                        <a href="{{ route('reservasi') }}" class="hover:text-[#3D4A34] {{ request()->routeIs('reservasi') ? 'text-[#3D4A34]' : '' }}">Reservasi</a>
                        <a href="{{ route('contact') }}" class="hover:text-[#3D4A34] {{ request()->routeIs('contact') ? 'text-[#3D4A34]' : '' }}">Contact</a>
                        @guest
                            <a href="{{ route('login') }}" class="hover:text-[#3D4A34]">Login</a>
                        @else
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.menu.index') }}" class="hover:text-[#3D4A34]">Admin</a>
                            @endif
                            <span class="font-semibold text-[#3D4A34]">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-full border border-[#D8C8B3] bg-white px-4 py-2 text-sm font-semibold text-[#3F3A31] transition hover:bg-[#F3EFE7]">Logout</button>
                            </form>
                        @endguest
                    </nav>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('reservasi') }}" class="hidden rounded-full bg-[#D6B799] px-6 py-2.5 text-sm font-semibold text-[#2E2A20] shadow-sm transition hover:bg-[#c9af8b] md:inline-flex">Order Online</a>
                        @auth
                            <form method="POST" action="{{ route('logout') }}" class="hidden md:inline-flex">
                                @csrf
                                <button type="submit" class="rounded-full border border-[#D8C8B3] bg-white px-5 py-2.5 text-sm font-semibold text-[#3F3A31] transition hover:bg-[#F3EFE7]">Logout</button>
                            </form>
                        @endauth
                        <button id="navToggle" type="button" class="inline-flex items-center justify-center rounded-full border border-[#D8C8B3] bg-white p-2 text-[#3F3A31] shadow-sm transition hover:bg-[#F3EFE7] md:hidden">
                            <span class="sr-only">Toggle navigation</span>
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="mobileMenu" class="hidden border-t border-[#DBD0BF] bg-white/95 px-6 pb-4 md:hidden">
                    <nav class="flex flex-col gap-3 pt-4 text-sm font-medium text-[#4E473F]">
                        <a href="{{ route('home') }}" class="rounded-xl px-4 py-2 hover:bg-[#F5EEE6] {{ request()->routeIs('home') ? 'bg-[#F2E6D5] text-[#3D4A34]' : '' }}">Home</a>
                        <a href="{{ route('menu') }}" class="rounded-xl px-4 py-2 hover:bg-[#F5EEE6] {{ request()->routeIs('menu') ? 'bg-[#F2E6D5] text-[#3D4A34]' : '' }}">Menu</a>
                        <a href="{{ route('reservasi') }}" class="rounded-xl px-4 py-2 hover:bg-[#F5EEE6] {{ request()->routeIs('reservasi') ? 'bg-[#F2E6D5] text-[#3D4A34]' : '' }}">Reservasi</a>
                        <a href="{{ route('contact') }}" class="rounded-xl px-4 py-2 hover:bg-[#F5EEE6] {{ request()->routeIs('contact') ? 'bg-[#F2E6D5] text-[#3D4A34]' : '' }}">Contact</a>
                        @guest
                            <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 hover:bg-[#F5EEE6]">Login</a>
                        @else
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.menu.index') }}" class="rounded-xl px-4 py-2 hover:bg-[#F5EEE6]">Admin</a>
                            @endif
                            <span class="rounded-full border border-[#D8C8B3] bg-[#F7F0E6] px-4 py-2 text-sm font-semibold text-[#3D3A31]">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-full border border-[#D8C8B3] bg-white px-4 py-2 text-sm font-semibold text-[#3F3A31] transition hover:bg-[#F3EFE7]">Logout</button>
                            </form>
                        @endguest
                        <a href="{{ route('reservasi') }}" class="mt-2 inline-flex rounded-full bg-[#D6B799] px-5 py-2 text-center text-sm font-semibold text-[#2E2A20]">Order Online</a>
                    </nav>
                </div>
            </header>

            <main class="flex-1">
                @yield('content')
            </main>

            <footer class="border-t border-[#DBD0BF] bg-[#2F2B26] text-[#E9E1D8]">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-6 py-10 md:flex-row md:items-center md:justify-between md:px-8">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-[#D5C4B0]">Bakery / Cafe</p>
                        <p class="mt-3 max-w-xl text-sm text-[#C8BDB0]">A quiet modern cafe landing experience with premium olive green, beige, and ivory tones.</p>
                    </div>
                    <div class="flex flex-wrap gap-3 text-sm text-[#C8BDB0]">
                        <a href="{{ route('about') }}" class="hover:text-white">About</a>
                        <a href="{{ route('event') }}" class="hover:text-white">Events</a>
                        <a href="{{ route('galeri') }}" class="hover:text-white">Gallery</a>
                        <a href="{{ route('langganan') }}" class="hover:text-white">Subscribe</a>
                    </div>
                </div>
            </footer>
        </div>

        <script>
            document.getElementById('navToggle')?.addEventListener('click', function () {
                document.getElementById('mobileMenu')?.classList.toggle('hidden');
            });
        </script>
    </body>
</html>
