<?php

declare(strict_types=1);

namespace OmniTools\Modules\Workload\Infrastructure\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use OmniTools\Modules\Identity\Infrastructure\Adapters\Out\Persistence\Eloquent\Models\User;
use OmniTools\Modules\Workload\Application\DTO\PaymentRateDTO;
use OmniTools\Modules\Workload\Application\DTO\SavedSalaryCalculationDTO;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateAndSaveHistoricalSalary;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateAndSaveSalary;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateHistoricalSalary;
use OmniTools\Modules\Workload\Application\Ports\In\CalculateSalary;
use OmniTools\Modules\Workload\Application\Ports\In\CreatePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\In\DeletePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\In\DeleteSalaryCalculation;
use OmniTools\Modules\Workload\Application\Ports\In\GetPaymentRate;
use OmniTools\Modules\Workload\Application\Ports\In\GetPaymentRates;
use OmniTools\Modules\Workload\Application\Ports\In\GetReport;
use OmniTools\Modules\Workload\Application\Ports\In\GetSalaryCalculation;
use OmniTools\Modules\Workload\Application\Ports\In\GetSalaryCalculations;
use OmniTools\Modules\Workload\Application\Ports\In\GetWorkloadPreferences;
use OmniTools\Modules\Workload\Application\Ports\In\ImportWorkloadReport;
use OmniTools\Modules\Workload\Application\Ports\In\UpdatePaymentRate;
use OmniTools\Modules\Workload\Application\Ports\In\UpdateWorkloadPreferences;
use OmniTools\Modules\Workload\Application\Ports\Out\PaymentRateRepository;
use OmniTools\Modules\Workload\Application\Ports\Out\ReportGateway;
use OmniTools\Modules\Workload\Application\Ports\Out\SalaryCalculationRepository;
use OmniTools\Modules\Workload\Application\Ports\Out\WorkloadPreferencesRepository;
use OmniTools\Modules\Workload\Application\Ports\Out\WorkloadReportRepository;
use OmniTools\Modules\Workload\Application\UseCases\CalculateAndSaveHistoricalSalaryHandler;
use OmniTools\Modules\Workload\Application\UseCases\CalculateAndSaveSalaryHandler;
use OmniTools\Modules\Workload\Application\UseCases\CalculateHistoricalSalaryHandler;
use OmniTools\Modules\Workload\Application\UseCases\CalculateSalaryHandler;
use OmniTools\Modules\Workload\Application\UseCases\CreatePaymentRateHandler;
use OmniTools\Modules\Workload\Application\UseCases\DeletePaymentRateHandler;
use OmniTools\Modules\Workload\Application\UseCases\DeleteSalaryCalculationHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetPaymentRateHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetPaymentRatesHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetReportHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetSalaryCalculationHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetSalaryCalculationsHandler;
use OmniTools\Modules\Workload\Application\UseCases\GetWorkloadPreferencesHandler;
use OmniTools\Modules\Workload\Application\UseCases\ImportWorkloadReportHandler;
use OmniTools\Modules\Workload\Application\UseCases\UpdatePaymentRateHandler;
use OmniTools\Modules\Workload\Application\UseCases\UpdateWorkloadPreferencesHandler;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Omni\OmniReportGatewayAdapter;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\EloquentPaymentRateRepository;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\EloquentSalaryCalculationRepository;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Eloquent\EloquentWorkloadPreferencesRepository;
use OmniTools\Modules\Workload\Infrastructure\Adapters\Out\Persistence\Postgres\PostgresWorkloadReportRepository;
use OmniTools\Modules\Workload\Infrastructure\Authorization\Policies\PaymentRatePolicy;
use OmniTools\Modules\Workload\Infrastructure\Authorization\Policies\SalaryCalculationPolicy;

final class WorkloadServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ReportGateway::class, OmniReportGatewayAdapter::class);
        $this->app->bind(GetReport::class, GetReportHandler::class);
        $this->app->bind(ImportWorkloadReport::class, ImportWorkloadReportHandler::class);
        $this->app->bind(WorkloadReportRepository::class, PostgresWorkloadReportRepository::class);
        $this->app->bind(CalculateSalary::class, CalculateSalaryHandler::class);
        $this->app->bind(PaymentRateRepository::class, EloquentPaymentRateRepository::class);
        $this->app->bind(CreatePaymentRate::class, CreatePaymentRateHandler::class);
        $this->app->bind(UpdatePaymentRate::class, UpdatePaymentRateHandler::class);
        $this->app->bind(DeletePaymentRate::class, DeletePaymentRateHandler::class);
        $this->app->bind(GetPaymentRate::class, GetPaymentRateHandler::class);
        $this->app->bind(GetPaymentRates::class, GetPaymentRatesHandler::class);
        $this->app->bind(CalculateHistoricalSalary::class, CalculateHistoricalSalaryHandler::class);
        $this->app->bind(WorkloadPreferencesRepository::class, EloquentWorkloadPreferencesRepository::class);
        $this->app->bind(GetWorkloadPreferences::class, GetWorkloadPreferencesHandler::class);
        $this->app->bind(UpdateWorkloadPreferences::class, UpdateWorkloadPreferencesHandler::class);
        $this->app->bind(GetSalaryCalculation::class, GetSalaryCalculationHandler::class);
        $this->app->bind(GetSalaryCalculations::class, GetSalaryCalculationsHandler::class);
        $this->app->bind(DeleteSalaryCalculation::class, DeleteSalaryCalculationHandler::class);
        $this->app->bind(SalaryCalculationRepository::class, EloquentSalaryCalculationRepository::class);
        $this->app->bind(CalculateAndSaveSalary::class, CalculateAndSaveSalaryHandler::class);
        $this->app->bind(CalculateAndSaveHistoricalSalary::class, CalculateAndSaveHistoricalSalaryHandler::class);
    }

    public function boot(): void
    {
        Gate::policy(SavedSalaryCalculationDTO::class, SalaryCalculationPolicy::class);
        Gate::policy(PaymentRateDTO::class, PaymentRatePolicy::class);
        Gate::define('workload.salary.historical', static fn (User $user): bool => true);
    }
}
