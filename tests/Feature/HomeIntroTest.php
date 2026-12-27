<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The opening animation: on the home page only, with its script in place and the map's credit given. */
class HomeIntroTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_has_the_opening_animation(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('js/home-intro.js?v='.filemtime(public_path('js/home-intro.js')), false)
            ->assertSee('prefers-reduced-motion', false);
    }

    public function test_other_pages_do_not(): void
    {
        $this->get(route('policy.credits'))
            ->assertOk()
            ->assertDontSee('home-intro.js', false)
            ->assertSee('Sydney T2 map in the home page animation');
    }
}
