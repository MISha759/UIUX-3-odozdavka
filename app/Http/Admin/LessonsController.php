<?php

namespace App\Http\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonsController extends Controller
{
    /**
     * Display a listing of the lessons.
     */
    public function index()
    {
        $lessons = Lesson::orderBy('created_at', 'desc')->paginate(15);
        
        return view('admin.lessons.index', compact('lessons'));
    }

    /**
     * Show the form for creating a new lesson.
     */
    public function create()
    {
        return view('admin.lessons.create');
    }

    /**
     * Store a newly created lesson in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
        ]);

        $lesson = Lesson::create([
            'title' => $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'content' => $validated['content'],
        ]);

        return redirect()->route('admin.lessons.detail', $lesson->id)
            ->with('success', 'Lekcia bola úspešne vytvorená!');
    }

    /**
     * Display the specified lesson.
     */
    public function detail($id)
    {
        $lesson = Lesson::findOrFail($id);
        
        return view('admin.lessons.detail', compact('lesson'));
    }

    /**
     * Show the form for editing the specified lesson.
     */
    public function edit($id)
    {
        $lesson = Lesson::findOrFail($id);
        
        return view('admin.lessons.edit', compact('lesson'));
    }

    /**
     * Update the specified lesson in storage.
     */
    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
        ]);

        $lesson->update([
            'title' => $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'content' => $validated['content'],
        ]);

        return redirect()->route('admin.lessons.edit', $lesson->id)
            ->with('success', 'Lekcia bola úspešne aktualizovaná!');
    }

    /**
     * Remove the specified lesson from storage.
     */
    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);
        $lesson->delete();

        return redirect()->route('admin.lessons.index')
            ->with('success', 'Lekcia bola úspešne odstránená!');
    }

    /**
     * Upload image for lesson content.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // Max 5MB
        ]);

        try {
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                
                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                
                // Store in public/storage/lessons directory
                $path = $image->storeAs('lessons', $filename, 'public');
                
                // Return URL
                $url = asset('storage/' . $path);
                
                return response()->json([
                    'success' => true,
                    'url' => $url,
                    'filename' => $filename
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Žiadny súbor nebol nahraný'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Chyba pri nahrávaní: ' . $e->getMessage()
            ], 500);
        }
    }
}
