<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ModulePlaceholderController extends Controller
{
    public function __invoke(string $title, string $description): View
    {
        return view('admin.placeholder', [
            'title' => $title,
            'description' => $description,
        ]);
    }
}
