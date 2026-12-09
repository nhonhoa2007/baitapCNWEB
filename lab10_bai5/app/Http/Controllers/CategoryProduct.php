<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class CategoryProduct extends Controller
{
    public function AuthLogin()
    {
        $admin_id = Session::get('admin_id');
        if ($admin_id) {
            return null;
        }
        return Redirect::to('/admin');
    }

    public function add_category_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        return view('admin.add_category_product');
    }

    public function all_category_product()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        $all_category_product = DB::table('tbl_category_product')->get();
        return view('admin.all_category_product')->with('all_category_product', $all_category_product);
    }

    public function save_category_product(Request $request)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        $data = [];
        $data['category_name'] = $request->category_product_name;
        $data['category_product_keywords'] = $request->category_product_keywords ?? '';
        $data['slug_category_product'] = $request->slug_category_product;
        $data['category_desc'] = $request->category_product_desc ?? '';
        $data['category_status'] = $request->category_product_status;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('tbl_category_product')->insert($data);
        Session::put('message', 'Thêm danh mục sản phẩm thành công');
        return Redirect::to('/add-category-product');
    }

    public function unactive_category_product($category_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        DB::table('tbl_category_product')
            ->where('category_id', $category_product_id)
            ->update(['category_status' => 0]);
        Session::put('message', 'Ẩn danh mục sản phẩm, update thành công');
        return Redirect::to('/all-category-product');
    }

    public function active_category_product($category_product_id)
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        DB::table('tbl_category_product')
            ->where('category_id', $category_product_id)
            ->update(['category_status' => 1]);
        Session::put('message', 'Kích hoạt danh mục sản phẩm thành công');
        return Redirect::to('/all-category-product');
    }
}
