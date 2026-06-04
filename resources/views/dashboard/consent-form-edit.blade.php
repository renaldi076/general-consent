@extends('dashboard.layout')
@section('title', 'Edit Data General Consent')

@section('content')
<div class="max-w-4xl" x-data="consentFormEdit()" x-init="init()">
    <div class="mb-4">
        <a href="{{ route('dashboard.consent-forms.show', $consentForm) }}" class="text-sm text-blue-600 hover:text-blue-800">← Kembali ke Detail</a>
    </div>

    <!-- Header -->
    <div class="text-center mb-8">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Detasemen Kesehatan Wilayah 03.04.02</p>
        <h1 class="text-xl font-bold text-gray-800 mt-1">Rumah Sakit Tingkat IV 03.07.04 Guntur</h1>
        <h2 class="text-lg font-semibold text-blue-700 mt-2">Edit Persetujuan Umum / <em>General Consent</em></h2>
        <p class="text-xs text-gray-400 mt-1">RM-064/RSG</p>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-red-600 mr-2 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-red-800">Terdapat kesalahan pada form:</p>
                <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form method="POST" action="{{ route('dashboard.consent-forms.update', $consentForm) }}" id="consentEditForm"
          @submit.prevent="submitForm">
        @csrf
        @method('PUT')

        <!-- I. Identitas Pasien -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.identity = !sections.identity" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">I. Identitas Pasien</h3>
                <svg :class="sections.identity ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.identity" x-collapse class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pasien <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_pasien" x-model="form.nama_pasien" required maxlength="255" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir / Umur <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir" x-model="form.tanggal_lahir" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Rekam Medis <span class="text-red-500">*</span></label>
                        <input type="text" name="nomor_rekam_medis" x-model="form.nomor_rekam_medis" required minlength="6" maxlength="20" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">NIK <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" x-model="form.nik" required minlength="16" maxlength="16" inputmode="numeric" placeholder="16 digit" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-red-500">*</span></label>
                        <input type="text" name="no_telepon_pasien" x-model="form.no_telepon_pasien" required placeholder="08xxxxxxxxxx" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                        <textarea name="alamat_pasien" x-model="form.alamat_pasien" rows="2" required maxlength="500" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- II. Penanda Tangan / Wali -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.signatory = !sections.signatory" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">II. Penanda Tangan / Wali</h3>
                <svg :class="sections.signatory ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.signatory" x-collapse class="p-6">
                <div class="mb-4">
                    <label class="inline-flex items-center">
                        <input type="checkbox" x-model="sameAsPatient" @change="fillSignatory()" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Sama dengan data Pasien</span>
                    </label>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_penandatangan" x-model="form.nama_penandatangan" required maxlength="100" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir / Usia <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir_penandatangan" x-model="form.tanggal_lahir_penandatangan" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon <span class="text-red-500">*</span></label>
                        <input type="text" name="no_telepon_penandatangan" x-model="form.no_telepon_penandatangan" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hubungan dengan Pasien <span class="text-red-500">*</span></label>
                        <select name="hubungan_dengan_pasien" x-model="form.hubungan_dengan_pasien" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            <option value="">Pilih...</option>
                            <option value="Diri Sendiri">Diri Sendiri</option>
                            <option value="Orang Tua">Orang Tua</option>
                            <option value="Suami/Istri">Suami/Istri</option>
                            <option value="Anak">Anak</option>
                            <option value="Saudara">Saudara</option>
                            <option value="Wali">Wali</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                        <textarea name="alamat_penandatangan" x-model="form.alamat_penandatangan" rows="2" required maxlength="255" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- III. Persetujuan Untuk Perawatan dan Pengobatan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.treatment = !sections.treatment" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">III. Persetujuan Untuk Perawatan dan Pengobatan</h3>
                <svg :class="sections.treatment ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.treatment" x-collapse class="p-6">
                <div class="prose prose-sm text-gray-700 mb-4 space-y-2">
                    <p>1. Saya menyetujui untuk perawatan dan pengobatan di Rumah Sakit Tk.IV 03.07.04 Guntur sebagai pasien rawat jalan atau rawat inap tergantung kepada kebutuhan medis.</p>
                    <p>2. Pengobatan dapat meliputi pemeriksaan radiologi, tes darah, perawatan rutin dan prosedur seperti cairan infus atau suntikan dan evaluasi (contohnya wawancara dan pemeriksaan fisik).</p>
                    <p>3. Persetujuan yang saya berikan tidak termasuk untuk prosedur/tindakan invasif (misalnya operasi) atau tindakan yang mempunyai resiko tinggi.</p>
                    <p>4. Jika saya memutuskan untuk menghentikan perawatan medis untuk diri saya sendiri (pasien), maka saya memahami dan menyadari bahwa Rumah Sakit Tk.IV 03.07.04 Guntur atau dokter tidak bertanggung jawab atas hasil yang merugikan saya.</p>
                </div>
                <label class="inline-flex items-center">
                    <input type="hidden" name="consent_treatment" value="0">
                    <input type="checkbox" name="consent_treatment" x-model="form.consent_treatment" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">Saya menyetujui persetujuan perawatan dan pengobatan di atas</span>
                </label>
            </div>
        </div>

        <!-- IV. Persetujuan Pelepasan Informasi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.info = !sections.info" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">IV. Persetujuan Pelepasan Informasi</h3>
                <svg :class="sections.info ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.info" x-collapse class="p-6">
                <div class="prose prose-sm text-gray-700 mb-4 space-y-2">
                    <p>1. Saya memahami informasi yang ada di dalam diri saya, termasuk diagnosis, hasil laboratorium dan hasil tes diagnostik yang akan digunakan untuk perawatan medis akan dijamin kerahasiaannya oleh Rumah Sakit Tk. IV 03.07.04 Guntur.</p>
                    <p>2. Saya memberi wewenang kepada Rumah Sakit Tk. IV 03.07.04 Guntur untuk memberikan informasi tentang diagnosis, hasil pelayanan dan pengobatan bila diperlukan untuk memproses klaim asuransi/perusahaan dan atau lembaga pemerintah serta untuk proses hukum.</p>
                    <p>3. Saya memberi wewenang kepada Rumah Sakit Tk. IV 03.07.04 Guntur untuk memberikan informasi tentang diagnosis, hasil pelayanan dan pengobatan kepada anggota keluarga saya yaitu:</p>
                </div>

                <!-- Family Members -->
                <div class="mb-4">
                    <template x-for="(member, index) in familyMembers" :key="index">
                        <div class="flex gap-3 mb-2 items-end">
                            <div class="flex-1">
                                <label x-show="index === 0" class="block text-xs font-medium text-gray-600 mb-1">Nama</label>
                                <input type="text" :name="'family_members['+index+'][nama]'" x-model="member.nama" placeholder="Nama anggota keluarga" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            </div>
                            <div class="w-44">
                                <label x-show="index === 0" class="block text-xs font-medium text-gray-600 mb-1">Hubungan</label>
                                <select :name="'family_members['+index+'][hubungan]'" x-model="member.hubungan" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                    <option value="">Pilih...</option>
                                    <option value="Orang Tua">Orang Tua</option>
                                    <option value="Suami/Istri">Suami/Istri</option>
                                    <option value="Anak">Anak</option>
                                    <option value="Saudara">Saudara</option>
                                    <option value="Wali">Wali</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                            <button type="button" @click="removeFamilyMember(index)" x-show="familyMembers.length > 1" class="p-2 text-red-500 hover:text-red-700">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                    <button type="button" @click="addFamilyMember()" x-show="familyMembers.length < 3" class="text-sm text-blue-600 hover:text-blue-800 flex items-center mt-2">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Anggota Keluarga
                    </button>
                </div>

                <label class="inline-flex items-center">
                    <input type="hidden" name="consent_info_release" value="0">
                    <input type="checkbox" name="consent_info_release" x-model="form.consent_info_release" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">Saya menyetujui pelepasan informasi di atas</span>
                </label>
            </div>
        </div>

        <!-- V. Hak dan Kewajiban -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.rights = !sections.rights" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">V. Hak dan Kewajiban</h3>
                <svg :class="sections.rights ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.rights" x-collapse class="p-6">
                <div class="prose prose-sm text-gray-700 mb-4">
                    <p>1. Saya memiliki hak untuk mengambil bagian dalam keputusan mengenai penyakit saya/pasien dan dalam hal perawatan medis serta rencana pengobatan.</p>
                    <p>2. Saya telah mendapat informasi tentang "Hak dan Kewajiban Pasien" di Rumah Sakit Tk. IV 03.07.04 Guntur sebagai berikut:</p>

                    <p class="font-semibold mt-3">A. Hak Pasien:</p>
                    <ol class="list-decimal list-inside space-y-1 ml-4 text-sm">
                        <li>Mendapatkan informasi mengenai kesehatan dirinya.</li>
                        <li>Mendapatkan penjelasan yang memadai mengenai pelayanan kesehatan yang diterima.</li>
                        <li>Mendapatkan pelayanan kesehatan sesuai dengan kebutuhan medis, standar profesi dan pelayanan yang bermutu.</li>
                        <li>Menolak atau menyetujui tindakan medis kecuali untuk tindakan medis yang diperlukan dalam rangka pencegahan penyakit menular dan penanggulangan kejadian luar biasa (KLB) dan wabah.</li>
                        <li>Mendapatkan akses terhadap informasi yang terdapat di dalam rekam medis.</li>
                        <li>Meminta pendapat tenaga medis atau tenaga kesehatan lain.</li>
                        <li>Mendapatkan hak lain sesuai dengan ketentuan peraturan perundang-undangan.</li>
                    </ol>

                    <p class="font-semibold mt-3">B. Kewajiban Pasien:</p>
                    <ol class="list-decimal list-inside space-y-1 ml-4 text-sm">
                        <li>Memberikan informasi yang lengkap dan jujur tentang masalah kesehatannya.</li>
                        <li>Mematuhi nasihat dan petunjuk tenaga medis dan tenaga kesehatan.</li>
                        <li>Mematuhi ketentuan yang berlaku pada fasilitas pelayanan kesehatan.</li>
                        <li>Memberikan imbalan jasa atas pelayanan yang diterima.</li>
                    </ol>
                </div>

                <label class="inline-flex items-center">
                    <input type="hidden" name="acknowledged_rights" value="0">
                    <input type="checkbox" name="acknowledged_rights" x-model="form.acknowledged_rights" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">Saya telah memahami dan menyetujui Hak dan Kewajiban Pasien</span>
                </label>
            </div>
        </div>

        <!-- VI. Informasi Rawat Inap -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.inpatient = !sections.inpatient" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">VI. Informasi Rawat Inap</h3>
                <svg :class="sections.inpatient ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.inpatient" x-collapse class="p-6">
                <div class="prose prose-sm text-gray-700 mb-4 space-y-2">
                    <p>1. Saya tidak diperkenankan untuk membawa barang-barang berharga ke ruang rawat inap, jika ada anggota keluarga atau teman harus diminta untuk membawa pulang uang, perhiasan dan barang-barang berharga lainnya.</p>
                    <p>2. Bila tidak ada anggota keluarga, Rumah Sakit menyediakan tempat penitipan barang milik pasien ditempat resmi yang disediakan.</p>
                    <p>3. Saya telah menerima informasi tentang peraturan yang berlaku di Rumah Sakit Tk. IV 03.07.04 Guntur dan saya beserta keluarga bersedia untuk mematuhinya, termasuk akan mematuhi jam berkunjung pasien sesuai dengan peraturan Rumah Sakit.</p>
                    <p>4. Anggota keluarga saya yang menunggu saya, bersedia untuk selalu memakai tanda pengenal khusus yang diberikan oleh Rumah Sakit.</p>
                    <p>5. Demi keamanan seluruh pasien, setiap keluarga dan siapapun yang akan mengunjungi saya di luar jam berkunjung bersedia untuk diminta/diperiksa identitasnya dan memakai kartu pengenal/identitas yang diberikan oleh Rumah Sakit.</p>
                </div>
            </div>
        </div>

        <!-- VII. Privasi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.privacy = !sections.privacy" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">VII. Privasi</h3>
                <svg :class="sections.privacy ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.privacy" x-collapse class="p-6">
                <div class="prose prose-sm text-gray-700 mb-4 space-y-2">
                    <p>1. Pasien ditunggu oleh 1 orang anggota keluarga, apabila dibutuhkan lebih dari 1 penunggu harus ada persetujuan dari petugas ruangan.</p>
                    <p>2. Saya:</p>
                </div>
                <div class="flex items-center gap-4 mb-3">
                    <label class="inline-flex items-center">
                        <input type="radio" name="allow_visitor_access" value="yes" x-model="form.allow_visitor_access" class="border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 font-medium">Mengijinkan</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="radio" name="allow_visitor_access" value="no" x-model="form.allow_visitor_access" class="border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700 font-medium">Tidak Mengijinkan</span>
                    </label>
                </div>
                <p class="text-sm text-gray-600 mb-3">Rumah Sakit Tk. IV 03.07.04 Guntur memberi akses bagi keluarga dan handai taulan serta orang-orang yang akan menengok saya.</p>
                <div x-show="form.allow_visitor_access === 'no'" class="mt-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama yang tidak diijinkan mengunjungi:</label>
                    <textarea name="restricted_visitor_names" x-model="form.restricted_visitor_names" rows="2" placeholder="Sebutkan nama..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"></textarea>
                </div>
            </div>
        </div>

        <!-- VIII. Informasi Biaya -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.cost = !sections.cost" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">VIII. Informasi Biaya</h3>
                <svg :class="sections.cost ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.cost" x-collapse class="p-6">
                <p class="text-sm text-gray-700 mb-4">Saya memahami tentang informasi biaya pengobatan atau biaya tindakan yang dijelaskan oleh petugas Rumah Sakit Tk. IV 03.07.04 Guntur.</p>
                <label class="inline-flex items-center">
                    <input type="hidden" name="consent_cost_info" value="0">
                    <input type="checkbox" name="consent_cost_info" x-model="form.consent_cost_info" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                    <span class="ml-2 text-sm font-medium text-gray-700">Saya memahami dan menyetujui informasi biaya</span>
                </label>
            </div>
        </div>

        <!-- IX. Tanda Tangan -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
            <button type="button" @click="sections.signature = !sections.signature" class="w-full px-6 py-4 flex items-center justify-between bg-gray-50 hover:bg-gray-100 transition">
                <h3 class="text-base font-semibold text-gray-800">IX. Tanda Tangan</h3>
                <svg :class="sections.signature ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="sections.signature" x-collapse class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                        <input type="date" x-model="form.tanggal_ttd" name="tanggal_ttd" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam</label>
                        <input type="time" x-model="form.jam_ttd" name="jam_ttd" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tanda Tangan Pasien/Wali -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanda Tangan Pasien / Wali</label>
                        @php
                            $patientSignatory = $consentForm->signatories->where('role', 'patient_representative')->first();
                            $hasPatientSig = $patientSignatory && $patientSignatory->signature;
                        @endphp
                        <div x-show="!replacePatientSig" class="border-2 border-gray-300 rounded-lg bg-white relative" style="height: 200px;">
                            @if($hasPatientSig)
                                <img src="{{ asset('storage/' . $patientSignatory->signature->image_path) }}" alt="Tanda Tangan Pasien" class="w-full h-full object-contain rounded-lg p-2">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-400 text-sm">Belum ada tanda tangan</div>
                            @endif
                        </div>
                        <div x-show="replacePatientSig" class="border-2 border-gray-300 rounded-lg bg-white relative" style="height: 200px;">
                            <canvas id="signaturePadPatientEdit" class="w-full h-full rounded-lg"></canvas>
                        </div>
                        <div class="flex gap-2 mt-2">
                            @if($hasPatientSig)
                                <button type="button" @click="replacePatientSig = !replacePatientSig; $nextTick(() => { if(replacePatientSig) initSingleSignaturePad('patient') })" x-text="replacePatientSig ? 'Batal Ganti' : 'Ganti Tanda Tangan'" class="px-3 py-1.5 text-xs bg-yellow-100 text-yellow-700 rounded-md hover:bg-yellow-200 transition"></button>
                            @else
                                <button type="button" @click="replacePatientSig = true; $nextTick(() => { initSingleSignaturePad('patient') })" class="px-3 py-1.5 text-xs bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition">
                                    Buat Tanda Tangan
                                </button>
                            @endif
                            <div x-show="replacePatientSig" class="flex gap-2">
                                <button type="button" @click="clearSignature('patient')" class="px-3 py-1.5 text-xs bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                                <button type="button" @click="undoSignature('patient')" class="px-3 py-1.5 text-xs bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                    Undo
                                </button>
                                @if(!$hasPatientSig)
                                <button type="button" @click="replacePatientSig = false" class="px-3 py-1.5 text-xs bg-red-100 text-red-700 rounded-md hover:bg-red-200 transition">
                                    Batal
                                </button>
                                @endif
                            </div>
                        </div>
                        <input type="hidden" name="signature_patient" x-ref="signaturePatientInput">
                        @if($hasPatientSig)
                            <p x-show="!replacePatientSig" class="text-xs text-green-600 mt-1 font-medium">✓ Tanda tangan tersedia. Klik "Ganti" jika ingin mengubah.</p>
                        @endif
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pasien / Wali <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_jelas_pasien" x-model="form.nama_jelas_pasien" required placeholder="Nama jelas" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                    </div>

                    <!-- Tanda Tangan Petugas RS -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanda Tangan Petugas RS</label>
                        @php
                            $staffSignatory = $consentForm->signatories->where('role', 'hospital_staff')->first();
                            $hasStaffSig = $staffSignatory && $staffSignatory->signature;
                        @endphp
                        <div x-show="!replaceStaffSig" class="border-2 border-gray-300 rounded-lg bg-white relative" style="height: 200px;">
                            @if($hasStaffSig)
                                <img src="{{ asset('storage/' . $staffSignatory->signature->image_path) }}" alt="Tanda Tangan Petugas" class="w-full h-full object-contain rounded-lg p-2">
                            @else
                                <div class="flex items-center justify-center h-full text-gray-400 text-sm">Belum ada tanda tangan</div>
                            @endif
                        </div>
                        <div x-show="replaceStaffSig" class="border-2 border-gray-300 rounded-lg bg-white relative" style="height: 200px;">
                            <canvas id="signaturePadStaffEdit" class="w-full h-full rounded-lg"></canvas>
                        </div>
                        <div class="flex gap-2 mt-2">
                            @if($hasStaffSig)
                                <button type="button" @click="replaceStaffSig = !replaceStaffSig; $nextTick(() => { if(replaceStaffSig) initSingleSignaturePad('staff') })" x-text="replaceStaffSig ? 'Batal Ganti' : 'Ganti Tanda Tangan'" class="px-3 py-1.5 text-xs bg-yellow-100 text-yellow-700 rounded-md hover:bg-yellow-200 transition"></button>
                            @else
                                <button type="button" @click="replaceStaffSig = true; $nextTick(() => { initSingleSignaturePad('staff') })" class="px-3 py-1.5 text-xs bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition">
                                    Buat Tanda Tangan
                                </button>
                            @endif
                            <div x-show="replaceStaffSig" class="flex gap-2">
                                <button type="button" @click="clearSignature('staff')" class="px-3 py-1.5 text-xs bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Hapus
                                </button>
                                <button type="button" @click="undoSignature('staff')" class="px-3 py-1.5 text-xs bg-blue-100 text-blue-700 rounded-md hover:bg-blue-200 transition">
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                    Undo
                                </button>
                                @if(!$hasStaffSig)
                                <button type="button" @click="replaceStaffSig = false" class="px-3 py-1.5 text-xs bg-red-100 text-red-700 rounded-md hover:bg-red-200 transition">
                                    Batal
                                </button>
                                @endif
                            </div>
                        </div>
                        <input type="hidden" name="signature_staff" x-ref="signatureStaffInput">
                        @if($hasStaffSig)
                            <p x-show="!replaceStaffSig" class="text-xs text-green-600 mt-1 font-medium">✓ Tanda tangan tersedia. Klik "Ganti" jika ingin mengubah.</p>
                        @endif
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Petugas RS <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_jelas_petugas" x-model="form.nama_jelas_petugas" required placeholder="Nama jelas" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('dashboard.consent-forms.show', $consentForm) }}" class="px-5 py-2.5 text-gray-600 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="px-8 py-3 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                Simpan Perubahan
            </button>
        </div>

        <!-- Confirmation Modal -->
        <div x-show="showConfirm" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" @keydown.escape.window="showConfirm = false">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 p-6" @click.outside="showConfirm = false">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800">Konfirmasi Perubahan</h3>
                </div>
                <p class="text-sm text-gray-600 mb-6">Apakah Anda yakin data yang diubah sudah benar?</p>
                <div class="flex justify-end gap-3">
                    <button type="button" @click="showConfirm = false" class="px-4 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Batal</button>
                    <button type="button" @click="confirmSubmit()" class="px-6 py-2 text-sm bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
