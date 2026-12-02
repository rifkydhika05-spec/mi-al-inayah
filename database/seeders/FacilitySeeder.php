<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $disk = Storage::disk('public');

        foreach (config('facilities') as $position => $facility) {
            if (DB::table('contents')->where('slug', $facility['slug'])->exists()
                || DB::table('contents')->where('module', 'facilities')->where('title', $facility['title'])->exists()) {
                continue;
            }

            $mainPath = 'images/facilities/'.basename($facility['image']);
            $detailPath = 'images/facilities/'.basename($facility['detail_image']);

            foreach ([$facility['image'] => $mainPath, $facility['detail_image'] => $detailPath] as $source => $destination) {
                if (!$disk->exists($destination)) {
                    $contents = file_get_contents(public_path($source));
                    if ($contents === false) {
                        throw new \RuntimeException('Foto fasilitas tidak ditemukan: '.$source);
                    }
                    $disk->put($destination, $contents);
                }
            }

            $id = DB::table('contents')->insertGetId([
                'module' => 'facilities',
                'title' => $facility['title'],
                'slug' => $facility['slug'],
                'summary' => $facility['summary'],
                'body' => $facility['body'],
                'category' => $facility['category'],
                'image_path' => $mainPath,
                'image_alt' => $facility['image_alt'],
                'status' => 'published',
                'sort_order' => $position + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('content_media')->insert([
                'content_id' => $id,
                'path' => $detailPath,
                'alt_text' => $facility['detail_alt'],
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
