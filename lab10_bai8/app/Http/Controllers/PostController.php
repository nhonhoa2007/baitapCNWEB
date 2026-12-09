<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return redirect('/admin/create');
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $messages = [
            'title.required' => 'Tiêu đề bắt buộc nhập',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự',
            'description.required' => 'Nội dung mô tả bắt buộc nhập',
        ];

        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ], $messages);

        return redirect('/admin/create')->with('success', 'Dữ liệu hợp lệ! Đã gửi thành công: ' . $validated['title']);
    }
}
