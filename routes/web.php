<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProcessController;
use Illuminate\Support\Facades\Mail;


#### adminLogs: pasword=> Password123.           , email=> richy@gmail.com

Route::get('/', function () {
    return view('welcome');
})->name('index');

Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');



Route::get('/home', function () {
    return redirect()->route('home');
})->name('home');
Auth::routes(['verify' => true]);

Route::get('/dashboard', [HomeController::class, 'index'])->name('home');
Route::get('/deposit', [HomeController::class, 'deposit'])->name('deposit');
Route::get('/transfer', [HomeController::class, 'send'])->name('send');
Route::get('/transactions', [HomeController::class, 'transactions'])->name('history');
Route::get('/transactions/{id}', [HomeController::class, 'transactionsDetail'])->name('history.detail');
Route::get('/profile',[HomeController::class, 'profile'])->name('me');
Route::get('card',[HomeController::class, 'card'])->name('card');
Route::get('/logout', function () {
    Auth::logout();
    return redirect()->route('index');
})->name('logout');


Route::prefix('add')->group(function () {
    Route::post('/bank', [ProcessController::class, 'addBank'])->name('add.bank');
    Route::post('/recipient', [ProcessController::class, 'addRecipient'])->name('add.recipient');
});

Route::prefix('process')->group( function () {
    Route::post('/deposit', [ProcessController::class, 'deposit'])->name('process.deposit');
    Route::post('/transfer', [ProcessController::class, 'transfer'])->name('process.transfer');
    Route::post('/internal/transfer', [ProcessController::class, 'transferInte'])->name('transfer.internal');
    Route::post('/external/transfer', [ProcessController::class, 'transferExte'])->name('transfer.external');
    // Route::post('/withdraw', [ProcessController::class, 'withdraw'])->name('process.withdraw');
    // Route::post('/card', [ProcessController::class, 'card'])->name('process.card');
});
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dsh', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'manageUsers'])->name('admin.users');
    Route::get('/users/{id}', [App\Http\Controllers\AdminController::class, 'userDetail'])->name('admin.user.show');
    Route::get('/transactions', [App\Http\Controllers\AdminController::class, 'manageTransactions'])->name('admin.transactions');
   // Route::get('/accounts', [App\Http\Controllers\AdminController::class, 'manageAccounts'])->name('admin.accounts');
   // Route::get('/cards', [App\Http\Controllers\AdminController::class, 'manageCards'])->name('admin.cards');
    Route::get('/recipients', [App\Http\Controllers\AdminController::class, 'manageRecipients'])->name('admin.recipients');
   // Route::get('/disputes', [App\Http\Controllers\AdminController::class, 'manageDisputes'])->name('admin.disputes');
   // Route::get('/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');
   // Route::post('/users/update/{id}', [App\Http\Controllers\AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/users/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.user.delete');
    //Route::post('/accounts/update/{id}', [App\Http\Controllers\AdminController::class, 'updateAccount'])->name('admin.accounts.update');
   // Route::post('/accounts/delete/{id}',    [App\Http\Controllers\AdminController::class, 'deleteAccount'])->name('admin.accounts.delete');
    //Route::post('/transactions/update/{id}', [App\Http\Controllers\AdminController::class, 'updateTransaction'])->name('admin.transactions.update');
    Route::post('/transactions/approve/{id}', [App\Http\Controllers\AdminController::class, 'approveTransaction'])->name('admin.transactions.approve');
    Route::post('/transactions/reject/{id}', [App\Http\Controllers\AdminController::class, 'rejectTransaction'])->name('admin.transactions.reject');
    //Route::post('/transactions/complete/{id}', [App\Http\Controllers\AdminController::class, 'completeTransaction'])->name('admin.transactions.complete');
    Route::post('/fund/account/', [App\Http\Controllers\AdminController::class, 'fundAccount'])->name('admin.transactions.fund');
    Route::post('/remove/fund', [App\Http\Controllers\AdminController::class, 'removeFund'])->name('admin.transactions.remove.fund');

    Route::get('/transactions/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteTransaction'])->name('admin.transactions.delete');
    //Route::post('/cards/update/{id}', [App\Http\Controllers\AdminController::class, 'updateCard'])->name('admin.cards.update');
    //Route::post('/cards/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteCard'])->name('admin.cards.delete');
   // Route::post('/recipients/update/{id}', [App\Http\Controllers\AdminController::class, 'updateRecipient'])->name('admin.recipients.update');
    Route::post('/recipients/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteRecipient'])->name('admin.recipients.delete');
    //Route::post('/disputes/update/{id}', [App\Http\Controllers\AdminController::class, 'updateDispute'])->name('admin.disputes.update');
   // Route::post('/disputes/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteDispute'])->name('admin.disputes.delete');
   // Route::post('/settings/update', [App\Http\Controllers\AdminController::class, 'updateSettings'])->name('admin.settings.update');
   // Route::post('/settings/delete', [App\Http\Controllers\AdminController::class, 'deleteSettings'])->name('admin.settings.delete');
    // Add more admin routes as needed
});

