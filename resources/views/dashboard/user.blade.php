<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard User') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <div class="flex flex-wrap justify-between ">
                        <h2 class="text-2xl font-semibold text-gray-800">
                            Welcome, {{ Auth::user()->name }}!
                        </h2>
                        <h2 class="text-lg text-gray-600">
                            {{ now()->format('F j, Y') }}
                        </h2>
                   </div>

                    <div class="flex flex-wrap justify-between gap-4">
                        <!-- Card for total incidents -->
                        <div class="border-2 border-gray-400 p-4 rounded-md shadow-sm flex flex-col items-center justify-center w-full md:w-1/4 lg:w-1/4">
                            <h4 class="font-semibold text-xl text-center">{{  Auth::user()->company_name  }} Total Incidents</h4>
                            <div class="flex justify-center items-center flex-grow">
                                <p class="text-5xl text-center">{{ $totalIncidents }}</p>
                            </div>
                        </div>


                        <!-- Card for recent incidents table -->
                        <div class="flex-grow border-2 border-gray-400 p-4 rounded-md shadow-sm shrink md:3/4 lg:3/4">
                            <h4 class="font-semibold text-xl">{{ Auth::user()->company_name }} Latest Incidents Report</h4>
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase ">Date</th>
                                        <th class="hidden lg:table-cell px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentIncidents as $incident)
                                    <tr class="cursor-pointer hover:bg-orange-50 transition duration-200" onclick="window.location='{{ route('projects.show', $incident->id) }}'">
                                        <td class="px-6 py-3 whitespace-nowrap">{{ $incident->date->format('d/m/Y') }}</td>
                                        <td class="hidden lg:table-cell px-6 py-3 whitespace-nowrap">{{ $incident->name }}</td>
                                        <td class="px-6 py-3 whitespace-nowrap">{{ $incident->location }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Chart for incidents throughout the year -->
                    <div class="border-2 border-gray-400 p-4 rounded-md shadow-sm flex-grow">
                        <h4 class="font-semibold text-xl text-center mb-4 text-gray-800">
                            {{ Auth::user()->company_name }} Incidents in <span class="font-bold text-red-600">{{ date('Y') }}</span>
                        </h4>
                        <div>
                            <canvas id="incidentsChart" class="w-full h-80"></canvas>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('incidentsChart').getContext('2d');
    const incidentsChart = new Chart(ctx, {
        type: 'line', // Change chart type to line
        data: {
            labels: [
                @foreach(range(1, 12) as $month)
                    '{{ \Carbon\Carbon::create()->month($month)->format("F") }}',
                @endforeach
            ],
            datasets: [{
                label: 'Incidents occur',
                data: [
                    @foreach(range(1, 12) as $month)
                        {{ $incidentsByMonth->get($month, 0) }},
                    @endforeach
                ],
                backgroundColor: 'rgba(255, 150, 0, 0)', // Yellow with transparency
                borderColor: 'rgba(255, 0, 0, 1)', // Red
                borderWidth: 2, // Adjust border width for line chart
                fill: true // Fill area under the line
            }]
        },
        options: {
            responsive: true, // Make sure the chart is responsive
            maintainAspectRatio: false, // Allow it to fill the space
            plugins: {
                legend: {
                    display: false // Disable the legend
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1 // Ensure y-axis shows whole numbers
                    }
                }
            }
        }
    });
</script>

