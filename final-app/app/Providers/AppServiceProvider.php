<?php

namespace App\Providers;

use App\Events\CandidatoContactado;
use App\Events\CVProcesado;
use App\Events\EmpresaRegistrada;
use App\Events\FeedbackRecibido;
use App\Events\MatchingAltoScore;
use App\Events\ModeloReentrenado;
use App\Events\OfertaPublicada;
use App\Events\UsuarioRegistrado;
use App\Listeners\ActualizarMetricasOferta;
use App\Listeners\DispararUsuarioLogeado;
use App\Listeners\NotificarCandidatoCVProcesado;
use App\Listeners\NotificarCandidatosOferta;
use App\Listeners\NotificarEmpresaMatching;
use App\Listeners\NotificarAdminModeloReentrenado;
use App\Listeners\NotificarSlackAdmin;
use App\Listeners\RegistrarActividadLog;
use App\Listeners\VerificarReentrenamientoModelo;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        UsuarioRegistrado::class => [
            RegistrarActividadLog::class,
        ],
        EmpresaRegistrada::class => [
            RegistrarActividadLog::class,
            NotificarSlackAdmin::class,
        ],
        OfertaPublicada::class => [
            NotificarCandidatosOferta::class,
        ],
        CVProcesado::class => [
            NotificarCandidatoCVProcesado::class,
        ],
        MatchingAltoScore::class => [
            NotificarEmpresaMatching::class,
        ],
        CandidatoContactado::class => [
            ActualizarMetricasOferta::class,
        ],
        FeedbackRecibido::class => [
            VerificarReentrenamientoModelo::class,
        ],
        ModeloReentrenado::class => [
            \App\Listeners\NotificarAdminModeloReentrenado::class,
        ],
        Login::class => [
            DispararUsuarioLogeado::class,
        ],
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
