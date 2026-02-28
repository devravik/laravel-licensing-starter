<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('License') }} #{{ $license->id }}
            </h2>
            <a href="{{ route('licenses.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Back to list') }}</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('errors'))
                <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Product') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @php
                                    $productDef = \App\Models\Product::where('name', $license->product)->first();
                                @endphp
                                @if ($productDef)
                                    <a href="{{ route('products.show', $productDef) }}" class="text-indigo-600 hover:text-indigo-900">{{ $license->product }}</a>
                                @else
                                    {{ $license->product }}
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Owner') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $license->owner?->name ?? __('Unknown') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Seats') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $license->seats }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Activations') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $license->activations->count() }} / {{ $license->seats }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Status') }}</dt>
                            <dd class="mt-1">
                                @if ($license->isRevoked())
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-800">{{ __('Revoked') }}</span>
                                @elseif ($license->isExpired() && !$license->isInGracePeriod())
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">{{ __('Expired') }}</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">{{ __('Active') }}</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Expires') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $license->expires_at ? $license->expires_at->format('Y-m-d H:i') : __('Never') }}</dd>
                        </div>
                        @if (!empty($license->metadata))
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500">{{ __('Metadata') }}</dt>
                            <dd class="mt-1 text-sm"><pre class="p-2 bg-gray-50 rounded font-mono text-xs">{{ json_encode($license->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre></dd>
                        </div>
                        @endif
                    </dl>

                    @if (!$license->isRevoked())
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <form action="{{ route('licenses.revoke', $license) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to revoke this license?') }}');">
                                @csrf
                                <x-danger-button>{{ __('Revoke License') }}</x-danger-button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Activations') }}</h3>
                    @if ($license->activations->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach ($license->activations as $activation)
                                <li class="py-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm font-mono">{{ $activation->binding }}</span>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-500">{{ $activation->activated_at->format('Y-m-d H:i') }}</span>
                                            @if (!$license->isRevoked())
                                                <form action="{{ route('licenses.deactivate') }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Are you sure you want to deactivate this binding?') }}');">
                                                    @csrf
                                                    <input type="hidden" name="key" value="{{ $license->key }}">
                                                    <input type="hidden" name="binding" value="{{ $activation->binding }}">
                                                    <button type="submit" class="text-xs text-red-600 hover:text-red-900">{{ __('Deactivate') }}</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                    @if (!empty($activation->metadata))
                                        <pre class="mt-1 text-xs text-gray-600 font-mono">{{ json_encode($activation->metadata, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500">{{ __('No activations yet.') }}</p>
                    @endif

                    @if (!$license->isRevoked() && $license->hasAvailableSeat())
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="text-sm font-medium text-gray-900 mb-2">{{ __('Activate this license') }}</h4>
                            <p class="text-sm text-gray-500 mb-4">{{ __('Enter the license key and a binding identifier (e.g. domain, machine ID) to activate.') }}</p>
                            <form action="{{ route('licenses.activate') }}" method="POST" class="space-y-4 max-w-md">
                                @csrf
                                <div>
                                    <x-input-label for="key" :value="__('License Key')" />
                                    <x-text-input id="key" name="key" type="text" class="block w-full mt-1 font-mono" placeholder="XXXX-XXXX-XXXX-XXXX" required />
                                    <x-input-error :messages="$errors->get('key')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="binding" :value="__('Binding')" />
                                    <x-text-input id="binding" name="binding" type="text" class="block w-full mt-1" placeholder="e.g. domain.com or machine-id" required />
                                    <x-input-error :messages="$errors->get('binding')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="activation_metadata" :value="__('Activation Metadata (optional)')" />
                                    <textarea id="activation_metadata" name="metadata_json" rows="2" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm font-mono text-sm" placeholder='{"ip": "1.2.3.4", "machine_id": "abc"}'></textarea>
                                    <p class="mt-1 text-xs text-gray-500">{{ __('JSON. Stored with activation, e.g. IP, machine info.') }}</p>
                                </div>
                                <x-primary-button>{{ __('Activate') }}</x-primary-button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Validate License Key') }}</h3>
                    <p class="text-sm text-gray-500 mb-4">{{ __('Test the validation API. Use a license key from storage/app/demo_license_keys.json (after seeding) or create a new license.') }}</p>
                    <div class="flex gap-2 max-w-md">
                        <input type="text" id="validate-key" placeholder="Enter license key" class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <button type="button" onclick="validateLicense()" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 text-sm">
                            {{ __('Validate') }}
                        </button>
                    </div>
                    <pre id="validate-result" class="mt-4 p-4 bg-gray-100 rounded text-sm overflow-auto hidden"></pre>
                </div>
            </div>
        </div>
    </div>

    <script>
        function validateLicense() {
            const key = document.getElementById('validate-key').value;
            const resultEl = document.getElementById('validate-result');
            if (!key) {
                resultEl.textContent = 'Please enter a license key.';
                resultEl.classList.remove('hidden');
                return;
            }
            fetch('{{ route("licenses.validate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ key: key })
            })
            .then(r => r.json())
            .then(data => {
                resultEl.textContent = JSON.stringify(data, null, 2);
                resultEl.classList.remove('hidden');
            })
            .catch(err => {
                resultEl.textContent = 'Error: ' + err.message;
                resultEl.classList.remove('hidden');
            });
        }
    </script>
</x-app-layout>
