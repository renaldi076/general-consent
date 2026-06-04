<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Arial, Arial MT', sans-serif; font-size: 10px; line-height: 1.5; color: #000; margin: 30px 40px; }
        .header { text-align: center; margin: 40px 0 15px; }
        .header i {text-align: left; font-size: 15px}

        .header p { margin: 0; }
        .header .unit { font-size: 10px; }
        .unit-left { position: absolute; left: 40px; top: 30px; text-align: left; font-size: 10px; font-family: 'Arial MT', Arial, sans-serif; }
        .unit-left-line { font-size: 10px; margin-bottom: 2px; font-family: 'Arial MT', Arial, sans-serif; }
        .rs-left { font-size: 10px; text-transform: uppercase; display: inline-block; padding-bottom: 2px; border-bottom: 1px solid #000; font-family: 'Arial MT', Arial, sans-serif; }
        .header .rs { font-size: 12px; font-weight: bold; }
        .header .title { font-size: 12px; font-weight: bold; text-decoration: underline; margin-top: 18px; }
        .header .title em { font-style: italic; }
        .section-title { font-weight: bold; margin-top: 12px; margin-bottom: 5px; }
        .field-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .field-table td { padding: 2px 5px; vertical-align: top; }
        .field-label { width: 160px; }
        .field-value { border-bottom: 1px dotted #000; }
        .consent-item { margin-left: 15px; margin-bottom: 3px; text-align: justify; }
        .sub-item { margin-left: 30px; margin-bottom: 2px; }
        .signature-table { width: 100%; margin-top: 20px; }
        .signature-table td { width: 50%; text-align: center; vertical-align: top; padding: 5px 10px; }
        .signature-img { max-width: 150px; max-height: 70px; margin: 5px auto; display: block; }
        .footer { position: fixed; bottom: 15px; right: 40px; font-size: 9px; }
        .page-break { page-break-before: always; }
        ol { margin: 0; padding-left: 20px; }
        ol li { margin-bottom: 2px; }
    </style>
</head>
<body>
    <div class="footer">RM-064/ RSG</div>

    <!-- HEADER -->
    <div class="unit-left">
        <div class="unit-left-line">DETASEMEN KESEHATAN WILAYAH 03.04.02</div>
        <div class="rs-left">RUMAH SAKIT TINGKAT IV 03.07.04 GUNTUR</div>
    </div>
    <div class="header">
        <p class="title">PERSETUJUAN UMUM/ <em>GENERAL CONSENT</em></p>
    </div>

    <!-- IDENTITAS PASIEN -->
    <p class="section-title">IDENTITAS PASIEN</p>
    <table class="field-table">
        <tr><td class="field-label">Nama Pasien</td><td>: <span class="field-value">{{ $consentForm->patient->nama }}</span></td></tr>
        <tr><td class="field-label">Tanggal Lahir/ Umur</td><td>: <span class="field-value">{{ $consentForm->patient->tanggal_lahir->format('d/m/Y') }} / {{ $consentForm->patient->age }} tahun</span></td></tr>
        <tr><td class="field-label">Nomor Rekam Medis</td><td>: <span class="field-value">{{ $consentForm->patient->nomor_rekam_medis }}</span></td></tr>
        <tr><td class="field-label">NIK</td><td>: <span class="field-value">{{ $consentForm->patient->nik }}</span></td></tr>
        <tr><td class="field-label">Alamat</td><td>: <span class="field-value">{{ $consentForm->patient->alamat }}</span></td></tr>
        <tr><td class="field-label">No. Telepon</td><td>: <span class="field-value">{{ $consentForm->patient->no_telepon }}</span></td></tr>
    </table>

    <!-- PENANDA TANGAN -->
    <p style="margin-top:10px; margin-bottom:5px;"><strong>PASIEN DAN/ATAU WALI HUKUM HARUS MEMBACA, MEMAHAMI DAN MENGISI INFORMASI BERIKUT :</strong></p>
    <p>Yang bertanda tangan di bawah ini :</p>

    @php $signatory = $consentForm->signatories->firstWhere('hubungan_dengan_pasien', '!=', null) ?? $consentForm->signatories->first(); @endphp
    <table class="field-table">
        <tr><td class="field-label">Nama</td><td>: <span class="field-value">{{ $signatory->nama ?? '......' }}</span></td></tr>
        <tr><td class="field-label">Tanggal lahir/Usia</td><td>: <span class="field-value">{{ $signatory && $signatory->tanggal_lahir ? $signatory->tanggal_lahir->format('d/m/Y') : '......' }}</span></td></tr>
        <tr><td class="field-label">Alamat</td><td>: <span class="field-value">{{ $signatory->alamat ?? '......' }}</span></td></tr>
        <tr><td class="field-label">No. Telepon</td><td>: <span class="field-value">{{ $signatory->no_telepon ?? '......' }}</span></td></tr>
        <tr><td class="field-label">Hubungan dengan pasien</td><td>: <span class="field-value">{{ $signatory->hubungan_dengan_pasien ?? '......' }}</span></td></tr>
    </table>

    <p>Selaku Pasien/Wali dengan ini menyatakan persetujuan berikut :</p>

    <!-- SECTION I -->
    <p class="section-title">I. PERSETUJUAN UNTUK PERAWATAN DAN PENGOBATAN</p>
    <div class="consent-item">1. Saya menyetujui untuk perawatan dan pengobatan di Rumah Sakit Tk.IV 03.07.04 Guntur sebagai pasien rawat jalan atau rawat inap tergantung kepada kebutuhan medis.</div>
    <div class="consent-item">2. Pengobatan dapat meliputi pemeriksaan radiologi, tes darah, perawatan rutin dan prosedur seperti cairan infus atau suntikan dan evaluasi (contohnya wawancara dan pemeriksaan fisik)</div>
    <div class="consent-item">3. Persetujuan yang saya berikan tidak termasuk untuk prosedur/ tindakan invasif (misalnya operasi) atau tindakan yang mempunyai resiko tinggi.</div>
    <div class="consent-item">4. Jika saya memutuskan untuk menghentikan perawatan medis untuk diri saya sendiri (pasien), maka saya memahami dan menyadari bahwa Rumah Sakit Tk.IV 03.07.04 Guntur atau dokter tidak bertanggung jawab atas hasil yang merugikan saya.</div>

    <!-- SECTION II -->
    <p class="section-title">II. PERSETUJUAN PELEPASAN INFORMASI</p>
    <div class="consent-item">1. Saya memahami informasi yang ada di dalam diri saya, termasuk diagnosis, hasil laboratorium dan hasil tes diagnostik yang akan digunakan untuk perawatan medis akan dijamin kerahasiaannya oleh Rumah Sakit Tk. IV 03.07.04 Guntur.</div>
    <div class="consent-item">2. Saya memberi wewenang kepada Rumah Sakit Tk. IV 03.07.04 Guntur untuk memberikan informasi tentang diagnosis, hasil pelayanan dan pengobatan bila diperlukan untuk memproses klaim asuransi/ perusahaan dan atau lembaga pemerintah serta untuk proses hukum.</div>
    <div class="consent-item">3. Saya memberi wewenang kepada Rumah Sakit Tk. IV 03.07.04 Guntur untuk memberikan informasi tentang diagnosis, hasil pelayanan dan pengobatan kepada anggota keluarga saya yaitu :</div>
    @foreach($consentForm->familyMembers as $i => $member)
        <div class="sub-item">{{ chr(97 + $i) }}. {{ $member->nama }} &nbsp;&nbsp; hubungan dengan pasien {{ $member->hubungan }}</div>
    @endforeach
    @for($i = $consentForm->familyMembers->count(); $i < 3; $i++)
        <div class="sub-item">{{ chr(97 + $i) }}. …………………………………… hubungan dengan pasien ………………………….</div>
    @endfor

    <!-- SECTION III -->
    <div class="page-break"></div>
    <p class="section-title">III. HAK DAN KEWAJIBAN</p>
    <div class="consent-item">1. Saya memiliki hak untuk mengambil bagian dalam keputusan mengenai penyakit saya/ pasien dan dalam hal perawatan medis serta rencana pengobatan</div>
    <div class="consent-item">2. Saya telah mendapat informasi tentang "Hak dan Kewajiban Pasien" di Rumah Sakit Tk. IV 03.07.04 Guntur sebagai berikut :</div>

    <div style="margin-left: 20px;">
        <p><strong>A. Hak Pasien :</strong></p>
        <ol>
            <li>Mendapatkan informasi mengenai Kesehatan dirinya.</li>
            <li>Mendapatkan penjelasan yang memadai mengenai pelayanan Kesehatan yang diterima.</li>
            <li>Mendapatkan pelayanan Kesehatan sesuai dengan kebutuhan medis, standar profesi dan pelayanan yang bermutu.</li>
            <li>Menolak atau menyetujui Tindakan medis kecuali untuk Tindakan medis yang diperlukan dalam rangka pencegahan penyakit menular dan penanggulangan kejadian luar biasa (KLB) dan wabah.</li>
            <li>Mendapatkan akses terhadap informasi yang terdapat di dalam rekam medis.</li>
            <li>Meminta pendapat tenaga medis atau tenaga Kesehatan lain.</li>
            <li>Mendapatkan hak lain sesuai dengan ketentuan peraturan perundang-undangan.</li>
        </ol>

        <p><strong>B. Kewajiban Pasien :</strong></p>
        <ol>
            <li>Memberikan informasi yang lengkap dan jujur tentang masalah kesehatannya.</li>
            <li>Mematuhi nasihat dan petunjuk tenaga medis dan tenaga Kesehatan.</li>
            <li>Mematuhi ketentuan yang berlaku pada fasilitas pelayanan Kesehatan.</li>
            <li>Memberikan imbalan jasa atas pelayanan yang diterima.</li>
        </ol>
    </div>

    <div class="consent-item" style="margin-top:5px;">Informasi tentang Hak dan Tanggung Jawab juga terpampang di banner dan leaflet yang disediakan oleh pihak Rumah Sakit</div>
    <div class="consent-item">3. Saya memahami bahwa Rumah Sakit Tk. IV 03.07.04 Guntur tidak bertanggung jawab atas kehilangan barang-barang pribadi dan barang berharga yang dibawa ke Rumah Sakit.</div>

    <!-- SECTION IV -->
    <p class="section-title">IV. INFORMASI RAWAT INAP</p>
    <div class="consent-item">1. Saya tidak diperkenankan untuk membawa barang-barang berharga ke ruang rawat inap, jika ada anggota keluarga atau teman harus diminta untuk membawa pulang uang, perhiasan dan barang-barang berharga lainnya.</div>
    <div class="consent-item">2. Bila tidak ada anggota keluarga, Rumah Sakit menyediakan tempat penitipan barang milik pasien ditempat resmi yang disediakan. Barang yang biasa dititipkan berupa uang dan dokumen yang berkaitan dengan perawatan pasien (seperti KTP, SIM dan Kartu Asuransi)</div>
    <div class="consent-item">3. Saya telah menerima informasi tentang peraturan yang berlaku di Rumah Sakit Tk. IV 03.07.04 Guntur dan saya beserta keluarga bersedia untuk mematuhinya, termasuk akan mematuhi jam berkunjung pasien sesuai dengan peraturan Rumah Sakit.</div>
    <div class="consent-item">4. Anggota keluarga saya yang menunggu saya, bersedia untuk selalu memakai tanda pengenal khusus yang diberikan oleh Rumah Sakit.</div>
    <div class="consent-item">5. Demi keamanan seluruh pasien, setiap keluarga dan siapapun yang akan mengunjungi saya di luar jam berkunjung bersedia untuk diminta/ diperiksa identitasnya dan memakai kartu pengenal/identitas yang diberikan oleh Rumah Sakit.</div>

    <!-- SECTION V -->
    <p class="section-title">V. PRIVASI</p>
    <div class="consent-item">1. Pasien ditunggu oleh 1 orang anggota keluarga, apabila dibutuhkan lebih dari 1 penunggu harus ada persetujuan dari petugas ruangan.</div>
    <div class="consent-item">2. Saya <strong>{{ $consentForm->allow_visitor_access ? 'mengijinkan' : 'tidak mengijinkan' }}</strong> Rumah Sakit Tk. IV 03.07.04 Guntur memberi akses bagi keluarga dan handai taulan serta orang–orang yang akan menengok saya.</div>
    @if(!$consentForm->allow_visitor_access && $consentForm->restricted_visitor_names)
    <div class="consent-item">(Nama yang tidak diijinkan: {{ $consentForm->restricted_visitor_names }})</div>
    @endif

    <!-- SECTION VI -->
    <p class="section-title">VI. INFORMASI BIAYA</p>
    <div class="consent-item">Saya memahami tentang informasi biaya pengobatan atau biaya tindakan yang dijelaskan oleh petugas Rumah Sakit Tk. IV 03.07.04 Guntur.</div>

    <div class="page-break"></div>
    <!-- SECTION VII - TANDA TANGAN -->
    <p class="section-title">VII. TANDA TANGAN</p>
    <p style="margin-left:15px;">Dengan Tanda tangan dibawah ini, saya menyatakan bahwa saya telah membaca dan memahami setiap item pada Persetujuan Umum/ General Consent.</p>

    <table class="field-table" style="margin-left:15px; margin-top:8px;">
        <tr>
            <td style="width:50%;">Tanggal : {{ $consentForm->signed_at->format('d/m/Y') }}</td>
            <td>Jam : {{ $consentForm->signed_at->format('H:i') }}</td>
        </tr>
    </table>

    @php
        $patSig = $consentForm->signatories->firstWhere('hubungan_dengan_pasien', '!=', null) ?? $consentForm->signatories->first();
        $staffSig = $consentForm->signatories->firstWhere('hubungan_dengan_pasien', null);
        $patSigData = '';
        $staffSigData = '';
        if ($patSig && $patSig->signature && \Illuminate\Support\Facades\Storage::disk('local')->exists($patSig->signature->image_path)) {
            $patSigData = 'data:image/png;base64,' . base64_encode(\Illuminate\Support\Facades\Storage::disk('local')->get($patSig->signature->image_path));
        }
        if ($staffSig && $staffSig->signature && \Illuminate\Support\Facades\Storage::disk('local')->exists($staffSig->signature->image_path)) {
            $staffSigData = 'data:image/png;base64,' . base64_encode(\Illuminate\Support\Facades\Storage::disk('local')->get($staffSig->signature->image_path));
        }
    @endphp

    <table class="signature-table">
        <tr>
            <td>Pasien/ wali (bila usia pasien < 18 tahun dan belum menikah)</td>
            <td>Petugas RS</td>
        </tr>
        <tr>
            <td style="height: 80px;">
                @if($patSigData)
                    <img src="{{ $patSigData }}" class="signature-img">
                @endif
            </td>
            <td style="height: 80px;">
                @if($staffSigData)
                    <img src="{{ $staffSigData }}" class="signature-img">
                @endif
            </td>
        </tr>
        <tr>
            <td>({{ $patSig->nama ?? '………………………………….' }})</td>
            <td>({{ $staffSig->nama ?? '………………………………….' }})</td>
        </tr>
    </table>

    <p style="margin-top: 10px; font-size: 8px; font-style: italic;">*Coret yang tidak perlu</p>
</body>
</html>
