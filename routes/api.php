<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Program;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/programs', function (Request $request) {
    $query = Program::where('is_active', true);
    
    if ($request->filled('kategori')) {
        $query->where('kategori', $request->kategori);
    }
    
    return response()->json(['data' => $query->latest()->get()]);
})->name('api.programs.index');
