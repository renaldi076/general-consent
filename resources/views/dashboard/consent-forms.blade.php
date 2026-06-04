@extends('dashboard.layout')
@section('title', 'General Consent')

@section('content')
<!-- Search -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
    <form method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, No. RM, atau NIK..."
               class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-lg hover:bg-gray-700">Cari</button>
        @if(request('search'))
            <a href="{{ route('dashboard.consent-forms') }}" class="px-4 py-2 text-gray-600 text-sm border border-gray-300 rounded-lg hover:bg-gray-50">Reset</a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pasien</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. RM</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($forms as $form)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $form->patient->nama ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $form->patient->nomor_rekam_medis ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $form->patient->nik ?? '-' }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $form->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $form->status_badge }}">{{ ucfirst($form->status) }}</span>
                    </td>
                    <td class="px-5 py-3 space-x-2">
                        <a href="{{ route('dashboard.consent-forms.show', $form) }}" class="text-blue-600 hover:text-blue-800 text-sm">Lihat</a>
                        <a href="{{ route('dashboard.consent-forms.edit', $form) }}" class="text-amber-600 hover:text-amber-800 text-sm">Edit</a>
                        @if($form->status === 'completed')
                            <a href="{{ route('dashboard.consent-forms.pdf', $form) }}" class="text-green-600 hover:text-green-800 text-sm">PDF</a>
                        @endif
                        <form method="POST" action="{{ route('dashboard.consent-forms.destroy', $form) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500">Tidak ada data ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($forms->hasPages())
    <div class="px-5 py-4 border-t border-gray-200">{{ $forms->links() }}</div>
    @endif
</div>
@endsection
