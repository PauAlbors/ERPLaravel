<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ComentariController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectesController;
use App\Http\Controllers\RegistreTempController;
use App\Http\Controllers\TicketController;
use App\Models\Client;
use App\Models\Comentari;
use App\Models\Projecte;
use App\Models\Ticket;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ZONA GESTIO - nomes ADMIN/GESTOR
Route::middleware(['auth', 'role:ADMIN,GESTOR'])->group(function () {
    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])
            ->can('viewAny', Client::class)
            ->name('index');
        Route::get('/create', [ClientController::class, 'create'])
            ->can('create', Client::class)
            ->name('create');
        Route::post('/', [ClientController::class, 'store'])
            ->can('create', Client::class)
            ->name('store');
        Route::get('/{client}/edit', [ClientController::class, 'edit'])
            ->can('update', 'client')
            ->name('edit');
        Route::match(['put', 'patch'], '/{client}', [ClientController::class, 'update'])
            ->can('update', 'client')
            ->name('update');
        Route::get('/{client}/projectes', [ClientController::class, 'projectes'])
            ->can('view', 'client')
            ->name('projectes');
        Route::patch('/{client}/toggle-actiu', [ClientController::class, 'toggleActiu'])
            ->can('update', 'client')
            ->name('toggleActiu');
    });

    Route::prefix('projectes')->name('projectes.')->group(function () {
        Route::get('/create', [ProjectesController::class, 'create'])
            ->can('create', Projecte::class)
            ->name('create');
        Route::post('/', [ProjectesController::class, 'store'])
            ->can('create', Projecte::class)
            ->name('store');
        Route::get('/{projecte}/edit', [ProjectesController::class, 'edit'])
            ->can('update', 'projecte')
            ->name('edit');
        Route::match(['put', 'patch'], '/{projecte}', [ProjectesController::class, 'update'])
            ->can('update', 'projecte')
            ->name('update');
        Route::post('/{projecte}/canviar-estat', [ProjectesController::class, 'canviarEstat'])
            ->can('update', 'projecte')
            ->name('canviarEstat');
    });
});

// ZONA TREBALL - autenticats amb rol funcional
Route::middleware(['auth', 'role:ADMIN,GESTOR,DESENVOLUPADOR,CLIENT'])->group(function () {
    Route::prefix('projectes')->name('projectes.')->scopeBindings()->group(function () {
        Route::get('/', [ProjectesController::class, 'index'])
            ->can('viewAny', Projecte::class)
            ->name('index');
        Route::get('/{projecte}', [ProjectesController::class, 'show'])
            ->can('view', 'projecte')
            ->name('show');
        Route::post('/{projecte}/equip', [ProjectesController::class, 'assignDeveloper'])
            ->middleware('role:GESTOR')
            ->can('view', 'projecte')
            ->name('equip.assign');
        Route::delete('/{projecte}/equip', [ProjectesController::class, 'removeDeveloper'])
            ->middleware('role:GESTOR')
            ->can('view', 'projecte')
            ->name('equip.remove');
        Route::get('/{projecte}/tickets', [TicketController::class, 'index'])
            ->can('view', 'projecte')
            ->name('tickets.index');
        Route::get('/{projecte}/tickets/create', [TicketController::class, 'create'])
            ->can('create', [Ticket::class, 'projecte'])
            ->name('tickets.create');
        Route::post('/{projecte}/tickets', [TicketController::class, 'store'])
            ->can('create', [Ticket::class, 'projecte'])
            ->name('tickets.store');
        Route::get('/{projecte}/tickets/{ticket}', [TicketController::class, 'show'])
            ->can('view', 'ticket')
            ->name('tickets.show');
        Route::get('/{projecte}/tickets/{ticket}/edit', [TicketController::class, 'edit'])
            ->can('update', 'ticket')
            ->name('tickets.edit');
        Route::get('/{projecte}/tickets/{ticket}/fills/create', [TicketController::class, 'createFill'])
            ->can('create', [Ticket::class, 'projecte'])
            ->can('view', 'ticket')
            ->name('tickets.fills.create');
        Route::match(['put', 'patch'], '/{projecte}/tickets/{ticket}', [TicketController::class, 'update'])
            ->can('update', 'ticket')
            ->name('tickets.update');
        Route::post('/{projecte}/tickets/{ticket}/canviar-estat', [TicketController::class, 'canviarEstat'])
            ->can('update', 'ticket')
            ->name('tickets.canviarEstat');
        Route::post('/{projecte}/tickets/{ticket}/assignar', [TicketController::class, 'assignDeveloper'])
            ->middleware('role:ADMIN,GESTOR')
            ->can('update', 'ticket')
            ->name('tickets.assignar');
        Route::delete('/{projecte}/tickets/{ticket}/assignar', [TicketController::class, 'unassignDeveloper'])
            ->middleware('role:ADMIN,GESTOR')
            ->can('update', 'ticket')
            ->name('tickets.desassignar');
        Route::get('/{projecte}/tickets/{ticket}/comentaris/create', [ComentariController::class, 'create'])
            ->can('create', [Comentari::class, 'ticket'])
            ->name('tickets.comentaris.create');
        Route::post('/{projecte}/tickets/{ticket}/comentaris', [ComentariController::class, 'store'])
            ->can('create', [Comentari::class, 'ticket'])
            ->name('tickets.comentaris.store');
        Route::post('/{projecte}/tickets/{ticket}/registres-temps', [RegistreTempController::class, 'store'])
            ->can('create', [App\Models\RegistreTemps::class, 'ticket'])
            ->name('tickets.registres-temps.store');
        Route::get('/{projecte}/tickets/{ticket}/registres-temps/{registresTemp}/edit', [RegistreTempController::class, 'edit'])
            ->can('update', 'registresTemp')
            ->name('tickets.registres-temps.edit');
        Route::match(['put', 'patch'], '/{projecte}/tickets/{ticket}/registres-temps/{registresTemp}', [RegistreTempController::class, 'update'])
            ->can('update', 'registresTemp')
            ->name('tickets.registres-temps.update');
        Route::delete('/{projecte}/tickets/{ticket}/registres-temps/{registresTemp}', [RegistreTempController::class, 'delete'])
            ->can('delete', 'registresTemp')
            ->name('tickets.registres-temps.delete');
        Route::delete('/{projecte}/tickets/{ticket}/comentaris/{comentari}', [ComentariController::class, 'destroy'])
            ->can('delete', 'comentari')
            ->name('tickets.comentaris.destroy');
    });

    Route::get('/clients/{client}', [ClientController::class, 'show'])
        ->can('view', 'client')
        ->name('clients.show');
});

require __DIR__.'/auth.php';
