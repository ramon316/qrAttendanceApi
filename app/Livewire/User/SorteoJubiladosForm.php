<?php

namespace App\Livewire\User;

use App\Models\Adscripcion;
use App\Models\Categoria;
use App\Models\Employee;
use App\Models\Genero;
use App\Models\SorteoJubilado;
use App\Models\Turno;
use App\Services\PdfCompressionService;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use RuntimeException;

class SorteoJubiladosForm extends Component
{
    use WithFileUploads;

    public bool $isPublic = false;
    public bool $registroAbierto = false;

    // Campos de identificación del participante
    public string $matricula = '';
    public string $nombre_completo = '';
    public string $telefono = '';
    public string $correo = '';

    // Campos propios del sorteo
    public string $curp = '';
    public $edad = '';
    public $genero_id = '';
    public $adscripcion_id = '';
    public $categoria_id = '';
    public $turno_id = '';
    public $tarjeton = null;

    // Registro confirmado o consultado
    public ?SorteoJubilado $registro = null;

    // Modo consulta de folio para acceso público sin cuenta (Matrícula + CURP)
    public bool $modoConsulta = false;
    public string $consultaMatricula = '';
    public string $consultaCurp = '';
    public ?string $consultaError = null;

    public array $generosOptions = [];
    public array $turnosOptions = [];
    public array $adscripcionesOptions = [];
    public array $categoriasOptions = [];

    public function mount(bool $isPublic = false): void
    {
        $this->isPublic = $isPublic;
        $this->registroAbierto = (bool) config('services.sorteo_jubilados.abierto', false);
        $this->cargarCatalogos();

        if (auth()->check()) {
            $user = auth()->user();

            $existente = SorteoJubilado::with(['genero', 'adscripcion', 'categoria', 'turno', 'user'])
                ->where('user_id', $user->id)
                ->when(!empty($user->employee_id), fn ($q) => $q->orWhere('matricula', $user->employee_id))
                ->first();

            if ($existente) {
                $this->registro = $existente;
                return;
            }

            // Precargar datos del usuario autenticado
            $this->matricula = trim((string) ($user->employee_id ?? ''));
            $this->nombre_completo = trim((string) ($user->name ?? ''));
            $this->correo = trim((string) ($user->email ?? ''));

            $employeeCurp = $user->employee?->curp;
            if (!empty($employeeCurp)) {
                $this->curp = strtoupper(trim($employeeCurp));
                $this->autocompletarDesdeCurp();
            }
        }
    }

    private function cargarCatalogos(): void
    {
        $this->generosOptions = Genero::activos()->get(['id', 'nombre'])->toArray();
        $this->turnosOptions = Turno::activos()->get(['id', 'nombre'])->toArray();
        $this->adscripcionesOptions = Adscripcion::activos()->get(['id', 'clave', 'nombre'])->toArray();
        $this->categoriasOptions = Categoria::activos()->get(['id', 'clave', 'nombre'])->toArray();
    }

    public function updatedMatricula(string $value): void
    {
        $this->matricula = preg_replace('/\s+/', '', trim($value));

        if ($this->matricula === '') {
            return;
        }

        // Si existe en el padrón de empleados, sugerir nombre y CURP automáticamente
        $employee = Employee::where('matricula', $this->matricula)->first();
        if ($employee) {
            if (trim($this->nombre_completo) === '' && !empty($employee->nombre_completo)) {
                $this->nombre_completo = trim($employee->nombre_completo);
            }
            if (trim($this->curp) === '' && !empty($employee->curp)) {
                $this->curp = strtoupper(trim($employee->curp));
                $this->autocompletarDesdeCurp();
            }
        }
    }

    public function updatedCurp(string $value): void
    {
        $this->curp = strtoupper(preg_replace('/\s+/', '', $value));
        $this->autocompletarDesdeCurp();
    }

    /**
     * Calcula edad y sugiere género automáticamente al completar una CURP válida de 18 caracteres.
     */
    private function autocompletarDesdeCurp(): void
    {
        if (!preg_match('/^[A-Z]{4}(\d{2})(\d{2})(\d{2})([HM])[A-Z]{5}([0-9A-Z])\d$/', $this->curp, $m)) {
            return;
        }

        $yy = (int) $m[1];
        $mm = (int) $m[2];
        $dd = (int) $m[3];
        $sexo = $m[4];
        $sigloChar = $m[5];

        $year = ctype_digit($sigloChar) ? (1900 + $yy) : (2000 + $yy);

        if (checkdate($mm, $dd, $year)) {
            $fechaNac = Carbon::createFromDate($year, $mm, $dd);
            $edadCalculada = $fechaNac->age;
            if ($edadCalculada >= 18 && $edadCalculada <= 110 && ($this->edad === '' || $this->edad === null)) {
                $this->edad = $edadCalculada;
            }
        }

        if (empty($this->genero_id)) {
            $buscado = $sexo === 'M' ? 'Femenino' : 'Masculino';
            foreach ($this->generosOptions as $opt) {
                if (mb_strtolower($opt['nombre']) === mb_strtolower($buscado)) {
                    $this->genero_id = $opt['id'];
                    break;
                }
            }
        }
    }