function consentFormEdit() {
    return {
        sections: {
            identity: true,
            signatory: true,
            treatment: true,
            info: true,
            rights: true,
            inpatient: true,
            privacy: true,
            cost: true,
            signature: true,
        },
        sameAsPatient: false,
        showConfirm: false,
        replacePatientSig: false,
        replaceStaffSig: false,
        @php
            $representative = $consentForm->signatories->where('role', 'patient_representative')->first();
            $staffSignatory = $consentForm->signatories->where('role', 'hospital_staff')->first();
            $firstSignatory = $consentForm->signatories->first();

            $patientTglLahir = $consentForm->patient->tanggal_lahir ? $consentForm->patient->tanggal_lahir->format('Y-m-d') : '';
            $repTglLahir = ($representative && $representative->tanggal_lahir) ? $representative->tanggal_lahir->format('Y-m-d') : '';
            $repNama = $representative ? $representative->nama : $consentForm->patient->nama;
            $repAlamat = $representative ? ($representative->alamat ?? '') : '';
            $repTelp = $representative ? ($representative->no_telepon ?? '') : '';
            $repHubungan = $representative ? ($representative->hubungan_dengan_pasien ?? '') : '';
            $repNamaJelas = $representative ? ($representative->nama ?? '') : '';
            $staffNama = $staffSignatory ? ($staffSignatory->nama ?? '') : Auth::user()->name;

            $tanggalTtd = $firstSignatory && $firstSignatory->tanggal_ttd ? \Illuminate\Support\Carbon::parse($firstSignatory->tanggal_ttd)->format('Y-m-d') : now('Asia/Jakarta')->format('Y-m-d');
            $jamTtd = $firstSignatory && $firstSignatory->jam_ttd ? $firstSignatory->jam_ttd : now('Asia/Jakarta')->format('H:i');
            $allowVisitor = $consentForm->allow_visitor_access ? 'yes' : 'no';
            $familyMembers = $consentForm->familyMembers->map(function($m) { return ['nama' => $m->nama, 'hubungan' => $m->hubungan]; })->values()->toArray();
            if (empty($familyMembers)) {
                $familyMembers = [['nama' => '', 'hubungan' => '']];
            }
        @endphp
        form: {
            nama_pasien: @json(old('nama_pasien', $consentForm->patient->nama)),
            tanggal_lahir: @json(old('tanggal_lahir', $patientTglLahir)),
            nomor_rekam_medis: @json(old('nomor_rekam_medis', $consentForm->patient->nomor_rekam_medis)),
            nik: @json(old('nik', $consentForm->patient->nik)),
            alamat_pasien: @json(old('alamat_pasien', $consentForm->patient->alamat)),
            no_telepon_pasien: @json(old('no_telepon_pasien', $consentForm->patient->no_telepon)),
            nama_penandatangan: @json(old('nama_penandatangan', $repNama)),
            tanggal_lahir_penandatangan: @json(old('tanggal_lahir_penandatangan', $repTglLahir)),
            alamat_penandatangan: @json(old('alamat_penandatangan', $repAlamat)),
            no_telepon_penandatangan: @json(old('no_telepon_penandatangan', $repTelp)),
            hubungan_dengan_pasien: @json(old('hubungan_dengan_pasien', $repHubungan)),
            consent_treatment: @json(old('consent_treatment', $consentForm->consent_treatment)),
            consent_info_release: @json(old('consent_info_release', $consentForm->consent_info_release)),
            acknowledged_rights: @json(old('acknowledged_rights', $consentForm->acknowledged_rights)),
            consent_cost_info: @json(old('consent_cost_info', $consentForm->consent_cost_info)),
            allow_visitor_access: @json(old('allow_visitor_access', $allowVisitor)),
            restricted_visitor_names: @json(old('restricted_visitor_names', $consentForm->restricted_visitor_names)),
            tanggal_ttd: @json(old('tanggal_ttd', $tanggalTtd)),
            jam_ttd: @json(old('jam_ttd', $jamTtd)),
            nama_jelas_pasien: @json(old('nama_jelas_pasien', $repNamaJelas)),
            nama_jelas_petugas: @json(old('nama_jelas_petugas', $staffNama)),
        },
        familyMembers: @json(old('family_members', $familyMembers)),
        signaturePadPatient: null,
        signaturePadStaff: null,

        init() {
            // Signature pads are initialized lazily when user clicks "Ganti Tanda Tangan"
        },

        initSingleSignaturePad(type) {
            // Use setTimeout to ensure canvas is visible and has dimensions
            setTimeout(() => {
                if (type === 'patient') {
                    const canvas = document.getElementById('signaturePadPatientEdit');
                    if (canvas) {
                        this.resizeCanvas(canvas);
                        this.signaturePadPatient = new SignaturePad(canvas, {
                            backgroundColor: 'rgb(255, 255, 255)',
                            penColor: 'rgb(0, 0, 0)',
                        });
                    }
                } else if (type === 'staff') {
                    const canvas = document.getElementById('signaturePadStaffEdit');
                    if (canvas) {
                        this.resizeCanvas(canvas);
                        this.signaturePadStaff = new SignaturePad(canvas, {
                            backgroundColor: 'rgb(255, 255, 255)',
                            penColor: 'rgb(0, 0, 0)',
                        });
                    }
                }
            }, 100);
        },

        initSignaturePads() {
            this.initSingleSignaturePad('patient');
            this.initSingleSignaturePad('staff');
        },

        resizeCanvas(canvas) {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            const rect = canvas.parentElement.getBoundingClientRect();
            canvas.width = rect.width * ratio;
            canvas.height = rect.height * ratio;
            canvas.getContext('2d').scale(ratio, ratio);
            canvas.style.width = rect.width + 'px';
            canvas.style.height = rect.height + 'px';
        },

        clearSignature(type) {
            if (type === 'patient' && this.signaturePadPatient) {
                this.signaturePadPatient.clear();
            } else if (type === 'staff' && this.signaturePadStaff) {
                this.signaturePadStaff.clear();
            }
        },

        undoSignature(type) {
            if (type === 'patient' && this.signaturePadPatient) {
                const data = this.signaturePadPatient.toData();
                if (data.length > 0) {
                    data.pop();
                    this.signaturePadPatient.fromData(data);
                }
            } else if (type === 'staff' && this.signaturePadStaff) {
                const data = this.signaturePadStaff.toData();
                if (data.length > 0) {
                    data.pop();
                    this.signaturePadStaff.fromData(data);
                }
            }
        },

        fillSignatory() {
            if (this.sameAsPatient) {
                this.form.nama_penandatangan = this.form.nama_pasien;
                this.form.tanggal_lahir_penandatangan = this.form.tanggal_lahir;
                this.form.alamat_penandatangan = this.form.alamat_pasien;
                this.form.no_telepon_penandatangan = this.form.no_telepon_pasien;
                this.form.hubungan_dengan_pasien = 'Diri Sendiri';
            }
        },

        addFamilyMember() {
            if (this.familyMembers.length < 3) {
                this.familyMembers.push({ nama: '', hubungan: '' });
            }
        },

        removeFamilyMember(index) {
            this.familyMembers.splice(index, 1);
        },

        submitForm() {
            this.showConfirm = true;
        },

        confirmSubmit() {
            this.showConfirm = false;

            // Set signature data if drawn
            if (this.signaturePadPatient && !this.signaturePadPatient.isEmpty()) {
                this.$refs.signaturePatientInput.value = this.signaturePadPatient.toDataURL('image/png');
            }
            if (this.signaturePadStaff && !this.signaturePadStaff.isEmpty()) {
                this.$refs.signatureStaffInput.value = this.signaturePadStaff.toDataURL('image/png');
            }

            // Submit the form
            document.getElementById('consentEditForm').submit();
        }
    }
}
</script>
@endsection