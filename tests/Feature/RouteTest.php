<?php

use App\Models\Result;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Lottery;

beforeEach(function () {
    Cache::flush();
    Lottery::alwaysLose();
});

describe('auth', function () {
    test('"login" redirects to Filament login page', function () {
        $response = $this->get('/login');

        $response->assertRedirect('/admin/login')
            ->assertStatus(302);
    });
});

describe('page', function () {
    test('can render "home" route', function () {
        config()->set('speedtest.public_dashboard', true);

        Result::factory()->create();

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Dashboard');
    });

    test('renders the notifications component on the "home" route', function () {
        config()->set('speedtest.public_dashboard', true);

        Result::factory()->create();

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSeeLivewire('notifications');
    });

    test('can render "getting-started" route', function () {
        $response = $this->get('/getting-started');

        $response->assertStatus(200)
            ->assertSee('Getting Started');
    });

    test('renders Persian onboarding with RTL document direction', function () {
        app()->setLocale('fa');

        $this->get('/getting-started')
            ->assertOk()
            ->assertSee('lang="fa"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('شروع کار')
            ->assertSee('پنل مدیریت');
    });

    test('switches display locale in the session and restores the server default', function () {
        app()->setLocale('en');

        $this->post('/display-language', ['locale' => 'fa', 'destination' => 'getting-started'])
            ->assertRedirect('/getting-started')
            ->assertSessionHas('display_locale', 'fa');

        $this->get('/getting-started')->assertOk()->assertSee('dir="rtl"', false)->assertSee('شروع کار');
        expect(app()->getLocale())->toBe('en');

        $this->post('/display-language', ['locale' => 'default', 'destination' => 'getting-started'])
            ->assertRedirect('/getting-started')
            ->assertSessionMissing('display_locale');

        $this->get('/getting-started')->assertOk()->assertSee('Getting Started');
    });

    test('rejects invalid language choices and external redirect targets', function () {
        $this->postJson('/display-language', ['locale' => 'xx', 'destination' => 'https://example.com'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['locale', 'destination']);
    });

    test('renders Persian Apprise results without changing technical values', function () {
        app()->setLocale('fa');

        $content = view('apprise.speedtest-completed', [
            'service' => 'Ookla',
            'serverName' => 'Example',
            'serverId' => 123,
            'isp' => 'Example ISP',
            'ping' => '12 ms',
            'download' => '100 Mbps',
            'upload' => '20 Mbps',
            'packetLoss' => 0,
            'speedtest_url' => 'https://example.com/result',
            'url' => 'https://example.com/dashboard',
        ])->render();

        expect($content)
            ->toContain('تست سرعت جدیدی')
            ->toContain('دانلود')
            ->toContain('100 Mbps')
            ->toContain('https://example.com/result');
    });

    test('can render "admin" route when authenticated', function () {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/admin');

        $response->assertStatus(200);
    });
});

describe('redirects', function () {
    test('redirect "admin" to login page when not authenticated', function () {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login')
            ->assertStatus(302);
    });

    test('redirect "home" to login page when public dashboard is disabled', function () {
        config()->set('speedtest.public_dashboard', false);

        Result::factory()->create();

        $response = $this->get('/');

        $response->assertRedirect('/admin/login')
            ->assertStatus(302);
    });

    test('redirect "home" route to "getting-started" when there are no results', function () {
        $response = $this->get('/');

        $response->assertRedirect('/getting-started')
            ->assertStatus(302);
    });
});
