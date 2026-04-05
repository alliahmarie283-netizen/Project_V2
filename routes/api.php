<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\RegionModel;
use App\Models\ProvinceModel;
use App\Models\CitymunModel;
use App\Models\BarangayModel;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/regions', function () {
    $regions = RegionModel::get ();
    return response()->json($regions);
});

Route::get('/province/{code}', function ($code) {
    $province = ProvinceModel::where('regCode', $code)->get();
    return response()->json($province);
});

Route::get('/citymun/{code}', function ($code) {
    $citymuns = CitymunModel::where('provCode', $code)->get();
    return response()->json($citymuns);
});

Route::get('/barangay/{code}', function ($code) {
    $barangays = BarangayModel::where('citymunCode', $code)->get();
    return response()->json($barangays);
});
