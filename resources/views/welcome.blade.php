@extends('layouts.app')

@section('content')
    @include('partials.hero')
    @include('partials.status')
    @include('partials.feature-campaigns', ['campaigns' => $featuredPersonalCampaigns])

    @include('partials.category', ['categories' => $categoryDropdown])

    @include('partials.feature-charity-campaigns', ['campaigns' => $featuredCharityCampaigns])
@endsection
