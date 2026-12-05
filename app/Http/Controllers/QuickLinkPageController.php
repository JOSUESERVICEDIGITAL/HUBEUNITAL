<?php

namespace App\Http\Controllers;

use App\Models\QuickLinkPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuickLinkPageController extends Controller
{
    public function index(): View
    {
        $pages = QuickLinkPage::query()
            ->orderBy('sort_order')
            ->get();

        return view('back.quick-links.index', compact('pages'));
    }

    public function edit(QuickLinkPage $quickLinkPage): View
    {
        return view('back.quick-links.edit', compact('quickLinkPage'));
    }

    public function update(Request $request, QuickLinkPage $quickLinkPage): RedirectResponse
    {
        if ($quickLinkPage->slug === 'about') {
            return $this->updateAbout($request, $quickLinkPage);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'content' => ['nullable', 'string', 'max:50000', 'required_if:is_published,1'],
            'is_published' => ['required', 'boolean'],
        ]);

        $quickLinkPage->update($validated);

        return redirect()
            ->route('admin.quick-links.edit', $quickLinkPage)
            ->with('success', 'La page Quick Link a été mise à jour.');
    }

    public function show(QuickLinkPage $quickLinkPage): View
    {
        abort_unless($quickLinkPage->is_published, 404);

        return view('fronto.quick-links.show', compact('quickLinkPage'));
    }

    private function updateAbout(Request $request, QuickLinkPage $page): RedirectResponse
    {
        $request->merge(['about_data' => array_merge([
            'access_mode' => $page->about_data['access_mode'] ?? 'paid',
            'currency' => $page->about_data['currency'] ?? 'FCFA',
        ], $request->input('about_data', []))]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'content' => ['nullable', 'string', 'max:50000'],
            'is_published' => ['required', 'boolean'],
            'about_data.tagline' => ['nullable', 'string', 'max:180'],
            'about_data.intro' => ['nullable', 'string', 'max:3000'],
            'about_data.who' => ['nullable', 'string', 'max:3000'],
            'about_data.vision' => ['nullable', 'string', 'max:2000'],
            'about_data.mission' => ['nullable', 'string', 'max:2000'],
            'about_data.approach' => ['nullable', 'string', 'max:2000'],
            'about_data.location' => ['nullable', 'string', 'max:2000'],
            'about_data.founder_text' => ['nullable', 'string', 'max:2000'],
            'about_data.chambers' => ['nullable', 'string', 'max:4000'],
            'about_data.business_description' => ['nullable', 'string', 'max:1500'],
            'about_data.access_mode' => ['required', Rule::in(['free', 'paid'])],
            'about_data.price' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'about_data.currency' => ['required', 'string', 'max:12'],
            'about_data.button_text' => ['nullable', 'string', 'max:80'],
            'about_data.download_enabled' => ['nullable', 'boolean'],
            'about_data.show_logo' => ['nullable', 'boolean'],
            'about_data.show_hub' => ['nullable', 'boolean'],
            'about_data.show_founder' => ['nullable', 'boolean'],
            'about_data.show_vision' => ['nullable', 'boolean'],
            'about_data.show_mission' => ['nullable', 'boolean'],
            'about_data.show_chambers' => ['nullable', 'boolean'],
            'about_data.show_location' => ['nullable', 'boolean'],
            'about_data.show_business' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'hub_photo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:8192'],
            'founder_photo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:8192'],
            'business_plan' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $data = array_merge($page->about_data ?? [], $validated['about_data'] ?? []);
        foreach (['download_enabled', 'show_logo', 'show_hub', 'show_founder', 'show_vision', 'show_mission', 'show_chambers', 'show_location', 'show_business'] as $toggle) {
            $data[$toggle] = $request->boolean('about_data.'.$toggle);
        }

        foreach (['logo', 'hub_photo', 'founder_photo'] as $field) {
            $remove = $request->boolean('remove_'.$field);
            if ($request->hasFile($field) || $remove) {
                $old = $data[$field.'_path'] ?? null;
                if ($old) Storage::disk('public')->delete($old);
                $data[$field.'_path'] = $request->hasFile($field)
                    ? $request->file($field)->store('about', 'public')
                    : null;
            }
        }

        if ($request->hasFile('business_plan') || $request->boolean('remove_business_plan')) {
            if ($page->business_plan_path) Storage::disk('about_private')->delete($page->business_plan_path);
            $page->business_plan_path = $request->hasFile('business_plan')
                ? $request->file('business_plan')->store('business-plan', 'about_private')
                : null;
            $data['business_plan_filename'] = $request->hasFile('business_plan')
                ? $request->file('business_plan')->getClientOriginalName()
                : null;
            $data['business_plan_imported_at'] = $request->hasFile('business_plan') ? now()->toDateTimeString() : null;
        }

        $page->title = $validated['title'];
        $page->content = $validated['content'] ?? null;
        $page->is_published = $validated['is_published'];
        $page->about_data = $data;
        $page->save();

        return redirect()->route('admin.quick-links.edit', $page)->with('success', 'La page À propos a été mise à jour.');
    }

    public function businessPlanPreview(QuickLinkPage $quickLinkPage): StreamedResponse
    {
        abort_unless($quickLinkPage->slug === 'about' && $quickLinkPage->business_plan_path, 404);
        return Storage::disk('about_private')->response(
            $quickLinkPage->business_plan_path,
            $quickLinkPage->about_data['business_plan_filename'] ?? 'business-plan.pdf',
            ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline']
        );
    }

    public function downloadBusinessPlan(QuickLinkPage $quickLinkPage): StreamedResponse
    {
        abort_unless($quickLinkPage->slug === 'about' && $quickLinkPage->is_published, 404);
        $data = $quickLinkPage->about_data ?? [];
        abort_unless(($data['show_business'] ?? false) && ($data['download_enabled'] ?? false), 404);
        abort_unless(($data['access_mode'] ?? 'paid') === 'free', 403, 'Le téléchargement payant nécessite une validation de paiement côté serveur.');
        abort_unless($quickLinkPage->business_plan_path, 404);

        return Storage::disk('about_private')->download(
            $quickLinkPage->business_plan_path,
            $data['business_plan_filename'] ?? 'business-plan-eunital.pdf'
        );
    }
}
