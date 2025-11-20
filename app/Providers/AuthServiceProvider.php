<?php

namespace App\Providers;

use Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;

use App\Models\Auth\Passport\Client;
use App\Models\Auth\Passport\AuthCode;
use App\Models\Auth\Passport\Token;
use App\Models\Auth\Passport\PersonalAccessClient;
use App\Models\Auth\Passport\RefreshToken;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot()
    {
        $this->registerPolicies();

        // Implicitly grant "Admin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function ($user) {
            return $user->hasRole(config('access.users.admin_role')) ? true : null;
        });

        if (config('main.enable_api')) {
            Passport::routes(null, [
                'prefix' => 'api/oauth',
                'guard'=>'api'
            ]);

            Passport::tokensExpireIn(now()->addDays(1));

            Passport::refreshTokensExpireIn(now()->addDays(1));

            // Passport::personalAccessTokensExpireIn(now()->addMonths(6));

            // Passport::personalAccessClientId(
            //     config('passport.personal_access_client.id')
            // );

            // Passport::personalAccessClientSecret(
            //     config('passport.personal_access_client.secret')
            // );

            // Passport::useTokenModel(Token::class);
            // Passport::useClientModel(Client::class);
            // Passport::useRefreshTokenModel(RefreshToken::class);
            // Passport::useAuthCodeModel(AuthCode::class);
            // Passport::usePersonalAccessClientModel(PersonalAccessClient::class);
        }
    }
}
