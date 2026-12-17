<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use App\Notifications\ClientResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class ClientPasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_reset_password_using_only_a_store_token(): void
    {
        Notification::fake();
        $this->withoutVite();
        $client = Client::factory()->create();
        $internal = User::factory()->create(['email' => $client->email]);
        $internalToken = Password::broker('users')->createToken($internal);

        $this->get(route('store.login'))->assertOk()->assertSee('Olvidé mi contraseña');
        $this->get(route('store.password.request'))->assertOk();
        $this->post(route('store.password.email'), ['email' => $client->email])->assertSessionHas('status');
        Notification::assertSentTo($client, ClientResetPassword::class);
        $notification = Notification::sent($client, ClientResetPassword::class)->sole();

        $url = $notification->toMail($client)->actionUrl;
        $this->assertSame(route('store.password.reset', ['token' => $notification->token, 'email' => $client->email]), $url);
        $this->get($url)->assertOk()->assertSee('Elegí una nueva contraseña');

        $data = [
            'email' => $client->email,
            'password' => 'NuevaClave123',
            'password_confirmation' => 'NuevaClave123',
        ];
        $this->post(route('store.password.update'), $data + ['token' => $internalToken])->assertSessionHasErrors('email');
        $this->post(route('store.password.update'), $data + ['token' => $notification->token])
            ->assertRedirect(route('store.login'));
        $this->assertTrue(Hash::check($data['password'], $client->fresh()->password));
        $this->assertSame($internal->password, $internal->fresh()->password);
        $this->post(route('store.password.update'), $data + ['token' => $notification->token])->assertSessionHasErrors('email');
    }
}
