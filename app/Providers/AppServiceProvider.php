<?php

namespace App\Providers;

use App\Contracts\PlanCatalog\PlanCatalogClient;
use App\Contracts\Telecom\TelecomFulfillmentGateway;
use App\Contracts\Telecom\WalletCredentialsValidator;
use App\Services\PlanCatalog\McdHttpPlanCatalogClient;
use App\Services\PlanCatalog\PlanetFStyleHttpPlanCatalogClient;
use App\Services\Telecom\Mcd\McdTelecomGateway;
use App\Services\Telecom\PlanetF\PlanetFTelecomGateway;
use App\Services\Telecom\PlanetF\PlanetFWalletCredentialsValidator;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(TelecomFulfillmentGateway::class, function () {
            $driver = (string) config('bulk.fulfillment_driver', 'planetf');

            return match ($driver) {
                'mcd' => new McdTelecomGateway(),
                'planetf', 'planet_f', 'planet-f' => new PlanetFTelecomGateway(),
                default => throw new InvalidArgumentException("Unknown bulk fulfillment driver [{$driver}]. Use planetf or mcd."),
            };
        });
        $this->app->singleton(WalletCredentialsValidator::class, PlanetFWalletCredentialsValidator::class);

        $this->app->singleton(PlanCatalogClient::class, function () {
            $raw = (string) config('plan_catalog.driver', 'planetf_http');
            $driver = strtolower(trim($raw));

            return match ($driver) {
                'planetf', 'planetf_http' => new PlanetFStyleHttpPlanCatalogClient(),
                'mcd', 'mcd_http' => new McdHttpPlanCatalogClient(),
                default => throw new InvalidArgumentException("Unknown plan_catalog driver [{$raw}]."),
            };
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
