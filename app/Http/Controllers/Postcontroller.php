<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\post;
use App\Http\Requests\StorePostRequest;

class Postcontroller extends Controller
{
  public function index()
    {
        $posts = Post::all();
        return view('post1.index', compact('posts'));
      
    }
       public function create()
    {
        return view('post1.create');
    }
    public function store(StorePostRequest $request)
    {
        Post::create([
        'title'   => $request->get('title'),
        'content' => $request->get('content'),
        'created_at' => now(),
        'updated_at' => now(),

    ]);

    return redirect()->route('post1.index')
                     ->with('success','Thêm bài viết thành công!');
    }
    public function edit($id)
    {
        $post = Post::find($id);
        return view('post1.edit', compact('post'));
        if(!post){
            abort(404);
            return view('post1.edit');
        }
    }
   public function update(StorePostRequest $request, $id)
   {
       $post = Post::find($id);
       if(!$post){
           abort(404);
       }
       $post->update([
           'title' => $request->get('title'),
           'content' => $request->get('content'),
           'updated_at' => now(),
       ]);
       return redirect()->route('post1.index')
                        ->with('success','Cập nhật bài viết thành công!');
   }
    public function destroy($id)
    {
        $post = Post::find($id);
        if(!$post){
            abort(404);
        }
        $post->delete();
        return redirect()->route('post1.index')
                         ->with('success','Xóa bài viết thành công!');
    }
}


