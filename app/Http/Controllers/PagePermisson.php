<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PagePermission as Page_Permisson;

class PagePermisson extends Controller
{
    public function index()
    {
        $pages = Page_Permisson::all();

        return view('admin.main-content.PagesPermission.index', [
            'pages' => $pages,
        ]);
    }
}
