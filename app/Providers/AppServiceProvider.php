<?php

namespace App\Providers;

use Domain\Contracts\EmailGatewayInterface;
use Domain\Contracts\SmsGatewayInterface;
use Domain\Repositories\NotificationRepositoryInterface;
use Illuminate\Support\ServiceProvider;
use Infrastructure\Adapters\MockEmailGateway;
use Infrastructure\Adapters\MockSmsGateway;
use Infrastructure\Repositories\EloquentNotificationRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(NotificationRepositoryInterface::class, EloquentNotificationRepository::class);
        $this->app->bind(SmsGatewayInterface::class, MockSmsGateway::class);
        $this->app->bind(EmailGatewayInterface::class, MockEmailGateway::class);
    }

    public function boot(): void {}
}