    public function limpiarTarjeton(): void
    {
        $this->tarjeton = null;
        $this->resetErrorBag('tarjeton');
    }

    public function toggleModoConsulta(bool $activar): void
    {
        $this->modoConsulta = $activar;
        $this->consultaError = null;
        $this->resetValidation();
    }

    /**
     * Permite a un participante sin cuenta recuperar su folio ingresando su Matrícula + CURP exactas.
     */
    public function consultarMiFolio(): void
    {
        $this->consultaError = null;
        $this->consultaMatricula = preg_replace('/\s+/', '', trim($this->consultaMatricula));
        $this->consultaCurp = strtoupper(preg_replace('/\s+/', '', trim($this->consultaCurp)));

        $this->validate([
            'consultaMatricula' => ['required', 'string', 'max:20'],
            'consultaCurp'      => ['required', 'string', 'size:18'],
        ], [
            'consultaMatricula.required' => 'Ingresa tu matrícula para consultar tu folio.',
            'consultaCurp.required'      => 'Ingresa tu CURP para verificar tu identidad.',
            'consultaCurp.size'          => 'La CURP debe tener exactamente 18 caracteres.',
        ]);

        $encontrado = SorteoJubilado::with(['genero', 'adscripcion', 'categoria', 'turno', 'user'])
            ->where('curp', $this->consultaCurp)
            ->where(function ($q) {
                $q->where('matricula', $this->consultaMatricula)
                    ->orWhereHas('user', fn ($uq) => $uq->where('employee_id', $this->consultaMatricula));
            })
            ->first();

        if (!$encontrado) {
            $this->consultaError = 'No encontramos un registro que coincida con esa combinación de Matrícula y CURP. Verifica tus datos o realiza tu registro.';
            return;
        }

        $this->registro = $encontrado;
        $this->modoConsulta = false;
    }

    public function nuevoRegistroPublico(): void
    {
        if (!$this->isPublic || auth()->check()) {
            return;
        }

        $this->reset([
            'matricula',
            'nombre_completo',
            'telefono',
            'correo',
            'curp',
            'edad',
            'genero_id',
            'adscripcion_id',
            'categoria_id',
            'turno_id',
            'tarjeton',
            'registro',
            'modoConsulta',
            'consultaMatricula',
            'consultaCurp',
            'consultaError',
        ]);
        $this->resetValidation();
    }

