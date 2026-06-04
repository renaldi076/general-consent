<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>General Consent Berhasil Disimpan</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-lg w-full text-center">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-gray-800 mb-2">General Consent Berhasil Disimpan!</h1>
                <p class="text-gray-600 mb-6">Form persetujuan umum untuk <strong>{{ $consentForm->patient->nama }}</strong> telah berhasil disimpan.</p>

                <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Nama Pasien</dt>
                            <dd class="font-medium text-gray-800">{{ $consentForm->patient->nama }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">No. Rekam Medis</dt>
                            <dd class="font-medium text-gray-800">{{ $consentForm->patient->nomor_rekam_medis }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">NIK</dt>
                            <dd class="font-medium text-gray-800">{{ $consentForm->patient->nik }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Tanggal</dt>
                            <dd class="font-medium text-gray-800">{{ $consentForm->signed_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('consent.pdf', $consentForm) }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Download PDF
                    </a>
                    <a href="{{ route('consent.create') }}" class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Buat Form Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
