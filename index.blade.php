<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Notifikasi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">
                            Semua Notifikasi
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    {{ auth()->user()->unreadNotifications->count() }} belum dibaca
                                </span>
                            @endif
                        </h3>

                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm text-blue-600 hover:text-blue-800 underline">
                                    Tandai semua dibaca
                                </button>
                            </form>
                        @endif
                    </div>

                    @forelse($notifications as $notification)
                        <div class="flex items-start gap-4 p-4 rounded-lg mb-3 {{ $notification->read_at ? 'bg-gray-50' : 'bg-blue-50 border border-blue-100' }}">

                            <div class="mt-1 flex-shrink-0">
                                @if($notification->read_at)
                                    <div class="w-2.5 h-2.5 rounded-full bg-gray-300"></div>
                                @else
                                    <div class="w-2.5 h-2.5 rounded-full bg-blue-500"></div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-sm {{ $notification->read_at ? 'text-gray-600' : 'text-gray-900 font-medium' }}">
                                    {{ $notification->data['message'] }}
                                </p>
                                <div class="mt-1 flex items-center gap-3">
                                    <p class="text-xs text-gray-400">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </p>
                                    @if($notification->read_at)
                                        <span class="text-xs text-gray-400">
                                            ✓ Dibaca {{ $notification->read_at->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @unless($notification->read_at)
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 underline">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endunless

                        </div>
                    @empty
                        <div class="text-center py-12 text-gray-500">
                            <p class="text-lg">Tidak ada notifikasi</p>
                        </div>
                    @endforelse

                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>