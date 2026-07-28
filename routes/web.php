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
use App\Http\Controllers\ZivoPaySubscriptionController;
use App\Http\Controllers\ZivoPayWebhookController;
use App\Http\Controllers\CommunicationsController;
use App\Http\Controllers\SmsTemplateController;
use App\Http\Controllers\WhatsAppTemplateController;
use App\Http\Controllers\SettingsMpesaController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\OccupancyController;
use App\Http\Controllers\MaintenanceRecordController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ParkingSlotController;
use App\Http\Controllers\PatrolLogController;
use App\Http\Controllers\PropertyListingController;
use App\Http\Controllers\ScheduledServiceController;
use App\Http\Controllers\SalesAgreementController;
use App\Http\Controllers\SiteVisitController;
use App\Http\Controllers\StaffMemberController;
use App\Http\Controllers\UtilityReadingController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ManagementModeController;
use Illuminate\Support\Facades\Route;

Route::middleware('mpesa-ip')->group(function () {
    Route::post('/mpesa/validation', [MpesaWebhookController::class, 'validation'])->name('mpesa.validation');
    Route::post('/mpesa/confirmation', [MpesaWebhookController::class, 'confirmation'])->name('mpesa.confirmation');
    Route::post('/mpesa/stk/callback', [MpesaStkController::class, 'callback'])->name('mpesa.stk.callback');
});

