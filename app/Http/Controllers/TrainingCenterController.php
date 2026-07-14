<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrainingCenter;

class TrainingCenterController extends Controller
{
    public function create(){
        return view('trainingcenter.create');
    }

     public function store(Request $request){
        return TrainingCenter::create($request->all());
    }
}
