@extends('layouts.app')

@section('content')
    @include('components.personal_campaigns.campaigns-category')

    @include('components.personal_campaigns.campaigns-filter', [
        'categories' => $categoryDropdown,
        'sortOptions' => $sortOptions,
        'formAction' => route('personal_campaigns.index'),
    ])


    @include('components.personal_campaigns.campaigns-lists', ['campaigns' => $allPersonalCampaigns])

    @include('components.personal_campaigns.campaigns-pagination')
@endsection

