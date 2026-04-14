<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index(): JsonResponse
    {
        $directory = public_path('images/banerpr');

        if (! File::exists($directory)) {
            return response()->json([
                'banners' => [],
            ]);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

        $banners = collect(File::files($directory))
            ->filter(function ($file) use ($allowedExtensions) {
                return in_array(strtolower($file->getExtension()), $allowedExtensions, true);
            })
            ->sortBy(function ($file) {
                return $file->getFilename();
            })
            ->values()
            ->map(function ($file, int $index) {
                $name = pathinfo($file->getFilename(), PATHINFO_FILENAME);

                return [
                    'id' => $index + 1,
                    'image' => asset('images/banerpr/'.$file->getFilename()),
                    'title' => $name,
                    'subtitle' => 'โปรโมชั่นและสินค้าหน้าแรก',
                ];
            });

        return response()->json([
            'banners' => $banners,
        ]);
    }
}
