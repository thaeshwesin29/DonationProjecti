@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

    @include('components.campaigns.campaigns-filter', [
        'categories' => $categoryDropdown,
        'sortOptions' => $sortOptions,
        'formAction' => route('user.charity-campaigns.index'),
    ])


    @include('components.campaigns.campaigns-lists', ['campaigns' => $allCharityCampaigns])

    @include('components.campaigns.campaigns-pagination')
@endsection
