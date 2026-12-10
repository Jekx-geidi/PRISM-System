<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

class AppServiceProvider extends ServiceProvider
{
    /** Content-ID of the PRISM logo embedded in branded emails (resources/views/vendor/mail/html/header.blade.php). */
    public const MAIL_LOGO_CID = 'prism-logo@prisms';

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
        $this->configureDefaults();

        $proxies = config('prism.trusted_proxies');
        if (is_string($proxies) && $proxies !== '') {
            TrustProxies::at($proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }

        // Backend.md: public verification is rate limited per client IP.
        RateLimiter::for('verify', fn (Request $request) => Limit::perMinute(30)->by((string) $request->ip()));

        // Attach the logo inline when the email references it, so it shows without fetching the website.
        Event::listen(MessageSending::class, function (MessageSending $event): void {
            $email = $event->message;
            if (str_contains((string) $email->getHtmlBody(), 'cid:'.self::MAIL_LOGO_CID)) {
                $email->addPart((new DataPart(new File(public_path('images/prism-mark-96.png')), 'prism-logo.png', 'image/png'))
                    ->asInline()->setContentId(self::MAIL_LOGO_CID));
            }
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
