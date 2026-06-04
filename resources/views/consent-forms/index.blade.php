<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Daftar Form Consent</h2>
            <a href="{{ route('consent-forms.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Form Baru
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search & Filter -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
            <form method="GET" class="flex flex-wrap gap-4">
                <div class="flex-1 min-w-[200px]">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, No. RM, atau NIK (min 3 karakter)..."
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <select name="status" class="rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="voided" {{ request('status') === 'voided' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-700 transition">Cari</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('consent-forms.index') }}" class="px-4 py-2 text-gray-600 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">Reset</a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pasien</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. RM</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($forms as $form)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $form->patient->nama ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $form->patient->nomor_rekam_medis ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $form->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $form->status_badge }}">
                                    {{ ucfirst($form->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 space-x-2">
                                @if($form->status === 'draft')
                                    <a href="{{ route('consent-forms.edit', $form) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                @else
                                    <a href="{{ route('consent-forms.show', $form) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Lihat</a>
                                @endif
                                @if($form->status === 'completed')
                                    <a href="{{ route('consent-forms.pdf', $form) }}" class="text-green-600 hover:text-green-800 text-sm font-medium">PDF</a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                @if(request()->hasAny(['search', 'status']))
                                    Tidak ada form consent yang ditemukan.
                                @else
                                    Belum ada form consent. <a href="{{ route('consent-forms.create') }}" class="text-blue-600 hover:text-blue-800">Buat form baru</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($forms->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $forms->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
