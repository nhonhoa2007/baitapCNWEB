@extends('admin_layout')
@section('admin_content')
<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Thêm danh mục sản phẩm
            </header>
            <?php
                $message = Session::get('message');
                if ($message) {
                    echo '<span class="text-alert">' . $message . '</span>';
                    Session::put('message', null);
                }
            ?>
            <div class="panel-body">
                <div class="position-center">
                    <form role="form" action="{{ URL::to('/save-category-product') }}" method="post">
                        @csrf
                        <div class="form-group">
                            <label for="categoryName">Tên danh mục</label>
                            <input type="text" name="category_product_name" class="form-control" id="categoryName" placeholder="Tên danh mục" required>
                        </div>
                        <div class="form-group">
                            <label for="categorySlug">Slug</label>
                            <input type="text" name="slug_category_product" class="form-control" id="categorySlug" placeholder="Slug danh mục" required>
                        </div>
                        <div class="form-group">
                            <label for="categoryDesc">Mô tả danh mục</label>
                            <textarea style="resize: none" rows="6" class="form-control" name="category_product_desc" id="categoryDesc" placeholder="Mô tả danh mục"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="categoryKeywords">Từ khóa danh mục</label>
                            <textarea style="resize: none" rows="4" class="form-control" name="category_product_keywords" id="categoryKeywords" placeholder="Từ khóa danh mục"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="categoryStatus">Hiển thị</label>
                            <select name="category_product_status" id="categoryStatus" class="form-control input-sm m-bot15">
                                <option value="0">Ẩn</option>
                                <option value="1">Hiển thị</option>
                            </select>
                        </div>
                        <button type="submit" name="add_category_product" class="btn btn-info">Thêm danh mục</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
