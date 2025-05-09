@extends('layouts.app')

@section('content')
    @include('partials.hero')
    @include('partials.status')
    @include('partials.feature-campaigns')

    @include('partials.category')

    @include('partials.feature-charity-campaigns')

@endsection
