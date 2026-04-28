<div class="w-full max-w-lg mx-auto bg-white border border-gray-200 rounded-xl p-10">

    <!-- Logo -->
    <div class="flex items-center gap-2.5 mb-10">
        <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z" />
            </svg>
        </div>
        <span class="text-gray-900 font-medium text-base tracking-tight">Cashflow</span>
        <span class="text-gray-400 text-[10px] font-medium border border-gray-200 rounded px-1.5 py-0.5 uppercase tracking-widest">Beta</span>
    </div>

    <!-- Step Indicator -->
    @php
        $totalSteps = $status_pernikahan === 'menikah' ? 4 : 3;
        $currentProgress = $step === 4 && $status_pernikahan !== 'menikah' ? 3 : $step;
    @endphp
    <div class="flex items-center gap-2 mb-8">
        @for ($i = 1; $i <= $totalSteps; $i++)
            <div class="h-1.5 flex-1 rounded-full {{ $currentProgress >= $i ? 'bg-gray-900' : 'bg-gray-100' }} transition-colors duration-300"></div>
        @endfor
    </div>

    <form wire:submit.prevent="submit">
        <!-- STEP 1: Pendapatan Bulanan -->
        @if ($step === 1)
            <div wire:transition>
                <h1 class="text-gray-900 text-xl font-medium tracking-tight mb-2">Pendapatan Bulanan</h1>
                <p class="text-xs text-gray-400 mb-6">Berapa rata-rata pendapatan bulanan Anda? Ini membantu kami menyesuaikan rekomendasi keuangan.</p>

                <div>
                    <x-livewire::form.label for="pendapatan_bulanan" value="Pendapatan Bulanan (Rp)" />
                    <x-livewire::form.input wire:model="pendapatan_bulanan" id="pendapatan_bulanan" type="number" placeholder="Contoh: 5000000" required autofocus />
                    @error('pendapatan_bulanan') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mt-6">
                    <x-livewire::form.button wire:click="nextStep" type="button">
                        Selanjutnya
                    </x-livewire::form.button>
                </div>
            </div>
        @endif

        <!-- STEP 2: Status Pernikahan -->
        @if ($step === 2)
            <div wire:transition>
                <h1 class="text-gray-900 text-xl font-medium tracking-tight mb-2">Status Pernikahan</h1>
                <p class="text-xs text-gray-400 mb-6">Status pernikahan mempengaruhi profil pengeluaran dan kebutuhan manajemen keuangan Anda.</p>

                <div class="space-y-3">
                    <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer transition-colors {{ $status_pernikahan === 'belum_menikah' ? 'border-gray-900 bg-gray-50' : 'border-gray-200 hover:bg-gray-50' }}">
                        <input wire:model="status_pernikahan" type="radio" value="belum_menikah" class="w-4 h-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                        <span class="text-sm font-medium text-gray-900">Belum Menikah</span>
                    </label>
                    <label class="flex items-center gap-3 p-4 border rounded-lg cursor-pointer transition-colors {{ $status_pernikahan === 'menikah' ? 'border-gray-900 bg-gray-50' : 'border-gray-200 hover:bg-gray-50' }}">
                        <input wire:model="status_pernikahan" type="radio" value="menikah" class="w-4 h-4 text-gray-900 focus:ring-gray-900 border-gray-300">
                        <span class="text-sm font-medium text-gray-900">Menikah</span>
                    </label>
                    @error('status_pernikahan') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mt-6 flex gap-3">
                    <button wire:click="previousStep" type="button" class="w-full h-11 flex items-center justify-center bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 active:scale-[0.98] transition-all">
                        Kembali
                    </button>
                    <x-livewire::form.button wire:click="nextStep" type="button">
                        Selanjutnya
                    </x-livewire::form.button>
                </div>
            </div>
        @endif

        <!-- STEP 3: Jumlah Anak (Hanya jika menikah) -->
        @if ($step === 3)
            <div wire:transition>
                <h1 class="text-gray-900 text-xl font-medium tracking-tight mb-2">Jumlah Anak</h1>
                <p class="text-xs text-gray-400 mb-6">Berapa jumlah anak yang menjadi tanggungan Anda saat ini?</p>

                <div>
                    <x-livewire::form.label for="jumlah_anak" value="Jumlah Anak" />
                    <x-livewire::form.input wire:model="jumlah_anak" id="jumlah_anak" type="number" placeholder="Contoh: 2" min="0" required autofocus />
                    @error('jumlah_anak') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mt-6 flex gap-3">
                    <button wire:click="previousStep" type="button" class="w-full h-11 flex items-center justify-center bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 active:scale-[0.98] transition-all">
                        Kembali
                    </button>
                    <x-livewire::form.button wire:click="nextStep" type="button">
                        Selanjutnya
                    </x-livewire::form.button>
                </div>
            </div>
        @endif

        <!-- STEP 4: Tanggungan Orang Tua -->
        @if ($step === 4)
            <div wire:transition>
                <h1 class="text-gray-900 text-xl font-medium tracking-tight mb-2">Tanggungan Orang Tua / Lainnya</h1>
                <p class="text-xs text-gray-400 mb-6">Berapa banyak orang tua atau kerabat lain yang menjadi tanggungan finansial Anda?</p>

                <div>
                    <x-livewire::form.label for="tanggungan_orang_tua" value="Jumlah Tanggungan Lainnya (Orang)" />
                    <x-livewire::form.input wire:model="tanggungan_orang_tua" id="tanggungan_orang_tua" type="number" placeholder="Contoh: 1" min="0" required autofocus />
                    @error('tanggungan_orang_tua') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mt-6 flex gap-3">
                    <button wire:click="previousStep" type="button" class="w-full h-11 flex items-center justify-center bg-white border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 active:scale-[0.98] transition-all">
                        Kembali
                    </button>
                    <x-livewire::form.button type="submit">
                        Selesai
                    </x-livewire::form.button>
                </div>
            </div>
        @endif
    </form>

</div>
