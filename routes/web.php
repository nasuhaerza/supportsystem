<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ExportController;
use App\Livewire\Admin\AuditLogViewer;
use App\Livewire\Admin\DivisionManagement;
use App\Livewire\Admin\RoleManagement;
use App\Livewire\Admin\UserManagement;
use App\Livewire\Approval\ApprovalInbox;
use App\Livewire\Approval\ApprovalShow;
use App\Livewire\Candidate\CandidateCreate;
use App\Livewire\Candidate\CandidateEdit;
use App\Livewire\Candidate\CandidateIndex;
use App\Livewire\Candidate\CandidateShow;
use App\Livewire\Dashboard\AdminDashboard;
use App\Livewire\Dashboard\FinanceDashboard;
use App\Livewire\Dashboard\PimpinanDashboard;
use App\Livewire\Dashboard\RequesterDashboard;
use App\Livewire\Dashboard\SdmDashboard;
use App\Livewire\ManpowerRequest\RequestForm;
use App\Livewire\ManpowerRequest\RequestList;
use App\Livewire\ManpowerRequest\RequestShow;
use App\Livewire\Vacancy\VacancyCreate;
use App\Livewire\Vacancy\VacancyEdit;
use App\Livewire\Vacancy\VacancyIndex;
use App\Livewire\Vacancy\VacancyShow;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────
Route::view('/', 'welcome')->name('home');

// ── No-role landing page ──────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::view('no-role', 'pages.no-role')->name('no-role');
});

// ── Generic dashboard redirect (kept for Fortify home fallback) ───────
Route::middleware(['auth', 'verified'])->get('dashboard', function () {
    $user = auth()->user();
    $user->loadMissing('roles');

    return match (true) {
        $user->hasRole('admin') => redirect()->route('admin.dashboard'),
        $user->hasRole('sdm') => redirect()->route('sdm.dashboard'),
        $user->hasRole('finance') => redirect()->route('finance.dashboard'),
        $user->hasRole('pimpinan') => redirect()->route('pimpinan.dashboard'),
        $user->hasRole('requester') => redirect()->route('requester.dashboard'),
        default => redirect()->route('no-role'),
    };
})->name('dashboard');

// ── Administrator ─────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', AdminDashboard::class)->name('dashboard');
        Route::get('users', UserManagement::class)->name('users');
        Route::get('roles', RoleManagement::class)->name('roles');
        Route::get('divisions', DivisionManagement::class)->name('divisions');
        Route::get('audit-logs', AuditLogViewer::class)->name('audit-logs');
    });

// ── SDM ───────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:sdm,admin'])
    ->prefix('sdm')
    ->name('sdm.')
    ->group(function () {
        Route::get('dashboard', SdmDashboard::class)->name('dashboard');
    });

// ── Finance ───────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:finance,admin'])
    ->prefix('finance')
    ->name('finance.')
    ->group(function () {
        Route::get('dashboard', FinanceDashboard::class)->name('dashboard');
    });

// ── Pimpinan ──────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:pimpinan,admin'])
    ->prefix('pimpinan')
    ->name('pimpinan.')
    ->group(function () {
        Route::get('dashboard', PimpinanDashboard::class)->name('dashboard');
    });

// ── Requester ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:requester,admin'])
    ->prefix('requester')
    ->name('requester.')
    ->group(function () {
        Route::get('dashboard', RequesterDashboard::class)->name('requester-dashboard');
    });

// ── Manpower Requests ─────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:requester,sdm,finance,pimpinan,admin'])
    ->prefix('requests')
    ->name('requests.')
    ->group(function () {
        Route::get('/', RequestList::class)->name('index');
        Route::get('/create', RequestForm::class)->middleware('role:requester,admin')->name('create');
        Route::get('/{manpowerRequest}/edit', RequestForm::class)->name('edit');
        Route::get('/{manpowerRequest}', RequestShow::class)->name('show');
    });

// ── Approval Workflow ─────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:sdm,finance,pimpinan,admin'])
    ->prefix('approvals')
    ->name('approvals.')
    ->group(function () {
        Route::get('/', ApprovalInbox::class)->name('index');
        Route::get('/{manpowerRequest}', ApprovalShow::class)->name('show');
    });

// ── Vacancies (Recruitment) ───────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:sdm,admin'])
    ->prefix('vacancies')
    ->name('vacancies.')
    ->group(function () {
        Route::get('/', VacancyIndex::class)->name('index');
        Route::get('/create/{manpowerRequest}', VacancyCreate::class)->name('create');
        Route::get('/{vacancy}/edit', VacancyEdit::class)->name('edit');
        Route::get('/{vacancy}', VacancyShow::class)->name('show');
    });

// ── Candidates (SDM only) ─────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:sdm,admin'])
    ->prefix('candidates')
    ->name('candidates.')
    ->group(function () {
        Route::get('/', CandidateIndex::class)->name('index');
        Route::get('/create', CandidateCreate::class)->name('create');
        Route::get('/{candidate}/edit', CandidateEdit::class)->name('edit');
        Route::get('/{candidate}', CandidateShow::class)->name('show');
    });

// ── Document download (private) ───────────────────────────────────────
Route::middleware(['auth', 'verified'])
    ->get('documents/{document}/download', [DocumentController::class, 'download'])
    ->name('documents.download');

// ── Export ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified', 'role:sdm,admin'])
    ->prefix('export')
    ->name('export.')
    ->group(function () {
        Route::get('selection/{vacancy}/pdf', [ExportController::class, 'selectionPdf'])->name('selection.pdf');
        Route::get('selection/{vacancy}/excel', [ExportController::class, 'selectionExcel'])->name('selection.excel');
    });

require __DIR__.'/settings.php';
