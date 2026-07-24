<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    function add_author(){
        return view('admin.add_author');
    }

    function add_author_data(Request $res){
        $user = new User();
        $image = $res->image;
        $imagename=time().'.'.$image->getClientOriginalExtension();
        $res->image->move('upload/' , $imagename);
        $user->image=$imagename;

        $user->name = $res->name;
        $user->email = $res->email;
        $user->address = $res->address;
        $user->phone = $res->phone;
        $user->user_role = "1";
        $user->password =bcrypt($res->password);
        $user->save();
        return view('admin.add_author');

    }

    function all_author(){
        $user = User::all();
        return view('admin.all_author' , compact('user'));
 
        }


        function delete_author($id){
            $user = User::find($id);
            $user->delete();
           return redirect()->back();
        }


        function edit_author($id){
            $user = User::find($id);
            return view('admin.edit_author' , compact('user'));
        }





        function edit_author_data($id , Request $res){


        $user =User::find($id);
        $image = $res->image;
        $imagename=time().'.'.$image->getClientOriginalExtension();
        $res->image->move('upload/' , $imagename);
        $user->image=$imagename;

        $user->name = $res->name;
        $user->email = $res->email;
        $user->address = $res->address;
        $user->phone = $res->phone;
        $user->user_role = "1";
        $user->password =bcrypt($res->password);
        $user->save();
         return redirect()->back();

        }
}
