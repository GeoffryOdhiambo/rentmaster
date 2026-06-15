<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\BusinessUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InvoiceAdjustmentController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyUnitController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResidentCategoryController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\GeoLandingController;
use App\Http\Controllers\SolutionsLandingController;
use App\Http\Controllers\IntegrationsLandingController;
use App\Http\Controllers\PaymentsLandingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\FeaturesController;
use App\Http\Controllers\CorePagesController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\ServiceChargeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SettingsCommunicationsController;
use App\Http\Controllers\SystemOptionController;
use App\Http\Controllers\SystemPlanController;
use App\Http\Controllers\ServiceChargeLandingController;
use App\Http\Controllers\TrialController;
use App\Http\Controllers\ReconciliationController;
use App\Http\Controllers\MpesaStkController;
use App\Http\Controllers\MpesaTransactionController;
use App\Http\Controllers\MpesaWebhookController;
use App\Http\Controllers\CommunicationsController;
use App\Http\Controllers\SmsTemplateController;
use App\Http\Controllers\WhatsAppTemplateController;
use App\Http\Controllers\SettingsMpesaController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\OnboardingController;
use Illuminate\Support\Facades\Route;

Route::middleware('mpesa-ip')->group(function () {
    Route::post('/mpesa/validation', [MpesaWebhookController::class, 'validation'])->name('mpesa.validation');
    Route::post('/mpesa/confirmation', [MpesaWebhookController::class, 'confirmation'])->name('mpesa.confirmation');
    Route::post('/mpesa/stk/callback', [MpesaStkController::class, 'callback'])->name('mpesa.stk.callback');
});

Route::middleware('redirect-tenant-to-app')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
    Route::get('/pricing', [LandingController::class, 'pricing'])->name('pricing');
    Route::get('/service-charge', [ServiceChargeLandingController::class, 'index'])->name('service-charge.index');
    Route::get('/service-charge/{slug}', [ServiceChargeLandingController::class, 'show'])->name('service-charge.show');
    Route::get('/solutions', [SolutionsLandingController::class, 'index'])->name('solutions.index');
    Route::get('/solutions/{slug}', [SolutionsLandingController::class, 'show'])->name('solutions.show');
    Route::get('/payments-pages', [PaymentsLandingController::class, 'index'])->name('payments.landing.index');
    Route::get('/payments/{slug}', [PaymentsLandingController::class, 'show'])->name('payments.landing.show');
    Route::get('/integrations', [IntegrationsLandingController::class, 'index'])->name('integrations.index');
    Route::get('/integrations/{slug}', [IntegrationsLandingController::class, 'show'])->name('integrations.show');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
    Route::get('/compare', [ComparisonController::class, 'index'])->name('compare.index');
    Route::get('/compare/{slug}', [ComparisonController::class, 'show'])->name('compare.show');
    Route::get('/features/estate-management-system', [FeaturesController::class, 'estateManagementSystem'])->name('features.estate-management-system');
    Route::get('/service-charge-management', [CorePagesController::class, 'serviceChargeManagement'])->name('core.service-charge-management');
    Route::get('/estate-management-system', [CorePagesController::class, 'estateManagementSystem'])->name('core.estate-management-system');
    Route::get('/mpesa-service-charge-collection', [CorePagesController::class, 'mpesaServiceChargeCollection'])->name('core.mpesa-service-charge-collection');
    Route::get('/kenya', [GeoLandingController::class, 'kenyaIndex'])->name('geo.kenya.index');
    Route::get('/kenya/{slug}', [GeoLandingController::class, 'kenyaShow'])->name('geo.kenya.show');
    Route::get('/nairobi', [GeoLandingController::class, 'nairobiIndex'])->name('geo.nairobi.index');
    Route::get('/nairobi/{slug}', [GeoLandingController::class, 'nairobiShow'])->name('geo.nairobi.show');
    Route::post('/trial', [TrialController::class, 'store'])->name('trial.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('tenant')->group(function () {
    Route::get('/onboarding/welcome', [OnboardingController::class, 'welcome'])->name('onboarding.welcome');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/guides/mra-secretary', function () {
        $path = base_path('docs/mra-secretary-guide.pdf');
        abort_unless(file_exists($path), 404, 'Guide not found.');

        return response()->file($path, [
            'Content-Disposition' => 'attachment; filename="EstateAdmin-MRA-Secretary-Guide.pdf"',
        ]);
    })->name('guides.mra-secretary');
});

