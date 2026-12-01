<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Application Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex items-center justify-between">
                        <span class="font-bold w-1/4 text-right"></span>
                        <h3 class="w-3/4 ml-2 text-2xl font-semibold text-left">{{ __('User Details') }}</h3>
                    </div>
                    <div class="space-y-2">
                        @foreach([
                                ['Name:', $application->name],
                                ['Company Name:', $application->company_name],
                                ['Email:', $application->email],
                                ['Role:', $application->role],
                                ['Status:', $application->status],
                            ] as [$label, $value])
                                <div class="flex justify-between">
                                    <span class="font-bold w-1/4 text-right ">{{ $label }}</span>
                                    <p class="w-3/4 ml-2">{{ $value }}</p>
                                </div>
                            @endforeach
                        </div>

                        <!-- Action Buttons (Approve/Reject) -->
                        @if ($application->status === 'processed')
                            <div class="mt-4 flex justify-between items-center">
                                <span class="font-bold w-1/4 text-right ">{{ __('Action:') }}</span>
                                <div class="w-3/4 ml-2" >
                                    <form action="{{ route('applications.approve', $application->id) }}" method="POST" style="display:inline;" onsubmit="return confirmApproval();">
                                        @csrf
                                        <x-primary-button type="submit" class="bg-lime-600 hover:bg-lime-500 focus:bg-lime-700 active:bg-lime-900 focus:ring-green-700">Approve</x-primary-button>
                                    </form>
                                    <form action="{{ route('applications.reject', $application->id) }}" method="POST" style="display:inline;" onsubmit="return confirmRejection();">
                                        @csrf
                                        <x-danger-button type="submit">Reject</x-danger-button>
                                    </form>
                                </div>
                            </div>
                        @endif

                    <!-- Back Button -->
                    <div class="mt-4">
                        <a href="{{ route('applications.index') }}" class="text-blue-500 hover:underline">
                            &larr; Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function confirmApproval() {
        return confirm('Are you sure you want to approve this application?');
    }

    function confirmRejection() {
        return confirm('Are you sure you want to reject this application?');
    }
</script>
