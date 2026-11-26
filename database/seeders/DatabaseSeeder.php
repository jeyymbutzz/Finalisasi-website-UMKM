<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $makanan = Category::create(['name' => 'Makanan Olahan', 'slug' => 'makanan-olahan']);
        $minuman = Category::create(['name' => 'Minuman Herbal', 'slug' => 'minuman-herbal']);
        $camilan = Category::create(['name' => 'Camilan & Oleh-oleh', 'slug' => 'camilan-oleh-oleh']);

        $items = [
            [$makanan, 'Rendang Kemasan Instan', 'Rendang sapi bumbu pekat dengan rempah pilihan, dikemas praktis dan awet tanpa pengawet. Tinggal dipanaskan.', 45000, 40, 'rendang.jpg', '#b45309'],
            [$makanan, 'Sambal Roa Botol', 'Sambal ikan roa khas dengan rasa pedas gurih. Cocok untuk nasi hangat, mie, atau lauk harian.', 35000, 60, 'sambal-roa.jpg', '#b91c1c'],
            [$minuman, 'Wedang Jahe Merah', 'Minuman serbuk jahe merah murni dengan gula aren. Menghangatkan badan dan cocok diseduh kapan saja.', 28000, 80, 'wedang-jahe.jpg', '#c2410c'],
            [$minuman, 'Jamu Kunyit Asam', 'Jamu tradisional kunyit asam segar dalam botol 250 ml, dibuat harian dari bahan alami.', 22000, 50, 'jamu-kunyit.jpg', '#ca8a04'],
            [$camilan, 'Keripik Singkong Balado', 'Keripik singkong renyah berbumbu balado pedas manis. Camilan favorit untuk teman santai.', 18000, 100, 'keripik-singkong.jpg', '#15803d'],
            [$camilan, 'Kue Lapis Pandan', 'Kue lapis lembut beraroma pandan, cocok untuk oleh-oleh dan hantaran acara keluarga.', 55000, 25, 'kue-lapis.jpg', '#0f766e'],
        ];

        foreach ($items as [$category, $name, $description, $price, $stock, $file, $color]) {
            Product::create([
                'category_id' => $category->id,
                'name'        => $name,
                'description' => $description,
                'price'       => $price,
                'stock'       => $stock,
                'image'       => $this->storeImage($file, $name, $color),
            ]);
        }
    }

    /**
     * Pakai foto asli dari database/seeders/images jika ada,
     * kalau tidak ada buat gambar SVG cadangan.
     */
    private function storeImage(string $file, string $name, string $color): string
    {
        $source = database_path('seeders/images/' . $file);

       if (File::exists($source) && File::size($source) > 0) {
            $path = 'products/' . $file;
            Storage::disk('public')->put($path, File::get($source));

            return $path;
        }

        $path = 'products/' . pathinfo($file, PATHINFO_FILENAME) . '.svg';
        Storage::disk('public')->put($path, $this->makeFallbackSvg($name, $color));

        return $path;
    }

    private function makeFallbackSvg(string $label, string $color): string
    {
        $initials = collect(explode(' ', $label))
            ->take(2)
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        $label = htmlspecialchars($label, ENT_QUOTES);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="{$color}"/>
      <stop offset="1" stop-color="#1f2937"/>
    </linearGradient>
  </defs>
  <rect width="800" height="600" fill="url(#g)"/>
  <circle cx="400" cy="240" r="120" fill="#ffffff" fill-opacity="0.18"/>
  <text x="400" y="275" font-family="Arial, Helvetica, sans-serif" font-size="96" font-weight="700" text-anchor="middle" fill="#ffffff">{$initials}</text>
  <text x="400" y="460" font-family="Arial, Helvetica, sans-serif" font-size="38" text-anchor="middle" fill="#ffffff">{$label}</text>
</svg>
SVG;
    }
}