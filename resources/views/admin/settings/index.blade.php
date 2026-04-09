<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Paramètres Généraux du Site') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    
                    <div class="mb-8 border-b pb-4">
                        <h3 class="text-lg font-medium text-gray-900">Identité & Coordonnées</h3>
                        <p class="text-sm text-gray-600">Ces informations sont utilisées dans le pied de page (footer) et la page de contact.</p>
                    </div>

                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-6">
                            @foreach($settings as $setting)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                                    <div class="pt-2">
                                        <label for="{{ $setting->key }}" class="block text-sm font-bold text-gray-700 uppercase tracking-wide">
                                            {{ $setting->label }}
                                        </label>
                                    </div>
                                    <div class="md:col-span-2">
                                        @if($setting->type == 'textarea')
                                            <textarea id="{{ $setting->key }}" name="{{ $setting->key }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3">{{ old($setting->key, $setting->value) }}</textarea>
                                        @else
                                            <x-text-input id="{{ $setting->key }}" name="{{ $setting->key }}" type="text" class="mt-1 block w-full" :value="old($setting->key, $setting->value)" />
                                        @endif
                                        <x-input-error class="mt-2" :messages="$errors->get($setting->key)" />
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-10 pt-6 border-t flex justify-end">
                            <x-primary-button class="bg-indigo-600 hover:bg-indigo-700 px-8 py-3">
                                {{ __('Enregistrer tous les paramètres') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
