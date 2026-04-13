<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Mengajar Guru</title>
    <style>
        @page { margin: 0.5cm; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 9px; line-height: 1.3; }
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        
        /* Kop Surat */
        .kop { width: 100%; border-bottom: 2px solid #000; padding-bottom: 5px; margin-bottom: 10px; }
        .kop table { width: 100%; }
        .logo { width: 60px; }
        .logo img { max-width: 60px; height: auto; }
        .sekolah-info h1 { font-size: 14px; margin: 0; text-transform: uppercase; }
        .sekolah-info p { margin: 0; font-size: 9px; }

        .title { font-size: 12px; font-weight: bold; margin: 10px 0; text-decoration: underline; }

        /* Detail Info */
        .detail-info { width: 100%; margin-bottom: 10px; }
        .detail-info td { padding: 1px 0; font-size: 10px; }

        /* Table */
        table.main-table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        table.main-table th, table.main-table td { border: 1px solid #000; padding: 4px; }
        table.main-table th { background-color: #f0f0f0; text-transform: uppercase; }

        .catatan-box { border: 1px solid #000; margin-top: 15px; padding: 10px; min-height: 80px; width: 100%; }
        
        /* Signature */
        .signature-row { margin-top: 20px; width: 100%; }
        .signature-box { width: 250px; float: right; text-align: center; }
        .signature-img { height: 50px; margin: 5px 0; }
    </style>
</head>
<body>

    <div class="kop">
        <table>
            <tr>
                <td class="logo">
                    @if(isset($appSettings['logo']) && file_exists(public_path($appSettings['logo'])))
                        <img src="{{ public_path($appSettings['logo']) }}">
                    @endif
                </td>
                <td class="sekolah-info text-center">
                    <h1>{{ $appSettings['site_name'] ?? 'E-JURNAL GURU' }}</h1>
                    <p>{{ $appSettings['school_address'] ?? '-' }}</p>
                    <p>Telp: {{ $appSettings['school_phone'] ?? '-' }} | Email: {{ $appSettings['school_email'] ?? '-' }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="text-center title">JURNAL MENGAJAR GURU</div>

    <table class="detail-info">
        @php $first = $jurnals->first(); @endphp
        <tr>
            <td width="150">Mata Pelajaran</td>
            <td width="10">:</td>
            <td>{{ $first->schedule->subject->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>:</td>
            <td>{{ $first->schedule->classroom->name ?? '-' }}</td>
        </tr>
        <tr>
            <td>Semester</td>
            <td>:</td>
            <td>{{ $first->schedule->academicYear->semester ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tahun Pelajaran</td>
            <td>:</td>
            <td>{{ $first->schedule->academicYear->name ?? '-' }}</td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th rowspan="2" width="60">Hari, Tanggal</th>
                <th rowspan="2">Tema</th>
                <th rowspan="2">Sub Tema</th>
                <th rowspan="2" width="40">Pertemuan ke</th>
                <th rowspan="2" width="100">Materi Pokok</th>
                <th rowspan="2">Kegiatan Pembelajaran</th>
                <th rowspan="2">Penilaian Pembelajaran</th>
                <th colspan="3" width="60">Kehadiran Peserta Didik</th>
            </tr>
            <tr>
                <th width="20">S</th>
                <th width="20">I</th>
                <th width="20">A</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurnals as $jurnal)
                <tr>
                    <td class="text-center">{{ \Carbon\Carbon::parse($jurnal->date)->translatedFormat('l, d/m/Y') }}</td>
                    <td>{{ $jurnal->theme }}</td>
                    <td>{{ $jurnal->sub_theme }}</td>
                    <td class="text-center">{{ $jurnal->meeting_number }}</td>
                    <td>{{ $jurnal->main_material }}</td>
                    <td>{{ $jurnal->learning_activity }}</td>
                    <td>{{ $jurnal->learning_assessment }}</td>
                    <td class="text-center">{{ $jurnal->student_sick }}</td>
                    <td class="text-center">{{ $jurnal->student_permit }}</td>
                    <td class="text-center">{{ $jurnal->student_alpha }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="catatan-box">
        <div class="font-bold">Catatan :</div>
        <p>{{ $jurnals->last()->notes ?? '' }}</p>
    </div>

    <div class="signature-row">
        <div class="signature-box" style="float: left;">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            @if(isset($appSettings['headmaster_signature']) && file_exists(public_path($appSettings['headmaster_signature'])))
                <img src="{{ public_path($appSettings['headmaster_signature']) }}" class="signature-img">
            @else
                <div style="height: 50px;"></div>
            @endif
            <p class="font-bold"><u>{{ $appSettings['headmaster_name'] ?? '..........................' }}</u></p>
            <p>NIP. {{ $appSettings['headmaster_nip'] ?? '-' }}</p>
        </div>

        <div class="signature-box">
            <p>{{ $appSettings['school_address'] ? explode(',', $appSettings['school_address'])[0] : 'Ditetapkan' }}, {{ date('d F Y') }}</p>
            <p>Guru Mata Pelajaran</p>
            <div style="height: 55px;"></div>
            <p class="font-bold"><u>{{ $jurnals->count() > 0 ? $jurnals->first()->schedule->user->name : '..........................' }}</u></p>
            <p>NIP. {{ $jurnals->count() > 0 ? $jurnals->first()->schedule->user->nip : '-' }}</p>
        </div>
        <div style="clear: both;"></div>
    </div>

    <!-- PAGE BREAK FOR PHOTO ATTACHMENTS -->
    <div style="page-break-before: always;"></div>

    <div class="header" style="text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; margin-bottom: 20px;">
        <h2 style="margin: 0; color: #4f46e5; text-transform: uppercase; font-size: 16px;">Lampiran Dokumentasi Kegiatan</h2>
        <p style="margin: 5px 0 0; font-size: 10px; color: #6b7280;">Bukti Otentik Pelaksanaan KBM Berbasis Geo-Tagging</p>
    </div>

    @php $hasPhotos = $jurnals->whereNotNull('photo')->count() > 0; @endphp

    @if($hasPhotos)
        <table style="width: 100%; border-collapse: collapse;">
            @foreach($jurnals->whereNotNull('photo')->chunk(2) as $chunk)
                <tr>
                    @foreach($chunk as $jurnal)
                        <td style="width: 50%; padding: 10px; vertical-align: top; border: 1px solid #e5e7eb;">
                            <div style="margin-bottom: 8px;">
                                <span style="font-weight: bold; font-size: 10px; color: #1e1b4b;">{{ \Carbon\Carbon::parse($jurnal->date)->translatedFormat('d F Y') }}</span>
                                <br>
                                <span style="font-size: 9px; color: #4f46e5;">{{ $jurnal->schedule->subject->name }} - {{ $jurnal->schedule->classroom->name }}</span>
                            </div>
                            
                            <div style="width: 100%; height: 180px; overflow: hidden; border-radius: 8px; margin-bottom: 8px;">
                                <img src="{{ public_path($jurnal->photo) }}" style="width: 100%; height: auto; min-height: 180px;">
                            </div>

                            @if($jurnal->location)
                                <div style="font-size: 9px; color: #ef4444; font-weight: bold;">
                                    <img src="https://img.icons8.com/ios-filled/50/ef4444/marker.png" style="width: 10px; vertical-align: middle;">
                                    Koordinat: 
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $jurnal->location }}" style="color: #ef4444; text-decoration: underline;">
                                        {{ $jurnal->location }}
                                    </a>
                                </div>
                            @endif
                        </td>
                    @endforeach
                    @if($chunk->count() == 1)
                        <td style="width: 50%; border: none;"></td>
                    @endif
                </tr>
            @endforeach
        </table>
    @else
        <div style="text-align: center; padding: 50px; border: 1px dashed #d1d5db; border-radius: 10px;">
            <p style="color: #9ca3af; font-size: 12px;">Tidak ada lampiran foto untuk periode ini.</p>
        </div>
    @endif
</body>
</html>