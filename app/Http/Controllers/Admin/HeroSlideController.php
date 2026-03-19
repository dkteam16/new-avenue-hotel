<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSlideController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order')->get();
        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create()
    {
        $slide = new HeroSlide;
        return view('admin.hero-slides.form', compact('slide'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data = $this->handleImage($request, $data);
        HeroSlide::create($data);
        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide created.');
    }

    public function show(HeroSlide $heroSlide)
    {
        return redirect()->route('admin.hero-slides.edit', $heroSlide);
    }

    public function edit(HeroSlide $heroSlide)
    {
        $slide = $heroSlide;
        return view('admin.hero-slides.form', compact('slide'));
    }

    public function update(Request $request, HeroSlide $heroSlide)
    {
        $data = $this->validated($request);
        $data = $this->handleImage($request, $data, $heroSlide);
        $heroSlide->update($data);
        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide updated.');
    }

    public function destroy(HeroSlide $heroSlide)
    {
        if ($heroSlide->bg_image) {
            Storage::disk('public')->delete($heroSlide->bg_image);
        }
        $heroSlide->delete();
        return redirect()->route('admin.hero-slides.index')->with('success', 'Slide deleted.');
    }

    public function toggle(HeroSlide $heroSlide)
    {
        $heroSlide->update(['is_active' => !$heroSlide->is_active]);
        return back()->with('success', 'Slide toggled.');
    }

    public function reorder(Request $request)
    {
        foreach ($request->order as $i => $id) {
            HeroSlide::where('id', $id)->update(['sort_order' => $i]);
        }
        return response()->json(['ok' => true]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title'              => 'nullable|string|max:120',
            'title_highlight'    => 'nullable|string|max:120',
            'subtitle'           => 'nullable|string|max:400',
            'badge_text'         => 'nullable|string|max:80',
            'label_text'         => 'nullable|string|max:120',
            'pills'              => 'nullable|string',
            'primary_btn_text'   => 'nullable|string|max:60',
            'primary_btn_url'    => 'nullable|string|max:300',
            'secondary_btn_text' => 'nullable|string|max:60',
            'secondary_btn_url'  => 'nullable|string|max:300',
            'bg_color'           => 'nullable|string|max:20',
            'sort_order'         => 'nullable|integer',
        ]);

        if (!empty($data['pills'])) {
            $data['pills'] = array_values(array_filter(
                array_map('trim', explode(',', $data['pills']))
            ));
        } else {
            $data['pills'] = [];
        }

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function handleImage(Request $request, array $data, ?HeroSlide $existing = null): array
    {
        $request->validate(['bg_image' => 'nullable|image|max:4096']);

        if ($request->hasFile('bg_image')) {
            if ($existing?->bg_image) {
                Storage::disk('public')->delete($existing->bg_image);
            }
            $data['bg_image'] = $request->file('bg_image')->store('hero-slides', 'public');
        }

        return $data;
    }
}
