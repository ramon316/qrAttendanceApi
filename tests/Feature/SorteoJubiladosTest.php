<?php

namespace Tests\Feature;

use App\Livewire\Admin\SorteoJubiladosManager;
use App\Livewire\User\SorteoJubiladosForm;
use App\Models\Adscripcion;
use App\Models\Categoria;
use App\Models\Genero;
use App\Models\SorteoJubilado;
use App\Models\Turno;
use App\Models\User;
use App\Services\PdfCompressionService;
use Database\Seeders\SorteoJubiladosCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class SorteoJubiladosTest extends TestCase
{
    use RefreshDatabase;

    private function createValidPdfUpload(string $name = 'tarjeton.pdf', int $targetBytes = 10240): UploadedFile
    {
        $pdfHeader = "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n";
        $padding = str_repeat('0', max(0, $targetBytes - strlen($pdfHeader) - 10));
        $content = $pdfHeader . $padding . "\n%%EOF\n";

        return UploadedFile::fake()->createWithContent($name, $content);
    }

    public function test_authenticated_user_can_view_sorteo_jubilados_page(): void
    {
        $this->seed(SorteoJubiladosCatalogSeeder::class);
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('user.events.sorteo-jubilados'));

        $response->assertOk();
        $response->assertSee('Sorteo de Jubilados y Pensionados');
    }

    public function test_guest_can_register_publicly_without_login_and_gets_consecutive_folio(): void
    {
        Storage::fake('local');
        config(['services.sorteo_jubilados.abierto' => true]);
        $this->seed(SorteoJubiladosCatalogSeeder::class);

        $genero = Genero::where('nombre', 'Masculino')->firstOrFail();
        $adscripcion = Adscripcion::firstOrFail();
        $categoria = Categoria::firstOrFail();
        $turno = Turno::firstOrFail();

        // 1. La página pública carga sin iniciar sesión
        $this->get(route('public.sorteo-jubilados'))
            ->assertOk()
            ->assertSee('Registro Directo — Sorteo de Jubilados y Pensionados');

        // 2. Primer registro (con usuario autenticado) -> folio SJ-00001
        $user = User::factory()->create([
            'role'        => 'user',
            'name'        => 'Carlos Mendoza',
            'employee_id' => '11112222',
        ]);

        Livewire::actingAs($user)
            ->test(SorteoJubiladosForm::class)
            ->set('curp', 'MAER600514HCHXRL01')
            ->assertSet('genero_id', $genero->id)
            ->set('edad', 66)
            ->set('adscripcion_id', $adscripcion->id)
            ->set('categoria_id', $categoria->id)
            ->set('turno_id', $turno->id)
            ->set('tarjeton', $this->createValidPdfUpload('tarjeton_carlos.pdf', 60 * 1024))
            ->call('save')
            ->assertHasNoErrors();

        $reg1 = SorteoJubilado::where('matricula', '11112222')->firstOrFail();
        $this->assertSame('SJ-00001', $reg1->folio);
        $this->assertSame($user->id, $reg1->user_id);

        // 3. Segundo registro (público SIN login) -> consecutivo SJ-00002 y user_id NULL
        auth()->logout();

        Livewire::test(SorteoJubiladosForm::class, ['isPublic' => true])
            ->set('matricula', '99887766')
            ->set('nombre_completo', 'María Elena Torres')
            ->set('telefono', '6141234567')
            ->set('curp', 'TOMA580920MCHRLN05')
            ->set('edad', 68)
            ->set('adscripcion_id', $adscripcion->id)
            ->set('categoria_id', $categoria->id)
            ->set('turno_id', $turno->id)
            ->set('tarjeton', $this->createValidPdfUpload('tarjeton_maria.pdf', 75 * 1024))
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('SJ-00002')
            ->assertDontSee('Ver PDF'); // No expone URL del PDF al público

        $reg2 = SorteoJubilado::where('matricula', '99887766')->firstOrFail();
        $this->assertSame('SJ-00002', $reg2->folio);
        $this->assertNull($reg2->user_id);
        $this->assertSame('María Elena Torres', $reg2->participante_nombre);
        Storage::disk('local')->assertExists($reg2->tarjeton_pago_path);

        // 4. Consulta de folio pública mediante Matrícula + CURP
        Livewire::test(SorteoJubiladosForm::class, ['isPublic' => true])
            ->call('toggleModoConsulta', true)
            ->set('consultaMatricula', '99887766')
            ->set('consultaCurp', 'TOMA580920MCHRLN05')
            ->call('consultarMiFolio')
            ->assertHasNoErrors()
            ->assertSee('SJ-00002')
            ->assertSee('María Elena Torres');
    }

    public function test_pdf_compression_service_rejects_oversized_pdf_when_uncompressible(): void
    {
        Storage::fake('local');
        $service = app(PdfCompressionService::class);
        $oversizedPdf = $this->createValidPdfUpload('pesado.pdf', 350 * 1024); // 350 KB

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('200 KB');

        $service->processAndStore($oversizedPdf);
    }

    public function test_pdf_compression_service_rejects_non_pdf_content(): void
    {
        Storage::fake('local');
        $service = app(PdfCompressionService::class);
        $fakeFile = UploadedFile::fake()->createWithContent('falso.pdf', 'esto no es un pdf');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('no es un documento PDF válido');

        $service->processAndStore($fakeFile);
    }

    public function test_admin_can_view_table_search_by_matricula_view_tarjeton_and_export_excel(): void
    {
        Storage::fake('local');
        $this->seed(SorteoJubiladosCatalogSeeder::class);

        $admin = User::factory()->create(['role' => 'admin']);

        $pdfPath = 'sorteo_jubilados/tarjetones/test-publico.pdf';
        Storage::disk('local')->put($pdfPath, "%PDF-1.4\n1 0 obj << >> endobj\n%%EOF\n");

        // Registro público sin cuenta (user_id = null)
        $registro = SorteoJubilado::create([
            'user_id'              => null,
            'matricula'            => '98765432',
            'nombre_completo'      => 'Juan Pérez López',
            'telefono'             => '6149998877',
            'correo'               => 'juan@ejemplo.com',
            'curp'                 => 'PELJ620310HCHZRL02',
            'edad'                 => 64,
            'genero_id'            => Genero::firstOrFail()->id,
            'adscripcion_id'       => Adscripcion::firstOrFail()->id,
            'categoria_id'         => Categoria::firstOrFail()->id,
            'turno_id'             => Turno::firstOrFail()->id,
            'tarjeton_pago_path'   => $pdfPath,
            'tarjeton_pago_nombre' => 'tarjeton_juan.pdf',
            'tarjeton_pago_size'   => 40960,
        ]);

        // 1. Vista principal de administrador
        $this->actingAs($admin)
            ->get(route('admin.sorteo-jubilados.index'))
            ->assertOk()
            ->assertSee('Juan Pérez López')
            ->assertSee('98765432')
            ->assertSee($registro->folio);

        // 2. Búsqueda por matrícula en registro directo sin cuenta
        Livewire::actingAs($admin)
            ->test(SorteoJubiladosManager::class)
            ->set('matriculaSearch', '98765432')
            ->call('buscarPorMatricula')
            ->assertSet('showDetailModal', true)
            ->assertSee($registro->folio)
            ->assertSee('PELJ620310HCHZRL02')
            ->assertSee('tarjeton_juan.pdf');

        // 3. Visor/descarga segura de tarjetón PDF para admin
        $this->actingAs($admin)
            ->get(route('admin.sorteo-jubilados.tarjeton', $registro))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        // 4. Exportación a Excel (.xlsx)
        $exportResponse = $this->actingAs($admin)
            ->get(route('admin.sorteo-jubilados.export'));

        $exportResponse->assertOk();
        $exportResponse->assertHeader(
            'Content-Type',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        );
    }

    public function test_closed_sorteo_blocks_new_registrations_but_allows_folio_lookup(): void
    {
        Storage::fake('local');
        config(['services.sorteo_jubilados.abierto' => false]);
        $this->seed(SorteoJubiladosCatalogSeeder::class);

        $pdfPath = 'sorteo_jubilados/tarjetones/existente.pdf';
        Storage::disk('local')->put($pdfPath, "%PDF-1.4\n1 0 obj << >> endobj\n%%EOF\n");

        $existente = SorteoJubilado::create([
            'user_id'              => null,
            'matricula'            => '77665544',
            'nombre_completo'      => 'Ana García',
            'curp'                 => 'GAAA610412MCHRLN03',
            'edad'                 => 65,
            'genero_id'            => Genero::firstOrFail()->id,
            'adscripcion_id'       => Adscripcion::firstOrFail()->id,
            'categoria_id'         => Categoria::firstOrFail()->id,
            'turno_id'             => Turno::firstOrFail()->id,
            'tarjeton_pago_path'   => $pdfPath,
            'tarjeton_pago_nombre' => 'tarjeton_ana.pdf',
            'tarjeton_pago_size'   => 30000,
        ]);

        // 1. La página pública muestra aviso de Registro Cerrado
        $this->get(route('public.sorteo-jubilados'))
            ->assertOk()
            ->assertSee('Registro Cerrado')
            ->assertSee('El periodo de registro para este sorteo ha concluido.');

        // 2. Intentar guardar un registro nuevo queda bloqueado en backend
        Livewire::test(SorteoJubiladosForm::class, ['isPublic' => true])
            ->set('matricula', '12340000')
            ->set('nombre_completo', 'Intento Tardío')
            ->set('curp', 'INTT600101HCHRLN01')
            ->set('edad', 66)
            ->set('genero_id', Genero::firstOrFail()->id)
            ->set('adscripcion_id', Adscripcion::firstOrFail()->id)
            ->set('categoria_id', Categoria::firstOrFail()->id)
            ->set('turno_id', Turno::firstOrFail()->id)
            ->set('tarjeton', $this->createValidPdfUpload('tarde.pdf', 20 * 1024))
            ->call('save')
            ->assertHasErrors(['curp']);

        $this->assertDatabaseMissing('sorteo_jubilados', ['matricula' => '12340000']);

        // 3. Quien ya estaba registrado aún puede consultar su folio
        Livewire::test(SorteoJubiladosForm::class, ['isPublic' => true])
            ->set('consultaMatricula', '77665544')
            ->set('consultaCurp', 'GAAA610412MCHRLN03')
            ->call('consultarMiFolio')
            ->assertHasNoErrors()
            ->assertSee($existente->folio)
            ->assertSee('Ana García');
    }
}
