@extends('layouts.app')

@section('title', '投稿一覧')

@section('content')

<div class="grid grid-cols-1 gap-4 my-4">
            <a href="/post/create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full cursor-pointer">
            新規投稿
            </a>
    @foreach ($posts as $post)
    <div class="overflow-hidden shadow-lg rounded-lg h-90 w-60 md:w-80 cursor-pointer m-auto shadow-md">
              <a href="{{route('post.show',['post' => $post])}}" class="w-full block h-full">
                <img alt="blog photo" src="https://picsum.photos/200" class="max-h-40 w-full object-cover" />
                <div class="bg-white w-full p-4">
                    <p class="text-gray-800 text-xl font-medium mb-2">
                        {{ $post->title }}
                    </p>
                    <p class="text-gray-600 font-light text-md">
                        {{ $post->body }}
                    </p>
                </div>
              </a>  
            </div>
            <a class="text-green-700 hover:text-white border border-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 w-36"
                href="{{route('post.edit',['post'=> $post])}}">編集する</a>
    </div>
    @endforeach
</div>
@endsection