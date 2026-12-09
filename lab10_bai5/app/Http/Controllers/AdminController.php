<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function AuthLogin()
    {
        $admin_id = Session::get('admin_id');
        if ($admin_id) {
            return null;
        }
        return Redirect::to('/admin');
    }

    public function index()
    {
        return view('admin_login');
    }

    public function show_dashboard()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        return view('admin.dashboard');
    }

    public function dashboard(Request $request)
    {
        $admin_email = $request->admin_email;
        $admin_password = md5($request->admin_password);
        $result = DB::table('tbl_admin')
            ->where('admin_email', $admin_email)
            ->where('admin_password', $admin_password)
            ->first();

        if ($result) {
            Session::put('admin_name', $result->admin_name);
            Session::put('admin_id', $result->admin_id);
            return Redirect::to('/dashboard');
        }

        Session::put('message', 'Mật khẩu hoặc email không đúng, nhập lại nhé!');
        return Redirect::to('/admin');
    }

    public function logout()
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }
        Session::put('admin_name', null);
        Session::put('admin_id', null);
        return Redirect::to('/admin');
    }
}
