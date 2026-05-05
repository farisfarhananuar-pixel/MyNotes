<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Slide;
use App\Models\Presentation;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function save(Request $request, Presentation $presentation)
    {
        $request->validate([
            'slide_number' => 'required|integer|min:1',
            'content' => 'nullable|string',
        ]);

        $slide = Slide::firstOrCreate([
            'presentation_id' => $presentation->id,
            'slide_number' => $request->slide_number,
        ]);

        $plainText = strip_tags($request->content);

        $note = Note::updateOrCreate(
            [
                'presentation_id' => $presentation->id,
                'slide_id' => $slide->id,
                'slide_number' => $request->slide_number,
            ],
            [
                'content' => $request->content,
                'content_plain' => $plainText,
            ]
        );

        return response()->json([
            'success' => true,
            'note' => $note,
            'saved_at' => now()->format('H:i:s'),
        ]);
    }

    public function get(Presentation $presentation, int $slideNumber)
    {
        $note = Note::where('presentation_id', $presentation->id)
            ->where('slide_number', $slideNumber)
            ->first();

        return response()->json([
            'note' => $note,
        ]);
    }

    public function search(Request $request, Presentation $presentation)
    {
        $query = $request->get('q', '');

        $notes = Note::where('presentation_id', $presentation->id)
            ->where('content_plain', 'LIKE', "%{$query}%")
            ->get();

        return response()->json(['notes' => $notes]);
    }

    public function exportPdf(Presentation $presentation)
    {
        $notes = Note::where('presentation_id', $presentation->id)
            ->orderBy('slide_number')
            ->get();

        $pdf = app('dompdf.wrapper');
        $pdf->loadView('slides.export-notes', compact('presentation', 'notes'));

        return $pdf->download($presentation->title . '-notes.pdf');
    }
}