    protected function rules(): array
    {
        return [
            'matricula' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9A-Za-z\-]+$/',
                Rule::unique('sorteo_jubilados', 'matricula'),
            ],
            'nombre_completo' => ['required', 'string', 'min:3', 'max:180'],
            'telefono'        => ['nullable', 'string', 'max:20'],
            'correo'          => ['nullable', 'email', 'max:150'],
            'curp' => [
                'required',
                'string',
                'size:18',
                'regex:/^[A-Z][AEIOUX][A-Z]{2}\d{2}(0[1-9]|1[0-2])(0[1-9]|[12]\d|3[01])[HM](AS|BC|BS|CC|CL|CM|CS|CH|DF|DG|GT|GR|HG|JC|MC|MN|MS|NT|NL|OC|PL|QT|QR|SP|SL|SR|TC|TS|TL|VZ|YN|ZS|NE)[B-DF-HJ-NP-TV-Z]{3}[0-9A-Z]\d$/',
                Rule::unique('sorteo_jubilados', 'curp'),
            ],
            'edad'           => ['required', 'integer', 'min:18', 'max:110'],
            'genero_id'      => ['required', 'integer', 'exists:generos,id'],
            'adscripcion_id' => ['required', 'integer', 'exists:adscripciones,id'],
            'categoria_id'   => ['required', 'integer', 'exists:categorias,id'],
            'turno_id'       => ['required', 'integer', 'exists:turnos,id'],
            // Se permite hasta 5 MB en recepción por si el navegador no pudo comprimirlo antes,
            // pero PdfCompressionService garantiza almacenamiento final <= 200 KB.
            'tarjeton'       => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }

    protected array $messages = [
        'matricula.required'       => 'La matrícula es obligatoria.',
        'matricula.regex'          => 'La matrícula solo debe contener letras o números sin espacios.',
        'matricula.unique'         => 'Esta matrícula ya cuenta con un registro en el sorteo.',
        'nombre_completo.required' => 'El nombre completo es obligatorio.',
        'nombre_completo.min'      => 'Ingresa tu nombre completo.',
        'correo.email'             => 'Ingresa un correo electrónico válido.',
        'curp.required'            => 'La CURP es obligatoria.',
        'curp.size'                => 'La CURP debe tener exactamente 18 caracteres.',
        'curp.regex'               => 'El formato de la CURP no es válido. Verifica los 18 caracteres.',
        'curp.unique'              => 'Esta CURP ya cuenta con un registro en el sorteo.',
        'edad.required'            => 'La edad es obligatoria.',
        'edad.integer'             => 'La edad debe ser un número entero.',
        'edad.min'                 => 'La edad mínima permitida es 18 años.',
        'edad.max'                 => 'Verifica la edad ingresada.',
        'genero_id.required'       => 'Selecciona una opción de género.',
        'genero_id.exists'         => 'El género seleccionado no es válido.',
        'adscripcion_id.required'  => 'Selecciona tu adscripción de la lista.',
        'adscripcion_id.exists'    => 'La adscripción seleccionada no es válida.',
        'categoria_id.required'    => 'Selecciona tu categoría de la lista.',
        'categoria_id.exists'      => 'La categoría seleccionada no es válida.',
        'turno_id.required'        => 'Selecciona tu turno de la lista.',
        'turno_id.exists'          => 'El turno seleccionado no es válido.',
        'tarjeton.required'        => 'Es obligatorio adjuntar tu tarjetón de pago en formato PDF.',
        'tarjeton.mimes'           => 'El tarjetón de pago debe ser un archivo PDF (.pdf).',
        'tarjeton.max'             => 'El archivo excede el tamaño máximo procesable.',
    ];

    public function save(PdfCompressionService $pdfService): void
    {
        if (!$this->registroAbierto) {
            $this->addError('curp', 'El periodo de registro para el Sorteo de Jubilados y Pensionados ha cerrado.');
            return;
        }

        if ($this->registro !== null) {
            return;
        }

        $this->matricula = preg_replace('/\s+/', '', trim($this->matricula));
        $this->nombre_completo = trim($this->nombre_completo);
        $this->telefono = trim($this->telefono);
        $this->correo = trim($this->correo);
        $this->curp = strtoupper(trim($this->curp));

        $this->validate();

        // Validar y almacenar tarjetón de pago asegurando <= 200 KB
        try {
            $archivoGuardado = $pdfService->processAndStore($this->tarjeton);
        } catch (RuntimeException $e) {
            $this->addError('tarjeton', $e->getMessage());
            return;
        }

        try {
            $nuevoRegistro = DB::transaction(function () use ($archivoGuardado) {
                return SorteoJubilado::create([
                    'user_id'              => auth()->id(), // null si es registro público sin cuenta
                    'matricula'            => $this->matricula,
                    'nombre_completo'      => $this->nombre_completo,
                    'telefono'             => $this->telefono !== '' ? $this->telefono : null,
                    'correo'               => $this->correo !== '' ? $this->correo : null,
                    'curp'                 => $this->curp,
                    'edad'                 => (int) $this->edad,
                    'genero_id'            => (int) $this->genero_id,
                    'adscripcion_id'       => (int) $this->adscripcion_id,
                    'categoria_id'         => (int) $this->categoria_id,
                    'turno_id'             => (int) $this->turno_id,
                    'tarjeton_pago_path'   => $archivoGuardado['path'],
                    'tarjeton_pago_nombre' => $archivoGuardado['nombre'],
                    'tarjeton_pago_size'   => $archivoGuardado['size'],
                ]);
            });

            $this->registro = $nuevoRegistro->fresh(['genero', 'adscripcion', 'categoria', 'turno', 'user']);
            $this->tarjeton = null;

            session()->flash('message', "¡Registro completado! Tu folio para el sorteo es {$this->registro->folio}.");
        } catch (QueryException $e) {
            Storage::disk('local')->delete($archivoGuardado['path']);

            if ($e->getCode() === '23000') {
                $this->addError('curp', 'Ya existe un registro asociado a tu matrícula, CURP o cuenta.');
                return;
            }

            throw $e;
        }
    }

    public function render()
    {
        return view('livewire.user.sorteo-jubilados-form');
    }
}
