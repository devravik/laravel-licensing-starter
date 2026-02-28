<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">


            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500">{{ __('Total Licenses') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $totalLicenses ?? 0 }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500">{{ __('Active Licenses') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-green-600">{{ $activeLicenses ?? 0 }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500">{{ __('Expired / Revoked') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-gray-600">{{ $expiredOrRevoked ?? 0 }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500">{{ __('Total Products') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-indigo-600">{{ $totalProducts ?? 0 }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500">{{ __('Active Products') }}</h3>
                    <p class="mt-2 text-3xl font-semibold text-green-600">{{ $activeProducts ?? 0 }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('licenses.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    {{ __('Manage Licenses') }}
                </a>
                <a href="{{ route('licenses.create') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    {{ __('Create License') }}
                </a>
                <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    {{ __('Manage Users') }}
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    {{ __('Manage Products') }}
                </a>
                <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    {{ __('Create Product') }}
                </a>
                <a href="{{ route('licenses.statistics') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    {{ __('View Statistics') }}
                </a>
            </div>

            @if (isset($recentLicenses) && $recentLicenses->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Your Recent Licenses') }}</h3>
                    <ul class="divide-y divide-gray-200">
                        @foreach ($recentLicenses as $license)
                        <li class="py-3 flex justify-between items-center">
                            <div>
                                <span class="font-medium text-gray-900">{{ $license->product }}</span>
                                <span class="text-sm text-gray-500 ml-2">{{ $license->seats }} {{ __('seats') }}</span>
                            </div>
                            <a href="{{ route('licenses.show', $license) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <!-- Documentation Section -->
            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 border border-indigo-200 rounded-lg shadow-sm">
                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Laravel Licensing Starter Kit</h3>
                            <p class="text-sm text-gray-600">A complete demonstration of the <code class="px-1.5 py-0.5 bg-indigo-100 rounded text-xs">devravik/laravel-licensing</code> package</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <!-- Features -->
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">Key Features</h4>
                            <ul class="space-y-1.5 text-sm text-gray-700">
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>User management with license assignment</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>License creation with custom metadata</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Activation with binding & metadata</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Product management with default settings</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 text-green-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>RESTful API endpoints for validation</span>
                                </li>
                            </ul>
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <h5 class="text-xs font-semibold text-indigo-700 mb-2">New in v1.1.0</h5>
                                <ul class="space-y-1.5 text-sm text-gray-700">
                                    <li class="flex items-start">
                                        <svg class="w-4 h-4 text-indigo-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Enhanced filtering with <code class="px-1 bg-indigo-100 rounded text-xs">License::list()</code> method</span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-4 h-4 text-indigo-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Statistics dashboard with <code class="px-1 bg-indigo-100 rounded text-xs">License::getStatistics()</code></span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-4 h-4 text-indigo-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Deactivate bindings with <code class="px-1 bg-indigo-100 rounded text-xs">License::deactivate()</code></span>
                                    </li>
                                    <li class="flex items-start">
                                        <svg class="w-4 h-4 text-indigo-500 mt-0.5 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <span>Ed25519 signature-based license verification (optional)</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Quick Start -->
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900 mb-2">Quick Start</h4>
                            <ol class="space-y-1.5 text-sm text-gray-700 list-decimal list-inside">
                                <li>Create <a href="{{ route('products.index') }}" class="text-indigo-600 hover:text-indigo-800 underline">products</a> with default settings</li>
                                <li>Create or manage <a href="{{ route('users.index') }}" class="text-indigo-600 hover:text-indigo-800 underline">users</a></li>
                                <li>Create licenses and assign to users (products auto-fill defaults)</li>
                                <li>Activate licenses with bindings (domain, machine ID, etc.)</li>
                                <li>Use API endpoints for validation in your apps</li>
                            </ol>
                        </div>
                    </div>

                    <!-- API Documentation -->
                    <div class="mt-6 pt-6 border-t border-indigo-200">
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">API Endpoints</h4>
                        <div class="space-y-3">
                            <!-- Validate API -->
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="px-2 py-0.5 bg-blue-100 text-blue-800 text-xs font-mono rounded">POST</span>
                                            <code class="text-sm font-mono text-gray-800">/licenses/validate</code>
                                        </div>
                                        <p class="text-xs text-gray-600 mb-2">Validate a license key and get license metadata</p>
                                        <div class="bg-gray-50 rounded p-2 text-xs font-mono overflow-x-auto">
                                            <div class="text-gray-600 mb-1">Request:</div>
                                            <div class="text-gray-800">{ "key": "your-license-key" }</div>
                                            <div class="text-gray-600 mt-2 mb-1">Response:</div>
                                            <div class="text-gray-800">{ "valid": true, "product": "pro", "seats": 5, "license_metadata": {...} }</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Activate API -->
                            <div class="bg-white rounded-lg p-4 border border-gray-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="px-2 py-0.5 bg-green-100 text-green-800 text-xs font-mono rounded">POST</span>
                                            <code class="text-sm font-mono text-gray-800">/licenses/activate-api</code>
                                        </div>
                                        <p class="text-xs text-gray-600 mb-2">Activate a license with binding and optional metadata</p>
                                        <div class="bg-gray-50 rounded p-2 text-xs font-mono overflow-x-auto">
                                            <div class="text-gray-600 mb-1">Request:</div>
                                            <div class="text-gray-800">{ "key": "...", "binding": "domain.com", "metadata": {...} }</div>
                                            <div class="text-gray-600 mt-2 mb-1">Response:</div>
                                            <div class="text-gray-800">{ "activated": true, "activation_metadata": {...}, "license_metadata": {...} }</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata Info -->
                    <div class="mt-4 pt-4 border-t border-indigo-200">
                        <div class="flex items-start gap-2">
                            <svg class="w-5 h-5 text-indigo-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900 mb-1">About Metadata</p>
                                <p class="text-xs text-gray-600">
                                    <strong>License Metadata:</strong> Set during license creation (e.g., plan type, features). Returned in both validate and activate APIs.<br>
                                    <strong>Activation Metadata:</strong> Optional data sent during activation (e.g., IP address, machine info). Stored per activation.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Demo Keys Info -->
            @if (file_exists(storage_path('app/demo_license_keys.json')))
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-start gap-2">
                    <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-yellow-900 mb-1">Demo License Keys Available</p>
                        <p class="text-xs text-yellow-700">
                            Demo license keys are stored in <code class="px-1 bg-yellow-100 rounded">storage/app/demo_license_keys.json</code>.
                            Use these keys to test the validation and activation APIs. View any license detail page to test validation.
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Example Usage -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Example Usage</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-700 mb-2">1. Create Products & Licenses</p>
                            <div class="bg-gray-50 rounded p-3 text-xs font-mono overflow-x-auto">
                                <div class="text-gray-600">First create <a href="{{ route('products.index') }}" class="text-indigo-600 hover:text-indigo-800 underline">products</a> with default seats, expiry, and features. Then create licenses — product defaults auto-fill!</div>
                                <div class="text-gray-600 mt-2">When creating a license, add metadata as JSON:</div>
                                <div class="text-gray-800 mt-1">{ "plan": "annual", "features": ["api", "support"] }</div>
                                <div class="text-gray-600 mt-2">This metadata will be returned in validate/activate APIs.</div>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700 mb-2">2. Test Validation API</p>
                            <div class="bg-gray-50 rounded p-3 text-xs font-mono overflow-x-auto">
                                <div class="text-gray-600">Use the validation endpoint on any license detail page, or call:</div>
                                <div class="text-gray-800 mt-1">POST /licenses/validate</div>
                                <div class="text-gray-600 mt-2">Response includes <code class="px-1 bg-gray-200 rounded">license_metadata</code> from creation.</div>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700 mb-2">3. Activate with Metadata</p>
                            <div class="bg-gray-50 rounded p-3 text-xs font-mono overflow-x-auto">
                                <div class="text-gray-600">When activating, you can send activation-specific metadata:</div>
                                <div class="text-gray-800 mt-1">{ "ip": "1.2.3.4", "machine_id": "abc-123" }</div>
                                <div class="text-gray-600 mt-2">Response includes both <code class="px-1 bg-gray-200 rounded">activation_metadata</code> and <code class="px-1 bg-gray-200 rounded">license_metadata</code>.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>