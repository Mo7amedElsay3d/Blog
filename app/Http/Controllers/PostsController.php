<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;


class PostsController extends Controller
{
    public function index()
    {
    $postsfromDB = post::all();
    

    return view('posts.index', ['posts'=> $postsfromDB]);
    
    }

    public function show(Post $post){

        return view('posts.show',['post'=>$post]);
    }

public function create(){
    $Users = User::all();
    return view('posts.create',['users'=>$Users]);
}
public function store(){


     
    $data = request()->all();
    $title = request()->title;
    $description = request()->description;
    $postcreator = request()->post_creator;

      request()->validate([
    'title' => ['required','min:5'],
    'description' => ['required','min:5'],
]);


    post::create([
        'title' => $title,
        'description' => $description,
        'user_id' => $postcreator,
    ]);
   // dd($title,$description,$postcreator,$data);
    return to_route(route:'posts.index');
}
public function edit(post $post){
    $Users = User::all();
    return view('posts.edit',['users' =>$Users,'post'=>$post]);
}
public function update($postId){
       request()->validate([
    'title' => ['required','min:5'],
    'description' => ['required','min:5'],
]);
    $title = request()->title;
    $description = request()->description;
    $postcreator = request()->post_creator;
    $singlepostfromDB = post::find($postId);
    $singlepostfromDB->update([
        'title'=>$title,
        'description'=>$description,
        'user_id'=>$postcreator,
    ]);
    return to_route('posts.show',$postId);

}
public function destroy($postId){
    $singlepostfromDB = post::find($postId);
    $singlepostfromDB->delete();
      
        // dd($data);
        return to_route(route: 'posts.index');
}
}
