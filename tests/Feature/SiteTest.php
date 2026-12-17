<?php

namespace Tests\Feature;

use Tests\TestCase;

class SiteTest extends TestCase
{
    public function test_hub_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Firas Shamieh')
            ->assertSee('/dev');
    }

    public function test_dev_home_renders(): void
    {
        $this->get('/dev')
            ->assertOk()
            ->assertSee('Selected work')
            ->assertSee('Awkword')
            ->assertSee('3annak');
    }

    public function test_every_case_study_renders(): void
    {
        foreach (['voice-ordering', 'awkword', '3annak', 'rook', 'whitebeard'] as $slug) {
            $this->get("/dev/work/{$slug}")->assertOk();
        }
    }

    public function test_unknown_case_study_returns_404(): void
    {
        $this->get('/dev/work/does-not-exist')->assertNotFound()->assertSee('Signal');
        $this->get('/dev/work/UPPERCASE')->assertNotFound();
    }

    public function test_case_study_page_shows_its_facts(): void
    {
        $this->get('/dev/work/voice-ordering')
            ->assertOk()
            ->assertSee('Turning Arabic speech into a cart')
            ->assertSee('Seven scorers');
    }

    public function test_comedy_page_renders(): void
    {
        $this->get('/comedy')
            ->assertOk()
            ->assertSee('Smoking Kills')
            ->assertSee('awkwordcomedy');
    }

    public function test_hub_links_to_comedy(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('/comedy');
    }

    public function test_every_note_renders(): void
    {
        foreach ([
            'turning-arabic-speech-into-a-cart',
            'what-a-working-agent-harness-looks-like',
            'realtime-dispatch-with-laravel-reverb',
        ] as $slug) {
            $this->get("/dev/notes/{$slug}")->assertOk();
        }
    }

    public function test_unknown_note_returns_404(): void
    {
        $this->get('/dev/notes/does-not-exist')->assertNotFound();
    }

    public function test_catalogue_renders(): void
    {
        $this->get('/dev/proto/catalogue')
            ->assertOk()
            ->assertSee('Full catalogue')
            ->assertSee('ChessVision')
            ->assertSee('SendNoobs')
            ->assertSee('GIA Practice');
    }

    public function test_3annak_is_described_as_in_development(): void
    {
        $this->get('/dev/proto/catalogue')
            ->assertOk()
            ->assertSee('3annak is pre-launch and in development')
            ->assertDontSee('3annak is live');
    }

    public function test_public_pages_do_not_use_em_dashes(): void
    {
        foreach (['/', '/dev', '/comedy', '/dev/proto/catalogue', '/dev/work/awkword', '/dev/notes/turning-arabic-speech-into-a-cart'] as $route) {
            $this->get($route)->assertOk()->assertDontSee('—');
        }
    }
}
