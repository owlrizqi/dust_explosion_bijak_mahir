<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Super Admin') }}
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
                        <!-- Card for total users by role -->
                        <div class="border-2 border-gray-400 p-4 rounded-md shadow-sm flex flex-col grow items-center justify-center w-full md:w-1/4 lg:w-1/6">
                            <h4 class="font-semibold text-lg text-center">DustEx Headcount</h4>
                            <div class="flex justify-center items-center flex-grow">
                                <ul class="text-lg text-left space-y-1">
                                    @foreach($usersByRole as $role => $count)
                                        <li>{{ ucfirst($role) }}: {{ $count }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Card for available company names -->
                        <div class="border-2 border-gray-400 p-4 rounded-md shadow-sm flex flex-col grow items-center justify-start w-full md:w-2/4 lg:w-2/6 h-48">
                            <div class="flex justify-between items-start w-full">
                                <h4 class="font-semibold text-lg text-left">Companies</h4>
                                <input
                                    type="text"
                                    id="companySearch"
                                    placeholder="Search Company"
                                    class="w-full h-8 ml-4 border-b-2 border-gray-300 focus:border-yellow-500 focus:ring-0"
                                    onkeyup="filterCompanies()"
                                />
                            </div>
                            <ol id="companyList" class="text-left w-full mt-4 list-decimal pl-7 overflow-y-auto">
                                @foreach($companyNames as $company)
                                    <li class="company-item cursor-pointer hover:bg-orange-100 transition duration-200 ease-in-out p-2 rounded border-b border-gray-300" onclick="updateChart('{{ $company }}')">
                                        {{ $company }}
                                    </li>
                                @endforeach
                            </ol>
                        </div>

                        <!-- Card for total reported incidents -->
                        <div class="border-2 border-gray-400 p-4 rounded-md shadow-sm flex flex-col grow justify-between items-center w-full lg:w-1/6">
                            <h4 class="font-semibold text-lg text-center mb-auto">Total Reported Incidents</h4>
                            <div class="flex justify-center items-center flex-grow">
                                <p id="totalIncidents" class="text-5xl text-center">{{ $totalIncidents }}</p>
                            </div>
                        </div>
                   </div>

                    <!-- Chart for total reported incidents throughout the year -->
                    <div class="border-2 border-gray-400 p-4 rounded-md shadow-sm flex-grow space-y-4">
                        <h4 id="chartTitle" class="font-semibold text-lg text-center text-gray-800">
                            Reported Incidents in <span class="font-bold text-red-600">{{ date('Y') }}</span>
                        </h4>

                        <div>
                            <canvas id="totalIncidentsChart" class="w-full h-80"></canvas>
                        </div>

                        <!-- Reset Button -->
                        <div class="flex justify-end ">
                            <x-primary-button
                                id="resetButton"
                                onclick="resetCompanies()">
                                Reset
                            </x-primary-button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('totalIncidentsChart').getContext('2d');
    const totalIncidentsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                @foreach(range(1, 12) as $month)
                    '{{ \Carbon\Carbon::create()->month($month)->format("F") }}',
                @endforeach
            ],
            datasets: [{
                label: 'Incidents Reported',
                data: [
                    @foreach(range(1, 12) as $month)
                        {{ $incidentsByMonth->get($month, 0) }},
                    @endforeach
                ],
                backgroundColor: 'rgba(255, 150, 0, 0)', // Yellow with transparency
                borderColor: 'rgba(255, 0, 0, 1)', // Red
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    function filterCompanies() {
        const searchInput = document.getElementById('companySearch').value.toLowerCase();
        const companyItems = document.querySelectorAll('.company-item');

        companyItems.forEach(function(item) {
            if (item.textContent.toLowerCase().includes(searchInput)) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }
        });
    }

    function updateChart(companyName) {
        fetch(`/incidents-by-company?company_name=${encodeURIComponent(companyName)}`)
            .then(response => response.json())
            .then(data => {
                const updatedData = [];
                let totalCount = 0;

                for (let i = 1; i <= 12; i++) {
                    const incidents = data[i] || 0; // Fetch incidents for each month
                    updatedData.push(incidents); // Push month data
                    totalCount += incidents; // Calculate total incidents
                }

                totalIncidentsChart.data.datasets[0].data = updatedData; // Update chart data
                totalIncidentsChart.update(); // Refresh the chart

                // Update total incidents display
                document.getElementById('totalIncidents').textContent = totalCount;

                // Update chart title for specific company
                document.getElementById('chartTitle').innerHTML = `<span class="font-bold text-red-600">${companyName}</span> Incidents in <span class="font-bold text-red-600">{{ date('Y') }}</span>`;
            })
            .catch(error => console.error('Error fetching incidents:', error));
    }

    function resetCompanies() {
        // Clear the search input
        document.getElementById('companySearch').value = '';

        // Show all company items
        const companyItems = document.querySelectorAll('.company-item');
        companyItems.forEach(function(item) {
            item.style.display = "";
        });

        // Reset the chart data to initial values
        const initialData = [
            @foreach(range(1, 12) as $month)
                {{ $incidentsByMonth->get($month, 0) }},
            @endforeach
        ];

        totalIncidentsChart.data.datasets[0].data = initialData; // Set to original data
        totalIncidentsChart.update(); // Refresh the chart

        // Reset total incidents display to overall incidents
        const overallTotal = {{ $totalIncidents }};
        document.getElementById('totalIncidents').textContent = overallTotal;

        // Reset the title to overall incidents
        document.getElementById('chartTitle').innerHTML = `Reported Incidents in <span class="font-bold text-red-600">{{ date('Y') }}</span>`;
    }


</script>
