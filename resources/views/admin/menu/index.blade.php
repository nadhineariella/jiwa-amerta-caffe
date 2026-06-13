@extends('layouts.app')

@section('title', 'Admin Menu - Bakery Cafe')

@section('content')
<section class="bg-[#F7F1E7] py-14">
    <div class="mx-auto max-w-6xl px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.35em] text-[#8A7E69]">Admin panel</p>
                <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23]">Menu management</h1>
            </div>
            <a href="{{ route('admin.menu.create') }}" class="inline-flex rounded-full bg-[#D6B799] px-6 py-3 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Add menu item</a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-3xl border border-[#D8C4AB] bg-white p-5 text-sm text-[#3F382B] shadow-soft">{{ session('success') }}</div>
        @endif

        <div class="overflow-hidden rounded-[32px] border border-[#DED1BF] bg-white shadow-soft">
            <table class="w-full border-collapse text-sm text-[#3B352E]">
                <thead class="bg-[#F6F1E8] text-left uppercase tracking-[0.28em] text-[#7E765F]">
                    <tr>
                        <th class="px-6 py-4">Menu</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E7DCC9]">
                    @forelse($menus as $menu)
                        <tr>
                            <td class="px-6 py-4">{{ $menu->nama_menu }}</td>
                            <td class="px-6 py-4">{{ $menu->kategori?->nama_kategori }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 space-x-2">
                                <a href="{{ route('admin.menu.edit', $menu) }}" class="inline-flex rounded-full border border-[#D8C4AB] bg-[#FBF7F2] px-4 py-2 text-xs font-semibold text-[#4E4A3E] transition hover:bg-[#F1E9DD]">Edit</a>
                                <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-full bg-[#C33D1B] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#a13217]">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-[#6E675D]">No menu items found. Add one to get started.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
