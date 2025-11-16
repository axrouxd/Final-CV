<?php

namespace App\Actions\Fortify;

use App\Events\EmpresaRegistrada;
use App\Events\UsuarioRegistrado;
use App\Jobs\EnviarEmailVerificacionEmpresaJob;
use App\Jobs\EnviarEmailVerificacionJob;
use App\Models\Ciudadano;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $tipoRegistro = $input['tipo_registro'] ?? 'persona';

        if ($tipoRegistro === 'empresa') {
            return $this->createEmpresa($input);
        }

        return $this->createPersona($input);
    }

    /**
     * Crear registro de persona natural
     */
    private function createPersona(array $input): User
    {
        // Validación de DNI (formato peruano: 8 dígitos)
        $dniRules = [
            'required',
            'string',
            'regex:/^[0-9]{8}$/',
            Rule::unique('ciudadanos', 'dni'),
        ];

        Validator::make($input, [
            'dni' => $dniRules,
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'direccion' => ['nullable', 'string', 'max:500'],
            'fecha_nacimiento' => ['nullable', 'date', 'before:today'],
            'password' => $this->passwordRules(),
        ])->validate();

        return DB::transaction(function () use ($input) {
            // Crear usuario
            $user = User::create([
                'name' => trim($input['nombres'] . ' ' . $input['apellidos']),
                'email' => $input['email'],
                'id_card' => $input['dni'],
                'password' => $input['password'],
                'role' => 'ciudadano',
            ]);

            // Crear ciudadano
            Ciudadano::create([
                'user_id' => $user->id,
                'dni' => $input['dni'],
                'nombres' => $input['nombres'],
                'apellidos' => $input['apellidos'],
                'telefono' => $input['telefono'] ?? null,
                'direccion' => $input['direccion'] ?? null,
                'fecha_nacimiento' => $input['fecha_nacimiento'] ?? null,
            ]);

            // Dispatch Job para enviar email de verificación
            EnviarEmailVerificacionJob::dispatch($user, '');

            // Disparar evento
            event(new UsuarioRegistrado($user));

            return $user;
        });
    }

    /**
     * Crear registro de empresa
     */
    private function createEmpresa(array $input): User
    {
        // Validación de RUC peruano (11 dígitos)
        $rucRules = [
            'required',
            'string',
            'regex:/^[0-9]{11}$/',
            Rule::unique('empresas', 'ruc'),
        ];

        // Validación de email corporativo
        $emailRules = [
            'required',
            'string',
            'email',
            'max:255',
            Rule::unique(User::class),
            Rule::unique('empresas', 'email_corporativo'),
            function ($attribute, $value, $fail) {
                $publicDomains = ['gmail.com', 'hotmail.com', 'yahoo.com', 'outlook.com', 'protonmail.com'];
                $domain = substr(strrchr($value, '@'), 1);
                if (in_array(strtolower($domain), $publicDomains)) {
                    $fail('El email debe ser corporativo (no puede ser de dominio público).');
                }
            },
        ];

        // Validación de contraseña más estricta
        $passwordRules = [
            'required',
            'string',
            'min:8',
            'regex:/[A-Z]/',
            'regex:/[a-z]/',
            'regex:/[0-9]/',
            'regex:/[^A-Za-z0-9]/',
        ];

        Validator::make($input, [
            'ruc' => $rucRules,
            'razon_social' => ['required', 'string', 'max:200'],
            'nombre_comercial' => ['nullable', 'string', 'max:200'],
            'email_corporativo' => $emailRules,
            'telefono_fijo' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'telefono_movil' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'sector' => ['required', 'string', Rule::in([
                'TI', 'Salud', 'Educación', 'Finanzas', 'Retail',
                'Manufactura', 'Servicios', 'Construcción', 'Transporte',
                'Turismo', 'Agropecuario', 'Otro'
            ])],
            'tamano_empresa' => ['required', 'string', Rule::in(['Micro', 'Pequeña', 'Mediana', 'Grande'])],
            'direccion' => ['nullable', 'string', 'max:500'],
            'password' => $passwordRules,
        ], [
            'password.regex' => 'La contraseña debe contener al menos una mayúscula, una minúscula, un número y un símbolo.',
        ])->validate();

        return DB::transaction(function () use ($input) {
            // Crear empresa
            $empresa = Empresa::create([
                'ruc' => $input['ruc'],
                'razon_social' => $input['razon_social'],
                'nombre_comercial' => $input['nombre_comercial'] ?? null,
                'email_corporativo' => $input['email_corporativo'],
                'telefono_fijo' => $input['telefono_fijo'] ?? null,
                'telefono_movil' => $input['telefono_movil'] ?? null,
                'sector' => $input['sector'],
                'tamano_empresa' => $input['tamano_empresa'],
                'direccion' => $input['direccion'] ?? null,
                'plan' => 'gratuito',
                'ofertas_disponibles' => 3,
            ]);

            // Generar token de verificación
            $token = $empresa->generateVerificationToken();

            // Crear usuario reclutador
            $user = User::create([
                'name' => $input['razon_social'],
                'email' => $input['email_corporativo'],
                'password' => $input['password'],
                'role' => 'reclutador',
                'empresa_id' => $empresa->id,
            ]);

            // Dispatch Job para enviar email
            EnviarEmailVerificacionEmpresaJob::dispatch($empresa, $token);

            // Disparar evento
            event(new EmpresaRegistrada($empresa, $user));

            return $user;
        });
    }
}
