<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Visit Statistics</h3>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-md font-semibold text-center">Visits per Hour</h4>
                            <canvas id="visitsPerHourChart"></canvas>
                        </div>
                        <div>
                            <h4 class="text-md font-semibold text-center">Visits by City</h4>
                            <canvas id="visitsByCityChart"></canvas>
                        </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <script>
                        const ctxHour = document.getElementById('visitsPerHourChart');
                        new Chart(ctxHour, {
                            type: 'bar',
                            data: {
                                labels: {!! json_encode($hours) !!}, // This becomes the Y-axis
                                datasets: [{
                                    label: 'Unique Visits',
                                    data: {!! json_encode($hourCounts) !!}, // This becomes the X-axis
                                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                indexAxis: 'y', // This makes it a horizontal bar chart
                                scales: {
                                    x: {
                                        beginAtZero: true,
                                        title: {
                                            display: true,
                                            text: 'Number of Unique Visits' // X-axis label
                                        }
                                    },
                                    y: {
                                        title: {
                                            display: true,
                                            text: 'Time (Hour)' // Y-axis label
                                        }
                                    }
                                }
                            }
                        });

                        const ctxCity = document.getElementById('visitsByCityChart');
                        new Chart(ctxCity, {
                            type: 'pie',
                            data: {
                                labels: {!! json_encode($cities) !!},
                                datasets: [{
                                    data: {!! json_encode($cityCounts) !!},
                                    backgroundColor: [
                                        'rgba(255, 99, 132, 0.6)',
                                        'rgba(54, 162, 235, 0.6)',
                                        'rgba(255, 206, 86, 0.6)',
                                        'rgba(75, 192, 192, 0.6)',
                                        'rgba(153, 102, 255, 0.6)',
                                        'rgba(255, 159, 64, 0.6)'
                                    ]
                                }]
                            }
                        });
                    </script>

                    <div class="mt-12">
                        <h3 class="text-lg font-bold mb-4">Raw Visits Data</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200">
                                <thead>
                                    <tr class="bg-gray-100 text-left">
                                        <th class="py-2 px-4 border-b">ID</th>
                                        <th class="py-2 px-4 border-b">IP Address</th>
                                        <th class="py-2 px-4 border-b">City</th>
                                        <th class="py-2 px-4 border-b">Device (User Agent)</th>
                                        <th class="py-2 px-4 border-b">Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($visits as $visit)
                                        <tr class="hover:bg-gray-50">
                                            <td class="py-2 px-4 border-b">{{ $visit->id }}</td>
                                            <td class="py-2 px-4 border-b">{{ $visit->ip_address }}</td>
                                            <td class="py-2 px-4 border-b">{{ $visit->city }}</td>
                                            <td class="py-2 px-4 border-b truncate max-w-xs" title="{{ $visit->device }}">{{ $visit->device }}</td>
                                            <td class="py-2 px-4 border-b">{{ $visit->created_at->format('Y-m-d H:i:s') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-4 text-center text-gray-500">No visits recorded yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
