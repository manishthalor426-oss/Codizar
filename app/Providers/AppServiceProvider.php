<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;



class AppServiceProvider extends ServiceProvider
{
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
     Filament::serving(function () {
            Filament::registerRenderHook(
                'global:brand',
                fn() => view('brand')
            );
      
      if(!Auth::check()){
        return;
      }

      $user = auth()->user();

      if($user->hasRole('Super Admin')){
        $timezone = 'Asia/Kolkata';
      }else{
        $timezone = $user->business?->timezone ?? 'Asia/Kolkata';
      }
       config(['app.timezone' => $timezone]);
         date_default_timezone_set($timezone);

          Gate::before(function ($user, $ability){
            if($user->hasRole('Super Admin')){
                return true;
            }
        });

        });


 
}
}
