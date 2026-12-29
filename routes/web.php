<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

// Pages publiques : règlement et conditions générales d'utilisation
Route::view('/', 'legacy/regulation');
Route::view('/cgu', 'legacy/cgu');
