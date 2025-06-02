@extends('layouts.app')

@section('content')
    @include('components.charity_campaigns.campaigns-category')

    @include('components.charity_campaigns.campaigns-filter', [
        'categories' => $categoryDropdown,
        'sortOptions' => $sortOptions,
        'formAction' => route('charity_campaigns.index'),
    ])


    @include('components.charity_campaigns.campaigns-lists', ['campaigns' => $allCharityCampaigns])

    @include('components.charity_campaigns.campaigns-pagination')
@endsection
