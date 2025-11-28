<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BrandController;

// Apply authentication middleware to all routes
Route::middleware(["auth"])->group(function () {
    Route::get("/", [DashboardController::class, "index"])->name("dashboard");

    Route::resource("categories", CategoryController::class);

    Route::resource("items", ItemController::class);
    
    // Brand routes (API only)
    Route::prefix("api/brands")->name("brands.")->group(function () {
        Route::get("/", [BrandController::class, "index"])->name("index");
        Route::get("/by-item-type", [BrandController::class, "getByItemType"])->name("by-item-type");
        Route::post("/", [BrandController::class, "store"])->name("store");
        Route::put("/{brand}", [BrandController::class, "update"])->name("update");
        Route::delete("/{brand}", [BrandController::class, "destroy"])->name("destroy");
    });

    Route::resource("borrowings", BorrowingController::class);
    Route::post("borrowings/{borrowing}/return", [
        BorrowingController::class,
        "return",
    ])->name("borrowings.return");

    Route::prefix("reports")
        ->name("reports.")
        ->group(function () {
            Route::get("/", [ReportController::class, "index"])->name("index");
            Route::get("/borrowings", [
                ReportController::class,
                "borrowings",
            ])->name("borrowings");
            Route::get("/items", [ReportController::class, "items"])->name(
                "items",
            );
            Route::get("/statistics", [
                ReportController::class,
                "statistics",
            ])->name("statistics");
        });
});

// Authentication routes
Route::get("/login", function () {
    return view("auth.login");
})->name("login");

Route::post("/login", function (Illuminate\Http\Request $request) {
    $credentials = $request->only("email", "password");

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->intended(route("dashboard"));
    }

    return back()->withErrors([
        "email" => "Email atau password salah.",
    ]);
})->name("login.submit");

Route::post("/logout", function (Illuminate\Http\Request $request) {
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect("/");
})->name("logout");
