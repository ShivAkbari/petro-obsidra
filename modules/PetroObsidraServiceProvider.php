<?php

namespace PetroObsidra\Modules;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Support\ServiceProvider;
use PetroObsidra\Integrations\Cashfree\CashfreeGatewayService;
use PetroObsidra\Integrations\Cashfree\Contracts\CashfreeIntegrationInterface;
use PetroObsidra\Integrations\ObsidraCore\Contracts\ObsidraCoreInterface;
use PetroObsidra\Integrations\ObsidraCore\ObsidraCoreClient;
use PetroObsidra\Integrations\Razorpay\Contracts\RazorpayIntegrationInterface;
use PetroObsidra\Integrations\Razorpay\RazorpayWebhookVerifier;
use PetroObsidra\Modules\Authentication\Contracts\OidcProviderInterface;
use PetroObsidra\Modules\Authentication\Services\ObsidraOidcService;
use PetroObsidra\Modules\GameHosting\Contracts\GameHostingEngineInterface;
use PetroObsidra\Modules\GameHosting\Services\PterodactylWingsEngine;
use PetroObsidra\Modules\Infrastructure\Services\ProviderRegistry;
use PetroObsidra\Modules\Notifications\Contracts\NotificationDispatcherInterface;
use PetroObsidra\Modules\Notifications\Services\ObsidraCoreNotificationChannel;

class PetroObsidraServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(config_path('petro_obsidra.php'), 'petro_obsidra');

        $this->app->bindIf(ClientInterface::class, fn () => new Client());

        $this->app->singleton(OidcProviderInterface::class, ObsidraOidcService::class);
        $this->app->singleton(ObsidraCoreInterface::class, ObsidraCoreClient::class);
        $this->app->singleton(RazorpayIntegrationInterface::class, RazorpayWebhookVerifier::class);
        $this->app->singleton(CashfreeIntegrationInterface::class, CashfreeGatewayService::class);
        $this->app->singleton(NotificationDispatcherInterface::class, ObsidraCoreNotificationChannel::class);
        $this->app->singleton(GameHostingEngineInterface::class, PterodactylWingsEngine::class);

        $this->app->singleton(ProviderRegistry::class, function ($app) {
            $registry = new ProviderRegistry();
            $registry->register($app->make(PterodactylWingsEngine::class));

            return $registry;
        });
    }

    public function boot(): void
    {
        if (file_exists(base_path('routes/api-integration.php'))) {
            $this->loadRoutesFrom(base_path('routes/api-integration.php'));
        }
    }
}
