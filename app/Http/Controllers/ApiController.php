<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiController extends Controller
{
    //
    public function getPosts(){
        $posts=Post::all();
        return response()->json($posts);
    }
    public function addPosts(Request $request){
          // dd($request->all());
        //$user_id = Auth::user()->id;
       // dd($user_id);
        $data = array(
            'user_id'=> 1,
            'title'=>$request->title,
            'discription'=>$request->discription,
        );
Post::create($data);
        return response()->json('post added Successfully');
    }
}
