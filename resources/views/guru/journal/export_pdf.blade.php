<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Mengajar - {{ $monthName }} {{ $year }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        @page {
            margin: 1cm;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .school-name {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .school-address {
            font-size: 10px;
            font-style: italic;
        }
        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 2px 0;
        }
        .info-label {
            width: 120px;
            font-weight: bold;
        }
        .info-separator {
            width: 15px;
            text-align: center;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .main-table th, .main-table td {
            border: 1px solid #000;
            padding: 8px 5px;
        }
        .main-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
        }
        .text-center {
            text-align: center;
        }
        .signature-table {
            width: 100%;
            margin-top: 50px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 33%;
            text-align: center;
            vertical-align: top;
        }
        .signature-space {
            margin-top: 60px;
        }
        .footer-note {
            margin-top: 10px;
            font-size: 9px;
            color: #666;
            text-align: right;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Kop Surat Sekolah -->
    <table style="width: 100%; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px;">
        <tr>
            <td style="width: 15%; text-align: left; vertical-align: middle;">
                @if(isset($settings['logo']) && $settings['logo'])
                    <img src="{{ public_path($settings['logo']) }}" style="height: 80px;">
                @else
                    <!-- Placeholder Logo jika tidak ada -->
                    <div style="width: 70px; height: 70px; background: #eee; border: 1px dashed #ccc; display: block;"></div>
                @endif
            </td>
            <td style="width: 85%; text-align: center; vertical-align: middle;">
                <div style="font-size: 14px; font-weight: normal; margin-bottom: 2px;">{{ $settings['parent_institution'] ?? 'PEMERINTAH DAERAH / DINAS PENDIDIKAN' }}</div>
                <div style="font-size: 18px; font-weight: bold; text-transform: uppercase; margin-bottom: 5px;">
                    {{ $settings['site_name'] ?? 'SMK NEGERI MODEL GURU' }}
                </div>
                <div style="font-size: 10px; font-style: italic;">
                    {{ $settings['school_address'] ?? 'Alamat sekolah belum diatur di menu Pengaturan Sistem' }}
                </div>
                <div style="font-size: 10px;">
                    @if(isset($settings['school_phone'])) Telp: {{ $settings['school_phone'] }} @endif
                    @if(isset($settings['school_email'])) | Email: {{ $settings['school_email'] }} @endif
                </div>
            </td>
        </tr>
    </table>

    <div class="report-title">
        LAPORAN JURNAL MENGAJAR BULAN {{ $monthName }} TAHUN {{ $year }}
    </div>

    <table class="info-table">
        <tr>
            <td class="info-label">Nama Guru</td>
            <td class="info-separator">:</td>
            <td>{{ $guru->name }}</td>
            <td class="info-label">Kelas</td>
            <td class="info-separator">:</td>
            <td>{{ $classroom->name }}</td>
        </tr>
        <tr>
            <td class="info-label">Mata Pelajaran</td>
            <td class="info-separator">:</td>
            <td>{{ $journals->first()->schedule->subject->name ?? '-' }}</td>
            <td class="info-label">Semester</td>
            <td class="info-separator">:</td>
            <td>{{ $journals->first()->schedule->academicYear->name ?? '-' }}</td>
        </tr>
    </table>

    <table class="main-table">
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="100">Hari, Tanggal</th>
                <th width="50">Jam Ke</th>
                <th>Materi Pokok / Agenda Pembelajaran / Metode</th>
                <th width="180">Siswa Tidak Hadir (S/I/A)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($journals as $index => $journal)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($journal->date)->translatedFormat('l, d F Y') }}</td>
                    <td class="text-center">{{ $journal->meeting_number ?? '-' }}</td>
                    <td>
                        <div style="font-weight: bold; font-size: 11px; margin-bottom: 2px;">{{ $journal->main_material }}</div>
                        <div style="font-size: 9px; color: #555;">{{ $journal->learning_activity }}</div>
                    </td>
                    <td>
                        @php
                            $absentees = $journal->attendances->whereIn('status', ['S', 'I', 'A']);
                        @endphp
                        @if($absentees->count() > 0)
                            <div style="font-size: 9px;">
                                @foreach($absentees as $absent)
                                    • {{ $absent->student->name }} ({{ $absent->status }})<br>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center" style="font-style: italic; color: #888; font-size: 9px;">Nihil</div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 30px; font-style: italic; color: #888;">Belum ada riwayat aktivitas yang dicatat untuk periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature-table">
        <tr>
            <td style="text-align: left;">
                Mengetahui,<br>
                Kepala Sekolah
                <div class="signature-space">
                    @if(isset($settings['headmaster_signature']) && $settings['headmaster_signature'])
                        <img src="{{ public_path($settings['headmaster_signature']) }}" style="height: 60px; margin-bottom: -15px;"><br>
                    @endif
                    <strong><u>{{ $settings['headmaster_name'] ?? $kepsek->name ?? '............................................' }}</u></strong><br>
                    @if(isset($settings['headmaster_nip'])) 
                        NIP. {{ $settings['headmaster_nip'] }} 
                    @elseif(isset($kepsek->nip))
                        NIP. {{ $kepsek->nip }}
                    @else
                        NIP. ............................................
                    @endif
                </div>
            </td>
            <td></td>
            <td style="text-align: right;">
                {{ $settings['city'] ?? 'Kota Sekolah' }}, {{ $dateNow }}<br>
                Guru Mata Pelajaran
                <div class="signature-space">
                    <br><br><br>
                    <strong><u>{{ $guru->name }}</u></strong><br>
                    @if(isset($guru->nip)) NIP. {{ $guru->nip }} @else NIP. ............................................ @endif
                </div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Dokumen ini dihasilkan secara otomatis oleh {{ $settings['site_name'] ?? 'Sistem Jurnal Guru' }} pada {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
