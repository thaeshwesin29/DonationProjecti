@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

    @include('components.campaigns.campaigns-filter', [
        'categories' => ['Education', 'Medical', 'Emergency'],
    ])

    @include('components.campaigns.charities-list', ['charities' => $charity])

    @include('components.campaigns.campaigns-pagination')
@endsection
