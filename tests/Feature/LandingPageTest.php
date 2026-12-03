<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    public function test_landing_page_contains_matching_navigation_links_and_section_targets(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('href="#how-it-works"', false)
            ->assertSee('href="#mascot"', false)
            ->assertSee('id="how-it-works"', false)
            ->assertSee('id="mascot"', false)
            ->assertSee('data-section-track', false)
            ->assertSee('data-section-viewport', false);
    }
}
