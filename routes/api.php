<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Acelle\Http\Controllers\Api\MailListController;
use Acelle\Http\Controllers\Api\CampaignController;
use Acelle\Http\Controllers\Api\SubscriberController;
use Acelle\Http\Controllers\Api\AutomationController;
use Acelle\Http\Controllers\Api\SendingServerController;
use Acelle\Http\Controllers\Api\PlanController;
use Acelle\Http\Controllers\Api\CustomerController;
use Acelle\Http\Controllers\Api\SubscriptionController;
use Acelle\Http\Controllers\Api\FileController;
use Acelle\Http\Controllers\Api\NotificationController;
use Acelle\Http\Controllers\Api\UserController;
use Acelle\Http\Controllers\Api\DashboardController;
use Acelle\Http\Controllers\Api\Public\PaymentController;
use Acelle\Http\Controllers\Api\Public\EmailVerificationController;
use Acelle\Http\Controllers\Api\Public\SubscriberController as PublicSubscriberController;
use Acelle\Http\Controllers\Api\Public\PlanController as PublicPlanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => 'v1', 'middleware' => ['auth:api']], function () {
    //
    Route::get('', function () {
        return response()->json(auth()->guard('api')->user());
    });

    // Simple authentication
    Route::get('me', function () {
        return response()->json(auth()->guard('api')->user());
    });

    // List
    Route::delete('lists/{uid}', [MailListController::class, 'delete']);
    Route::post('lists/{uid}/add-field', [MailListController::class, 'addField']);
    Route::resource('lists', MailListController::class)->names([
        'index' => 'api.lists.index',
        'create' => 'api.lists.create',
        'store' => 'api.lists.store',
        'show' => 'api.lists.show',
        'edit' => 'api.lists.edit',
        'update' => 'api.lists.update',
        'destroy' => 'api.lists.destroy',
    ]);

    // Campaign
    Route::delete('campaigns/{uid}', [CampaignController::class, 'delete']);
    Route::post('campaigns/{uid}/pause', [CampaignController::class, 'pause']);
    Route::post('campaigns/{uid}/run', [CampaignController::class, 'run']);
    Route::post('campaigns/{uid}/resume', [CampaignController::class, 'resume']);
    Route::resource('campaigns', CampaignController::class)->names([
        'index' => 'api.campaigns.index',
        'create' => 'api.campaigns.create',
        'store' => 'api.campaigns.store',
        'show' => 'api.campaigns.show',
        'edit' => 'api.campaigns.edit',
        'update' => 'api.campaigns.update',
        'destroy' => 'api.campaigns.destroy',
    ]);

    // Subscriber
    Route::patch('lists/{list_uid}/subscribers/email/{email}/unsubscribe', [SubscriberController::class, 'unsubscribeEmail']);
    Route::post('subscribers/{id}/add-tag', [SubscriberController::class, 'addTag']);
    Route::post('subscribers/{id}/remove-tag', [SubscriberController::class, 'removeTag']);
    Route::get('subscribers/email/{email}', [SubscriberController::class, 'showByEmail']);
    Route::patch('lists/{list_uid}/subscribers/{id}/subscribe', [SubscriberController::class, 'subscribe']);
    Route::patch('lists/{list_uid}/subscribers/{id}/unsubscribe', [SubscriberController::class, 'unsubscribe']);
    Route::delete('subscribers/{id}', [SubscriberController::class, 'delete']);

    Route::resource('subscribers', SubscriberController::class)->names([
        'index' => 'api.subscribers.index',
        'create' => 'api.subscribers.create',
        'store' => 'api.subscribers.store',
        'show' => 'api.subscribers.show',
        'edit' => 'api.subscribers.edit',
        'update' => 'api.subscribers.update',
        'destroy' => 'api.subscribers.destroy',
    ]);

    // Automation
    Route::post('automations/{uid}/api/call', [AutomationController::class, 'apiCall']);

    // Sending server
    Route::resource('sending_servers', SendingServerController::class)->names([
        'index' => 'api.sending_servers.index',
        'create' => 'api.sending_servers.create',
        'store' => 'api.sending_servers.store',
        'show' => 'api.sending_servers.show',
        'edit' => 'api.sending_servers.edit',
        'update' => 'api.sending_servers.update',
        'destroy' => 'api.sending_servers.destroy',
    ]);

    // Plan
    Route::resource('plans', PlanController::class)->names([
        'index' => 'api.plans.index',
        'create' => 'api.plans.create',
        'store' => 'api.plans.store',
        'show' => 'api.plans.show',
        'edit' => 'api.plans.edit',
        'update' => 'api.plans.update',
        'destroy' => 'api.plans.destroy',
    ]);

    // Customer
    Route::get('customers/by-email/{email}', [CustomerController::class, 'findByEmail']);
    Route::post('customers/{uid}/subscription/update', [CustomerController::class, 'subscriptionUpdate']);
    Route::post('customers/{uid}/change-plan/{plan_uid}', [CustomerController::class, 'changePlan']);
    Route::match(['get', 'post'], 'login-token', [CustomerController::class, 'loginToken']);
    Route::post('customers/{uid}/assign-plan/{plan_uid}', [CustomerController::class, 'assignPlan']);
    Route::patch('customers/{uid}/disable', [CustomerController::class, 'disable']);
    Route::patch('customers/{uid}/enable', [CustomerController::class, 'enable']);
    Route::resource('customers', CustomerController::class)->names([
        'index' => 'api.customers.index',
        'create' => 'api.customers.create',
        'store' => 'api.customers.store',
        'show' => 'api.customers.show',
        'edit' => 'api.customers.edit',
        'update' => 'api.customers.update',
        'destroy' => 'api.customers.destroy',
    ]);

    // Subscription
    Route::resource('subscriptions', SubscriptionController::class)->names([
        'index' => 'api.subscriptions.index',
        'create' => 'api.subscriptions.create',
        'store' => 'api.subscriptions.store',
        'show' => 'api.subscriptions.show',
        'edit' => 'api.subscriptions.edit',
        'update' => 'api.subscriptions.update',
        'destroy' => 'api.subscriptions.destroy',
    ]);

    // File
    Route::post('file/upload', [FileController::class, 'upload']);

    // Automation Execute
    Route::post('automations/{uid}/execute', [AutomationController::class, 'execute'])->name('automation_execute');

    Route::post('notification/bounce', [NotificationController::class, 'bounce']);
    Route::post('notification/feedback', [NotificationController::class, 'feedback']);

    // User
    Route::get('user/info', [UserController::class, 'info']);

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Automation Index
    Route::get('automations', [AutomationController::class, 'index']);
});

Route::group(['prefix' => 'v1', 'middleware' => []], function () {
    // User
    Route::post('user/login', [UserController::class, 'login']);
});

Route::group(['prefix' => 'v1'], function () {
    Route::post('public/subscribers', [PublicSubscriberController::class, 'store']);

    // Payment
    Route::get('payment/list', [PaymentController::class, 'list']);

    // Email Verification
    Route::get('email-verification/get-checkout-url', [EmailVerificationController::class, 'getCheckoutUrl']);
    Route::get('email-verification/get-subscription', [EmailVerificationController::class, 'getSubscription']);
    Route::post('email-verification/customer/find-create', [EmailVerificationController::class, 'findOrCreateCustomer']);
    Route::get('email-verification/feature-plan', [EmailVerificationController::class, 'getFeaturePlan']);
    Route::post('email-verification/subscribe', [EmailVerificationController::class, 'subscribe']);

    // Plans
    Route::get('public/plans/available', [PublicPlanController::class, 'availablePlans']);
});
