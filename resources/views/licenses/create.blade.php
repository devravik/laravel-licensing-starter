<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create License') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success') && isset($rawKey))
                <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                    <h3 class="text-lg font-medium text-green-800 mb-2">{{ __('License Created Successfully') }}</h3>
                    <p class="text-sm text-green-700 mb-4">{{ __('Copy the key below. It will not be shown again.') }}</p>
                    <div class="flex items-center gap-2">
                        <code class="flex-1 p-3 bg-white border border-green-200 rounded text-sm font-mono break-all">{{ $rawKey }}</code>
                        <button type="button" onclick="navigator.clipboard.writeText(this.previousElementSibling.textContent); this.textContent='{{ __('Copied!') }}'; this.disabled=true;" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                            {{ __('Copy') }}
                        </button>
                    </div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('licenses.store') }}" class="space-y-6 max-w-xl" id="license-form">
                        @csrf

                        <div>
                            <x-input-label for="owner_id" :value="__('Assign to User')" />
                            <select id="owner_id" name="owner_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                @foreach ($users ?? [] as $u)
                                    <option value="{{ $u->id }}" {{ old('owner_id', $preselectedOwnerId ?? auth()->id()) == $u->id ? 'selected' : '' }}>
                                        {{ $u->name }} ({{ $u->email }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('owner_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="product" :value="__('Product')" />
                            <select id="product" name="product" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="">{{ __('Select product') }}</option>
                                @foreach ($products ?? [] as $p)
                                    <option value="{{ $p->name }}" 
                                        data-seats="{{ $p->default_seats }}"
                                        data-expiry="{{ $p->default_expiry_days ?? '' }}"
                                        {{ old('product', $preselectedProduct ?? '') === $p->name ? 'selected' : '' }}>
                                        {{ $p->name }}
                                        @if ($p->price)
                                            - ${{ number_format($p->price, 2) }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @if (isset($products) && $products->isEmpty())
                                <p class="mt-1 text-sm text-yellow-600">
                                    {{ __('No active products.') }} 
                                    <a href="{{ route('products.create') }}" class="text-indigo-600 hover:text-indigo-800 underline">{{ __('Create one') }}</a>
                                </p>
                            @endif
                            <x-input-error :messages="$errors->get('product')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="seats" :value="__('Seats')" />
                            <x-text-input id="seats" name="seats" type="number" min="1" :value="old('seats', 1)" />
                            <p class="mt-1 text-sm text-gray-500">{{ __('Leave empty to use product default.') }}</p>
                            <x-input-error :messages="$errors->get('seats')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="expires_in_days" :value="__('Expires in (days)')" />
                            <x-text-input id="expires_in_days" name="expires_in_days" type="number" min="1" :value="old('expires_in_days')" placeholder="Auto from product" />
                            <p class="mt-1 text-sm text-gray-500">{{ __('Leave empty to use product default or never expires.') }}</p>
                            <x-input-error :messages="$errors->get('expires_in_days')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="metadata" :value="__('License Metadata (optional)')" />
                            <textarea id="metadata" name="metadata_json" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm font-mono text-sm" placeholder='{"plan": "annual", "features": ["api", "support"]}'>{{ old('metadata_json', '{}') }}</textarea>
                            <p class="mt-1 text-sm text-gray-500">{{ __('JSON object. Returned by validate API.') }}</p>
                            <x-input-error :messages="$errors->get('metadata')" class="mt-2" />
                        </div>

                        <div class="flex gap-4">
                            <x-primary-button>{{ __('Create License') }}</x-primary-button>
                            <a href="{{ route('licenses.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('product').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const seats = selected.dataset.seats;
            const expiry = selected.dataset.expiry;
            
            if (seats && !document.getElementById('seats').value) {
                document.getElementById('seats').value = seats;
            }
            if (expiry && !document.getElementById('expires_in_days').value) {
                document.getElementById('expires_in_days').value = expiry;
            } else if (!expiry) {
                document.getElementById('expires_in_days').value = '';
            }
        });
    </script>
</x-app-layout>
