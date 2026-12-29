<?php

use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NutritionistController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProtocolController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AuthNutritionistMiddleware;
use App\Http\Middleware\AuthPatientMiddleware;
use App\Http\Middleware\AuthUserMiddleware;
use App\Http\Middleware\OnboardingMiddleware;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Index');
})->name('ladingpage.redirect');

Route::get('/privacidade', function () {
    return Inertia::render('Privacy');
})->name('privacy');

Route::controller(LoginController::class)->group(function () {
    Route::get('/sign-in', 'redirectLogin')->name('login.redirect');
    Route::post('/login-post', 'login')->middleware('throttle:login')->name('login.post');
    Route::get('/sign-up', 'redirectRegister')->name('register.redirect');
    Route::post('/register-post', 'register')->middleware('throttle:register')->name('register.post');
});

Route::middleware(AuthUserMiddleware::class)->group(function () {
    Route::get('/upgrade-plan', function () {
        return Inertia::render('Upgrade/UpgradePlan');
    })->name('plans.upgrade');

    Route::get('/foods/search', [FoodController::class, 'search'])->name('foods.search');

    Route::post('/logout-post', [LoginController::class, 'logout'])->name('logout');

    Route::controller(UserController::class)->group(function () {
        Route::get('/my-profile', 'redirectMyProfile')->name('user.my-profile');
        Route::post('/changePassword', 'changePassword')->name('user.change-password');
        Route::post('/delete-account', 'deleteAccount')->name('user.delete');
    });

    Route::middleware(AuthPatientMiddleware::class)->prefix('patient')->group(function () {
        Route::controller(PatientController::class)->group(function () {
            Route::get('/onboarding-form', 'redirectOnboardingForm')->name('user.onboarding-form');
            Route::post('/onboarding-form', 'fillOnboardingForm')->name('user.onboarding-form.post');
            Route::post('/link-nutritionist', 'linkNutritionist')->middleware('throttle:link-code')->name('user.link-nutritionist.post');
            Route::post('/link-requests/{linkRequest}/accept', 'acceptLinkRequest')->name('user.link-request.accept');
            Route::post('/link-requests/{linkRequest}/decline', 'declineLinkRequest')->name('user.link-request.decline');
            Route::post('/unlink-nutritionist', 'unlinkNutritionist')->name('user.unlink-nutritionist.post');

            Route::middleware(OnboardingMiddleware::class)->group(function () {
                Route::post('/user/update', 'updateMyProfile')->name('user.update.post');
                Route::get('/dashboard', 'redirectMyDashboard')->name('user.my-dashboard');
                Route::get('/evaluations', 'redirectMyEvaluations')->name('user.my-evaluations');
                Route::get('/diet', 'redirectMyDiet')->middleware('linked')->name('user.my-diet');
            });
        });
    });

    Route::middleware(AuthNutritionistMiddleware::class)->prefix('nutritionist')->group(function () {
        Route::controller(NutritionistController::class)->group(function () {
            Route::get('/onboarding-form', 'redirectOnboardingForm')->name('nutritionist.onboarding-form');
            Route::post('/onboarding-form', 'fillOnboardingForm')->name('nutritionist.onboarding-form.post');

            Route::middleware(OnboardingMiddleware::class)->group(function () {
                Route::post('/user/update', 'updateMyProfile')->name('nutritionist.update.post');
                Route::get('/my-patients', 'redirectMyPatients')->name('nutritionist.my-patients');
                Route::post('/link-patient', 'linkPatient')->middleware('throttle:link-code')->name('nutritionist.link-patient');
                Route::post('/unlink-patient/{patient}', 'unlinkPatient')->middleware('can:unlink,patient')->name('nutritionist.unlink-patient');

                Route::controller(EvaluationController::class)->group(function () {
                    Route::get('/patients/{patient}/evaluations', 'index')->middleware('can:view,patient')->name('nutritionist.evaluations.index');
                    Route::get('/patients/{patient}/evaluations/create', 'create')->middleware('can:treat,patient')->name('nutritionist.evaluations.create');
                    Route::post('/patients/{patient}/evaluations', 'store')->middleware('can:treat,patient')->name('nutritionist.evaluations.store');
                });

                Route::post('/patients/{patient}/protocols', [ProtocolController::class, 'store'])->middleware('can:treat,patient')->name('nutritionist.protocols.store');

                Route::get('/patients/{patient}/new-dietary-protocol', 'redirectSetNewDietaryProtocol')->middleware('can:treat,patient')->name('nutritionist.redirect.diet_builder');
            });
        });
    });
});
