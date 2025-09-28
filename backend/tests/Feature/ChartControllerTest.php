<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ChartControllerTest extends TestCase {
    /**
     * Test retrieving chart data.
     *
     * @return void
     */
    public function test_can_retrieve_chart_data() {
        $response = $this->getJson('/api/chart?symbol=AAPL&resolution=D&from=1735689600&to=1735776000');

        $response->assertStatus(200)
            ->assertJsonStructure([
                '*',
                [
                    't',
                    'o',
                    'h',
                    'l',
                    'c',
                    'v',
                ]
            ]);
    }
}
