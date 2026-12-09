<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    private function activeCategories()
    {
        return DB::table('tbl_category_product')
            ->where('category_status', '1')
            ->orderBy('category_id', 'desc')
            ->get();
    }

    public function index()
    {
        $cate_product = $this->activeCategories();
        return view('pages.home')->with('category', $cate_product);
    }

    public function product()
    {
        $cate_product = $this->activeCategories();
        return view('pages.product')->with('category', $cate_product);
    }

    public function news()
    {
        $cate_product = $this->activeCategories();
        return view('pages.news')->with('category', $cate_product);
    }

    public function contact()
    {
        $cate_product = $this->activeCategories();
        return view('pages.contact')->with('category', $cate_product);
    }

    public function show_category_home($slug_category_product)
    {
        $cate_product = $this->activeCategories();
        $category_by_slug = DB::table('tbl_category_product')
            ->where('slug_category_product', $slug_category_product)
            ->first();

        return view('pages.category_products')
            ->with('category', $cate_product)
            ->with('category_info', $category_by_slug);
    }
}
