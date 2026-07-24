<?php

namespace App\Http\Controllers;

use App\Models\book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthorController extends Controller
{
    function add_book(){
        return view('author.add_book');
    }




    function add_book_data(Request $res){
        $book = new book();
        $CoverImage = $res->CoverImage;
        $CoverImageName=time().'.'.$CoverImage->getClientOriginalExtension();
        $res->CoverImage->move('CoverImage/' , $CoverImageName);
        $book->CoverImage=$CoverImageName;




        $BookPdf = $res->BookPdf;
        $BookPdfName=time().'.'.$BookPdf->getClientOriginalExtension();
        $res->BookPdf->move('BookPdf/' , $BookPdfName);
        $book->BookPdf=$BookPdfName;



        $book->name = $res->name;
        $book->price = $res->price;
        $book->author=Auth::user()->name;
        $book->save();
        return view('author.add_book');

    }



    function all_book(){
        $book=book::all();
        return view('author.all_book' , compact('book'));
    }
}
