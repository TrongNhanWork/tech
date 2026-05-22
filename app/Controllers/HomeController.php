<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\DynamicContent;
use App\Models\Product;

final class HomeController extends Controller
{
    public function index(): void
    {
        $product = new Product();
        $dynamic = new DynamicContent();
        $activeFlashSale = $dynamic->activeFlashSale(10);

        $this->view('home/index', [
            'title' => 'TechZone - Siêu thị công nghệ',
            'featured' => $product->featured(8),
            'newProducts' => $product->filter(['sort' => 'newest'], 8, 0),
            'saleProducts' => $activeFlashSale['items'] ?? $product->filter(['sale' => 1, 'sort' => 'newest'], 8, 0),
            'activeFlashSale' => $activeFlashSale,
            'homeHeroMain' => $dynamic->banners('home_hero_main', 1),
            'homeHeroSide' => $dynamic->banners('home_hero_side', 3),
            'homeMiddleBanners' => $dynamic->banners('home_middle', 1),
            'serviceFeatures' => $dynamic->serviceFeatures(5),
            'menuCategories' => $dynamic->menuCategories(5),
            'categories' => (new Category())->active(),
            'brands' => (new Brand())->active(),
        ]);
    }

    public function about(): void
    {
        $this->view('home/about', ['title' => 'Giới thiệu - TechZone']);
    }

    public function contact(): void
    {
        $this->view('home/contact', ['title' => 'Liên hệ - TechZone']);
    }

    public function storeContact(): void
    {
        flash('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
        header('Location: ' . url('contact'));
        exit;
    }

    public function news(): void
    {
        $this->view('home/news', ['title' => 'Tin tức công nghệ - TechZone']);
    }
}
