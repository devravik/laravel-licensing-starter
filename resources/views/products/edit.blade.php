<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}: {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-6 max-w-2xl">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="name" :value="__('Product Name')" />
                            <x-text-input id="name" name="name" type="text" :value="old('name', $product->name)" required autofocus />
                            <p class="mt-1 text-sm text-gray-500">{{ __('This will be used as the product identifier for licenses.') }}</p>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="default_seats" :value="__('Default Seats')" />
                                <x-text-input id="default_seats" name="default_seats" type="number" min="1" :value="old('default_seats', $product->default_seats)" required />
                                <p class="mt-1 text-xs text-gray-500">{{ __('Default number of activation seats for new licenses.') }}</p>
                                <x-input-error :messages="$errors->get('default_seats')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="default_expiry_days" :value="__('Default Expiry (days)')" />
                                <x-text-input id="default_expiry_days" name="default_expiry_days" type="number" min="1" :value="old('default_expiry_days', $product->default_expiry_days)" />
                                <p class="mt-1 text-xs text-gray-500">{{ __('Leave empty for licenses that never expire.') }}</p>
                                <x-input-error :messages="$errors->get('default_expiry_days')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="price" :value="__('Price')" />
                            <x-text-input id="price" name="price" type="number" step="0.01" min="0" :value="old('price', $product->price)" />
                            <p class="mt-1 text-xs text-gray-500">{{ __('Optional product price.') }}</p>
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="features" :value="__('Features (JSON)')" />
                            <textarea id="features" name="features_json" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm font-mono text-sm" placeholder='["api", "support", "sso"]'>{{ old('features_json', json_encode($product->features ?? [], JSON_PRETTY_PRINT)) }}</textarea>
                            <p class="mt-1 text-xs text-gray-500">{{ __('JSON array of features included in this product.') }}</p>
                            <x-input-error :messages="$errors->get('features')" class="mt-2" />
                        </div>

                        <div class="flex items-center">
                            <input id="is_active" name="is_active" type="checkbox" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <x-input-label for="is_active" :value="__('Active')" class="ml-2" />
                            <p class="ml-2 text-xs text-gray-500">{{ __('Only active products can be used for new licenses.') }}</p>
                        </div>

                        <div class="flex gap-4">
                            <x-primary-button>{{ __('Update Product') }}</x-primary-button>
                            <a href="{{ route('products.show', $product) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
