@extends('layouts.app')

@section('content')
    @include('partials.hero')
    @include('partials.status')
    @include('partials.feature-campaigns', ['personal_campaigns' => $featuredPersonalCampaigns])

    @include('partials.category', ['categories' => $categoryDropdown])

    @include('partials.feature-charity-campaigns', ['charity_campaigns' => $featuredCharityCampaigns])
    @include('partials.chatbot')

@endsection
