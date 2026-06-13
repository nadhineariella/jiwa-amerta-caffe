@extends('layouts.app')

@section('title', 'Edit Menu Item - Bakery Cafe')

@section('content')
<section class="bg-[#F7F1E7] py-14">
    <div class="mx-auto max-w-4xl px-6 lg:px-8">
        <div class="mb-10">
            <p class="text-sm uppercase tracking-[0.35em] text-[#8A7E69]">Edit menu item</p>
            <h1 class="mt-4 text-4xl font-semibold heading-serif text-[#2E2A23]">Update dish or drink details.</h1>
        </div>

        <div class="rounded-[36px] border border-[#D8C4AB] bg-white p-8 shadow-soft">
            <form action="{{ route('admin.menu.update', $menu) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <label class="block">
                    <span class="text-sm font-semibold text-[#4D453D]">Menu name</span>
                    <input name="nama_menu" type="text" value="{{ old('nama_menu', $menu->nama_menu) }}" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                    @error('nama_menu')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </label>

                <label class="block">
                    <span class="text-sm font-semibold text-[#4D453D]">Description</span>
                    <textarea name="deskripsi" rows="4" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    @error('deskripsi')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </label>

                <div class="grid gap-6 md:grid-cols-2">
                    <label class="block">
                        <span class="text-sm font-semibold text-[#4D453D]">Price</span>
                        <input name="harga" type="number" min="0" value="{{ old('harga', $menu->harga) }}" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                        @error('harga')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </label>

                    <label class="block">
                        <span class="text-sm font-semibold text-[#4D453D]">Category</span>
                        <select name="kategori_id" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('kategori_id', $menu->kategori_id) == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                    </label>
                </div>

                <label class="block">
                    <span class="text-sm font-semibold text-[#4D453D]">Image URL</span>
                    <input name="gambar" type="url" value="{{ old('gambar', $menu->gambar) }}" class="mt-3 w-full rounded-3xl border border-[#E6DCC6] bg-[#FBF6F0] px-5 py-3 text-sm text-[#3C372F] outline-none transition focus:border-[#C8A57F] focus:ring-2 focus:ring-[#E5D4B4]/50" />
                    @error('gambar')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                </label>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('admin.menu.index') }}" class="inline-flex rounded-full border border-[#D8C4AB] bg-[#FBF7F2] px-6 py-3 text-sm font-semibold text-[#4D453D] transition hover:bg-[#F1E9DD]">Cancel</a>
                    <button type="submit" class="inline-flex rounded-full bg-[#D6B799] px-8 py-3 text-sm font-semibold text-[#3F382B] shadow-sm transition hover:bg-[#c9af8b]">Update item</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
