<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('License Statistics') }}
            </h2>
            <a href="{{ route('licenses.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Back to Licenses') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($product)
                        <div class="mb-4">
                            <span class="text-sm text-gray-500">{{ __('Filtered by product:') }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ $product }}</span>
                            <a href="{{ route('licenses.statistics') }}" class="ml-2 text-sm text-indigo-600 hover:text-indigo-900">{{ __('Show All') }}</a>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Total Licenses') }}</div>
                            <div class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_licenses'] }}</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Active Licenses') }}</div>
                            <div class="text-3xl font-bold text-green-600 mt-2">{{ $stats['active_licenses'] }}</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Expired Licenses') }}</div>
                            <div class="text-3xl font-bold text-gray-600 mt-2">{{ $stats['expired_licenses'] }}</div>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Revoked Licenses') }}</div>
                            <div class="text-3xl font-bold text-red-600 mt-2">{{ $stats['revoked_licenses'] }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Total Seats') }}</div>
                            <div class="text-3xl font-bold text-blue-600 mt-2">{{ $stats['total_seats'] }}</div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Used Seats') }}</div>
                            <div class="text-3xl font-bold text-yellow-600 mt-2">{{ $stats['used_seats'] }}</div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Available Seats') }}</div>
                            <div class="text-3xl font-bold text-green-600 mt-2">{{ $stats['available_seats'] }}</div>
                        </div>
                    </div>

                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <div class="bg-indigo-50 p-4 rounded-lg">
                            <div class="text-sm font-medium text-gray-500">{{ __('Total Activations') }}</div>
                            <div class="text-3xl font-bold text-indigo-600 mt-2">{{ $stats['total_activations'] }}</div>
                        </div>
                    </div>

                    <div class="mt-6 text-sm text-gray-500">
                        <p>{{ __('These statistics are generated using the v1.1.0 License::getStatistics() method.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
