<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WelcomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_name_is_saved_and_returned_in_the_session_state(): void
    {
        $this->postJson('/welcome', ['name' => '  Rani  '])
            ->assertOk()
            ->assertJsonPath('name', 'Rani');

        $this->getJson('/state')
            ->assertOk()
            ->assertJsonPath('user_name', 'Rani');
    }
}
