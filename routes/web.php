<?php

// App\Http\Controllers\Admin\QuizController is removed
// App\Http\Controllers\Admin\QuestionController is removed
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizPlayController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/auth/google', [\App\Http\Controllers\Auth\GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'callback']);

// Verifikasi Sertifikat Publik
Route::get('/verify/certificate/{id}', [\App\Http\Controllers\CertificateController::class, 'verify'])->name('certificate.verify');

// Halaman Statis
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/privacy', function () {
    return view('pages.privacy');
})->name('privacy');

Route::get('/terms', function () {
    return view('pages.terms');
})->name('terms');

Route::get('/', function () {
    // Show top 5 on landing page
    $leaderboard = \App\Models\Attempt::with('user')
        ->selectRaw('user_id, sum(score) as total_score, count(id) as quizzes_taken')
        ->where('is_practice', false)
        ->groupBy('user_id')
        ->orderByDesc('total_score')
        ->take(5)
        ->get();
    return view('landing', compact('leaderboard'));
})->name('landing');

Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

// Room (Class Mode) Routes for Student / Guest
Route::get('/room/join', [\App\Http\Controllers\RoomController::class, 'joinForm'])->name('rooms.joinForm');
Route::get('/room/guest-name', [\App\Http\Controllers\RoomController::class, 'guestNameForm'])->name('rooms.guestName');
Route::post('/room/join', [\App\Http\Controllers\RoomController::class, 'join'])->name('rooms.join');
Route::get('/room/{room}/lobby', [\App\Http\Controllers\RoomController::class, 'lobby'])->name('rooms.lobby');
Route::get('/room/{room}/status', [\App\Http\Controllers\RoomController::class, 'checkStatus'])->name('rooms.status');
Route::get('/room/{room}/play', [\App\Http\Controllers\RoomController::class, 'play'])->name('rooms.play');
Route::post('/room/{room}/submit', [\App\Http\Controllers\RoomController::class, 'submit'])->name('rooms.submit');
Route::post('/room/{room}/sync', [\App\Http\Controllers\RoomController::class, 'syncProgress'])->name('rooms.sync');
Route::get('/room/{room}/result', [\App\Http\Controllers\RoomController::class, 'result'])->name('rooms.result');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // User dashboard / redirect based on role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/certificate/creator', [\App\Http\Controllers\CertificateController::class, 'creator'])->name('certificate.creator');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User Quiz Play Routes
    Route::get('/quiz/{quiz}/play', [QuizPlayController::class, 'play'])->name('quiz.play');
    Route::post('/quiz/{quiz}/submit', [QuizPlayController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/attempt/{attempt}/result', [QuizPlayController::class, 'result'])->name('quiz.result');
    Route::get('/history', [QuizPlayController::class, 'history'])->name('quiz.history');

    // Room Management (Any user can host)
    Route::get('/rooms/create', [\App\Http\Controllers\RoomController::class, 'create'])->name('rooms.create');
    Route::post('/rooms', [\App\Http\Controllers\RoomController::class, 'store'])->name('rooms.store');
    Route::get('/rooms/{room}/monitor', [\App\Http\Controllers\RoomController::class, 'monitor'])->name('rooms.monitor');
    Route::post('/rooms/{room}/update-settings', [\App\Http\Controllers\RoomController::class, 'updateSettings'])->name('rooms.updateSettings');
    Route::post('/rooms/{room}/start', [\App\Http\Controllers\RoomController::class, 'startRoom'])->name('rooms.start');
    Route::post('/rooms/{room}/close', [\App\Http\Controllers\RoomController::class, 'closeRoom'])->name('rooms.close');
    Route::get('/rooms/{room}/data', [\App\Http\Controllers\RoomController::class, 'getMonitorData'])->name('rooms.data');
    Route::get('/rooms/{room}/export', [\App\Http\Controllers\RoomController::class, 'export'])->name('rooms.export');
    
    // Quiz & Question Management (Shared for Admin and Users)
    Route::resource('quizzes', QuizController::class);
    Route::resource('quizzes.questions', QuestionController::class)->except(['index', 'show']);
    
    // Quiz Export/Import
    Route::get('/quizzes-export', [\App\Http\Controllers\QuizExportImportController::class, 'export'])->name('quizzes.export');
    Route::post('/quizzes-import', [\App\Http\Controllers\QuizExportImportController::class, 'import'])->name('quizzes.import');

    // Admin/Teacher Routes
    Route::middleware([EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminIndex'])->name('dashboard');
        
        // Moderate Route
        Route::patch('/quizzes/{quiz}/moderate', [QuizController::class, 'moderate'])->name('quizzes.moderate');
        Route::patch('/quizzes/{quiz}/toggle-publish', [QuizController::class, 'togglePublish'])->name('quizzes.togglePublish');
        
        // Revision Moderation
        Route::patch('/revisions/{revision}/moderate', [\App\Http\Controllers\QuestionRevisionController::class, 'moderate'])->name('revisions.moderate');
        
        Route::get('/users', [QuizController::class, 'users'])->name('users.index');
        Route::get('/attempts', [QuizController::class, 'attempts'])->name('attempts.index');
        Route::get('/leaderboard', [\App\Http\Controllers\LeaderboardController::class, 'adminIndex'])->name('leaderboard');
        
        // Backup Routes
        Route::get('/backup', [\App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/create', [\App\Http\Controllers\Admin\BackupController::class, 'create'])->name('backup.create');
        Route::get('/backup/download/{filename}', [\App\Http\Controllers\Admin\BackupController::class, 'downloadFile'])->name('backup.downloadFile');
        Route::delete('/backup/delete/{filename}', [\App\Http\Controllers\Admin\BackupController::class, 'deleteFile'])->name('backup.deleteFile');
        Route::post('/backup/restore', [\App\Http\Controllers\Admin\BackupController::class, 'restore'])->name('backup.restore');
    });
});

// ============================================================
// FITUR SAKTI MSS SERVER (AUTO-DEPLOY & ADMIN GENERATOR)
// ============================================================
Route::get('/update-rahasia-mss', function () {
    set_time_limit(0);

    $repoDir = base_path();

    // Auto-patch .env untuk URL domain & timezone jika di server production
    $envFile = base_path('.env');
    if (file_exists($envFile) && is_writable($envFile)) {
        $env = file_get_contents($envFile);
        $updatedEnv = $env;
        if (str_contains($updatedEnv, 'quizarena.xie.my.id') === false && !app()->isLocal()) {
            $updatedEnv = preg_replace('/^APP_URL=.*/m', 'APP_URL=https://quizarena.xie.my.id', $updatedEnv);
        }
        if (!str_contains($updatedEnv, 'APP_TIMEZONE=')) {
            $updatedEnv .= "\nAPP_TIMEZONE=Asia/Jakarta\n";
        } else {
            $updatedEnv = preg_replace('/^APP_TIMEZONE=.*/m', 'APP_TIMEZONE=Asia/Jakarta', $updatedEnv);
        }
        if ($updatedEnv !== $env) {
            file_put_contents($envFile, $updatedEnv);
        }
    }

    $gitPath = 'git';
    if (file_exists('D:\laragon\bin\git\cmd\git.exe')) {
        $gitPath = 'D:\laragon\bin\git\cmd\git.exe';
    } elseif (file_exists('C:\laragon\bin\git\cmd\git.exe')) {
        $gitPath = 'C:\laragon\bin\git\cmd\git.exe';
    }

    putenv('GIT_TERMINAL_PROMPT=0');
    putenv('GCM_INTERACTIVE=false');
    if (DIRECTORY_SEPARATOR === '/') {
        if (!getenv('HOME')) {
            putenv('HOME=/tmp');
        }
        if (!getenv('COMPOSER_HOME')) {
            putenv('COMPOSER_HOME=/tmp/.composer');
        }
    }

    $output0 = shell_exec("cd \"$repoDir\" && \"$gitPath\" -c safe.directory=\"*\" config --global --add safe.directory \"*\" 2>&1");
    $output1 = shell_exec("cd \"$repoDir\" && \"$gitPath\" -c safe.directory=\"*\" fetch --all 2>&1");
    $output2 = shell_exec("cd \"$repoDir\" && \"$gitPath\" -c safe.directory=\"*\" reset --hard origin/main 2>&1");
    $output3 = shell_exec("cd \"$repoDir\" && composer install --no-interaction --prefer-dist --optimize-autoloader 2>&1");
    $output4 = shell_exec("cd \"$repoDir\" && php artisan migrate --force 2>&1");
    $output_clear = shell_exec("cd \"$repoDir\" && php artisan optimize:clear 2>&1");
    $output_link = shell_exec("cd \"$repoDir\" && php artisan storage:link 2>&1");

    return "<div style='font-family: monospace; background: #0f172a; color: #38bdf8; padding: 2rem; border-radius: 1rem; max-width: 900px; margin: 2rem auto; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);'>
                <h1 style='color: #4ade80; margin-top: 0;'>🚀 Auto-Deploy Berhasil!</h1>
                <p style='color: #94a3b8;'>Website Quiz Arena berhasil diperbarui ke commit origin/main terbaru.</p>
                <pre style='background: #020617; color: #a3e635; padding: 1.5rem; border-radius: 0.75rem; overflow-x: auto; max-height: 400px;'>
[GIT FETCH & PULL]
" . htmlspecialchars((string) $output1) . "
" . htmlspecialchars((string) $output2) . "

[COMPOSER INSTALL]
" . htmlspecialchars((string) $output3) . "

[DATABASE MIGRATE]
" . htmlspecialchars((string) $output4) . "

[CACHE CLEAR]
" . htmlspecialchars((string) $output_clear) . "
                </pre>
                <div style='display: flex; gap: 10px; margin-top: 1.5rem; flex-wrap: wrap;'>
                    <a href='/' style='background: #6366f1; color: white; padding: 0.6rem 1.2rem; border-radius: 0.5rem; text-decoration: none; font-weight: bold;'>Buka Website</a>
                    <a href='/buat-akun-admin-mss' style='background: #059669; color: white; padding: 0.6rem 1.2rem; border-radius: 0.5rem; text-decoration: none; font-weight: bold;'>Buat Akun Admin</a>
                    <a href='/seed-rahasia-mss' style='background: #d97706; color: white; padding: 0.6rem 1.2rem; border-radius: 0.5rem; text-decoration: none; font-weight: bold;'>Isi Data Kuis (Seed)</a>
                </div>
            </div>";
});

// B. TOMBOL RAHASIA PEMBUAT AKUN ADMIN
Route::get('/buat-akun-admin-mss', function () {
    $user = \App\Models\User::updateOrCreate(
        ['email' => 'projek.msyafiq19@gmail.com'],
        [
            'name' => 'Admin Quiz Arena',
            'password' => bcrypt('rahasia123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]
    );

    return "<div style='font-family: sans-serif; text-align: center; padding: 3rem; background: #0f172a; color: white; min-height: 100vh;'>
                <div style='background: #1e293b; padding: 2rem; border-radius: 1rem; max-width: 500px; margin: 0 auto; box-shadow: 0 10px 25px rgba(0,0,0,0.5);'>
                    <h1 style='color: #4ade80; margin-top: 0;'>🎉 Akun Admin Berhasil Dibuat!</h1>
                    <p style='color: #cbd5e1;'>Akun telah diaktifkan & terverifikasi otomatis:</p>
                    <div style='text-align: left; background: #0f172a; padding: 1rem; border-radius: 0.5rem; margin: 1rem 0;'>
                        <p style='margin: 0.3rem 0;'>Email: <b style='color: #38bdf8;'>projek.msyafiq19@gmail.com</b></p>
                        <p style='margin: 0.3rem 0;'>Password: <b style='color: #38bdf8;'>rahasia123</b></p>
                        <p style='margin: 0.3rem 0;'>Role: <b style='color: #38bdf8;'>admin</b></p>
                    </div>
                    <div style='margin-top: 1.5rem; display: flex; justify-content: center; gap: 10px;'>
                        <a href='/login' style='background: #4f46e5; color: white; padding: 0.6rem 1.2rem; border-radius: 0.5rem; text-decoration: none; font-weight: bold;'>Buka Halaman Login</a>
                        <a href='/' style='background: #475569; color: white; padding: 0.6rem 1.2rem; border-radius: 0.5rem; text-decoration: none; font-weight: bold;'>Ke Beranda</a>
                    </div>
                </div>
            </div>";
});

// C. TOMBOL RAHASIA SEED DATA DATABASE (KUIS BAWAAN)
Route::get('/seed-rahasia-mss', function () {
    set_time_limit(0);
    $repoDir = base_path();
    $output = shell_exec("cd \"$repoDir\" && php artisan db:seed --force 2>&1");

    return "<div style='font-family: monospace; background: #0f172a; color: #38bdf8; padding: 2rem; border-radius: 1rem; max-width: 900px; margin: 2rem auto;'>
                <h1 style='color: #fbbf24; margin-top: 0;'>🌱 Database Seeder Berhasil Dijalankan!</h1>
                <p style='color: #94a3b8;'>Data user admin bawaan dan seluruh bank soal kuis berhasil dimasukkan ke database.</p>
                <pre style='background: #020617; color: #a3e635; padding: 1.5rem; border-radius: 0.75rem; overflow-x: auto; max-height: 400px;'>
" . htmlspecialchars((string) $output) . "
                </pre>
                <div style='margin-top: 1.5rem;'>
                    <a href='/' style='background: #6366f1; color: white; padding: 0.6rem 1.2rem; border-radius: 0.5rem; text-decoration: none; font-weight: bold;'>Buka Website</a>
                </div>
            </div>";
});

require __DIR__.'/auth.php';
