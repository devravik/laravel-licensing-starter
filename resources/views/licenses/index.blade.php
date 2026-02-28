<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Licenses') }}
            </h2>
            <a href="{{ route('licenses.create') }}">
                <x-primary-button type="button">{{ __('Create License') }}</x-primary-button>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if (isset($stats))
                <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-sm text-gray-500">{{ __('Total Licenses') }}</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $stats['total_licenses'] }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-sm text-gray-500">{{ __('Active Licenses') }}</div>
                        <div class="text-2xl font-bold text-green-600">{{ $stats['active_licenses'] }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-sm text-gray-500">{{ __('Total Seats') }}</div>
                        <div class="text-2xl font-bold text-gray-900">{{ $stats['total_seats'] }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ __('Used:') }} {{ $stats['used_seats'] }} / {{ __('Available:') }} {{ $stats['available_seats'] }}</div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                        <div class="text-sm text-gray-500">{{ __('Total Activations') }}</div>
                        <div class="text-2xl font-bold text-blue-600">{{ $stats['total_activations'] }}</div>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-4 flex items-center gap-4 flex-wrap">
                        @if (isset($products) && $products->isNotEmpty())
                            <form method="GET" action="{{ route('licenses.index') }}" class="flex items-center gap-2">
                                <label for="product_filter" class="text-sm font-medium text-gray-700">{{ __('Product:') }}</label>
                                <select id="product_filter" name="product" onchange="this.form.submit()" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                    <option value="">{{ __('All Products') }}</option>
                                    @foreach ($products as $p)
                                        <option value="{{ $p->name }}" {{ request('product') === $p->name ? 'selected' : '' }}>
                                            {{ $p->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                        <form method="GET" action="{{ route('licenses.index') }}" class="flex items-center gap-2">
                            <input type="hidden" name="product" value="{{ request('product') }}">
                            <label for="status_filter" class="text-sm font-medium text-gray-700">{{ __('Status:') }}</label>
                            <select id="status_filter" name="status" onchange="this.form.submit()" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm">
                                <option value="">{{ __('All Statuses') }}</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>{{ __('Expired') }}</option>
                                <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>{{ __('Revoked') }}</option>
                            </select>
                        </form>
                        @if (request('product') || request('status'))
                            <a href="{{ route('licenses.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Clear Filters') }}</a>
                        @endif
                        <a href="{{ route('licenses.statistics') }}" class="ml-auto text-sm text-indigo-600 hover:text-indigo-900">{{ __('View Full Statistics') }}</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('ID') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Product') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Owner') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Seats') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Activations') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Expires') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($licenses as $license)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $license->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            @php
                                                $productDef = \App\Models\Product::where('name', $license->product)->first();
                                            @endphp
                                            @if ($productDef)
                                                <a href="{{ route('products.show', $productDef) }}" class="text-indigo-600 hover:text-indigo-900">{{ $license->product }}</a>
                                            @else
                                                {{ $license->product }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $license->owner?->name ?? __('Unknown') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $license->seats }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $license->activations->count() }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($license->isRevoked())
                                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">{{ __('Revoked') }}</span>
                                            @elseif ($license->isExpired() && !$license->isInGracePeriod())
                                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">{{ __('Expired') }}</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">{{ __('Active') }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $license->expires_at ? $license->expires_at->format('Y-m-d') : __('Never') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <a href="{{ route('licenses.show', $license) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                            @if (!$license->isRevoked())
                                                <form action="{{ route('licenses.revoke', $license) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to revoke this license?') }}');">
                                                    @csrf
                                                    <button type="submit" class="text-red-600 hover:text-red-900">{{ __('Revoke') }}</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500">
                                            {{ __('No licenses yet.') }}
                                            <a href="{{ route('licenses.create') }}" class="text-indigo-600 hover:text-indigo-900 ml-1">{{ __('Create one') }}</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if (method_exists($licenses, 'links'))
                        <div class="px-6 py-4">
                            {{ $licenses->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
