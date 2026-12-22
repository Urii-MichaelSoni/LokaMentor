<?php

namespace Database\Seeders;

use App\Models\ProfileLayout;
use Illuminate\Database\Seeder;

class ProfileLayoutSeeder extends Seeder
{
    /**
     * Layout bawaan (gratis). Layout premium ditambahkan nanti dengan
     * is_premium = true dan harga di kolom price.
     */
    public function run(): void
    {
        $layouts = [
            ['key' => 'klasik', 'name' => 'Klasik', 'description' => 'Tampilan satu kolom yang rapi dan mudah dibaca.', 'sort_order' => 1],
            ['key' => 'modern', 'name' => 'Modern', 'description' => 'Foto di samping, informasi ringkas di sisi kanan.', 'sort_order' => 2],
        ];

        foreach ($layouts as $layout) {
            ProfileLayout::updateOrCreate(
                ['key' => $layout['key']],
                $layout + ['is_premium' => false, 'is_active' => true],
            );
        }
    }
}
