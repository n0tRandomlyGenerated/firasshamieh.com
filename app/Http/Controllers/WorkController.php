<?php

namespace App\Http\Controllers;

use App\Support\MarkdownContent;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function show(string $slug): View
    {
        return view('dev.work.show', MarkdownContent::fromSlug('work', $slug));
    }
}
