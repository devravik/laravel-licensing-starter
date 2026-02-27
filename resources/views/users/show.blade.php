<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $user->name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('users.edit', $user) }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Edit') }}</a>
                <a href="{{ route('licenses.create') }}?owner_id={{ $user->id }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('Add License') }}</a>
                <a href="{{ route('users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ __('Back') }}</a>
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
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Email') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">{{ __('Licenses') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $user->licenses->count() }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Licenses') }}</h3>
                    @if ($user->licenses->count() > 0)
                        <ul class="divide-y divide-gray-200">
                            @foreach ($user->licenses as $license)
                                <li class="py-3 flex justify-between items-center">
                                    <div>
                                        <span class="font-medium text-gray-900">{{ $license->product }}</span>
                                        <span class="text-sm text-gray-500 ml-2">{{ $license->activations->count() }}/{{ $license->seats }} {{ __('seats') }}</span>
                                        @if ($license->isRevoked())
                                            <span class="ml-2 px-2 py-0.5 text-xs rounded bg-red-100 text-red-800">{{ __('Revoked') }}</span>
                                        @elseif ($license->isExpired() && !$license->isInGracePeriod())
                                            <span class="ml-2 px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-800">{{ __('Expired') }}</span>
                                        @else
                                            <span class="ml-2 px-2 py-0.5 text-xs rounded bg-green-100 text-green-800">{{ __('Active') }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('licenses.show', $license) }}" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-sm text-gray-500">{{ __('No licenses yet.') }}</p>
                        <a href="{{ route('licenses.create') }}?owner_id={{ $user->id }}" class="inline-block mt-2 text-sm text-indigo-600 hover:text-indigo-900">{{ __('Add License') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
