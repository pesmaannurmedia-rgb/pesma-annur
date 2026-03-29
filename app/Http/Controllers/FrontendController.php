<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function showPage($slug = '/')
    {
        if ($slug === '/') {
            $slug = 'beranda';
        }
        
        // Temukan halaman berdasarkan slug
        $page = Page::with(['sections' => function($query) {
            $query->where('is_active', true)->orderBy('order', 'asc')->with(['items' => function($q) {
                $q->where('is_active', true)->orderBy('order', 'asc');
            }]);
        }])->where('slug', $slug)->where('is_active', true)->first();

        // Jika halaman tidak ditemukan, kembalikan 404
        if (!$page) {
            abort(404);
        }

        return view('frontend.pages.dynamic', compact('page'));
    }
}
