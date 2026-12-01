<?php

namespace Tests\Feature;

use App\Exports\DemoSampleExport;
use App\Models\UnifiedPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class DemoAccountTest extends TestCase
{
    use RefreshDatabase;

    private const EMAIL = 'demo@demo.test';

    private const PASSWORD = 'clave-demo-publica';

    private function habilitarDemo(): void
    {
        config()->set('demo.email', self::EMAIL);
        config()->set('demo.password', self::PASSWORD);
    }

    private function usuarioDemo(): User
    {
        $this->habilitarDemo();
        $this->artisan('user:demo')->assertSuccessful();

        return User::where('email', self::EMAIL)->firstOrFail();
    }

    public function test_sin_configurar_la_demo_no_existe(): void
    {
        config()->set('demo.email', '');
        config()->set('demo.password', '');

        $this->get('/login')->assertOk()->assertDontSee('cuenta de demostración');
        $this->get('/demo/excel-ejemplo')->assertNotFound();
        $this->artisan('user:demo')->assertFailed();
        $this->assertSame(0, User::count());
    }

    public function test_el_login_muestra_las_credenciales(): void
    {
        $this->habilitarDemo();

        $this->get('/login')->assertOk()->assertSee(self::EMAIL)->assertSee(self::PASSWORD);
    }

    public function test_user_demo_crea_y_actualiza_la_cuenta(): void
    {
        $user = $this->usuarioDemo();
        $this->assertTrue($user->isDemo());
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));

        // Si alguien le dejó MFA a medias, o cambió la clave, se restablece
        app(EnableTwoFactorAuthentication::class)($user);
        config()->set('demo.password', 'otra-clave-demo');

        $this->artisan('user:demo')->assertSuccessful();

        $user->refresh();
        $this->assertSame(1, User::count());
        $this->assertNull($user->two_factor_secret);
        $this->assertTrue(Hash::check('otra-clave-demo', $user->password));
    }

    public function test_la_demo_entra_sin_mfa_y_ve_el_aviso(): void
    {
        $user = $this->usuarioDemo();

        $this->post('/login', ['email' => self::EMAIL, 'password' => self::PASSWORD])
            ->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $this->get('/')->assertOk()->assertSee('Cuenta de demostración compartida');
    }

    public function test_a_la_demo_no_se_le_puede_activar_el_mfa(): void
    {
        $user = $this->usuarioDemo();
        $this->actingAs($user);

        $this->get('/two-factor/setup')->assertRedirect(route('copagos.index'));
        $this->post('/user/two-factor-authentication')->assertRedirect(route('copagos.index'));
        $this->postJson('/user/two-factor-authentication')->assertForbidden();
        $this->getJson('/user/two-factor-qr-code')->assertForbidden();
        $this->post('/user/confirmed-two-factor-authentication', ['code' => '123456'])
            ->assertRedirect(route('copagos.index'));

        $this->assertNull($user->fresh()->two_factor_secret);
    }

    public function test_un_usuario_normal_sigue_necesitando_mfa(): void
    {
        $this->habilitarDemo();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertRedirect(route('two-factor.setup'));
        $this->get('/two-factor/setup')->assertOk();
        $this->assertFalse($user->isDemo());
    }

    public function test_el_excel_de_ejemplo_se_descarga(): void
    {
        $this->habilitarDemo();

        $this->get('/demo/excel-ejemplo')
            ->assertOk()
            ->assertDownload(DemoSampleExport::NOMBRE_ARCHIVO);
    }

    public function test_el_excel_de_ejemplo_muestra_todos_los_casos(): void
    {
        $user = $this->usuarioDemo();

        // Mismo camino que una subida real: se genera el .xlsx y se lee con
        // ExcelPaymentSource a través del controlador.
        $path = tempnam(sys_get_temp_dir(), 'demo').'.xlsx';
        file_put_contents($path, Excel::raw(new DemoSampleExport, \Maatwebsite\Excel\Excel::XLSX));

        try {
            $this->actingAs($user)
                ->post('/informes', [
                    'archivo' => new UploadedFile($path, DemoSampleExport::NOMBRE_ARCHIVO, null, null, true),
                ])
                ->assertRedirect();
        } finally {
            @unlink($path);
        }

        $informe = $user->paymentReports()->firstOrFail();

        $this->assertSame(40, $informe->filas_leidas);
        $this->assertSame(14, $informe->unificados);
        $this->assertSame(5, $informe->standalone);
        $this->assertSame(3, $informe->revision);

        $unificados = UnifiedPayment::where('import_batch_id', $informe->id)->get();
        $this->assertSame(12, $unificados->where('confianza', 'alta')->count());
        $this->assertSame(2, $unificados->where('confianza', 'media')->count());
        $this->assertSame('ESTADO_FACTURADO', $unificados->firstWhere('paciente', 'MOLINA CAROLINA')->estado_final);
        $this->assertSame('ESTADO_PREFACTURADO', $unificados->firstWhere('paciente', 'NUÑEZ DIEGO')->estado_final);
    }
}
