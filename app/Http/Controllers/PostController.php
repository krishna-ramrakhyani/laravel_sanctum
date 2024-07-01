<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function index()
    {
        return response()->json(Post::where('user_id', auth()->user()->id)->get());
    }

    public function createPost(Request $request)
    {
        $validatePost = Validator::make($request->all(),
            [
                'title' => 'required|min:3|string',
                'content' => 'required|max:500|string',
                'user_id' => 'required|integer|exists:users,id'
            ]);

        if($validatePost->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validatePost->errors()
            ], 401);
        }

        $data = [
            'title' => $request->title,
            'content' => $request->get('content'),
            'user_id' => $request->user_id
        ];
        $post = Post::create($data);

        return response()->json($post);
    }
}
