<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Models\NewsImageModel;
use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class NewsController extends BaseController
{
    public static function landingData(): array
    {
        $latestNews = model(NewsModel::class)
            ->where('status', 'published')
            ->where('published_at <=', date('Y-m-d H:i:s'))
            ->where('deleted_at', null)
            ->orderBy('published_at', 'DESC')
            ->findAll();

        return [
            'news' => $latestNews,
            'hasNewsRecords' => ! empty($latestNews),
        ];
    }

    public function show(string $slug)
    {
        $news = model(NewsModel::class)
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('published_at <=', date('Y-m-d H:i:s'))
            ->first();

        if ($news === null) {
            throw new PageNotFoundException('Berita tidak ditemukan.');
        }

        $galleryImages = model(NewsImageModel::class)
            ->where('news_id', $news['id'])
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $images = [];
        if (! empty($news['thumbnail'])) {
            $images[] = $news['thumbnail'];
        }
        foreach ($galleryImages as $galleryImage) {
            if (! in_array($galleryImage['image'], $images, true)) {
                $images[] = $galleryImage['image'];
            }
        }

        return view('frontend/news/show', [
            'title' => $news['title'] . ' - Berita HIMA SI',
            'newsItem' => $news,
            'images' => $images,
        ]);
    }
}
