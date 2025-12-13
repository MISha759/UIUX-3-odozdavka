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
        
        // Парсим заголовки из контента
        $themes = $this->parseThemes($lesson->content);
        
        return view('lessons.show', compact('lesson', 'themes'));
    }
    
    /**
     * Парсит заголовки из markdown контента
     */
    private function parseThemes($content)
    {
        $themes = [];
        $lines = explode("\n", $content);
        $currentThemeIndex = null;
        $index = 0;
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            // H1 или H2 - главная тема
            if (preg_match('/^##?\s+(.+)$/', $line, $matches)) {
                $themes[] = [
                    'id' => 'heading-' . $index,
                    'text' => $matches[1],
                    'subthemes' => []
                ];
                $currentThemeIndex = count($themes) - 1;
                $index++;
            }
            // H3 - подтема
            elseif (preg_match('/^###\s+(.+)$/', $line, $matches) && $currentThemeIndex !== null) {
                $themes[$currentThemeIndex]['subthemes'][] = [
                    'id' => 'heading-' . $index,
                    'text' => $matches[1]
                ];
                $index++;
            }
        }
        
        return $themes;
    }
}
