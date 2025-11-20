<?php

namespace App\Providers;

use App\Translator\JsonTranslator;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        // Sets third party service providers that are only needed on local/testing environments
        if ($this->app->environment() !== 'production') {
            /**
             * Loader for registering facades.
             */
            $loader = \Illuminate\Foundation\AliasLoader::getInstance();

            // Load third party local aliases
            $loader->alias('Debugbar', \Barryvdh\Debugbar\Facade::class);
        }

        Passport::ignoreMigrations();
        Passport::hashClientSecrets();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        /*
         * Application locale defaults for various components
         *
         * These will be overridden by LocaleMiddleware if the session local is set
         */

        // setLocale for php. Enables ->formatLocalized() with localized values for dates
        setlocale(LC_TIME, config('app.locale_php'));

        // setLocale to use Carbon source locales. Enables diffForHumans() localized
        Carbon::setLocale(config('app.locale'));

        /*
         * Set the session variable for whether or not the app is using RTL support
         * For use in the blade directive in BladeServiceProvider
         */
        if (! app()->runningInConsole()) {
            if (config('locale.languages')[config('app.locale')][2]) {
                session(['lang-rtl' => true]);
            } else {
                session()->forget('lang-rtl');
            }
        }

        // Force SSL in production
        if (config('main.force_ssl') && ($this->app->environment() === 'production')) {
            URL::forceScheme('https');
        }

        //Fix MySQL
        Schema::defaultStringLength(191);

        // Set the default template for Pagination to use the included Bootstrap 4 template
        \Illuminate\Pagination\AbstractPaginator::defaultView('pagination::bootstrap-4');
        \Illuminate\Pagination\AbstractPaginator::defaultSimpleView('pagination::simple-bootstrap-4');

        // Custom Blade Directives

        /*
         * The block of code inside this directive indicates
         * the project is currently running in read only mode.
         */
        Blade::if('readonly', function () {
            return config('app.read_only');
        });

        /*
         * The block of code inside this directive indicates
         * the chosen language requests RTL support.
         */
        Blade::if('langrtl', function ($session_identifier = 'lang-rtl') {
            return session()->has($session_identifier);
        });

        //Keep using bootstrap paginator
        Paginator::useBootstrap();

        //Populate Client Connections
        // $clients = Client::active(1)->get();
        // if($clients->count() > 0) {

        //     foreach ($clients as $client) {

        //         try {
        //             $decrypted = Crypt::decryptString($client->db_pass);
        //         } catch (DecryptException $e) {
        //             \Log::debug('unable to Decrypt');
        //             $decrypted = '';
        //         }

        //         $data = [
        //             'driver' => 'pgsql',
        //             'url' => null,
        //             'host' => $client->db_host,
        //             'port' => $client->db_port,
        //             'database' => $client->db_name,
        //             'username' => $client->db_user,
        //             'password' => $decrypted,
        //             'charset' => 'utf8',
        //             'prefix' => '',
        //             'prefix_indexes' => true,
        //             'schema' => 'public',
        //             'sslmode' => 'prefer',

        //         ];

        //         // \Log::debug($data);
        //         \Config::set('database.connections.'.$client->conn_name, $data);
        //     }
        // }

    }
}
