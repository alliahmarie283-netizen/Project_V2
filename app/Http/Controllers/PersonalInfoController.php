<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProvinceModel;

class PersonalInfoController extends Controller
{
    public function index()
    {
        $provinces = ProvinceModel::all();
        return view('pages.personal-info.index', compact('provinces'));
    }
}
