<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nouvelle Réalisation (Projet)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form action="{{ route('admin.realisations.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            
                            <!-- Section Gauche : Contenu Bilingue -->
                            <div class="space-y-6">
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-md font-bold text-blue-800 mb-4 border-b pb-2">Contenu en Français</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <x-input-label for="title_fr" :value="__('Titre du Projet (FR)')" />
                                            <x-text-input id="title_fr" name="title_fr" type="text" class="mt-1 block w-full" :value="old('title_fr')" required />
                                            <x-input-error class="mt-2" :messages="$errors->get('title_fr')" />
                                        </div>
                                        <div>
                                            <x-input-label for="description_fr" :value="__('Description / Étude de cas (FR)')" />
                                            <textarea id="description_fr" name="description_fr" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="6" required>{{ old('description_fr') }}</textarea>
                                            <x-input-error class="mt-2" :messages="$errors->get('description_fr')" />
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-md font-bold text-gray-800 mb-4 border-b pb-2">Content in English</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <x-input-label for="title_en" :value="__('Project Title (EN)')" />
                                            <x-text-input id="title_en" name="title_en" type="text" class="mt-1 block w-full" :value="old('title_en')" required />
                                            <x-input-error class="mt-2" :messages="$errors->get('title_en')" />
                                        </div>
                                        <div>
                                            <x-input-label for="description_en" :value="__('Description / Case Study (EN)')" />
                                            <textarea id="description_en" name="description_en" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="6" required>{{ old('description_en') }}</textarea>
                                            <x-input-error class="mt-2" :messages="$errors->get('description_en')" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Section Droite : Détails & Médias -->
                            <div class="space-y-6">
                                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                                    <h3 class="text-md font-bold text-blue-900 mb-4 border-b pb-2 border-blue-200">Informations Complémentaires</h3>
                                    <div class="grid grid-cols-1 gap-4">
                                        <div>
                                            <x-input-label for="client_name" :value="__('Client / Organisation')" />
                                            <x-text-input id="client_name" name="client_name" type="text" class="mt-1 block w-full" :value="old('client_name')" placeholder="ex: Banque Mondiale" />
                                            <x-input-error class="mt-2" :messages="$errors->get('client_name')" />
                                        </div>
                                        <div>
                                            <x-input-label for="sector" :value="__('Secteur d\'activité')" />
                                            <x-text-input id="sector" name="sector" type="text" class="mt-1 block w-full" :value="old('sector')" placeholder="ex: Énergie, Finance, IT" />
                                            <x-input-error class="mt-2" :messages="$errors->get('sector')" />
                                        </div>
                                        <div>
                                            <x-input-label for="status" :value="__('Statut du Projet')" />
                                            <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                                <option value="COMPLETED" {{ old('status') == 'COMPLETED' ? 'selected' : '' }}>Terminé</option>
                                                <option value="IN_PROGRESS" {{ old('status') == 'IN_PROGRESS' ? 'selected' : '' }}>En cours</option>
                                            </select>
                                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h3 class="text-md font-bold text-gray-800 mb-4 border-b pb-2">Médias & Documents</h3>
                                    <div class="space-y-4">
                                        <div>
                                            <x-input-label for="image" :value="__('Image de couverture (JPG, PNG)')" />
                                            <input type="file" id="image" name="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                                            <x-input-error class="mt-2" :messages="$errors->get('image')" />
                                        </div>
                                        <div>
                                            <x-input-label for="pdf_file" :value="__('Document Étude de cas (PDF)')" />
                                            <input type="file" id="pdf_file" name="pdf_file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100" />
                                            <x-input-error class="mt-2" :messages="$errors->get('pdf_file')" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="flex items-center justify-end mt-10 gap-4 border-t pt-6">
                            <a href="{{ route('admin.realisations.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Annuler</a>
                            <x-primary-button class="bg-blue-600 hover:bg-blue-700">
                                {{ __('Créer la Réalisation') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
