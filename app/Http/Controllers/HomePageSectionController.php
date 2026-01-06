<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Services\HomePageContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomePageSectionController extends Controller
{
    public function __construct(private HomePageContentService $contentService)
    {
    }

    public function edit(): View
    {
        $sections = $this->contentService->getSections();

        return view('homepage.sections', compact('sections'));
    }

    public function update(Request $request): RedirectResponse
    {
        $section = $request->input('section');

        if (!array_key_exists($section, $this->contentService->defaults())) {
            abort(404);
        }

        $rules = $this->rules($section);

        $validated = $request->validate($rules, [], $this->attributes($section));

        $this->contentService->save($section, $validated);

        return redirect()
            ->route('homepage.sections.edit')
            ->with('status', 'Home page content updated successfully.');
    }

    protected function rules(?string $section): array
    {
        return match ($section) {
            'hero' => [
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:500',
                'search.where_placeholder' => 'required|string|max:120',
                'search.check_in_placeholder' => 'required|string|max:120',
                'search.check_out_placeholder' => 'required|string|max:120',
                'search.guests_placeholder' => 'required|string|max:120',
                'search.submit_label' => 'required|string|max:120',
                'search.action' => 'required|string|max:255',
            ],
            'highlights' => [
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:600',
                'items' => 'required|array|min:1',
                'items.*.title' => 'required|string|max:255',
                'items.*.location' => 'required|string|max:255',
                'items.*.description' => 'required|string|max:600',
                'items.*.image' => 'required|string|max:255',
                'items.*.rating' => 'nullable|string|max:20',
                'items.*.link' => 'nullable|string|max:255',
            ],
            'signature_villas' => [
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:600',
                'cta.label' => 'nullable|string|max:120',
                'cta.link' => 'nullable|string|max:255',
                'items' => 'required|array|min:1',
                'items.*.title' => 'required|string|max:255',
                'items.*.location' => 'required|string|max:255',
                'items.*.description' => 'required|string|max:600',
                'items.*.price' => 'required|string|max:60',
                'items.*.link' => 'nullable|string|max:255',
                'items.*.image' => 'required|string|max:255',
            ],
            'beyond' => [
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:600',
                'subheading_title' => 'required|string|max:255',
                'subheading_text' => 'required|string|max:600',
                'cta.label' => 'nullable|string|max:120',
                'cta.link' => 'nullable|string|max:255',
                'image' => 'required|string|max:255',
                'features' => 'required|array|min:1',
                'features.*.title' => 'required|string|max:255',
                'features.*.description' => 'required|string|max:600',
            ],
            'spotlight' => [
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:600',
                'items' => 'required|array|min:1',
                'items.*.title' => 'required|string|max:255',
                'items.*.location' => 'required|string|max:255',
                'items.*.description' => 'required|string|max:600',
                'items.*.price' => 'required|string|max:60',
                'items.*.link' => 'nullable|string|max:255',
                'items.*.image' => 'required|string|max:255',
            ],
            'local_stays' => [
                'title' => 'required|string|max:255',
                'subtitle' => 'required|string|max:600',
                'items' => 'required|array|min:1',
                'items.*.title' => 'required|string|max:255',
                'items.*.description' => 'required|string|max:600',
                'items.*.price' => 'required|string|max:60',
                'items.*.link' => 'nullable|string|max:255',
                'items.*.image' => 'required|string|max:255',
            ],
            'testimonials' => [
                'title' => 'required|string|max:255',
                'items' => 'required|array|min:1',
                'items.*.headline' => 'required|string|max:255',
                'items.*.rating' => 'required|integer|min:1|max:5',
                'items.*.quote' => 'required|string|max:700',
                'items.*.guest_name' => 'required|string|max:255',
                'items.*.avatar' => 'required|string|max:255',
            ],
            default => ['section' => 'required'],
        };
    }

    protected function attributes(?string $section): array
    {
        return [
            'items.*.image' => 'image path',
            'items.*.link' => 'link',
            'items.*.title' => 'title',
            'items.*.description' => 'description',
        ];
    }
}
