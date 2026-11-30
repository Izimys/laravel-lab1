@extends('layouts.app')
@section('content')
    <h1>Мої записи</h1>
    @forelse ($own as $blog)
        <p>
            <a href="{{ route('blog.show', $blog) }}">
                {{ $blog->title }}
            </a>
        </p>
    @empty
        <p>Ви ще не створили жодного запису.</p>
    @endforelse
@endsection
