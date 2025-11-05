<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DataSetController extends Controller
{
    public function index()
    {   
        if (!$this->isLogin) {
            return redirect('/Login');
        }
        
        return view('partials.topbar');
    }
}