Route::middleware(['auth', 'no-tenant'])->group(function () {
    Route::get('/businesses', [BusinessController::class, 'index'])->name('businesses.index');
    Route::get('/businesses/{business}', [BusinessController::class, 'show'])->name('businesses.show');
    Route::get('/businesses/{business}/edit', [BusinessController::class, 'edit'])->name('businesses.edit');
    Route::put('/businesses/{business}', [BusinessController::class, 'update'])->name('businesses.update');
    Route::post('/businesses/{business}/activate', [BusinessController::class, 'activate'])->name('businesses.activate');
    Route::post('/businesses/{business}/switch', [BusinessController::class, 'switch'])->name('businesses.switch');

    Route::get('/system/options', [SystemOptionController::class, 'index'])->name('system.options.index');
    Route::post('/system/options', [SystemOptionController::class, 'update'])->name('system.options.update');

    Route::get('/system/plans', [SystemPlanController::class, 'index'])->name('system.plans.index');
    Route::post('/system/plans', [SystemPlanController::class, 'store'])->name('system.plans.store');
    Route::put('/system/plans/{plan}', [SystemPlanController::class, 'update'])->name('system.plans.update');
    Route::delete('/system/plans/{plan}', [SystemPlanController::class, 'destroy'])->name('system.plans.destroy');
});

