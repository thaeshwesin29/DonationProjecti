<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-6">
    {{-- Campaign Chart --}}
    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-lg font-semibold mb-4">Campaigns Created</h2>
        <canvas id="campaignChart" height="200"></canvas>
    </div>

    {{-- Recent Users (Dummy) --}}
    <div class="bg-white p-4 shadow rounded">
        <h2 class="text-lg font-semibold mb-4">Recent Registered Users</h2>
        <ul class="space-y-2">
            <li class="text-sm text-gray-700 border-b pb-1">Alice Johnson <span class="text-gray-500">(alice@example.com)</span></li>
            <li class="text-sm text-gray-700 border-b pb-1">Bob Smith <span class="text-gray-500">(bob@example.com)</span></li>
            <li class="text-sm text-gray-700 border-b pb-1">Charlie Rose <span class="text-gray-500">(charlie@example.com)</span></li>
            <li class="text-sm text-gray-700 border-b pb-1">Diana Prince <span class="text-gray-500">(diana@example.com)</span></li>
            <li class="text-sm text-gray-700">Ethan Hunt <span class="text-gray-500">(ethan@example.com)</span></li>
        </ul>
    </div>

    {{-- Recent Donations (Dummy) --}}
    <div class="bg-white p-4 shadow rounded xl:col-span-2">
        <h2 class="text-lg font-semibold mb-4">Recent Donations</h2>
        <ul class="space-y-2">
            <li class="text-sm text-gray-700 border-b pb-1">
                <span class="font-medium">$100.00</span> by <span class="text-blue-600">Alice</span> to <span class="text-green-600">Water for All</span>
            </li>
            <li class="text-sm text-gray-700 border-b pb-1">
                <span class="font-medium">$50.00</span> by <span class="text-blue-600">Bob</span> to <span class="text-green-600">Education Matters</span>
            </li>
            <li class="text-sm text-gray-700 border-b pb-1">
                <span class="font-medium">$75.00</span> by <span class="text-blue-600">Charlie</span> to <span class="text-green-600">Food Drive</span>
            </li>
            <li class="text-sm text-gray-700 border-b pb-1">
                <span class="font-medium">$120.00</span> by <span class="text-blue-600">Diana</span> to <span class="text-green-600">Medical Aid</span>
            </li>
            <li class="text-sm text-gray-700">
                <span class="font-medium">$30.00</span> by <span class="text-blue-600">Ethan</span> to <span class="text-green-600">Animal Shelter</span>
            </li>
        </ul>
    </div>
</div>

{{-- Chart.js Script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('campaignChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['January', 'February', 'March', 'April', 'May', 'June'],
            datasets: [{
                label: 'Campaigns Created',
                data: [5, 8, 3, 10, 7, 12],
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>
