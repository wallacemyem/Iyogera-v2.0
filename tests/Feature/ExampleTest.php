<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guests_are_sent_to_the_public_site(): void
    {
        $this->get('/')->assertRedirect('https://home.iyogera.com');
    }
}