Route::middleware(['auth', 'set-business', 'tenant', 'tenant-user'])->group(function () {
    Route::get('/docs', [DocsController::class, 'index'])->name('docs.index');

    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/issue', [BillingController::class, 'issue'])
        ->middleware('roles:owner,admin,client')
        ->name('billing.issue');
    Route::post('/billing/plan', [BillingController::class, 'changePlan'])
        ->middleware('roles:owner,admin,client')
        ->name('billing.change-plan');

    Route::post('/subscription-invoices/{subscriptionInvoice}/stk', [MpesaStkController::class, 'sendForSubscriptionInvoice'])
        ->middleware('roles:owner,admin,client')
        ->name('subscription-invoices.stk');

    Route::get('/settings', SettingsController::class)->name('settings.index');
    Route::post('/settings/mpesa', [SettingsMpesaController::class, 'update'])
        ->middleware('roles:owner,admin')
        ->name('settings.mpesa.update');
    Route::post('/settings/communications', [SettingsCommunicationsController::class, 'update'])
        ->middleware('capability:communications,manage')
        ->name('settings.communications.update');

    Route::middleware(['subscription', 'onboarding'])->group(function () {
        Route::get('/onboarding', [OnboardingController::class, 'start'])->name('onboarding.start');
        Route::post('/onboarding', [OnboardingController::class, 'saveBasics'])->name('onboarding.basics.store');
        Route::get('/onboarding/service-charge', [OnboardingController::class, 'serviceCharge'])->name('onboarding.service-charge');
        Route::post('/onboarding/service-charge', [OnboardingController::class, 'saveServiceCharge'])->name('onboarding.service-charge.store');
        Route::get('/onboarding/member', [OnboardingController::class, 'member'])->name('onboarding.member');
        Route::post('/onboarding/member', [OnboardingController::class, 'saveMember'])->name('onboarding.member.store');
        Route::get('/onboarding/payment', [OnboardingController::class, 'payment'])->name('onboarding.payment');
        Route::post('/onboarding/payment', [OnboardingController::class, 'savePayment'])->name('onboarding.payment.store');

        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
        Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
        Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
        Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');

        Route::get('/units', [PropertyUnitController::class, 'index'])->name('units.index');
        Route::get('/units/create', [PropertyUnitController::class, 'create'])->name('units.create');
        Route::post('/units', [PropertyUnitController::class, 'store'])->name('units.store');
        Route::get('/units/{unit}/edit', [PropertyUnitController::class, 'edit'])->name('units.edit');
        Route::put('/units/{unit}', [PropertyUnitController::class, 'update'])->name('units.update');

        Route::get('/residents/categories', [ResidentCategoryController::class, 'index'])->name('resident-categories.index');
        Route::post('/residents/categories', [ResidentCategoryController::class, 'store'])->name('resident-categories.store');
        Route::put('/residents/categories/{category}', [ResidentCategoryController::class, 'update'])->name('resident-categories.update');
        Route::get('/residents', [ResidentController::class, 'index'])->name('residents.index');
        Route::get('/residents/create', [ResidentController::class, 'create'])->name('residents.create');
        Route::post('/residents', [ResidentController::class, 'store'])->name('residents.store');
        Route::post('/residents/import', [ResidentController::class, 'import'])->name('residents.import');
        Route::get('/residents/{resident}', [ResidentController::class, 'show'])->name('residents.show');
        Route::put('/residents/{resident}', [ResidentController::class, 'update'])->name('residents.update');

        Route::get('/charges', [ServiceChargeController::class, 'index'])->name('charges.index');
        Route::post('/charges', [ServiceChargeController::class, 'store'])->name('charges.store');

        Route::get('/communications', [CommunicationsController::class, 'index'])
            ->middleware('capability:communications,view|manage')
            ->name('communications.index');
        Route::post('/communications/send', [CommunicationsController::class, 'send'])
            ->middleware('capability:communications,manage')
            ->name('communications.send');
        Route::get('/communications/templates', [SmsTemplateController::class, 'index'])
            ->middleware('capability:communications,view|manage')
            ->name('communications.templates.index');
        Route::post('/communications/templates', [SmsTemplateController::class, 'store'])
            ->middleware('capability:communications,manage')
            ->name('communications.templates.store');
        Route::delete('/communications/templates/{smsTemplate}', [SmsTemplateController::class, 'destroy'])
            ->middleware('capability:communications,manage')
            ->name('communications.templates.destroy');
        Route::get('/communications/whatsapp', [WhatsAppTemplateController::class, 'index'])
            ->middleware('capability:communications,view|manage')
            ->name('communications.whatsapp.index');
        Route::post('/communications/whatsapp', [WhatsAppTemplateController::class, 'store'])
            ->middleware('capability:communications,manage')
            ->name('communications.whatsapp.store');
        Route::delete('/communications/whatsapp/{whatsAppTemplate}', [WhatsAppTemplateController::class, 'destroy'])
            ->middleware('capability:communications,manage')
            ->name('communications.whatsapp.destroy');

        Route::get('/reports', [ReportController::class, 'index'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.index');
        Route::get('/reports/financial', [ReportController::class, 'financial'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.financial');
        Route::get('/reports/invoices/monthly', [ReportController::class, 'monthlyInvoices'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.invoices.monthly');
        Route::get('/reports/invoices/monthly/export', [ReportController::class, 'exportMonthlyInvoices'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.invoices.monthly.export');
        Route::get('/reports/payments/monthly', [ReportController::class, 'monthlyPayments'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.payments.monthly');
        Route::get('/reports/payments/monthly/export', [ReportController::class, 'exportMonthlyPayments'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.payments.monthly.export');
        Route::get('/reports/residents/statements', [ReportController::class, 'residentStatements'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.residents.statements');
        Route::get('/reports/residents/statements/export', [ReportController::class, 'exportResidentStatements'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.residents.statements.export');
        Route::get('/reports/arrears/aging', [ReportController::class, 'arrearsAging'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.arrears.aging');
        Route::get('/reports/arrears/aging/export', [ReportController::class, 'exportArrearsAging'])
            ->middleware('capability:reports,view|manage')
            ->name('reports.arrears.aging.export');
        Route::post('/reports/entries', [ReportController::class, 'store'])
            ->middleware('capability:ledger,manage')
            ->name('reports.entries.store');
        Route::put('/charges/{serviceCharge}', [ServiceChargeController::class, 'update'])->name('charges.update');
        Route::delete('/charges/{serviceCharge}', [ServiceChargeController::class, 'destroy'])->name('charges.destroy');

        Route::get('/payments', [PaymentController::class, 'index'])
            ->middleware('capability:payments,view|manage')
            ->name('payments.index');
        Route::post('/payments', [PaymentController::class, 'store'])
            ->middleware('capability:payments,manage')
            ->name('payments.store');
        Route::post('/payments/import', [PaymentController::class, 'import'])
            ->middleware('capability:payments,manage')
            ->name('payments.import');
        Route::get('/payments/import/template', [PaymentController::class, 'template'])
            ->middleware('capability:payments,view|manage')
            ->name('payments.import.template');

        Route::get('/mpesa/transactions', [MpesaTransactionController::class, 'index'])
            ->middleware('capability:payments,view|manage')
            ->name('mpesa.transactions.index');
        Route::get('/mpesa/transactions/{transaction}', [MpesaTransactionController::class, 'show'])
            ->middleware('capability:payments,view|manage')
            ->name('mpesa.transactions.show');
        Route::post('/mpesa/transactions/{transaction}/query', [MpesaTransactionController::class, 'query'])
            ->middleware('capability:payments,manage')
            ->name('mpesa.transactions.query');

        Route::get('/reconciliation', [ReconciliationController::class, 'index'])
            ->middleware('capability:reconciliation,view|manage')
            ->name('reconciliation.index');
        Route::post('/reconciliation/import', [ReconciliationController::class, 'import'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.import');
        Route::get('/reconciliation/import/mapping', [ReconciliationController::class, 'showImportMapping'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.import-mapping');
        Route::post('/reconciliation/import/mapping', [ReconciliationController::class, 'previewImportMapping'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.import-mapping.preview');
        Route::get('/reconciliation/import/template', [ReconciliationController::class, 'template'])
            ->middleware('capability:reconciliation,view|manage')
            ->name('reconciliation.import.template');
        Route::get('/reconciliation/{reconciliation}', [ReconciliationController::class, 'show'])
            ->middleware('capability:reconciliation,view|manage')
            ->name('reconciliation.show');
        Route::post('/reconciliation/{reconciliation}/match', [ReconciliationController::class, 'match'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.match');
        Route::post('/reconciliation/{reconciliation}/unmatch', [ReconciliationController::class, 'unmatch'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.unmatch');
        Route::post('/reconciliation/{reconciliation}/ignore', [ReconciliationController::class, 'ignore'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.ignore');
        Route::post('/reconciliation/bulk-status', [ReconciliationController::class, 'bulkStatus'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.bulk-status');
        Route::patch('/reconciliation/{reconciliation}', [ReconciliationController::class, 'update'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.update');
        Route::post('/reconciliation/auto-match', [ReconciliationController::class, 'autoMatch'])
            ->middleware('capability:reconciliation,manage')
            ->name('reconciliation.auto-match');

        Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
        Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
        Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
        Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
        Route::post('/invoices/bulk-message', [InvoiceController::class, 'sendBulkMessage'])
            ->middleware('capability:communications,manage')
            ->name('invoices.bulk-message');
        Route::post('/invoices/{invoice}/stk', [MpesaStkController::class, 'sendForInvoice'])
            ->middleware('capability:payments,manage')
            ->name('invoices.stk');
        Route::post('/invoices/{invoice}/adjustments', [InvoiceAdjustmentController::class, 'store'])
            ->middleware('capability:payments,manage')
            ->name('invoices.adjustments.store');
        Route::delete('/invoices/{invoice}/adjustments/{adjustment}', [InvoiceAdjustmentController::class, 'destroy'])
            ->middleware('capability:payments,manage')
            ->name('invoices.adjustments.destroy');
        Route::post('/invoices/generate', [InvoiceController::class, 'generateForCharge'])->name('invoices.generate');

        Route::get('/users', [BusinessUserController::class, 'index'])
            ->middleware('capability:users,view|manage')
            ->name('users.index');
        Route::post('/users', [BusinessUserController::class, 'store'])
            ->middleware('capability:users,manage')
            ->name('users.store');
    });
});
