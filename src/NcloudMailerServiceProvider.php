<?php

	namespace Daworks\NcloudMailer;

	use Illuminate\Support\ServiceProvider;
	use Illuminate\Mail\MailManager;

	class NcloudMailerServiceProvider extends ServiceProvider
	{
		public function boot()
		{
			$this->publishes([
				__DIR__ . '/../config/ncloud-mailer.php' => config_path('ncloud-mailer.php'),
			], 'config');

            $sender = function ($app) {
                $authKey = config('ncloud-mailer.auth_key') ?? env('NCLOUD_AUTH_KEY');
                $serviceSecret = config('ncloud-mailer.service_secret') ?? env('NCLOUD_SERVICE_SECRET');

                return new NcloudMailerDriver($authKey, $serviceSecret);
            };

            if (class_exists(MailManager::class)) {
                $this->app->make(MailManager::class)->extend('ncloud', $sender);
            } else {
                $this->app->make('swift.transport')->extend('ncloud', $sender);
            }
		}

		public function register()
		{
			$this->mergeConfigFrom(
				__DIR__ . '/../config/ncloud-mailer.php', 'ncloud-mailer'
			);
		}
	}
