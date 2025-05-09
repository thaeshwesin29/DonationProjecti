<!-- Stats -->
<section class="bg-teal-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-3 gap-8 text-center">
        @foreach ([['value' => '$2.1M+', 'label' => 'Raised Worldwide'], ['value' => '1.2K+', 'label' => 'Campaigns Funded'], ['value' => '98%', 'label' => 'Success Rate']] as $stat)
            <div class="p-6">
                <div class="text-4xl font-bold text-teal-600 mb-2">{{ $stat['value'] }}</div>
                <div class="text-gray-600">{{ $stat['label'] }}</div>
            </div>
        @endforeach
    </div>
</section>
