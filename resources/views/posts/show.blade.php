@extends('layouts.app')
@section('content')
    @section('title')Show 
    @endsection
<div class="container mt-4">
   <div class="card">
  <div class="card-header">
    post info
  </div>
  <div class="card-body">
    <h5 class="card-title"> Title: {{ $post['title'] }}</h5>
    <p class="card-text">Description: {{ $post['description'] }}</p>
  </div>
</div>
    <div class="card mt-4">
  <h5 class="card-header">Posts creator info</h5>
  <div class="card-body">
    <h5 class="card-title">Name: {{$post->user? $post->user->name :'Not Found' }} </h5>
    <p class="card-text">Email: {{$post->user? $post->user->email :'Not Found' }}</p>
    <p class="card-text"> created_at: {{$post->user? $post->user->created_at :'Not Found' }}</p>
  </div>
</div>
</div>

   @endsection
