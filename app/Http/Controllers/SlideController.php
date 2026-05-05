<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use App\Models\SlideLabel;
use App\Models\Presentation;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function toggleBookmark(Request $request, Presentation $presentation, int $slideNumber)
    {
        $slide = Slide::firstOrCreate([
            'presentation_id' => $presentation->id,
            'slide_number' => $slideNumber,
        ]);

        $slide->update(['is_bookmarked' => !$slide->is_bookmarked]);

        return response()->json([
            'success' => true,
            'is_bookmarked' => $slide->is_bookmarked,
        ]);
    }

    public function addLabel(Request $request, Presentation $presentation, int $slideNumber)
    {
        $request->validate([
            'label' => 'required|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        $slide = Slide::firstOrCreate([
            'presentation_id' => $presentation->id,
            'slide_number' => $slideNumber,
        ]);

        $label = SlideLabel::create([
            'slide_id' => $slide->id,
            'label' => $request->label,
            'color' => $request->color ?? '#6366f1',
        ]);

        return response()->json(['success' => true, 'label' => $label]);
    }

    public function removeLabel(SlideLabel $label)
    {
        $label->delete();
        return response()->json(['success' => true]);
    }

    public function getSlideData(Presentation $presentation, int $slideNumber)
    {
        $slide = Slide::where('presentation_id', $presentation->id)
            ->where('slide_number', $slideNumber)
            ->with(['note', 'labels'])
            ->first();

        return response()->json(['slide' => $slide]);
    }

    public function reorder(Request $request, Presentation $presentation)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer',
        ]);

        // Reordering logic - update slide numbers
        foreach ($request->order as $position => $slideId) {
            Slide::where('id', $slideId)
                ->where('presentation_id', $presentation->id)
                ->update(['slide_number' => $position + 1]);
        }

        return response()->json(['success' => true]);
    }
}
