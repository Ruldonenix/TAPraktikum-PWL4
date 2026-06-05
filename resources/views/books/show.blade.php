<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Buku') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-4">
                <a href="{{ route('book') }}">
                    <x-secondary-button>Kembali ke List Buku</x-secondary-button>
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                <div class="flex gap-8">

                    <div class="flex-shrink-0">
                        @if($detailBuku->cover)
                            <img src="{{ asset('storage/cover_buku/' . $detailBuku->cover) }}"
                                 alt="Cover" class="w-40 h-56 object-cover rounded shadow">
                        @else
                            <div class="w-40 h-56 bg-gray-200 dark:bg-gray-700 rounded shadow flex items-center justify-center">
                                <span class="text-gray-400 text-sm">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 space-y-3">
                        <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                            {{ $detailBuku->title }}
                        </h3>

                        <table class="text-sm text-gray-600 dark:text-gray-300 w-full">
                            <tr>
                                <td class="py-1 pr-4 font-semibold w-32">Penulis</td>
                                <td>: {{ $detailBuku->author }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 pr-4 font-semibold">Tahun Terbit</td>
                                <td>: {{ $detailBuku->year }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 pr-4 font-semibold">Penerbit</td>
                                <td>: {{ $detailBuku->publisher }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 pr-4 font-semibold">Kota</td>
                                <td>: {{ $detailBuku->city }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 pr-4 font-semibold">Kode Rak</td>
                                <td>: {{ $detailBuku->bookshelf->code }}-{{ $detailBuku->bookshelf->name }}</td>
                            </tr>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>