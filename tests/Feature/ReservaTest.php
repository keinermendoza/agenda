<?php
use App\Models\Reserva;
use App\Models\User;
use App\Models\ReservaStatus;
use Inertia\Testing\AssertableInertia;

test('reserva.index devolve propriedade ingresso corretamente quando tem uma unica reserva no mês atual', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $statusConfirmado = ReservaStatus::where('tipo', 'confirmado')->first();
    $reserva = Reserva::factory()->create(['começo' => now(), 'preço' => 60, 'valor_pago' => 30, 'reserva_status_id' => $statusConfirmado->id]);

    $this->get(route('reservas.index'))
    ->assertStatus(200)
    ->assertInertia(
        fn (AssertableInertia $page) => $page
        ->component('Dashboard')
        ->where('ingressos', $reserva->valor_pago)
    );
});

test('reserva.index devolve o ingresso total no mês atual quando tem duas reservas feitas e pagas no mesmo dia', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $statusConfirmado = ReservaStatus::where('tipo', 'confirmado')->first();
    $reserva1 = Reserva::factory()->create(['começo' => now(), 'preço' => 110, 'valor_pago' => 55, 'reserva_status_id' => $statusConfirmado->id]);
    $reserva2 = Reserva::factory()->create(['começo' => now(), 'preço' => 75, 'valor_pago' => 37.25, 'reserva_status_id' => $statusConfirmado->id]);

    $this->get(route('reservas.index'))
    ->assertStatus(200)
    ->assertInertia(
        fn (AssertableInertia $page) => $page
        ->component('Dashboard')
        ->where('ingressos', $reserva1->valor_pago + $reserva2->valor_pago)
    );
});

test('reserva.index desconsidera ingressos fora do mês', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $statusConfirmado = ReservaStatus::where('tipo', 'confirmado')->first();
    // ultimo dia do mês anterior
    Reserva::factory()->create(['começo' => now()->copy()->startOfMonth()->subDay(), 'preço' => 110, 'valor_pago' => 55, 'reserva_status_id' => $statusConfirmado->id]);
    // primeiro dia do proximo mês
    Reserva::factory()->create(['começo' => now()->copy()->endOfMonth()->addDay(), 'preço' => 75, 'valor_pago' => 37.25, 'reserva_status_id' => $statusConfirmado->id]);
    $reserva_certa = Reserva::factory()->create(['começo' => now(), 'preço' => 30, 'valor_pago' => 30, 'reserva_status_id' => $statusConfirmado->id]);

    $this->get(route('reservas.index'))
    ->assertStatus(200)
    ->assertInertia(
        fn (AssertableInertia $page) => $page
        ->component('Dashboard')
        ->where('ingressos', $reserva_certa->valor_pago)
    );
});
