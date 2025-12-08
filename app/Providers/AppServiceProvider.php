<?php

namespace App\Providers;

use App\Core\Interfaces\Repositories\ILoginRepository;
use App\Core\Interfaces\Repositories\IPlanRepository;
use App\Core\Interfaces\Repositories\IRegisterRepository;
use App\Core\Interfaces\Services\ILoginService;
use App\Core\Interfaces\Services\IPlanService;
use App\Core\Interfaces\Services\IRegisterService;
use App\Core\Repositories\LoginRepository;
use App\Core\Repositories\PlanRepository;
use App\Core\Repositories\RegisterRepository;
use App\Core\Services\LoginService;
use App\Core\Services\PlanService;
use App\Core\Services\RegisterService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     * @var array
     */
    public $bindings = [
        IRegisterService::class => RegisterService::class,
        IRegisterRepository::class => RegisterRepository::class,
        ILoginService::class => LoginService::class,
        ILoginRepository::class => LoginRepository::class,
        IPlanService::class => PlanService::class,
        IPlanRepository::class => PlanRepository::class,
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
