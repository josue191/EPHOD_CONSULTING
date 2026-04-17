<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le Partenaire : ') }} {{ $partenaire->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form action="{{ route('admin.partenaires.update', $partenaire) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            <!-- Informations -->
                            <div class="space-y-6">
                                <div>
                                    <x-input-label for="name" :value="__('Nom de l\'entreprise / Organisation')" />
                                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $partenaire->name)" required autofocus />
                                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                </div>

                                <div>
                                    <x-input-label for="website_url" :value="__('Lien vers le site web (Optionnel)')" />
                                    <x-text-input id="website_url" name="website_url" type="url" class="mt-1 block w-full" :value="old('website_url', $partenaire->website_url)" placeholder="https://www.exemple.com" />
                                    <x-input-error class="mt-2" :messages="$errors->get('website_url')" />
                                </div>
                            </div>

                            <!-- Logo -->
                            <div class="space-y-6">
                                <div class="bg-red-50 p-4 rounded-lg border border-red-100">
                                    <h3 class="text-md font-bold text-red-800 mb-4 border-b pb-2 border-red-200">Logo du Partenaire</h3>
                                    
                                    <div class="space-y-6">
                                        <!-- Logo actuel -->
                                        <div>
                                            <x-input-label for="logo" :value="__('Logo actuel')" />
                                            @if($partenaire->logo_path)
                                                <div class="mt-2 mb-3 bg-white p-4 inline-block rounded border border-gray-100 shadow-sm">
                                                    <img src="{{ asset('storage/' . $partenaire->logo_path) }}" alt="{{ $partenaire->name }}" class="h-16 object-contain">
                                                </div>
                                            @endif
                                            <input type="file" id="logo" name="logo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100" />
                                            <p class="text-xs text-red-600 mt-2 font-medium">Recommandé : Max 600x600 pixels, moins de 1Mo. Laissez vide pour conserver l'actuel.</p>
                                            <x-input-error class="mt-2" :messages="$errors->get('logo')" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="flex items-center justify-end mt-10 gap-4 border-t pt-6">
                            <a href="{{ route('admin.partenaires.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Annuler</a>
                            <x-primary-button class="bg-red-600 hover:bg-red-700 text-white">
                                {{ __('Mettre à jour le Partenaire') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
