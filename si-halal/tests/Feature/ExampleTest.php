<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_login_pages_are_separated_by_role(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login.admin'));

        $this->get(route('login.admin'))
            ->assertOk()
            ->assertSee('Masuk Admin')
            ->assertDontSee('Daftar sebagai Auditor');

        $this->get(route('login.auditor'))
            ->assertOk()
            ->assertSee('Masuk Auditor')
            ->assertSee('Daftar sebagai Auditor');
    }
}
