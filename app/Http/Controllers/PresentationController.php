<?php

namespace App\Http\Controllers;

use App\Models\Presentation;
use App\Models\Slide;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PresentationController extends Controller
{
    public function index()
    {
        $presentations = Presentation::latest()->get();
        return view('slides.index', compact('presentations'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,ppt,pptx|max:102400',
            'title' => 'required|string|max:255',
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $originalName = $file->getClientOriginalName();
        $storedName = Str::uuid() . '.' . $extension;

        $path = $file->storeAs('presentations', $storedName, 'public');

        $presentation = Presentation::create([
            'title' => $request->title,
            'original_filename' => $originalName,
            'stored_filename' => $storedName,
            'file_type' => $extension,
            'file_path' => $path,
            'total_slides' => 0,
            'status' => 'ready',
        ]);

        // Create a placeholder slide record (slides will be counted client-side for PDF)
        // For PPT files, we treat them as needing client-side rendering via PDF.js after conversion
        if ($extension === 'pdf') {
            // Slides will be created dynamically as user navigates
            $presentation->update(['status' => 'ready']);
        } else {
            $presentation->update(['status' => 'ready']);
        }

        return response()->json([
            'success' => true,
            'presentation' => $presentation,
            'redirect' => route('slides.view', $presentation->id),
        ]);
    }

    public function view(Presentation $presentation)
    {
        $slides = $presentation->slides()->with(['note', 'labels'])->get();
        $notes = $presentation->notes()->get()->keyBy('slide_number');

        return view('slides.view', compact('presentation', 'slides', 'notes'));
    }

    public function destroy(Presentation $presentation)
    {
        Storage::disk('public')->delete($presentation->file_path);
        $presentation->delete();

        return response()->json(['success' => true]);
    }

    public function updateSlideCount(Request $request, Presentation $presentation)
    {
        $request->validate(['total_slides' => 'required|integer|min:1']);

        $count = $request->total_slides;
        $presentation->update(['total_slides' => $count]);

        // Create slide records if they don't exist
        for ($i = 1; $i <= $count; $i++) {
            Slide::firstOrCreate([
                'presentation_id' => $presentation->id,
                'slide_number' => $i,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
