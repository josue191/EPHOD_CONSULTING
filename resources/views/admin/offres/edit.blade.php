<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier l\'Offre : ') }} {{ $offre->position_fr }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <form action="{{ route('admin.offres.update', $offre) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="space-y-8">
                            
                            <!-- Informations de base -->
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="location" :value="__('Lieu de travail')" />
                                    <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" :value="old('location', $offre->location)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('location')" />
                                </div>
                                <div>
                                    <x-input-label for="contract_type" :value="__('Type de Contrat')" />
                                    <x-text-input id="contract_type" name="contract_type" type="text" class="mt-1 block w-full" :value="old('contract_type', $offre->contract_type)" required />
                                    <x-input-error class="mt-2" :messages="$errors->get('contract_type')" />
                                </div>
                                <div>
                                    <x-input-label for="deadline" :value="__('Date Limite de Candidature')" />
                                    <x-text-input id="deadline" name="deadline" type="date" class="mt-1 block w-full" :value="old('deadline', $offre->deadline ? \Carbon\Carbon::parse($offre->deadline)->format('Y-m-d') : '')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('deadline')" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- Français -->
                                <div class="space-y-6">
                                    <h3 class="text-lg font-bold text-blue-800 border-b pb-2">Français</h3>
                                    
                                    <div>
                                        <x-input-label for="position_fr" :value="__('Intitulé du Poste (FR)')" />
                                        <x-text-input id="position_fr" name="position_fr" type="text" class="mt-1 block w-full" :value="old('position_fr', $offre->position_fr)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('position_fr')" />
                                    </div>

                                    <div>
                                        <x-input-label for="description_fr" :value="__('Présentation du poste (FR)')" />
                                        <textarea id="description_fr" name="description_fr" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3" required>{{ old('description_fr', $offre->description_fr) }}</textarea>
                                        <x-input-error class="mt-2" :messages="$errors->get('description_fr')" />
                                    </div>

                                    <div>
                                        <x-input-label for="mission_fr" :value="__('Missions & Responsabilités (FR)')" />
                                        <textarea id="mission_fr" name="mission_fr" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5" required>{{ old('mission_fr', $offre->mission_fr) }}</textarea>
                                        <x-input-error class="mt-2" :messages="$errors->get('mission_fr')" />
                                    </div>

                                    <div>
                                        <x-input-label for="profil_fr" :value="__('Profil recherché (FR)')" />
                                        <textarea id="profil_fr" name="profil_fr" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5" required>{{ old('profil_fr', $offre->profil_fr) }}</textarea>
                                        <x-input-error class="mt-2" :messages="$errors->get('profil_fr')" />
                                    </div>
                                </div>

                                <!-- Anglais -->
                                <div class="space-y-6">
                                    <h3 class="text-lg font-bold text-gray-800 border-b pb-2">English</h3>
                                    
                                    <div>
                                        <x-input-label for="position_en" :value="__('Job Position (EN)')" />
                                        <x-text-input id="position_en" name="position_en" type="text" class="mt-1 block w-full" :value="old('position_en', $offre->position_en)" required />
                                        <x-input-error class="mt-2" :messages="$errors->get('position_en')" />
                                    </div>

                                    <div>
                                        <x-input-label for="description_en" :value="__('Job Overview (EN)')" />
                                        <textarea id="description_en" name="description_en" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="3" required>{{ old('description_en', $offre->description_en) }}</textarea>
                                        <x-input-error class="mt-2" :messages="$errors->get('description_en')" />
                                    </div>

                                    <div>
                                        <x-input-label for="mission_en" :value="__('Missions & Responsibilities (EN)')" />
                                        <textarea id="mission_en" name="mission_en" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5" required>{{ old('mission_en', $offre->mission_en) }}</textarea>
                                        <x-input-error class="mt-2" :messages="$errors->get('mission_en')" />
                                    </div>

                                    <div>
                                        <x-input-label for="profil_en" :value="__('Required Profile (EN)')" />
                                        <textarea id="profil_en" name="profil_en" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="5" required>{{ old('profil_en', $offre->profil_en) }}</textarea>
                                        <x-input-error class="mt-2" :messages="$errors->get('profil_en')" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-10 gap-4 border-t pt-6">
                            <a href="{{ route('admin.offres.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">Annuler</a>
                            <x-primary-button class="bg-purple-600 hover:bg-purple-700 text-white">
                                {{ __('Mettre à jour l\'Offre') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
