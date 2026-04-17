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

                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                            @php
                                $identiteSettings = $settings->whereIn('key', ['contact_email', 'contact_phone', 'contact_address', 'facebook_url', 'linkedin_url', 'twitter_url']);
                                $aboutSettings = $settings->whereIn('key', ['hero_title', 'hero_image', 'about_description', 'about_mission']);
                                $legalSettings = $settings->whereIn('key', ['legal_rccm', 'legal_id_nat', 'legal_id_fisc', 'legal_inpp', 'legal_ungm', 'bank_name', 'bank_account']);
                            @endphp

                            {{-- Section 1: Contacts & Réseaux --}}
                            <div class="space-y-6">
                                @foreach($identiteSettings as $setting)
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start border-b border-gray-100 pb-4">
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
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Section 2: À Propos & Hero --}}
                            <div class="mt-12 mb-8 border-b pb-4">
                                <h3 class="text-lg font-medium text-gray-900 border-l-4 border-red-600 pl-4">À Propos & Section Hero</h3>
                                <p class="text-sm text-gray-600 mt-2">Personnalisez le message principal et les missions du cabinet.</p>
                            </div>

                            <div class="space-y-6">
                                @foreach($aboutSettings as $setting)
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start border-b border-gray-100 pb-4">
                                        <div class="pt-2">
                                            <label for="{{ $setting->key }}" class="block text-sm font-bold text-gray-700 uppercase tracking-wide">
                                                {{ $setting->label }}
                                            </label>
                                        </div>
                                        <div class="md:col-span-2">
                                            @if($setting->type == 'image')
                                                <div class="flex flex-col space-y-3">
                                                    @if($setting->value)
                                                        <div class="w-full max-w-xs rounded-lg overflow-hidden border shadow-sm bg-gray-50">
                                                            <img src="{{ asset('storage/' . $setting->value) }}" alt="Aperçu" class="w-full h-auto">
                                                        </div>
                                                    @endif
                                                    <input type="file" id="{{ $setting->key }}" name="{{ $setting->key }}" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100 border border-gray-200 rounded-md">
                                                </div>
                                            @elseif($setting->type == 'textarea' || in_array($setting->key, ['hero_title', 'about_description', 'about_mission']))
                                                <textarea id="{{ $setting->key }}" name="{{ $setting->key }}" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4">{{ old($setting->key, $setting->value) }}</textarea>
                                            @else
                                                <x-text-input id="{{ $setting->key }}" name="{{ $setting->key }}" type="text" class="mt-1 block w-full" :value="old($setting->key, $setting->value)" />
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Section 3: Infos Légales & Banque --}}
                            <div class="mt-12 mb-8 border-b pb-4">
                                <h3 class="text-lg font-medium text-gray-900 border-l-4 border-gray-900 pl-4">Informations Légales & Bancaires</h3>
                                <p class="text-sm text-gray-600 mt-2">Ces données sont affichées sur la page "Qui sommes-nous" et les documents officiels.</p>
                            </div>

                            <div class="space-y-6">
                                @foreach($legalSettings as $setting)
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start border-b border-gray-100 pb-4">
                                        <div class="pt-2">
                                            <label for="{{ $setting->key }}" class="block text-sm font-bold text-gray-700 uppercase tracking-wide">
                                                {{ $setting->label }}
                                            </label>
                                        </div>
                                        <div class="md:col-span-2">
                                            <x-text-input id="{{ $setting->key }}" name="{{ $setting->key }}" type="text" class="mt-1 block w-full" :value="old($setting->key, $setting->value)" />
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
