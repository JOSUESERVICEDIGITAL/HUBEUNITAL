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
        if ($quickLinkPage->slug === 'privacy-policy') {
            return $this->updatePrivacyPolicy($request, $quickLinkPage);
        }
        if ($quickLinkPage->slug === 'terms-and-conditions') {
            return $this->updateTerms($request, $quickLinkPage);
        }
        if ($quickLinkPage->slug === 'services') {
            return $this->updateServices($request, $quickLinkPage);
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

    private function updatePrivacyPolicy(Request $request, QuickLinkPage $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'content' => ['nullable', 'string', 'max:50000'],
            'is_published' => ['required', 'boolean'],
            'privacy_data.tagline' => ['nullable', 'string', 'max:180'],
            'privacy_data.intro' => ['nullable', 'string', 'max:3000'],
            'privacy_data.controller' => ['nullable', 'string', 'max:2000'],
            'privacy_data.data_collected' => ['nullable', 'string', 'max:5000'],
            'privacy_data.purposes' => ['nullable', 'string', 'max:5000'],
            'privacy_data.legal_basis' => ['nullable', 'string', 'max:4000'],
            'privacy_data.sharing' => ['nullable', 'string', 'max:4000'],
            'privacy_data.retention' => ['nullable', 'string', 'max:4000'],
            'privacy_data.security' => ['nullable', 'string', 'max:4000'],
            'privacy_data.cookies' => ['nullable', 'string', 'max:4000'],
            'privacy_data.rights' => ['nullable', 'string', 'max:5000'],
            'privacy_data.contact' => ['nullable', 'string', 'max:2000'],
            'privacy_data.last_updated' => ['nullable', 'string', 'max:80'],
        ]);

        $page->title = $validated['title'];
        $page->content = $validated['content'] ?? null;
        $page->is_published = $validated['is_published'];
        $page->privacy_data = array_merge($page->privacy_data ?? [], $validated['privacy_data'] ?? []);
        $page->save();

        return redirect()->route('admin.quick-links.edit', $page)->with('success', 'La page Privacy & Policy a été mise à jour.');
    }

    private function updateTerms(Request $request, QuickLinkPage $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'content' => ['nullable', 'string', 'max:50000'],
            'is_published' => ['required', 'boolean'],
            'terms_data.tagline' => ['nullable', 'string', 'max:180'],
            'terms_data.intro' => ['nullable', 'string', 'max:3000'],
            'terms_data.scope' => ['nullable', 'string', 'max:4000'],
            'terms_data.services' => ['nullable', 'string', 'max:5000'],
            'terms_data.account' => ['nullable', 'string', 'max:4000'],
            'terms_data.user_conduct' => ['nullable', 'string', 'max:5000'],
            'terms_data.orders_payments' => ['nullable', 'string', 'max:5000'],
            'terms_data.intellectual_property' => ['nullable', 'string', 'max:4000'],
            'terms_data.liability' => ['nullable', 'string', 'max:4000'],
            'terms_data.external_services' => ['nullable', 'string', 'max:3000'],
            'terms_data.changes' => ['nullable', 'string', 'max:3000'],
            'terms_data.contact' => ['nullable', 'string', 'max:2000'],
            'terms_data.effective_date' => ['nullable', 'string', 'max:80'],
        ]);

        $page->title = $validated['title'];
        $page->content = $validated['content'] ?? null;
        $page->is_published = $validated['is_published'];
        $page->terms_data = array_merge($page->terms_data ?? [], $validated['terms_data'] ?? []);
        $page->save();

        return redirect()->route('admin.quick-links.edit', $page)->with('success', 'La page Terms & Conditions a été mise à jour.');
    }

    private function updateServices(Request $request, QuickLinkPage $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'content' => ['nullable', 'string', 'max:50000'],
            'is_published' => ['required', 'boolean'],
            'services_data.tagline' => ['nullable', 'string', 'max:180'],
            'services_data.intro' => ['nullable', 'string', 'max:3000'],
            'services_data.purpose' => ['nullable', 'string', 'max:2000'],
            'services_data.cards' => ['required', 'array', 'size:15'],
            'services_data.cards.*.name' => ['required', 'string', 'max:120'],
            'services_data.cards.*.summary' => ['required', 'string', 'max:500'],
            'services_data.cards.*.is_visible' => ['required', 'boolean'],
            'services_page_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:12288'],
            'remove_services_page_image' => ['nullable', 'boolean'],
            'service_images' => ['nullable', 'array'],
            'service_images.*' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:8192'],
            'remove_service_images' => ['nullable', 'array'],
            'remove_service_images.*' => ['nullable', 'boolean'],
        ]);

        $data = $page->services_data ?? [];
        $data = array_merge($data, $validated['services_data'] ?? []);
        $cards = $data['cards'] ?? [];
        $oldCards = $page->services_data['cards'] ?? [];
        foreach ($cards as $index => &$card) {
            $card = array_merge($oldCards[$index] ?? [], $card);
            $upload = $request->file('service_images.'.$index);
            $remove = $request->boolean('remove_service_images.'.$index);
            if ($upload || $remove) {
                if (!empty($oldCards[$index]['image_path'])) Storage::disk('public')->delete($oldCards[$index]['image_path']);
                $card['image_path'] = $upload ? $upload->store('services/chambers', 'public') : null;
            }
        }
        unset($card);
        $data['cards'] = array_values($cards);
        if ($request->hasFile('services_page_image') || $request->boolean('remove_services_page_image')) {
            $oldHero = $page->services_data['hero_image_path'] ?? null;
            if ($oldHero) Storage::disk('public')->delete($oldHero);
            $data['hero_image_path'] = $request->hasFile('services_page_image')
                ? $request->file('services_page_image')->store('services/page', 'public')
                : null;
        }

        $page->title = $validated['title'];
        $page->content = $validated['content'] ?? null;
        $page->is_published = $validated['is_published'];
        $page->services_data = $data;
        $page->save();

        return redirect()->route('admin.quick-links.edit', $page)->with('success', 'La page Services a été mise à jour.');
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
