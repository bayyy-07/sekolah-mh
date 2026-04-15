@extends('layouts.app')

@section('title', $page->title)

@section('content')
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 md:px-12">
        <h1 class="text-4xl font-bold mb-8 text-center text-gray-800">{{ $page->title }}</h1>
        <article class="prose max-w-none mx-auto text-gray-700">
            {!! $page->content !!}
        </article>
    </div>
</section>
@endsection
