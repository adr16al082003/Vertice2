<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InforController extends Controller
{

        public function index()
        {
            return view('infor.index');
        }

}
