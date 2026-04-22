<?php

use App\Models\Transaction;
use App\Models\User;

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('user can log in and see dashboard', function () {
    $user = User::factory()->create([
        'email' => 'admin@etrx.test',
        'password' => 'password',
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($user);

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('Dashboard Transaksi');
});

test('authenticated user can create and delete a transaction', function () {
    $user = User::factory()->create([
        'password' => 'password',
    ]);

    $this->actingAs($user);

    $this->post('/transactions', [
        'name' => 'Pembelian ATK',
        'price' => 50000,
    ])->assertRedirect('/dashboard');

    $transaction = Transaction::first();

    expect($transaction)->not->toBeNull();
    expect($transaction->name)->toBe('Pembelian ATK');
    expect($transaction->price)->toBe(50000);

    $this->delete("/transactions/{$transaction->id}")
        ->assertRedirect('/dashboard');

    $this->assertDatabaseMissing('transaction', [
        'id' => $transaction->id,
    ]);
});
