<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('shop.page', [
            'title' => __('ui.nav.company'),
            'key' => 'about',
        ]);
    }

    public function show(string $page): View
    {
        $title = config('shop.pages.'.$page);

        abort_unless(is_string($title), 404);

        return view('shop.page', [
            'title' => $title,
            'key' => $page,
        ]);
    }
}
