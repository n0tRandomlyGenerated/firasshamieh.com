<?php

namespace App\Http\Controllers;

use App\Support\MarkdownContent;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function show(string $slug): View
    {
        return view('dev.notes.show', MarkdownContent::fromSlug('notes', $slug));
    }
}
