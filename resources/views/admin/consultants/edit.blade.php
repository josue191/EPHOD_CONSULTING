<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier l\'Expert : ') }} {{ $consultant->nom }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form action="{{ route('admin.consultants.update', $consultant) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            <!-- Informations de base & Bio -->
                            <div class="space-y-6">
                                <div>
                                    <x-input-label for="nom" :value="__('Nom Complet')" />
                                    <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" :value="old('nom', $consultant->nom)" required autofocus />
                                    <x-input-error class="mt-2" :messages="$errors->get('nom')" />
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="poste_fr" :value="__('Poste / Titre (FR)')" />
                                        <x-text-input id="poste_fr" name="poste_fr" type="text" class="mt-1 block w-full" :value="old('poste_fr', $consultant->poste_fr)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('poste_fr')" />
                                    </div>
                                    <div>
                                        <x-input-label for="poste_en" :value="__('Position / Title (EN)')" />
                                        <x-text-input id="poste_en" name="poste_en" type="text" class="mt-1 block w-full" :value="old('poste_en', $consultant->poste_en)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('poste_en')" />
                                    </div>
                                </div>

                                <div>
                                    <x-input-label for="bio_fr" :value="__('Bio / Compétences (FR)')" />
                                    <textarea id="bio_fr" name="bio_fr" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5">{{ old('bio_fr', $consultant->bio_fr) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('bio_fr')" />
                                </div>

                                <div>
                                    <x-input-label for="bio_en" :value="__('Bio / Skills (EN)')" />
                                    <textarea id="bio_en" name="bio_en" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5">{{ old('bio_en', $consultant->bio_en) }}</textarea>
                                    <x-input-error class="mt-2" :messages="$errors->get('bio_en')" />
                                </div>
                            </div>

                            <!-- Photo & Social -->
                            <div class="space-y-6">
                                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100">
                                    <h3 class="text-md font-bold text-yellow-800 mb-4 border-b pb-2 border-yellow-200">Média & Social</h3>
                                    
                                    <div class="space-y-6">
                                        <!-- Photo actuelle -->
                                        <div>
                                            <x-input-label for="photo" :value="__('Photo de profil')" />
                                            @if($consultant->photo_path)
                                                <div class="mt-2 mb-3">
                                                    <img src="{{ asset('storage/' . $consultant->photo_path) }}" alt="{{ $consultant->nom }}" class="h-40 w-40 object-cover rounded-full border-2 border-yellow-200 shadow-sm">
                                                </div>
                                            @endif
                                            <input type="file" id="photo" name="photo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-yellow-50 file:text-yellow-700 hover:file:bg-yellow-100" />
                                            <p class="text-xs text-gray-500 mt-1 italic">Laissez vide pour conserver la photo actuelle.</p>
                                            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                                        </div>

                                        <!-- LinkedIn -->
                                        <div>
                                            <x-input-label for="linkedin_url" :value="__('Lien LinkedIn')" />
                                            <x-text-input id="linkedin_url" name="linkedin_url" type="url" class="mt-1 block w-full" :value="old('linkedin_url', $consultant->linkedin_url)" placeholder="https://linkedin.com/in/username" />
                                            <x-input-error class="mt-2" :messages="$errors->get('linkedin_url')" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="flex items-center justify-end mt-10 gap-4 border-t pt-6">
                            <a href="{{ route('admin.consultants.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Annuler</a>
                            <x-primary-button class="bg-yellow-600 hover:bg-yellow-700 text-white">
                                {{ __('Mettre à jour l\'Expert') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
