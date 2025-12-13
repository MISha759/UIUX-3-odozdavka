<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonsPublicController extends Controller
{
    /**
     * Zobrazí hlavnú stránku so zoznamom všetkých lekcií.
     */
    public function index()
    {
        $lessons = Lesson::orderBy('created_at', 'desc')->paginate(12);
        
        return view('lessons.index', compact('lessons'));
    }

    /**
     * Zobrazí detail konkrétnej lekcie.
     */
    public function show($id)
    {
        $lesson = Lesson::findOrFail($id);
        
        return view('lessons.show', compact('lesson'));
    }
}
