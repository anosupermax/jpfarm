<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_successfully(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('JP-Ubuntu')
            ->assertSee('Crop Production')
            ->assertSee('Adamade Peter Adamade');
    }

    public function test_about_page_lists_the_mission_values_and_team(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Our mission')
            ->assertSee('Our vision')
            ->assertSee('Stewardship')
            ->assertSee('Lukman Bello');
    }

    public function test_farms_page_lists_all_six_services(): void
    {
        $this->get(route('farms'))
            ->assertOk()
            ->assertSee('Crop Production')
            ->assertSee('Livestock &amp; Animal Husbandry', false)
            ->assertSee('Agro-Processing &amp; Value Addition', false)
            ->assertSee('Outgrower &amp; Community Programmes', false)
            ->assertSee('Farm-to-Market Supply')
            ->assertSee('Farm Advisory &amp; Training', false);
    }

    public function test_gallery_page_renders_every_photo(): void
    {
        $response = $this->get(route('gallery'))->assertOk();

        $response
            ->assertSee('data-gallery-filter', false)
            ->assertSee('data-lightbox', false);

        $this->assertSame(19, substr_count($response->getContent(), 'data-gallery-item'));
    }

    public function test_contact_page_renders_the_form_and_contact_details(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('How can we help?')
            ->assertSee('18 Bola Ajibola Crescent')
            ->assertSee('Send a message');
    }
}
