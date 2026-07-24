<?php

namespace App\Http\Controllers;

use App\Models\book;
use App\Models\order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{
    function about(){
        return view('user.about');
    }

      function order($id){
        $book = book::find($id);
        return view('user.order' , compact('book'));
    }

    function add_order($id , Request $res){
        $order = new order();
        $b = book::find($id);
        $order -> b_id = $id;
        // $order -> name = Auth::user()->name;
        $order -> name = $b -> name;
        $order -> price = $b -> price;
        $order -> CoverImage = $b -> CoverImage;
        $order -> BookPdf = $b -> BookPdf;
        $order -> status = "pending";
        $order ->save();
        return redirect('dashboard');

    }
}
