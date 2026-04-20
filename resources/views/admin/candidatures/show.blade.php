<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détails de la Candidature') }}
            </h2>
            <a href="{{ route('admin.candidatures.index') }}" class="text-gray-500 hover:text-gray-700 text-sm font-bold uppercase">
                &larr; Retour
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Informations Candidat</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase">Nom Complet</label>
                                    <p class="text-gray-900 font-medium">{{ $candidature->nom }}</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase">Email</label>
                                    <p class="text-blue-600 hover:underline">
                                        <a href="mailto:{{ $candidature->email }}">{{ $candidature->email }}</a>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase">Date de Soumission</label>
                                    <p class="text-gray-600 font-medium">{{ $candidature->created_at->format('d F Y à H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4">Poste Visé</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-400 uppercase">Offre d'emploi</label>
                                    <p class="text-gray-900 font-medium">{{ $candidature->offre->position_fr ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 border-b pb-2 mb-4 mt-8">Documents</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded border">
                                    <span class="text-sm font-bold text-gray-700">Curriculum Vitae</span>
                                    <a href="{{ asset('storage/' . $candidature->cv_path) }}" target="_blank" class="px-4 py-1.5 bg-red-600 text-white text-xs font-bold rounded hover:bg-red-700">
                                        Ouvrir PDF
                                    </a>
                                </div>
                                @if($candidature->lettre_path)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded border">
                                    <span class="text-sm font-bold text-gray-700">Lettre de Motivation</span>
                                    <a href="{{ asset('storage/' . $candidature->lettre_path) }}" target="_blank" class="px-4 py-1.5 bg-blue-600 text-white text-xs font-bold rounded hover:bg-blue-700">
                                        Ouvrir PDF
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
