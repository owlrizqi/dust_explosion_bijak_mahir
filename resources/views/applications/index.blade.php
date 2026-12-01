<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Applications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col items-start space-y-4">
                        <div class="w-full">
                            <form action="{{ route('applications.index') }}" method="GET" class="flex space-x-2">
                                <input type="text" name="search" placeholder="Search Applications" class="border rounded p-2 flex-grow">
                                <x-primary-button>
                                    {{ __('Search') }}
                                </x-primary-button>
                            </form>
                        </div>

                        <div class="flex items-center flex-row gap-2 flex-wrap">
                            <span>Status: </span>
                            <a href="{{ route('applications.index', ['filter' => 'all']) }}">
                                <x-primary-button>
                                    All
                                </x-primary-button>
                            </a>
                                <a href="{{ route('applications.index', ['filter' => 'processed']) }}">
                                <x-primary-button>
                                    Processed
                                </x-primary-button>
                            </a>
                            <a href="{{ route('applications.index', ['filter' => 'rejected']) }}">
                                <x-primary-button>
                                    Rejected
                                </x-primary-button>
                            </a>
                            <a href="{{ route('applications.index', ['filter' => 'approved']) }}">
                                <x-primary-button>
                                    Approved
                                </x-primary-button>
                            </a>
                        </div>

                        <div class="pt-2 w-full">
                            @if($applications->isEmpty())
                                <div>
                                    No applications available.
                                </div>
                            @else
                                <div class="overflow-x-auto"> <!-- Add this wrapper div -->
                                    <table class="w-full min-w-full divide-y divide-gray-200"> <!-- Change from w-[800px] to w-full -->
                                        <thead>
                                            <tr>
                                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12">No</th>
                                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-3/12">Name</th>
                                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-4/12">Company Name</th>
                                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-4/12">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($applications as $index => $application)
                                                <tr class="cursor-pointer hover:bg-gray-100 transition-colors" data-href="{{ route('applications.show', $application->id) }}">
                                                    <td class="px-6 py-3 whitespace-nowrap">{{ $applications->firstItem() + $index }}</td>
                                                    <td class="px-6 py-3 whitespace-nowrap">{{ $application->name }}</td>
                                                    <td class="px-6 py-3 whitespace-nowrap">{{ $application->company_name }}</td>
                                                    <td class="px-6 py-3 whitespace-nowrap">
                                                        @if($application->status === 'processed')
                                                            <div class="px-3 py-1 bg-yellow-200 w-28 text-center rounded-lg">
                                                                {{ $application->status }}
                                                            </div>
                                                        @elseif($application->status === 'approved')
                                                            <div class="px-3 py-1 bg-green-200 w-28 text-center rounded-lg">
                                                                {{ $application->status }}
                                                            </div>
                                                        @elseif($application->status === 'rejected')
                                                            <div class="px-3 py-1 bg-red-200 w-28 text-center rounded-lg">
                                                                {{ $application->status }}
                                                            </div>
                                                        @endif

                                                    </td>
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
                                    {{ $applications->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
