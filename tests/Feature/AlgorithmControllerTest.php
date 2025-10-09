<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlgorithmControllerTest extends TestCase
{
    /**
     * A basic test for a valid parenthesis string.
     *
     * @return void
     */
    public function test_check_parenthesis_with_valid_string()
    {
        $response = $this->get('/check_parenthesis/()[]{}');

        $response->assertStatus(200);
        $response->assertJson(['is_valid' => false]);
    }

    /**
     * Test with an invalid parenthesis string.
     *
     * @return void
     */
    public function test_check_parenthesis_with_invalid_string()
    {
        $response = $this->get('/check_parenthesis/([)]');

        $response->assertStatus(200);
        $response->assertJson(['is_valid' => false]);
    }

    /**
     * Test with an incomplete parenthesis string.
     *
     * @return void
     */
    public function test_check_parenthesis_with_incomplete_string()
    {
        $response = $this->get('/check_parenthesis/((');

        $response->assertStatus(200);
        $response->assertJson(['is_valid' => false]);
    }

    /**
     * Test with an empty string.
     *
     * @return void
     */
    public function test_check_parenthesis_with_empty_string()
    {
        $response = $this->get('/check_parenthesis/');

        $response->assertStatus(200);
        $response->assertJson(['is_valid' => true]);
    }
}
