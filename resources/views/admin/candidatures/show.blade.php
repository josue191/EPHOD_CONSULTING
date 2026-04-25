<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails de la Candidature') }}
            </h2>
            <a href="{{ route('admin.candidatures.index') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-500 transition-colors">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    
                    <div class="flex justify-between items-start border-b pb-6 mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-1">Candidature pour : {{ $candidature->offre->position_fr ?? 'Poste non spécifié' }}</h3>
                            <p class="text-sm text-gray-500">Reçue le {{ $candidature->created_at->format('d F Y à H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-full bg-indigo-100 text-indigo-800">
                                Candidature Spontanée / Réponse
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                        <!-- Carte Candidat -->
                        <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 shadow-inner">
                            <div class="flex items-center space-x-4 mb-6">
                                <div class="bg-blue-600 text-white p-3 rounded-full">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs uppercase text-gray-500 font-bold">Identité du Candidat</p>
                                    <p class="text-lg font-semibold text-gray-900">{{ $candidature->nom }}</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <p class="text-xs uppercase text-gray-500 font-bold">Email de contact</p>
                                    <p class="text-md text-blue-600 hover:underline">
                                        <a href="mailto:{{ $candidature->email }}">{{ $candidature->email }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div>
                            <h4 class="text-xs uppercase text-gray-500 font-bold mb-4 border-b pb-2">Pièces Jointes</h4>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-white rounded-lg border shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900">Curriculum Vitae (CV)</p>
                                            <p class="text-xs text-gray-500">Document requis</p>
                                        </div>
                                    </div>
                                    <a href="{{ asset('storage/' . $candidature->cv_path) }}" target="_blank" class="px-4 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs font-bold rounded-md transition-colors">
                                        Ouvrir
                                    </a>
                                </div>
                                
                                @if($candidature->lettre_path)
                                <div class="flex items-center justify-between p-4 bg-white rounded-lg border shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900">Lettre de Motivation</p>
                                            <p class="text-xs text-gray-500">Document optionnel</p>
                                        </div>
                                    </div>
                                    <a href="{{ asset('storage/' . $candidature->lettre_path) }}" target="_blank" class="px-4 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs font-bold rounded-md transition-colors">
                                        Ouvrir
                                    </a>
                                </div>
                                @else
                                <div class="p-4 bg-gray-50 rounded-lg border border-dashed border-gray-300 text-center">
                                    <p class="text-sm text-gray-500 italic">Aucune lettre de motivation fournie.</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-between items-center border-t pt-6">
                        <form action="{{ route('admin.candidatures.destroy', $candidature) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold flex items-center" onclick="return confirm('Définitivement supprimer cette candidature ?')">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                Supprimer le dossier
                            </button>
                        </form>
                        <a href="mailto:{{ $candidature->email }}?subject=Suite à votre candidature : {{ $candidature->offre->position_fr ?? 'Poste chez EPHOD' }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Contacter le candidat
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
