<?php

namespace App\Http\Controllers;

use App\Models\QuickLinkPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
}
