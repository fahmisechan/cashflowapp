<div class="bg-white border border-gray-200 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6 pb-5 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900 tracking-tight">
            Tambah Pengeluaran
        </h2>
        <button wire:click="closeModal" class="p-2 -mr-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <form wire:submit="save" class="max-w-2xl">
        <div class="space-y-5">
            <div>
                <x-livewire::form.label for="tanggal" value="Bulan" />
                <x-livewire::form.input wire:model="tanggal" id="tanggal" type="month" required />
                @error('tanggal') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-livewire::form.label for="kategori_kecil" value="Kategori" />
                <select wire:model="kategori_kecil" id="kategori_kecil" class="w-full h-11 px-3.5 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900 outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-900/5 focus:bg-white transition-all mb-2.5" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($alternatifs as $alternatif)
                        <option value="{{ $alternatif->nama_alternatif }}">{{ ucwords($alternatif->nama_alternatif) }}</option>
                    @endforeach
                </select>
                @error('kategori_kecil') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-livewire::form.label for="jumlah" value="Jumlah (Rp)" />
                <x-livewire::form.input wire:model="jumlah" id="jumlah" type="number" placeholder="0" required />
                @error('jumlah') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex items-center gap-3 mt-8 pt-5 border-t border-gray-100">
            <button type="button" wire:click="closeModal" class="px-6 h-11 flex items-center justify-center border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-all">
                Batal
            </button>
            <button type="submit" class="px-6 h-11 flex items-center justify-center bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-700 active:scale-[0.98] transition-all">
                Tambah Pengeluaran
            </button>
        </div>
    </form>
</div>
