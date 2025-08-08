@extends('layouts.app')

@section('tittle', '投稿一覧')

@section('content')

<h1 class="text-center">index2のタイトルです</h1>
@foreach ($posts as $post)
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <h2>タイトル名:{{$post->title }}</h2>
    <p>本文:{{$post->body}}</p>
    <button class="bg-blue-900 text-white font-bold py-2 px-4 rounded">
        投稿する
    </button>
</div>
@endforeach
@endsection
