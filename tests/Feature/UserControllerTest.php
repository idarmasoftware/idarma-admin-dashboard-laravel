<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guests are redirected from users view pages and blocked on ajax endpoints', function () {
    $user = User::factory()->create();

    $this->get(route('users.index'))->assertRedirect(route('login'));
    $this->get(route('users.create'))->assertRedirect(route('login'));
    $this->get(route('users.edit', ['id' => $user->id]))->assertRedirect(route('login'));

    $this->getJson(route('ajax.users.index'))->assertUnauthorized();
    $this->getJson(route('ajax.users.show', $user))->assertUnauthorized();
    $this->postJson(route('ajax.users.store'))->assertUnauthorized();
    $this->putJson(route('ajax.users.update', $user))->assertUnauthorized();
    $this->deleteJson(route('ajax.users.destroy', $user))->assertUnauthorized();
});

test('authenticated users can render users view shells', function () {
    $admin = User::factory()->create();
    $target = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee('Daftar Pengguna');

    $this->actingAs($admin)
        ->get(route('users.create'))
        ->assertOk()
        ->assertSee('Tambah Pengguna');

    $this->actingAs($admin)
        ->get(route('users.edit', ['id' => $target->id]))
        ->assertOk()
        ->assertSee('Edit Pengguna');
});

test('authenticated users can list, search, and filter users via ajax', function () {
    $admin = User::factory()->create(['name' => 'Admin Utama', 'email' => 'admin@idarma.test']);
    User::factory()->create(['name' => 'Rina Kartika', 'email' => 'rina@example.com']);
    User::factory()->unverified()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.com']);

    $this->actingAs($admin)
        ->getJson(route('ajax.users.index'))
        ->assertOk()
        ->assertJsonPath('stats.total', 3)
        ->assertJsonPath('stats.verified', 2)
        ->assertJsonPath('stats.unverified', 1)
        ->assertJsonCount(3, 'data');

    $this->actingAs($admin)
        ->getJson(route('ajax.users.index', ['search' => 'rina@example.com']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Rina Kartika');

    $this->actingAs($admin)
        ->getJson(route('ajax.users.index', ['status' => 'unverified']))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Budi Santoso');
});

test('authenticated users can create a user via ajax', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->postJson(route('ajax.users.store'), [
            'name' => 'Ayu Lestari',
            'email' => 'ayu@idarma.test',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'email_verified' => true,
        ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Ayu Lestari')
        ->assertJsonPath('redirect', route('users.index', absolute: false));

    $created = User::query()->where('email', 'ayu@idarma.test')->first();

    expect($created)->not->toBeNull()
        ->and($created->email_verified_at)->not->toBeNull()
        ->and(Hash::check('secret1234', $created->password))->toBeTrue();
});

test('creating a user via ajax validates required fields and unique email', function () {
    $admin = User::factory()->create(['email' => 'taken@idarma.test']);

    $this->actingAs($admin)
        ->postJson(route('ajax.users.store'), [
            'name' => '',
            'email' => 'taken@idarma.test',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'password']);
});

test('authenticated users can fetch and update a user via ajax', function () {
    $admin = User::factory()->create();
    $target = User::factory()->create([
        'name' => 'Dimas Lama',
        'email' => 'dimas@idarma.test',
        'password' => 'oldpassword1',
    ]);

    $this->actingAs($admin)
        ->getJson(route('ajax.users.show', $target))
        ->assertOk()
        ->assertJsonPath('data.name', 'Dimas Lama')
        ->assertJsonPath('data.email', 'dimas@idarma.test');

    // Update tanpa mengubah password & ubah status ke belum verifikasi
    $this->actingAs($admin)
        ->putJson(route('ajax.users.update', $target), [
            'name' => 'Dimas Pratama',
            'email' => 'dimas@idarma.test',
            'password' => '',
            'password_confirmation' => '',
            'email_verified' => false,
        ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Dimas Pratama')
        ->assertJsonPath('data.email_verified', false);

    $target->refresh();

    expect($target->name)->toBe('Dimas Pratama')
        ->and($target->email_verified_at)->toBeNull()
        ->and(Hash::check('oldpassword1', $target->password))->toBeTrue();

    // Update dengan password baru & verifikasi email
    $this->actingAs($admin)
        ->putJson(route('ajax.users.update', $target), [
            'name' => 'Dimas Pratama',
            'email' => 'dimas.baru@idarma.test',
            'password' => 'newpassword1',
            'password_confirmation' => 'newpassword1',
            'email_verified' => true,
        ])
        ->assertOk()
        ->assertJsonPath('data.email', 'dimas.baru@idarma.test')
        ->assertJsonPath('data.email_verified', true);

    $target->refresh();

    expect($target->email)->toBe('dimas.baru@idarma.test')
        ->and($target->email_verified_at)->not->toBeNull()
        ->and(Hash::check('newpassword1', $target->password))->toBeTrue();
});

test('authenticated users can delete another user via ajax', function () {
    $admin = User::factory()->create();
    $target = User::factory()->create(['name' => 'Sari Wulandari']);

    $this->actingAs($admin)
        ->deleteJson(route('ajax.users.destroy', $target))
        ->assertOk()
        ->assertJsonStructure(['message']);

    $this->assertDatabaseMissing('users', ['id' => $target->id]);
});

test('authenticated users cannot delete their own account via ajax', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->deleteJson(route('ajax.users.destroy', $admin))
        ->assertUnprocessable()
        ->assertJsonStructure(['message']);

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});
