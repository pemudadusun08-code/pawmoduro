<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetVariantsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pet_variants_are_saved_in_the_session(): void
    {
        foreach (['cactus', 'sunflower', 'monstera', 'cat', 'rabbit', 'turtle'] as $pet) {
            $this->postJson('/pet', ['pet' => $pet])
                ->assertOk();

            $this->getJson('/state')
                ->assertOk()
                ->assertJsonPath('pet', $pet);
        }
    }
}
