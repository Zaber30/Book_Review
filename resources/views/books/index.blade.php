@extends('layouts.app')
@section('content')
  
  <h1>Books</h1>
  <form method="GET" action="{{route('books.index')}}">
    <input type="text" name="title" class="form-control" placeholder="Enter the title"/>
    <input type="hidden" name="filter" value="{{request('filter')}}"/>
    <button type="submit" class="btn btn-primary">Search</button>

    <a href="{{route('books.index')}}"class="btn btn-primary">Clear</a>
  </form>
  <div class="flex mb-4">
     @php
         $filters=[
            ''=>'Latest',
            'popular_last_month'=>'Popular Last Month',
            'popular_last_6months'=>'Popular Last 6 Months',
            'highest_rated_last_month'=>'Highest Rated Last Month',
            'highest_rated_last_6month'=>'Highest Rated Last 6 Month',
         ]
     @endphp
     @foreach ($filters as $key=>$label)
       <a href="{{route('books.index',['filter'=>$key])}}" class="p-3 bg-success-subtle shadow-xl">
         {{$label}}
       </a>
     @endforeach
  </div>
  <ul>
    @forelse($books as $book)
     <div class="shadow-sm m-3 p-3 rounded-3">
        <a href="{{route('books.show',$book)}}"><li>{{$book->title}}</li></a>
        <li>{{$book->author}}</li>
        {{-- {{Str::plural('temp')}} --}}
        <li>{{$book->created_at->diffForHumans()}}</li>
     </div>
    @empty
      {{'not found any book'}}
    @endforelse
  </ul>
@endsection
