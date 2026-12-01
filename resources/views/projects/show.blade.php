<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Incident Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="font-bold w-1/4 text-right">Case:</span>
                        <h3 class="w-3/4 ml-2 text-2xl font-semibold text-left">{{ $project->name }}</h3>
                    </div>
                    <div class="space-y-2">
                        <!-- Project Details -->
                        @foreach([
                            ['Company:', $project->company_name],
                            ['Location:', $project->location],
                            ['City:', $project->city],
                            ['State:', $project->state],
                            ['Description:', $project->description],
                            ['Date:', \DateTime::createFromFormat('Y-m-d', $project->date)->format('d-m-Y')],
                            ['Time:', \DateTime::createFromFormat('H:i:s', $project->time)->format('H:i') . ' (24-hours system)'],
                            ['Submitted by:', $project->user->name . ' (' . $project->user->role . ')']
                        ] as [$label, $value])
                            <div class="flex justify-between">
                                <span class="font-bold w-1/4 text-right">{{ $label }}</span>
                                <p class="w-3/4 ml-2">{{ $value }}</p>
                            </div>
                        @endforeach

                        <!-- Images Display -->
                        <div class="flex justify-between ">
                            <span class="mt-2 font-bold w-1/4 text-right">Images:</span>
                            <div class="w-3/4 ml-2">
                                @if($files->isNotEmpty())
                                    @foreach($files as $file)
                                        @if(!empty($file->img_name))
                                            @php
                                                $imageNames = json_decode($file->img_name, true); // Decode JSON to array
                                                $imgDir = $file->img_path;
                                            @endphp
                                            <div class="mt-2 flex flex-wrap gap-2 items-end">
                                                @foreach($imageNames as $imgName)
                                                    <div class="flex-shrink-0 max-w-[10rem]"> <!-- Flex item for each image -->
                                                        <a href="{{ asset($imgDir.'/'.$imgName) }}" target="_blank" class="flex text-blue-500 hover:underline">
                                                            <img src="{{ asset($imgDir.'/'.$imgName) }}" alt="{{ $imgName }}" class="h-56 w-auto object-cover border border-black"> <!-- Image styling -->
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    @endforeach
                                @else
                                    <p>No images available.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Documents Display -->
                        <div class="flex justify-between">
                            <span class="mt-2 font-bold w-1/4 text-right">Documents:</span>
                            <div class="w-3/4 ml-2">
                                @if($files->isNotEmpty())
                                    <div class="mt-2 flex flex-col gap-2">
                                        @php
                                            $count = 1; // Start numbering from 1
                                        @endphp
                                        @foreach($files as $file)
                                            @if(!empty($file->doc_name))
                                                @php
                                                    $documentNames = json_decode($file->doc_name, true); // Decode JSON to array
                                                    $docDir = $file->doc_path;
                                                @endphp
                                                @foreach($documentNames as $docName)
                                                    <div class="flex items-center">
                                                        <span class="mr-2 font-semibold">{{ $count }}.</span> <!-- Numbering -->
                                                        <a href="{{ asset($docDir.'/'.$docName) }}" target="_blank" class="text-blue-500 hover:underline">
                                                            {{ $docName }}
                                                        </a>
                                                    </div>
                                                    @php
                                                        $count++; // Increment the number
                                                    @endphp
                                                @endforeach
                                            @endif
                                        @endforeach
                                    </div>
                                @else
                                    <p>No documents available.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="mt-10 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <h3 class="text-2xl mt-5 text-center font-semibold"> {{ __('Materials Analysis')}} </h3>
                <div class="p-6 text-gray-900">
                    <!-- Radar chart container -->
                    <div class="flex justify-center items-center">
                        <canvas id="radarChart" class="w-full h-full max-w-xl max-h-xl" ></canvas>
                    </div>
                 </div>

                 <!-- Back Button -->
                <div class="mb-8 ml-8">
                    <a href="javascript:void(0)" onclick="window.history.back()" class="text-blue-500 hover:underline">
                        &larr; Back
                    </a>
                </div>
            </div>


        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('radarChart').getContext('2d');

            // Define a color palette for the chart
            const colorPalette = [
                'rgba(255, 99, 132, 0.2)', // Color 1
                'rgba(54, 162, 235, 0.2)', // Color 2
                'rgba(255, 206, 86, 0.2)', // Color 3
                'rgba(75, 192, 192, 0.2)', // Color 4
                'rgba(153, 102, 255, 0.2)', // Color 5
            ];

            // Prepare data for radar chart
            const materials = @json($materials);

            const labels = ['Ignition', 'Combustible', 'Oxygen', 'Confinement', 'Dispersion'];
            const labels2 = ['Source of ignition', 'Combustible materials', 'Oxygen', 'Confinement (Unit Operation)', 'Dispersion mechanism'];

            const datasets = materials.map((material, index) => ({
                label: material.name,
                data: [
                    material.ignition,
                    material.combustible,
                    material.oxygen,
                    material.confinement,
                    material.dispersion
                ],
                backgroundColor: colorPalette[index % colorPalette.length],
                borderColor: colorPalette[index % colorPalette.length].replace('0.2', '1'),
                borderWidth: 1
            }));

            const descriptions = materials.reduce((acc, material) => {
                acc[material.name] = [
                    material.ignition_descr,
                    material.combustible_descr,
                    material.oxygen_descr,
                    material.confinement_descr,
                    material.dispersion_descr
                ];
                return acc;
            }, {});

            new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: labels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
				    maintainAspectRatio: false,
                    scales: {
                        r: {
                            min: 0,
                            max: 5,
                            ticks: {
                                stepSize: 1,
                                callback: function(value) {
                                    // Add a label to the scale tick marks
                                    return value;
                                },
                                font: {
                                    size: 14, // Adjust font size
                                },
                            },
                            angleLines: {
                                display: true, // Show lines from the center to each edge of the radar chart
                                color: 'rgba(0, 0, 0, 0.1)', // Color of the lines
                                lineWidth: 1 // Width of the lines
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.1)', // Color of the grid
                                lineWidth: 1
                            },
                            pointLabels: {
                                font: {
                                    size: 14 // Adjust the size of the point labels
                                }
                            }
                        }
                    },
                    elements: {
                        line: {
                            borderWidth: 2 // Width of the radar chart lines
                        },
                        point: {
                            radius: 1, // Radius of the points on the radar chart
                            borderWidth: 2, // Width of the border around each point
                            backgroundColor: 'rgba(255, 255, 255, 0)', // Color of the points
                            borderColor: 'rgba(0, 0, 0, 0.2)' // Border color of the points
                        }
                    },
                    plugins: {
                        legend: {
                            display: true, // Show the legend
                            position: 'top' // Position of the legend
                        },
                        tooltip: {
                            callbacks: {
                                title: function(context) {
                                    const dataIndex = context[0].dataIndex;
                                    return labels2[dataIndex] || ''; // Use labels2 for the tooltip title
                                },
                                label: function(context) {
                                    const datasetLabel = context.dataset.label;
                                    const dataIndex = context.dataIndex;
                                    const description = descriptions[datasetLabel][dataIndex] || '';
                                    const customLabel = labels2[dataIndex] || '';

                                    // Format the tooltip label
                                    return `${datasetLabel}: ${description}`;
                                }
                            }
                        }
                    },
                }
            });

        });
    </script>
</x-app-layout>
