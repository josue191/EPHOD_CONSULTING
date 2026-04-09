<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Détail du Message') }}
            </h2>
            <a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-500">&larr; Retour à la boîte de réception</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    
                    <div class="flex justify-between items-start border-b pb-6 mb-8">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $message->subject }}</h3>
                            <p class="text-sm text-gray-500">Reçu le {{ $message->created_at->format('d F Y à H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-full bg-blue-100 text-blue-800">
                                Message Client
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10 bg-gray-50 p-6 rounded-xl border border-gray-100 shadow-inner">
                        <div class="flex items-center space-x-4">
                            <div class="bg-blue-600 text-white p-3 rounded-full">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs uppercase text-gray-500 font-bold">Expéditeur</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $message->name }}</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="bg-indigo-600 text-white p-3 rounded-full">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs uppercase text-gray-500 font-bold">Email / Contact</p>
                                <p class="text-md text-gray-900 select-all">{{ $message->email }}</p>
                                @if($message->phone)
                                    <p class="text-xs text-gray-600">Tél : {{ $message->phone }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 border rounded-lg">
                        <h4 class="text-xs uppercase text-gray-500 font-bold mb-4 border-b pb-2">Contenu du message</h4>
                        <div class="text-gray-800 leading-relaxed whitespace-pre-wrap text-lg italic font-serif">
                            "{{ $message->content }}"
                        </div>
                    </div>

                    <div class="mt-10 flex justify-between items-center border-t pt-6">
                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold flex items-center" onclick="return confirm('Définitivement supprimer ce message ?')">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                                Supprimer le message
                            </button>
                        </form>
                        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-md font-semibold text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150">
                            Répondre par email
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
