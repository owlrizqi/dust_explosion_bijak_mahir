<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Incident') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex flex-col items-start space-y-4">
                        <div class="w-full">
                            <form action="{{ route('projects.index') }}" method="GET" class="flex space-x-2">
                                <input type="text" name="search" placeholder="Search Incidents" class="border rounded p-2 flex-grow">
                                <x-primary-button>
                                    {{ __('Search') }}
                                </x-primary-button>
                            </form>
                        </div>

                        <div class="flex flex-row gap-2">
                            <a href="{{ route('projects.index', ['filter' => 'all']) }}">
                                <x-primary-button>
                                    Show All Incidents
                                </x-primary-button>
                            </a>
                            @if(auth()->user()->role !== 'admin')
                                <a href="{{ route('projects.index', ['filter' => 'user']) }}">
                                    <x-primary-button>
                                        Show My Incidents
                                    </x-primary-button>

                                </a>
                                <a href="{{ route('projects.create') }}">
                                    <x-primary-button>
                                        Add New Incident
                                    </x-primary-button>
                                </a>
                            @endif

                        </div>

                        <div class="pt-2 w-full">
                            @if($projects->isEmpty())
                                <div>
                                    No incident available.
                                </div>
                            @else
                                <div class="overflow-x-auto"> <!-- Add this wrapper div -->
                                    <table class="w-full min-w-full divide-y divide-gray-200">
                                        <thead>
                                            <tr>
                                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12">No</th>
                                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-6/12">Project Name</th>
                                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-5/12">User Name</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($projects as $index => $project)
                                                <tr class="cursor-pointer hover:bg-gray-100 transition-colors" data-href="{{ route('projects.show', $project->id) }}">
                                                    <td class="px-6 py-4 whitespace-nowrap">{{ $projects->firstItem() + $index }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap overflow-hidden text-ellipsis">{{ $project->name }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap overflow-hidden text-ellipsis">{{ $project->user->name }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div> <!-- End of wrapper div -->

                                <script>
                                    document.querySelectorAll('tr[data-href]').forEach(row => {
                                        row.addEventListener('click', () => {
                                            window.location.href = row.dataset.href;
                                        });
                                    });
                                </script>

                                <div class="mt-4">
                                    {{ $projects->links() }}
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
