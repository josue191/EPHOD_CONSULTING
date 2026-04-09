<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le Service : ') }} {{ $service->title_fr }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form action="{{ route('admin.services.update', $service) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Section Français -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Français</h3>
                                
                                <div>
                                    <x-input-label for="title_fr" :value="__('Titre (FR)')" />
                                    <x-text-input id="title_fr" name="title_fr" type="text" class="mt-1 block w-full" :value="old('title_fr', $service->title_fr)" required autofocus />
                                    <x-input-error class="mt-2" :messages="$errors->get('title_fr')" />
                                </div>

                                <div>
                                    <x-input-label for="description_fr" :value="__('Description (FR)')" />
                                    <textarea id="description_fr" name="description_fr" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5" required>{{ old('description_fr', $service->description_fr) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('description_fr')" />
                                </div>
                            </div>

                            <!-- Section Anglais -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-medium text-gray-900 border-b pb-2">Anglais</h3>
                                
                                <div>
                                    <x-input-label for="title_en" :value="__('Titre (EN)')" />
                                    <x-text-input id="title_en" name="title_en" type="text" class="mt-1 block w-full" :value="old('title_en', $service->title_en)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('title_en')" />
                                </div>

                                <div>
                                    <x-input-label for="description_en" :value="__('Description (EN)')" />
                                    <textarea id="description_en" name="description_en" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5" required>{{ old('description_en', $service->description_en) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('description_en')" />
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 border-t pt-4">
                            <div>
                                <x-input-label for="icon_class" :value="__('Classe de l\'icône (FontAwesome)')" />
                                <x-text-input id="icon_class" name="icon_class" type="text" class="mt-1 block w-full" :value="old('icon_class', $service->icon_class)" required />
                                <p class="text-xs text-gray-500 mt-1">Utilisez les classes FontAwesome 5 (ex: fas fa-handshake).</p>
                                <x-input-error class="mt-2" :messages="$errors->get('icon_class')" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 gap-4">
                            <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Annuler</a>
                            <x-primary-button>
                                {{ __('Mettre à jour le Service') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
