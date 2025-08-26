<?php
namespace App\Controllers;

use App\Models\HeroModel;
use App\Models\ProductModel; // ✅ tambahkan ini
use App\Models\SectionHeaderModel;
use App\Models\TestimonialModel;

class Home extends BaseController
{
    public function index()
    {
        $heroModel = new HeroModel();
        $productModel = new ProductModel(); // ✅ panggil model produk
        $sectionHeaderModel = new SectionHeaderModel();
        $testimonialModel = new TestimonialModel();

        $heroes   = $heroModel->findAll(); 
        $products = $productModel->findAll(); // ✅ ambil semua produk
        $testimonials = $testimonialModel->findAll();

        $productHeader = $sectionHeaderModel
        ->where('section', 'products')
        ->first();


        $data = [
            'pageTitle' => 'Skincare — Glow Red',
            'heroes'    => $heroes,
            'products'  => $products, 
            'productHeader'  => $productHeader,
            'testimonials'  => $testimonials,
        ];

        return view('home', $data);
    }
}
