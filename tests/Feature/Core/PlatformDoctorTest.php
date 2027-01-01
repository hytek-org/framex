<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

test('framex doctor command runs diagnostic health checks successfully', function () {
    $this->artisan('framex:doctor')
        ->expectsOutputToContain('PHP Version (>= 8.3)')
        ->expectsOutputToContain('Connection Status')
        ->expectsOutputToContain('Storage & Cache Writable')
        ->expectsOutputToContain('FrameX Modules Status')
        ->expectsOutputToContain('Registered Blueprints')
        ->assertSuccessful();
});

    test('framex doctor does not expose database connection exception details', function () {
        DB::shouldReceive('connection')
            ->once()
            ->andThrow(new RuntimeException('doctor-secret-details'));

        $exitCode = Artisan::call('framex:doctor');
        $output = Artisan::output();

        expect($exitCode)->toBe(1)
        ->and($output)->toContain('FAILED (verify database configuration and connectivity)')
        ->and($output)->not->toContain('doctor-secret-details');
    });
