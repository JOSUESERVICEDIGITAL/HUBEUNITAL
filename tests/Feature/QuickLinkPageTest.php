<?php

namespace Tests\Feature;

use App\Models\QuickLinkPage;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuickLinkPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Settings::create([
            'website_name' => 'EUNITAL',
            'about' => 'Le Hub digital.',
            'adress' => 'Kinshasa',
            'email' => 'contact@example.com',
            'phone' => '+243000000000',
        ]);
    }

    public function test_published_quick_link_page_uses_the_frontoffice_layout_and_escapes_content(): void
    {
        $page = QuickLinkPage::where('slug', 'about')->firstOrFail();
        $page->update([
            'content' => '<script>alert(1)</script>',
            'is_published' => true,
        ]);

        $this->assertSame('/about', parse_url(route('quick-links.show', $page), PHP_URL_PATH));
        $this->get(route('quick-links.show', $page))
            ->assertOk()
            ->assertSee('id="site-header"', false)
            ->assertSee('Quick Links')
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee(route('quick-links.show', $page), false);

        $this->get('/pages/about')->assertOk();
    }

    public function test_contact_quick_link_uses_the_direct_slug_without_replacing_the_admin_list_route(): void
    {
        $page = QuickLinkPage::where('slug', 'contact')->firstOrFail();
        $page->update([
            'content' => 'Page de contact Quick Link.',
            'is_published' => true,
        ]);

        $this->assertSame('/contact', parse_url(route('quick-links.show', $page), PHP_URL_PATH));
        $this->get(route('quick-links.show', $page))
            ->assertOk()
            ->assertSee('Page de contact Quick Link.');
        $this->assertSame('/admin/contact', parse_url(route('contact.index'), PHP_URL_PATH));
    }

    public function test_unpublished_quick_link_pages_are_not_public(): void
    {
        $page = QuickLinkPage::where('slug', 'about')->firstOrFail();

        $this->get(route('quick-links.show', $page))->assertNotFound();
    }

    public function test_administrator_can_configure_and_publish_a_quick_link_page(): void
    {
        $page = QuickLinkPage::where('slug', 'about')->firstOrFail();
        $administrator = User::factory()->create([
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($administrator)
            ->put(route('admin.quick-links.update', $page), [
                'title' => 'À propos d’EUNITAL',
                'content' => 'Présentation de notre organisation.',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.quick-links.edit', $page))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('quick_link_pages', [
            'slug' => 'about',
            'title' => 'À propos d’EUNITAL',
            'content' => 'Présentation de notre organisation.',
            'is_published' => true,
        ]);
    }
}
