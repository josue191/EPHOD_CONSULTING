<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Paramètres Généraux du Site') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-8">

                    @php
                        $identiteSettings = $settings->whereIn('key', ['contact_email', 'contact_phone', 'contact_address', 'facebook_url', 'linkedin_url', 'twitter_url']);
                        $aboutSettings = $settings->whereIn('key', ['hero_title', 'hero_image', 'about_description', 'about_mission']);
                        $legalSettings = $settings->whereIn('key', ['legal_rccm', 'legal_id_nat', 'legal_id_fisc', 'legal_inpp', 'legal_ungm', 'bank_name', 'bank_account']);
                    @endphp

                    {{-- SECTION 1: Contacts & Réseaux --}}
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-6 border-b pb-4">
                            <h3 class="text-lg font-bold text-gray-900 border-l-4 border-indigo-600 pl-4">Identité & Coordonnées</h3>
                            <p class="text-sm text-gray-500 mt-2 ml-5">Ces informations sont utilisées dans le pied de page (footer) et la page de contact.</p>
                        </div>

                        <div class="space-y-4 mb-6">
                            @foreach($identiteSettings as $setting)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center border border-gray-100 rounded-lg p-5 bg-gray-50/30 hover:bg-gray-50 transition-colors">
                                    <div>
                                        <label for="{{ $setting->key }}" class="block text-xs font-bold text-gray-700 uppercase tracking-widest">
                                            {{ $setting->label }}
                                        </label>
                                    </div>
                                    <div class="md:col-span-2">
                                        @if($setting->type == 'textarea')
                                            <textarea id="{{ $setting->key }}" name="{{ $setting->key }}" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" rows="3">{{ old($setting->key, $setting->value) }}</textarea>
                                        @else
                                            <input id="{{ $setting->key }}" name="{{ $setting->key }}" type="text" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" value="{{ old($setting->key, $setting->value) }}" />
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end mb-12">
                            <button type="submit" class="inline-flex items-center justify-center px-6 py-2 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Enregistrer Coordonnées
                            </button>
                        </div>
                    </form>

                    {{-- SECTION 2: À Propos & Hero --}}
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-6 border-b pb-4">
                            <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-600 pl-4">À Propos & Section Hero</h3>
                            <p class="text-sm text-gray-500 mt-2 ml-5">Personnalisez le message principal et les missions du cabinet affichés sur la page d'accueil et "Qui sommes-nous".</p>
                        </div>

                        <div class="space-y-4 mb-6">
                            @foreach($aboutSettings as $setting)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start border border-gray-100 rounded-lg p-5 bg-gray-50/30 hover:bg-gray-50 transition-colors">
                                    <div class="pt-2">
                                        <label for="{{ $setting->key }}" class="block text-xs font-bold text-gray-700 uppercase tracking-widest">
                                            {{ $setting->label }}
                                        </label>
                                    </div>
                                    <div class="md:col-span-2">
                                        @if($setting->type == 'image')
                                            <div class="flex flex-col space-y-4">
                                                @if($setting->value)
                                                    <div class="w-full max-w-sm rounded-lg overflow-hidden border shadow-sm bg-white">
                                                        <img src="{{ asset('storage/' . $setting->value) }}" alt="Aperçu" class="w-full h-auto object-cover">
                                                    </div>
                                                @endif
                                                <input type="file" id="{{ $setting->key }}" name="{{ $setting->key }}" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-bold file:uppercase file:tracking-widest file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-200 rounded-md cursor-pointer">
                                            </div>
                                        @elseif($setting->type == 'textarea' || in_array($setting->key, ['hero_title', 'about_description', 'about_mission']))
                                            <textarea id="{{ $setting->key }}" name="{{ $setting->key }}" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" rows="5">{{ old($setting->key, $setting->value) }}</textarea>
                                        @else
                                            <input id="{{ $setting->key }}" name="{{ $setting->key }}" type="text" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" value="{{ old($setting->key, $setting->value) }}" />
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end mb-12">
                            <button type="submit" class="inline-flex items-center justify-center px-6 py-2 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest bg-blue-600 hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Enregistrer À Propos
                            </button>
                        </div>
                    </form>

                    {{-- SECTION 3: Infos Légales & Banque --}}
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-6 border-b pb-4">
                            <h3 class="text-lg font-bold text-gray-900 border-l-4 border-gray-800 pl-4">Informations Légales & Bancaires</h3>
                            <p class="text-sm text-gray-500 mt-2 ml-5">Ces données sont affichées sur la page "Qui sommes-nous" et les documents officiels.</p>
                        </div>

                        <div class="space-y-4 mb-6">
                            @foreach($legalSettings as $setting)
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center border border-gray-100 rounded-lg p-5 bg-gray-50/30 hover:bg-gray-50 transition-colors">
                                    <div>
                                        <label for="{{ $setting->key }}" class="block text-xs font-bold text-gray-700 uppercase tracking-widest">
                                            {{ $setting->label }}
                                        </label>
                                    </div>
                                    <div class="md:col-span-2">
                                        <input id="{{ $setting->key }}" name="{{ $setting->key }}" type="text" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-sm" value="{{ old($setting->key, $setting->value) }}" />
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex items-center justify-center px-6 py-2 border border-transparent rounded-md font-bold text-xs text-white uppercase tracking-widest bg-gray-800 hover:bg-gray-900 active:bg-black focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Enregistrer Légales
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
