<?php

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('it can fetch today attendances by default', function () {
    $user = User::factory()->create();
    
    // Create attendance for today
    Attendance::factory()->create([
        'user_id' => $user->id,
        'timestamp' => now(),
    ]);

    // Create attendance for yesterday
    Attendance::factory()->create([
        'user_id' => $user->id,
        'timestamp' => now()->subDay(),
    ]);

    $response = $this->getJson('/api/attendances');

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data');
});

test('it can filter attendances by user_id', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    Attendance::factory()->create(['user_id' => $user1->id, 'timestamp' => now()]);
    Attendance::factory()->create(['user_id' => $user2->id, 'timestamp' => now()]);

    $response = $this->getJson('/api/attendances?user_id=' . $user1->id);

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.user_id', $user1->id);
});

test('it can filter attendances by specific date', function () {
    $user = User::factory()->create();
    $date = '2024-01-01';

    Attendance::factory()->create([
        'user_id' => $user->id,
        'timestamp' => $date . ' 10:00:00',
    ]);

    Attendance::factory()->create([
        'user_id' => $user->id,
        'timestamp' => now(),
    ]);

    $response = $this->getJson('/api/attendances?date=' . $date);

    $response->assertStatus(200)
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.date', $date);
});
