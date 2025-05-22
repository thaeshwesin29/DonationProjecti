@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

    @include('components.campaigns.campaigns-filter', [
        'categories' => $categoryDropdown,
        'sortOptions' => ['Newest', 'Most Funded', 'Ending Soon'],
        'formAction' => route('user.charity-campaigns.index'),
    ])


    @include('components.campaigns.campaigns-lists', ['campaigns' => $allCharityCampaigns])

    @include('components.campaigns.campaigns-pagination')
@endsection
