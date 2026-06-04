@extends('dashboard.layout')
@section('title', 'Detail Consent Form')

@section('content')
<div class="max-w-3xl">
    <div class="mb-4">
        <a href="{{ route('dashboard.consent-forms') }}" class="text-sm text-blue-600 hover:text-blue-800">← Kembali</a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">Data Pasien</h3>
            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $consentForm->status_badge }}">{{ ucfirst($consentForm->status) }}</span>
        </div>

        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div><dt class="text-gray-500">Nama</dt><dd class="font-medium text-gray-800">{{ $consentForm->patient->nama }}</dd></div>
            <div><dt class="text-gray-500">No. Rekam Medis</dt><dd class="font-medium text-gray-800">{{ $consentForm->patient->nomor_rekam_medis }}</dd></div>
            <div><dt class="text-gray-500">NIK</dt><dd class="font-medium text-gray-800">{{ $consentForm->patient->nik }}</dd></div>
            <div><dt class="text-gray-500">Tanggal Lahir</dt><dd class="font-medium text-gray-800">{{ $consentForm->patient->tanggal_lahir->format('d/m/Y') }} ({{ $consentForm->patient->age }} tahun)</dd></div>
            <div><dt class="text-gray-500">Alamat</dt><dd class="font-medium text-gray-800">{{ $consentForm->patient->alamat }}</dd></div>
            <div><dt class="text-gray-500">No. Telepon</dt><dd class="font-medium text-gray-800">{{ $consentForm->patient->no_telepon }}</dd></div>
            <div><dt class="text-gray-500">Ditandatangani</dt><dd class="font-medium text-gray-800">{{ $consentForm->signed_at ? $consentForm->signed_at->format('d/m/Y H:i') : '-' }}</dd></div>
        </dl>

        @if($consentForm->familyMembers->count() > 0)
        <div class="mt-6 pt-4 border-t border-gray-200">
            <h4 class="text-sm font-semibold text-gray-700 mb-2">Anggota Keluarga yang Diberi Wewenang:</h4>
            <ul class="text-sm text-gray-700 space-y-1">
                @foreach($consentForm->familyMembers as $member)
                    <li>{{ $member->nama }} — {{ $member->hubungan }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="mt-6 pt-4 border-t border-gray-200 flex flex-wrap gap-3">
            <a href="{{ route('dashboard.consent-forms.edit', $consentForm) }}" class="inline-flex items-center px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-lg hover:bg-amber-600 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Data
            </a>
            @if($consentForm->status === 'completed')
            <a href="{{ route('dashboard.consent-forms.pdf', $consentForm) }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download PDF
            </a>
            @endif
            <form method="POST" action="{{ route('dashboard.consent-forms.destroy', $consentForm) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Hapus Data
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
