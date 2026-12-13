<?php

namespace Tests\Feature;

use App\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RutasPrincipalesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_paginas_publicas_responden(): void
    {
        foreach (['/', '/iniciar', '/jugar/1', '/faqs', '/login', '/register'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_home_requiere_login(): void
    {
        $this->get('/home')->assertRedirect('/login');
    }

    public function test_un_jugador_puede_registrarse(): void
    {
        $this->post('/register', [
            'username' => 'mati',
            'email' => 'mati@example.com',
            'pais' => 'Argentina',
            'provincia' => 'Misiones',
            'avatar' => UploadedFile::fake()->create('avatar.png', 10, 'image/png'),
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ])->assertRedirect('/home');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('jugadores', ['email' => 'mati@example.com']);
    }

    public function test_un_jugador_logueado_guarda_su_puntuacion(): void
    {
        $jugador = User::factory()->create();

        $this->actingAs($jugador)
            ->post('/puntuacion', ['categorias' => 1, 'p1' => 'a', 'p2' => 'b', 'p3' => null])
            ->assertOk()
            ->assertViewHas('puntos', 2);

        $this->assertDatabaseHas('puntuacion', [
            'jugadores_id' => $jugador->id,
            'categoria_id' => 1,
            'puntuacion' => 2,
        ]);
    }

    public function test_api_user_rechaza_tokens_que_no_son_texto(): void
    {
        // GHSA-f9x3-7vq9-cph6: en versiones vulnerables, un api_token
        // que no es string podía saltear el TokenGuard.
        $this->getJson('/api/user')->assertUnauthorized();
        $this->getJson('/api/user?api_token[]=x')->assertUnauthorized();
        $this->getJson('/api/user?api_token=0')->assertUnauthorized();
    }
}
