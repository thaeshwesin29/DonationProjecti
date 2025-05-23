@component('mail::message')
# Campaign Status Updated

Hello {{ $campaign->user->name }},

Your campaign titled **"{{ $campaign->title }}"** has been **{{ $campaign->status->name }}**.

@isset($campaign->remark)
> Remark from admin:
> {{ $campaign->remark }}
@endisset

Thanks,
{{ config('app.name') }}
@endcomponent
