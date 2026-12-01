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
