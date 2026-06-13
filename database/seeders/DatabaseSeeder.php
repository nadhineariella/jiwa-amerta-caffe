<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User']
        );

        $espresso = \App\Models\Kategori::updateOrCreate(
            ['nama_kategori' => 'Espresso Creations'],
            ['nama_kategori' => 'Espresso Creations']
        );

        $cupcakes = \App\Models\Kategori::updateOrCreate(
            ['nama_kategori' => 'Signature Cupcakes'],
            ['nama_kategori' => 'Signature Cupcakes']
        );

        $brunch = \App\Models\Kategori::updateOrCreate(
            ['nama_kategori' => 'Brunch Toasts'],
            ['nama_kategori' => 'Brunch Toasts']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Classic Flat White'],
            ['deskripsi' => 'Espresso lembut berpadu dengan susu mikrofoam halus.', 'harga' => 35000, 'kategori_id' => $espresso->id, 'gambar' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Sage & Vanilla Latte'],
            ['deskripsi' => 'Latte aromatik dengan sentuhan sage segar dan vanilla manis.', 'harga' => 38000, 'kategori_id' => $espresso->id, 'gambar' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Sea Salt Caramel Cold Brew'],
            ['deskripsi' => 'Cold brew kaya dengan karamel gurih dan sedikit garam laut.', 'harga' => 40000, 'kategori_id' => $espresso->id, 'gambar' => 'https://images.unsplash.com/photo-1523986371872-9d3ba2e2f8d6?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Oat Espresso Shakerato'],
            ['deskripsi' => 'Espresso dingin bertekstur creamy oats dengan kesegaran.', 'harga' => 42000, 'kategori_id' => $espresso->id, 'gambar' => 'https://images.unsplash.com/photo-1498804103079-a6351b050096?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Matcha Moss Cupcake'],
            ['deskripsi' => 'Cupcake matcha hijau lembut dengan krim vanila yang halus dan tekstur premium.', 'harga' => 28000, 'kategori_id' => $cupcakes->id, 'gambar' => 'https://images.unsplash.com/photo-1542826438-6f3c2d91eab4?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Salted Caramel Pecan Cupcake'],
            ['deskripsi' => 'Cupcake pecan renyah dengan lapisan karamel gurih.', 'harga' => 30000, 'kategori_id' => $cupcakes->id, 'gambar' => 'https://images.unsplash.com/photo-1532634896-26909d0d3b6c?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Almond Croissant'],
            ['deskripsi' => 'Croissant renyah dengan almond manis dan lapisan pastry renyah.', 'harga' => 35000, 'kategori_id' => $cupcakes->id, 'gambar' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Pain au Chocolat'],
            ['deskripsi' => 'Puff pastry cokelat klasik dengan tekstur lapis dan manis lembut setiap gigitan.', 'harga' => 33000, 'kategori_id' => $cupcakes->id, 'gambar' => 'https://images.unsplash.com/photo-1543779501-17a4bf1de97f?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'The Avocado Ritual'],
            ['deskripsi' => 'Toast alpukat creamy berpadu dengan rempah segar untuk sarapan yang sehat.', 'harga' => 45000, 'kategori_id' => $brunch->id, 'gambar' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Truffle Mushroom Toast'],
            ['deskripsi' => 'Toast jamur truffle mewah dengan keju lembut dan aroma earthy.', 'harga' => 48000, 'kategori_id' => $brunch->id, 'gambar' => 'https://images.unsplash.com/photo-1524182576064-4b9a301b2d92?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Smoked Salmon & Egg Benedict'],
            ['deskripsi' => 'Egg benedict premium dengan salmon asap, saus hollandaise, dan roti panggang lembut.', 'harga' => 55000, 'kategori_id' => $brunch->id, 'gambar' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80']
        );

        \App\Models\Menu::updateOrCreate(
            ['nama_menu' => 'Berry Good French Toast'],
            ['deskripsi' => 'French toast manis dengan saus berry segar dan lapisan lembut.', 'harga' => 42000, 'kategori_id' => $brunch->id, 'gambar' => 'https://images.unsplash.com/photo-1506086679527-116f7c323e52?auto=format&fit=crop&w=800&q=80']
        );
    }
}
