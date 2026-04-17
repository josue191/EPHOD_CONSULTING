<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestion des Partenaires') }}
            </h2>
            <a href="{{ route('admin.partenaires.create') }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm transition transition-all">
                + Ajouter un Partenaire
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Aperçu Logo</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Identité Partenaire</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Lien Externe</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-widest border-b">Gestion</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($partenaires as $partenaire)
                            <tr class="hover:bg-blue-50/30 transition-all duration-200">
                                <td class="px-6 py-6 whitespace-nowrap">
                                    <div style="width: 120px; height: 60px; background-color: #f9fafb; border-radius: 8px; border: 1px solid #f3f4f6; display: flex; align-items: center; justify-content: center; padding: 4px; overflow: hidden; box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);">
                                        @if($partenaire->logo_path)
                                            <img src="{{ asset('storage/' . $partenaire->logo_path) }}" 
                                                 alt="{{ $partenaire->name }}" 
                                                 style="max-width: 100%; max-height: 100%; object-fit: contain; display: block;">
                                        @else
                                            <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Sans Logo</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-6 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold text-gray-900">{{ $partenaire->name }}</span>
                                        <span class="text-xs text-gray-400 uppercase tracking-tighter mt-0.5">Partenaire Officiel</span>
                                    </div>
                                </td>
                                <td class="px-6 py-6 whitespace-nowrap">
                                    @if($partenaire->website_url)
                                        <a href="{{ $partenaire->website_url }}" target="_blank" class="inline-flex items-center text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors uppercase tracking-widest">
                                            Visiter
                                            <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        </a>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-6 whitespace-nowrap text-right">
                                    <div class="flex justify-end items-center space-x-4">
                                        <a href="{{ route('admin.partenaires.edit', $partenaire) }}" class="text-blue-600 hover:text-blue-800 text-[11px] font-bold uppercase tracking-widest border-b-2 border-transparent hover:border-blue-600 transition-all">
                                            Modifier
                                        </a>
                                        <form action="{{ route('admin.partenaires.destroy', $partenaire) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-3 py-1.5 border border-red-100 text-red-500 text-[10px] font-bold uppercase tracking-widest rounded hover:bg-red-50 transition-all" 
                                                    onclick="return confirm('Voulez-vous vraiment supprimer ce partenaire ?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500 italic">
                                    <div class="flex flex-col items-center">
                                        <svg class="h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Aucun partenaire enregistré.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $partenaires->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