// Scaffolded for ZivoPay's invoice-paid webhook; returns 404 until ZIVOPAY_WEBHOOK_ENABLED is set
// (see App\Http\Controllers\ZivoPayWebhookController). Payment confirmation currently uses polling.
Route::post('/zivopay/webhook', [ZivoPayWebhookController::class, 'paymentEvent'])->name('zivopay.webhook');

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
            'Content-Disposition' => 'attachment; filename="RentalMaster-MRA-Secretary-Guide.pdf"',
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

    Route::post('/subscription-invoices/{subscriptionInvoice}/stk', [ZivoPaySubscriptionController::class, 'stkPush'])
        ->middleware('roles:owner,admin,client')
        ->name('subscription-invoices.stk');
    Route::post('/subscription-invoices/{subscriptionInvoice}/send-link', [ZivoPaySubscriptionController::class, 'sendLink'])
        ->middleware('roles:owner,admin,client')
        ->name('subscription-invoices.send-link');

    Route::get('/settings', SettingsController::class)->name('settings.index');
    Route::post('/settings/management-mode', [ManagementModeController::class, 'update'])->name('settings.management-mode.update');
    Route::post('/settings/mpesa', [SettingsMpesaController::class, 'update'])
        ->middleware('roles:owner,admin')
        ->name('settings.mpesa.update');
    Route::post('/settings/communications', [SettingsCommunicationsController::class, 'update'])
        ->middleware('capability:communications,manage')
        ->name('settings.communications.update');
    Route::post('/settings/tax', [\App\Http\Controllers\SettingsTaxController::class, 'update'])->name('settings.tax.update');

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

        Route::get('/analytics', [\App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.index');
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

        // Occupancy Board
        Route::get('/occupancy', [OccupancyController::class, 'index'])->name('occupancy.index');
        Route::get('/occupancy/{unit}/assign', [OccupancyController::class, 'assign'])->name('occupancy.assign');
        Route::post('/occupancy/{unit}/assign', [OccupancyController::class, 'doAssign'])->name('occupancy.assign.save');
        Route::get('/occupancy/{unit}/release', [OccupancyController::class, 'release'])->name('occupancy.release');
        Route::post('/occupancy/{unit}/release', [OccupancyController::class, 'doRelease'])->name('occupancy.release.save');

        // Leases
        Route::get('/leases', [LeaseController::class, 'index'])->name('leases.index');
        Route::get('/leases/create', [LeaseController::class, 'create'])->name('leases.create');
        Route::post('/leases', [LeaseController::class, 'store'])->name('leases.store');
        Route::get('/leases/{lease}', [LeaseController::class, 'show'])->name('leases.show');
        Route::get('/leases/{lease}/edit', [LeaseController::class, 'edit'])->name('leases.edit');
        Route::put('/leases/{lease}', [LeaseController::class, 'update'])->name('leases.update');
        Route::delete('/leases/{lease}', [LeaseController::class, 'destroy'])->name('leases.destroy');

        // Complaints
        Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
        Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
        Route::get('/complaints/{complaint}/edit', [ComplaintController::class, 'edit'])->name('complaints.edit');
        Route::put('/complaints/{complaint}', [ComplaintController::class, 'update'])->name('complaints.update');
        Route::delete('/complaints/{complaint}', [ComplaintController::class, 'destroy'])->name('complaints.destroy');

        // Assets
        Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
        Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}', [AssetController::class, 'show'])->name('assets.show');
        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

        // Visitors
        Route::get('/visitors', [VisitorController::class, 'index'])->name('visitors.index');
        Route::get('/visitors/create', [VisitorController::class, 'create'])->name('visitors.create');
        Route::post('/visitors', [VisitorController::class, 'store'])->name('visitors.store');
        Route::get('/visitors/{visitor}', [VisitorController::class, 'show'])->name('visitors.show');
        Route::post('/visitors/{visitor}/checkout', [VisitorController::class, 'checkout'])->name('visitors.checkout');
        Route::delete('/visitors/{visitor}', [VisitorController::class, 'destroy'])->name('visitors.destroy');

        // Security
        Route::get('/security/incidents', [IncidentController::class, 'index'])->name('security.incidents.index');
        Route::get('/security/incidents/create', [IncidentController::class, 'create'])->name('security.incidents.create');
        Route::post('/security/incidents', [IncidentController::class, 'store'])->name('security.incidents.store');
        Route::get('/security/incidents/{incident}', [IncidentController::class, 'show'])->name('security.incidents.show');
        Route::get('/security/incidents/{incident}/edit', [IncidentController::class, 'edit'])->name('security.incidents.edit');
        Route::put('/security/incidents/{incident}', [IncidentController::class, 'update'])->name('security.incidents.update');
        Route::delete('/security/incidents/{incident}', [IncidentController::class, 'destroy'])->name('security.incidents.destroy');

        Route::get('/security/patrols', [PatrolLogController::class, 'index'])->name('security.patrols.index');
        Route::get('/security/patrols/create', [PatrolLogController::class, 'create'])->name('security.patrols.create');
        Route::post('/security/patrols', [PatrolLogController::class, 'store'])->name('security.patrols.store');
        Route::get('/security/patrols/{patrolLog}', [PatrolLogController::class, 'show'])->name('security.patrols.show');
        Route::get('/security/patrols/{patrolLog}/edit', [PatrolLogController::class, 'edit'])->name('security.patrols.edit');
        Route::put('/security/patrols/{patrolLog}', [PatrolLogController::class, 'update'])->name('security.patrols.update');
        Route::delete('/security/patrols/{patrolLog}', [PatrolLogController::class, 'destroy'])->name('security.patrols.destroy');

        // Staff
        Route::get('/staff', [StaffMemberController::class, 'index'])->name('staff.index');
        Route::get('/staff/create', [StaffMemberController::class, 'create'])->name('staff.create');
        Route::post('/staff', [StaffMemberController::class, 'store'])->name('staff.store');
        Route::get('/staff/{staffMember}', [StaffMemberController::class, 'show'])->name('staff.show');
        Route::get('/staff/{staffMember}/edit', [StaffMemberController::class, 'edit'])->name('staff.edit');
        Route::put('/staff/{staffMember}', [StaffMemberController::class, 'update'])->name('staff.update');
        Route::delete('/staff/{staffMember}', [StaffMemberController::class, 'destroy'])->name('staff.destroy');

        // Utilities
        Route::get('/utilities', [UtilityReadingController::class, 'index'])->name('utilities.index');
        Route::get('/utilities/create', [UtilityReadingController::class, 'create'])->name('utilities.create');
        Route::post('/utilities', [UtilityReadingController::class, 'store'])->name('utilities.store');
        Route::get('/utilities/{utilityReading}', [UtilityReadingController::class, 'show'])->name('utilities.show');
        Route::get('/utilities/{utilityReading}/edit', [UtilityReadingController::class, 'edit'])->name('utilities.edit');
        Route::put('/utilities/{utilityReading}', [UtilityReadingController::class, 'update'])->name('utilities.update');
        Route::delete('/utilities/{utilityReading}', [UtilityReadingController::class, 'destroy'])->name('utilities.destroy');

        // Parking
        Route::get('/parking', [ParkingSlotController::class, 'index'])->name('parking.index');
        Route::get('/parking/create', [ParkingSlotController::class, 'create'])->name('parking.create');
        Route::post('/parking', [ParkingSlotController::class, 'store'])->name('parking.store');
        Route::get('/parking/{parkingSlot}', [ParkingSlotController::class, 'show'])->name('parking.show');
        Route::get('/parking/{parkingSlot}/edit', [ParkingSlotController::class, 'edit'])->name('parking.edit');
        Route::put('/parking/{parkingSlot}', [ParkingSlotController::class, 'update'])->name('parking.update');
        Route::delete('/parking/{parkingSlot}', [ParkingSlotController::class, 'destroy'])->name('parking.destroy');

        // Documents
        Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
        Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        // Real Estate Sales
        Route::get('/sales/listings', [PropertyListingController::class, 'index'])->name('sales.listings.index');
        Route::get('/sales/listings/create', [PropertyListingController::class, 'create'])->name('sales.listings.create');
        Route::post('/sales/listings', [PropertyListingController::class, 'store'])->name('sales.listings.store');
        Route::get('/sales/listings/{propertyListing}', [PropertyListingController::class, 'show'])->name('sales.listings.show');
        Route::get('/sales/listings/{propertyListing}/edit', [PropertyListingController::class, 'edit'])->name('sales.listings.edit');
        Route::put('/sales/listings/{propertyListing}', [PropertyListingController::class, 'update'])->name('sales.listings.update');
        Route::delete('/sales/listings/{propertyListing}', [PropertyListingController::class, 'destroy'])->name('sales.listings.destroy');

        Route::get('/sales/buyers', [BuyerController::class, 'index'])->name('sales.buyers.index');
        Route::get('/sales/buyers/create', [BuyerController::class, 'create'])->name('sales.buyers.create');
        Route::post('/sales/buyers', [BuyerController::class, 'store'])->name('sales.buyers.store');
        Route::get('/sales/buyers/{buyer}', [BuyerController::class, 'show'])->name('sales.buyers.show');
        Route::get('/sales/buyers/{buyer}/edit', [BuyerController::class, 'edit'])->name('sales.buyers.edit');
        Route::put('/sales/buyers/{buyer}', [BuyerController::class, 'update'])->name('sales.buyers.update');
        Route::delete('/sales/buyers/{buyer}', [BuyerController::class, 'destroy'])->name('sales.buyers.destroy');

        Route::get('/sales/visits', [SiteVisitController::class, 'index'])->name('sales.visits.index');
        Route::get('/sales/visits/create', [SiteVisitController::class, 'create'])->name('sales.visits.create');
        Route::post('/sales/visits', [SiteVisitController::class, 'store'])->name('sales.visits.store');
        Route::get('/sales/visits/{siteVisit}', [SiteVisitController::class, 'show'])->name('sales.visits.show');
        Route::get('/sales/visits/{siteVisit}/edit', [SiteVisitController::class, 'edit'])->name('sales.visits.edit');
        Route::put('/sales/visits/{siteVisit}', [SiteVisitController::class, 'update'])->name('sales.visits.update');
        Route::delete('/sales/visits/{siteVisit}', [SiteVisitController::class, 'destroy'])->name('sales.visits.destroy');

        Route::get('/sales/agreements', [SalesAgreementController::class, 'index'])->name('sales.agreements.index');
        Route::get('/sales/agreements/create', [SalesAgreementController::class, 'create'])->name('sales.agreements.create');
        Route::post('/sales/agreements', [SalesAgreementController::class, 'store'])->name('sales.agreements.store');
        Route::get('/sales/agreements/{salesAgreement}', [SalesAgreementController::class, 'show'])->name('sales.agreements.show');
        Route::get('/sales/agreements/{salesAgreement}/edit', [SalesAgreementController::class, 'edit'])->name('sales.agreements.edit');
        Route::put('/sales/agreements/{salesAgreement}', [SalesAgreementController::class, 'update'])->name('sales.agreements.update');
        Route::delete('/sales/agreements/{salesAgreement}', [SalesAgreementController::class, 'destroy'])->name('sales.agreements.destroy');

        // Maintenance
        Route::get('/maintenance/records', [MaintenanceRecordController::class, 'index'])->name('maintenance.records.index');
        Route::get('/maintenance/records/create', [MaintenanceRecordController::class, 'create'])->name('maintenance.records.create');
        Route::post('/maintenance/records', [MaintenanceRecordController::class, 'store'])->name('maintenance.records.store');
        Route::get('/maintenance/records/{maintenanceRecord}', [MaintenanceRecordController::class, 'show'])->name('maintenance.records.show');
        Route::get('/maintenance/records/{maintenanceRecord}/edit', [MaintenanceRecordController::class, 'edit'])->name('maintenance.records.edit');
        Route::put('/maintenance/records/{maintenanceRecord}', [MaintenanceRecordController::class, 'update'])->name('maintenance.records.update');
        Route::delete('/maintenance/records/{maintenanceRecord}', [MaintenanceRecordController::class, 'destroy'])->name('maintenance.records.destroy');
        Route::patch('/maintenance/records/{maintenanceRecord}/status', [MaintenanceRecordController::class, 'updateStatus'])->name('maintenance.records.status');

        Route::get('/maintenance/services', [ScheduledServiceController::class, 'index'])->name('maintenance.services.index');
        Route::get('/maintenance/services/create', [ScheduledServiceController::class, 'create'])->name('maintenance.services.create');
        Route::post('/maintenance/services', [ScheduledServiceController::class, 'store'])->name('maintenance.services.store');
        Route::get('/maintenance/services/{scheduledService}', [ScheduledServiceController::class, 'show'])->name('maintenance.services.show');
        Route::get('/maintenance/services/{scheduledService}/edit', [ScheduledServiceController::class, 'edit'])->name('maintenance.services.edit');
        Route::put('/maintenance/services/{scheduledService}', [ScheduledServiceController::class, 'update'])->name('maintenance.services.update');
        Route::delete('/maintenance/services/{scheduledService}', [ScheduledServiceController::class, 'destroy'])->name('maintenance.services.destroy');
        Route::post('/maintenance/services/{scheduledService}/complete', [ScheduledServiceController::class, 'complete'])->name('maintenance.services.complete');

        // Income & Expense Ledger
        Route::get('/expenses', [\App\Http\Controllers\ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses', [\App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{entry}', [\App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');

        // Resident Vehicles (nested under residents)
        Route::post('/residents/{resident}/vehicles', [\App\Http\Controllers\ResidentVehicleController::class, 'store'])->name('residents.vehicles.store');
        Route::delete('/residents/{resident}/vehicles/{vehicle}', [\App\Http\Controllers\ResidentVehicleController::class, 'destroy'])->name('residents.vehicles.destroy');

        // Vendor / Contractor management
        Route::get('/vendors', [\App\Http\Controllers\VendorContractorController::class, 'index'])->name('vendors.index');
        Route::get('/vendors/create', [\App\Http\Controllers\VendorContractorController::class, 'create'])->name('vendors.create');
        Route::post('/vendors', [\App\Http\Controllers\VendorContractorController::class, 'store'])->name('vendors.store');
        Route::get('/vendors/{vendor}', [\App\Http\Controllers\VendorContractorController::class, 'show'])->name('vendors.show');
        Route::get('/vendors/{vendor}/edit', [\App\Http\Controllers\VendorContractorController::class, 'edit'])->name('vendors.edit');
        Route::put('/vendors/{vendor}', [\App\Http\Controllers\VendorContractorController::class, 'update'])->name('vendors.update');
        Route::delete('/vendors/{vendor}', [\App\Http\Controllers\VendorContractorController::class, 'destroy'])->name('vendors.destroy');

        Route::get('/users', [BusinessUserController::class, 'index'])
            ->middleware('capability:users,view|manage')
            ->name('users.index');
        Route::post('/users', [BusinessUserController::class, 'store'])
            ->middleware('capability:users,manage')
            ->name('users.store');
    });
});
