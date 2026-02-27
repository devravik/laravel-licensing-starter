<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('products.edit', $product) }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Edit') }}</a>
                <a href="{{ route('licenses.create') }}?product={{ $product->name }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Create License') }}</a>
                <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Name') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Status') }}</dt>
                            <dd class="mt-1">
                                @if ($product->is_active)
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">{{ __('Active') }}</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">{{ __('Inactive') }}</span>
                                @endif
                            </dd>
                        </div>
                        @if ($product->description)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Description') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->description }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Default Seats') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $product->default_seats }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Default Expiry') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $product->default_expiry_days ? $product->default_expiry_days . ' ' . __('days') : __('Never') }}
                            </dd>
                        </div>
                        @if ($product->price)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Price') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">${{ number_format($product->price, 2) }}</dd>
                        </div>
                        @endif
                        @if (!empty($product->features))
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Features') }}</dt>
                            <dd class="mt-1">
                                <ul class="list-disc list-inside text-sm text-gray-900">
                                    @foreach ($product->features as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            </dd>
                        </div>
                        @endif
                    </dl>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Licenses') }} ({{ $product->licenses->count() }})</h3>
                    @if ($product->licenses->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('ID') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Owner') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Seats') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Activations') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Status') }}</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('Expires') }}</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($product->licenses as $license)
                                        <tr>
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $license->id }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $license->owner?->name ?? __('Unknown') }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $license->seats }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $license->activations->count() }}</td>
                                            <td class="px-4 py-3">
                                                @if ($license->isRevoked())
                                                    <span class="px-2 py-0.5 text-xs rounded bg-red-100 text-red-800">{{ __('Revoked') }}</span>
                                                @elseif ($license->isExpired() && !$license->isInGracePeriod())
                                                    <span class="px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-800">{{ __('Expired') }}</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-800">{{ __('Active') }}</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500">
                                                {{ $license->expires_at ? $license->expires_at->format('Y-m-d') : __('Never') }}
                                            </td>
                                            <td class="px-4 py-3 text-right text-sm">
                                                <a href="{{ route('licenses.show', $license) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-sm text-gray-500">{{ __('No licenses for this product yet.') }}</p>
                        <a href="{{ route('licenses.create') }}?product={{ $product->name }}" class="inline-block mt-2 text-sm text-indigo-600 hover:text-indigo-900">{{ __('Create License') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
