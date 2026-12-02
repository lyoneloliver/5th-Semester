<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\StoreSettingModel;

class HomeController extends BaseController
{
    public function index()
    {
        $categories = (new CategoryModel())
            ->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();

        $products = (new ProductModel())
            ->select('products.*')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->groupStart()
                ->where('categories.is_active', 1)
                ->orWhere('products.category_id', null)
            ->groupEnd()
            ->where('products.status', 'active')
            ->orderBy('products.id', 'DESC')
            ->findAll(8);

        $featuredProducts = (new ProductModel())
            ->select('products.*')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->groupStart()
                ->where('categories.is_active', 1)
                ->orWhere('products.category_id', null)
            ->groupEnd()
            ->where('products.status', 'active')
            ->where('products.is_featured', 1)
            ->orderBy('products.id', 'DESC')
            ->findAll(5);

        return view('frontend/home', [
            'categories' => $categories,
            'products' => $products,
            'featuredProducts' => $featuredProducts,
            'storeSettings' => (new StoreSettingModel())->find(1),
        ]);
    }
}
