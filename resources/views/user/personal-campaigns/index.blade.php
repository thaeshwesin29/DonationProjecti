@extends('layouts.app')

@section('content')
    {{-- @include('components.campaigns.campaigns-category') --}}

    @include('components.campaigns.campaigns-filter')


    @include('components.campaigns.campaigns-lists')

    @include('components.campaigns.campaigns-pagination')
@endsection




