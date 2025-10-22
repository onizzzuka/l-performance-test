@extends('app')

@section('content')
    <div>
        @foreach($authorsWithBooks as $author)
            <h1>{{ $author->name }}</h1>

            <ul>
                @foreach($author->books as $book)
                    <li>{{ $book->title }}</li>
                @endforeach
            </ul>

            <hr>
        @endforeach
    </div>
@endsection
