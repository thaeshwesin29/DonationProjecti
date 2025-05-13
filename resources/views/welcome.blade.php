@extends('layouts.app')

@section('content')
    @include('partials.hero')
    @include('partials.status')
    @include('partials.feature-campaigns')

    @include('partials.category', ['categories' => $categories])

    @include('partials.feature-charity-campaigns')
@endsection
