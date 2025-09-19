<div class="mt-5 md:mt-8">
    <!-- Search Box -->
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-5 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="search"
                class="block w-full p-4 ps-14 text-sm text-gray-900 outline-0 border border-gray-300 rounded-xl bg-white focus:ring-[#18100D] focus:border-[#18100D]"
                placeholder="Cari produk..." />
            @if ($search)
                <button wire:click="$set('search', '')"
                    class="absolute end-2.5 bottom-2.5 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-3 py-2 text-gray-700">
                    Hapus
                </button>
            @endif
        </div>
    </div>
    <div class="grid grid-cols-{{ $categories->count() > 3 ? 3 : $categories->count() }} justify-center gap-4 mx-auto">
        {{-- <button type="button" wire:click="selectCategory()"
            class="py-2.5 px-5 border border-gray-300 {{ is_null($selectedCategory) ? 'bg-orange-500 text-white' : 'bg-white' }} hover:bg-gray-100 rounded-xl flex justify-center text-sm md:text-base transition">
            Semua
        </button> --}}

        @foreach ($categories as $category)
            <button type="button" wire:click="selectCategory({{ $category->id }})"
                class="py-2 md:py-2.5 px-2 md:px-5 border border-gray-300 {{ $selectedCategory == $category->id ? 'bg-orange-500 text-white' : 'bg-white' }} hover:bg-gray-100 rounded-xl flex justify-center text-sm md:text-base transition">
                {{ $category->category_name }}
            </button>
        @endforeach
    </div>

    <div class="mt-5">
        <div class="grid grid-cols-2 gap-4">
            @forelse ($products as $product)
                <div class="border border-gray-200 bg-white rounded-xl">
                    <a href="{{ $product->link }}">
                        <img src="{{ asset('storage/' . $product->photo) }}"
                            class="rounded-t-xl h-24 md:h-64 w-full object-cover" alt="">

                        <div class="p-4">
                            <h5 class="text-sm md:text-lg font-medium text-gray-900">
                                {{ Str::limit($product->title, 50) }}
                            </h5>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-span-2 py-8 text-center">
                    <p class="text-gray-500">Tidak ada produk ditemukan untuk kategori ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
