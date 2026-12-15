<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesQuoteData;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use MakesQuoteData, RefreshDatabase;

    public function test_home_page_loads_with_the_main_texts(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('A Spotless Home for a Happier Tomorrow')
            ->assertSee('Concept project');
    }

    public function test_home_page_lists_only_active_services(): void
    {
        $this->makeService(['name' => 'Visible Cleaning']);
        $this->makeService(['name' => 'Hidden Cleaning', 'is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Visible Cleaning')
            ->assertDontSee('Hidden Cleaning');
    }
}
