@extends('layout')
@section('title', ($category_info ? $category_info->category_name : 'Danh mục') . ' | E-Shopper')
@section('content')
<div class="features_items">
	<h2 class="title text-center">
		{{ $category_info ? $category_info->category_name : 'Danh mục sản phẩm' }}
	</h2>
	@if($category_info)
		<p class="text-center" style="margin-bottom: 20px;">{{ $category_info->category_desc }}</p>
	@endif
	<div class="col-sm-4">
		<div class="product-image-wrapper">
			<div class="single-products">
				<div class="productinfo text-center">
					<img src="{{ asset('frontend/images/home/product1.jpg') }}" alt="" />
					<h2>$56</h2>
					<p>Easy Polo Black Edition</p>
					<a href="#" class="btn btn-default add-to-cart"><i class="fa fa-shopping-cart"></i>Add to cart</a>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
