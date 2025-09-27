@extends('layouts.app')
@section('content')
 <div>
    <div>
    {{number_format($book->reviews_avg_rating,1)}}
    </div>
    <div>
        {{$book->reviews_count}} {{Str::plural('review',5)}}
    </div>
    <div>
        <h1>Reviews</h1>
        <ul>
            @forelse ($book->reviews as $review)
            <div class="shadow-sm p-2 mt-2 rounded-4">
            <div>
                {{$review->review}}
            </div>
             <div>
                {{$review->rating}}
             </div>
             <div>
                {{$review->created_at->format('Y-M-H')}}
             </div>
            </div>
            @empty
                
            @endforelse
        </ul>

    </div>
 </div>

@endsection