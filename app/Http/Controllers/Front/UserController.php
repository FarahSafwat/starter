<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;



class UserController extends Controller
{
    public function showUserName ()
    {
        return 'Ahmed Emam';
    }

    public function getIndex ()
    {
        $data=[];
        $data['name']='ahmed';
        $data['id']=5;

        $obj = new \stdClass();
        $obj->name='ahmed';
        $obj->id=5;
        return view('welcome',compact('obj'));
    }
}
