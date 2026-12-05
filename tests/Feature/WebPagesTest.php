<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_migrated_web_pages_render_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/module', '/module/1', '/news', '/news/1', '/quiz', '/forum', '/lens-ai', '/auth', '/admin/konten', '/admin/profile'] as $route) {
            $this->get($route)->assertOk();
        }
    }
}

