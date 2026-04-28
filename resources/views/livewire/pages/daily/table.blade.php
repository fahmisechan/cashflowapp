<div>
    @if ($showModal)
        @if ($editId)
            @include('livewire.pages.daily.update')
        @else
            @include('livewire.pages.daily.create')
        @endif
    @else
        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <p class="text-xs text-gray-400 mb-1">Pendapatan Bulanan</p>
                <p class="text-lg font-semibold text-gray-900">Rp {{ number_format($pendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <p class="text-xs text-gray-400 mb-1">Total Pengeluaran {{ $namaBulan[$bulan] }}</p>
                <p class="text-lg font-semibold text-red-600">Rp {{ number_format($totalBulan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <p class="text-xs text-gray-400 mb-1">Sisa Saldo</p>
                <p class="text-lg font-semibold {{ $pendapatan - $totalBulan >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                    Rp {{ number_format($pendapatan - $totalBulan, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- Filters & Action -->
        <div class="bg-white border border-gray-200 rounded-xl">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-5 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <select wire:model.live="bulan" class="h-10 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900 outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-900/5 transition-all">
                        @foreach ($namaBulan as $key => $nama)
                            <option value="{{ $key }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="tahun" class="h-10 px-3 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900 outline-none focus:border-gray-400 focus:ring-2 focus:ring-gray-900/5 transition-all">
                        @for ($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                <button wire:click="openCreate" class="inline-flex items-center justify-center gap-2 h-10 px-4 bg-gray-900 text-white rounded-lg text-sm font-medium hover:bg-gray-700 active:scale-[0.98] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Pengeluaran
                </button>
            </div>

            <!-- Flash Messages -->
            @if (session()->has('success'))
                <div class="mx-5 mt-4 flex items-center gap-2 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-lg text-sm text-emerald-700">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mx-5 mt-4 flex items-center gap-2 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-700">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wider px-5 py-3">Tanggal</th>
                            <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wider px-5 py-3">Keperluan</th>
                            <th class="text-right text-xs font-medium text-gray-400 uppercase tracking-wider px-5 py-3">Jumlah</th>
                            <th class="text-right text-xs font-medium text-gray-400 uppercase tracking-wider px-5 py-3 w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($pengeluaran as $item)
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="px-5 py-3.5 text-gray-900">
                                    {{ $item->tanggal->translatedFormat('d F Y') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-md">
                                        {{ $item->kategori_kecil }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right text-gray-900 font-medium tabular-nums">
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <button wire:click="openEdit({{ $item->id_pengeluaran }})" class="p-2 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-colors" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button wire:click="confirmDelete({{ $item->id_pengeluaran }})" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-500">Belum ada pengeluaran harian di bulan {{ $namaBulan[$bulan] }} {{ $tahun }}</p>
                                        <button wire:click="openCreate" class="text-sm text-gray-900 font-medium hover:underline">
                                            + Tambah pengeluaran pertama
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($pengeluaran->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $pengeluaran->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- Delete Confirmation Modal -->
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-gray-900/50" wire:click="closeModal"></div>

            <div class="relative w-full max-w-sm bg-white border border-gray-200 rounded-xl p-6 shadow-xl">
                <div class="flex flex-col items-center text-center">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Hapus Pengeluaran?</h3>
                    <p class="text-sm text-gray-500 mb-6">Data yang dihapus tidak dapat dikembalikan.</p>

                    <div class="flex items-center gap-3 w-full">
                        <button type="button" wire:click="closeModal" class="flex-1 h-11 flex items-center justify-center border border-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition-all">
                            Batal
                        </button>
                        <button type="button" wire:click="delete" class="flex-1 h-11 flex items-center justify-center bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 active:scale-[0.98] transition-all">
                            Ya, Hapus
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
