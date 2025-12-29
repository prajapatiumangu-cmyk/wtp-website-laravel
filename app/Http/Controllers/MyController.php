<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use App\Models\contact;
use App\Models\register;

class MyController extends Controller
{
    function home(){
        return view('index');
    }
    function about(){
        return view('about');
    }
    function service(){
        return view('service');
    }
    function contact(){
        return view('contact');
    }
    function login(){
        return view('login');
    }
    function register(){
        return view('register');
    }
    function contact_data(Request $request){
        $data = new contact();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->message = $request->message;
        $data->save();
        return view('contact');
    }
    function register_data(Request $request){
        $data = new register();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->password = $request->password;
        $data->save();
        return view('register');
    }
}
