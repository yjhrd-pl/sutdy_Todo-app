@extends('layouts.app')

@section('title', '新規投稿')

@section('content')
<div class="grid grid-cols-1 gap-4 my-4">

    <form action="{{route('post.store')}}" method="POST" enctype="multipart/form-data" class="bg-white shadow-md rounded px-6 pb-8 mb-4">
        @csrf
        <div class="mb-4"> 
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">タイトル<span class="text-red-400"></span></label>
            <input type="text" name="title" id="title" value="{{ old('title')}}"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>  
        <div class="mb-6">
            <label for="body" class="block text-gray-700 text-sm font-bold mb-2">内容<span class="text-red-400"></span></label>
            <textarea name="body" id="body"
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline">{{ old('body')}}</textarea>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">投稿</button>
    </form>

</div>
@endsection