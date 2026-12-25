<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** What the public demo changes (config/demo.php). */
class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_demo_says_what_it_is_and_stays_out_of_search(): void
    {
        config(['demo.enabled' => true]);
        $this->get('/')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('All the employees are made up')->assertDontSee('mailto:');

        config(['demo.index' => true]);
        $this->get('/')->assertOk()->assertHeaderMissing('X-Robots-Tag');
    }

    public function test_the_demo_refuses_every_write(): void
    {
        Route::middleware('web')->post('/something-new', fn () => 'saved');
        $this->post('/something-new')->assertOk();

        config(['demo.enabled' => true]);
        $this->post('/something-new')->assertForbidden();
    }

    public function test_outside_the_demo_nothing_changes(): void
    {
        $this->get('/')->assertOk()->assertHeaderMissing('X-Robots-Tag')->assertDontSee('This is a demo');
    }
}
