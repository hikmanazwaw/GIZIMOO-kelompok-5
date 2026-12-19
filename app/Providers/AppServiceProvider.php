<?php

namespace App\Providers;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationCategory;
use App\Models\GrowthRecord;
use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use App\Models\ImmunizationSchedule;
use App\Models\MaternalTetanusStatus;
use App\Models\Posyandu;
use App\Models\User;
use App\Policies\BalitaPolicy;
use App\Policies\BidanPolicy;
use App\Policies\ConsultationAvailabilitySlotPolicy;
use App\Policies\ConsultationCategoryPolicy;
use App\Policies\ConsultationPolicy;
use App\Policies\GrowthRecordPolicy;
use App\Policies\IbuGrowthRecordPolicy;
use App\Policies\IbuHamilPolicy;
use App\Policies\IbuImmunizationPolicy;
use App\Policies\ImmunizationPolicy;
use App\Policies\ImmunizationSchedulePolicy;
use App\Policies\MaternalTetanusStatusPolicy;
use App\Policies\PosyanduPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::policy(Balita::class, BalitaPolicy::class);
        Gate::policy(IbuHamil::class, IbuHamilPolicy::class);
        Gate::policy(GrowthRecord::class, GrowthRecordPolicy::class);
        Gate::policy(IbuGrowthRecord::class, IbuGrowthRecordPolicy::class);
        Gate::policy(Immunization::class, ImmunizationPolicy::class);
        Gate::policy(ImmunizationSchedule::class, ImmunizationSchedulePolicy::class);
        Gate::policy(IbuImmunization::class, IbuImmunizationPolicy::class);
        Gate::policy(MaternalTetanusStatus::class, MaternalTetanusStatusPolicy::class);
        Gate::policy(Bidan::class, BidanPolicy::class);
        Gate::policy(Consultation::class, ConsultationPolicy::class);
        Gate::policy(ConsultationAvailabilitySlot::class, ConsultationAvailabilitySlotPolicy::class);
        Gate::policy(ConsultationCategory::class, ConsultationCategoryPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Posyandu::class, PosyanduPolicy::class);
    }
}
