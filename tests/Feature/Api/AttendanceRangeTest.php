<?php

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it can filter attendances by date range', function () {
    $user = User::factory()->create();

    // Create attendance inside range (Jan 5)
    Attendance::factory()->create([
        'user_id' => $user->id,
        'timestamp' => '2024-01-05 10:00:00',
    ]);

    // Create attendance outside range (Jan 1)
    Attendance::factory()->create([
        'user_id' => $user->id,
        'timestamp' => '2024-01-01 10:00:00',
    ]);

    // Create attendance outside range (Jan 10)
    Attendance::factory()->create([
        'user_id' => $user->id,
        'timestamp' => '2024-01-10 10:00:00',
    ]);

    $response = $this->getJson('/api/attendances?start_date=2024-01-04&end_date=2024-01-06');

    $response->assertStatus(200);

    // Should only have 1 record (Jan 5)
    $data = $response->json('data');
    expect($data)->toHaveCount(1);
    expect($data[0]['timestamp'])->toBe('2024-01-05 10:00:00');
});

test('it filters attendances by start_date and end_date query parameters', function () {
    $user = User::factory()->create();

    // Inside range
    Attendance::factory()->create(['user_id' => $user->id, 'timestamp' => '2024-02-15 12:00:00']);
    // Outside range (before)
    Attendance::factory()->create(['user_id' => $user->id, 'timestamp' => '2024-02-10 12:00:00']);
    // Outside range (after)
    Attendance::factory()->create(['user_id' => $user->id, 'timestamp' => '2024-02-20 12:00:00']);

    $response = $this->getJson('/api/attendances?start_date=2024-02-14&end_date=2024-02-16');

    $response->assertStatus(200)
             ->assertJsonCount(1, 'data')
             ->assertJsonPath('data.0.timestamp', '2024-02-15 12:00:00');
});
