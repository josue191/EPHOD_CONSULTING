<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestion des Candidatures') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Candidat</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Offre</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Date</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Gestion</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($candidatures as $candidature)
                            <tr class="hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-6 py-6 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-gray-900">{{ $candidature->nom }}</span>
                                        <span class="text-xs text-gray-400">{{ $candidature->email }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-6 whitespace-nowrap">
                                    <span class="text-sm text-gray-700">{{ $candidature->offre->position_fr ?? 'Offre inconnue' }}</span>
                                </td>
                                <td class="px-6 py-6 whitespace-nowrap text-sm text-gray-500">
                                    {{ $candidature->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-6 whitespace-nowrap text-right">
                                    <div class="flex justify-end items-center space-x-4">
                                        <a href="{{ route('admin.candidatures.show', $candidature) }}" class="text-blue-600 hover:text-blue-800 text-[11px] font-bold uppercase tracking-widest border-b-2 border-transparent hover:border-blue-600 transition-all">
                                            Voir
                                        </a>
                                        <form action="{{ route('admin.candidatures.destroy', $candidature) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-3 py-1.5 border border-red-100 text-red-500 text-[10px] font-bold uppercase tracking-widest rounded hover:bg-red-50 transition-all" 
                                                    onclick="return confirm('Supprimer cette candidature ?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic">
                                    Aucune candidature reçue pour le moment.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
