@extends('layouts.app')

@section('content')
    @include('components.campaigns.campaigns-category')

    @include('components.campaigns.campaigns-filter', [
        'categories' => $categoryDropdown,
        'sortOptions' => $sortOptions,
        'formAction' => route('user.personal-campaigns.index'), // dynamically set
    ])


    @include('components.campaigns.campaigns-lists', ['campaigns' => $allPersonalCampaigns])

    @include('components.campaigns.campaigns-pagination')
@endsection
