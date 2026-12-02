<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{

    public function test_root_redirects_to_the_hello_world_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/hello');
    }

    public function test_hello_world_page_displays_the_message_and_name(): void
    {
        $response = $this->get('/hello');

        $response
            ->assertOk()
            ->assertSee('Hello World')
            ->assertSee('Lyonel Oliver Dwiputra');
    }
}
