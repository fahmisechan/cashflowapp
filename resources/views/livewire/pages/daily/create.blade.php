<div class="bg-white border border-gray-200 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6 pb-5 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900 tracking-tight">
            Tambah Pengeluaran Harian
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
                <x-livewire::form.label for="tanggal" value="Tanggal" />
                <x-livewire::form.input wire:model="tanggal" id="tanggal" type="date" required />
                @error('tanggal') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <x-livewire::form.label for="kategori_kecil" value="Keperluan" />
                <x-livewire::form.input wire:model="kategori_kecil" id="kategori_kecil" type="text" placeholder="Contoh: Beli Kopi, Parkir, dll" required />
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
