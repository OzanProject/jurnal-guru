<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Jurnal Mengajar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }
        .filter-info {
            margin-bottom: 15px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f8fafc;
            font-weight: bold;
            color: #1e293b;
            text-transform: uppercase;
            font-size: 10px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        .signature {
            display: inline-block;
            text-align: center;
            margin-top: 20px;
        }
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            width: 150px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>REKAPITULASI JURNAL MENGAJAR GURU</h1>
        <p>Aplikasi E-Jurnal Guru - {{ date('d F Y') }}</p>
    </div>

    <div class="filter-info">
        <strong>Filter Diterapkan:</strong><br>
        Tanggal: {{ $request->start_date ? \Carbon\Carbon::parse($request->start_date)->format('d/m/Y') : 'Awal' }} s/d {{ $request->end_date ? \Carbon\Carbon::parse($request->end_date)->format('d/m/Y') : 'Akhir' }}<br>
        Guru: {{ $request->user_id ? \App\Models\User::find($request->user_id)->name : 'Semua Guru' }}<br>
        Mata Pelajaran: {{ $request->subject_id ? \App\Models\Subject::find($request->subject_id)->name : 'Semua Mapel' }}<br>
        Kelas: {{ $request->classroom_id ? \App\Models\Classroom::find($request->classroom_id)->name : 'Semua Kelas' }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">Tgl / Jam</th>
                <th width="12%">Guru & Kelas</th>
                <th width="40%">Detail Pembelajaran</th>
                <th width="25%">Metode / Model / DL / Refleksi</th>
                <th width="10%">Absensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($journals as $index => $journal)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    {{ \Carbon\Carbon::parse($journal->date)->format('d/m/Y') }}<br>
                    <small>Jam: {{ $journal->schedule->start_time ?? '-' }}</small><br>
                    <small>Ke: {{ $journal->meeting_number ?? '-' }}</small>
                </td>
                <td>
                    <strong>{{ $journal->schedule->user->name ?? '-' }}</strong><br>
                    <span style="font-size: 9px; color: #555;">{{ $journal->schedule->subject->name ?? '-' }}</span><br>
                    Kelas: {{ $journal->schedule->classroom->name ?? '-' }}
                </td>
                <td>
                    <strong>Materi:</strong> {{ $journal->main_material }}<br>
                    <strong>Tujuan:</strong> {{ $journal->learning_objectives }}<br>
                    @if($journal->notes)
                        <strong>Catatan:</strong> {{ $journal->notes }}
                    @endif
                </td>
                <td>
                    <strong>Metode:</strong> {{ $journal->teaching_methods }}<br>
                    <strong>Model:</strong> {{ $journal->teaching_models }}<br>
                    <strong>Pendekatan:</strong> {{ $journal->deep_learning_approach }}<br>
                    <strong>Refleksi:</strong> {{ $journal->learning_reflection }}
                </td>
                <td class="text-center">
                    <span style="display:inline-block; margin-bottom: 3px;">H: {{ $journal->student_present ?? 0 }}</span><br>
                    S/I/A:<br>
                    {{ $journal->student_sick ?? 0 }}/{{ $journal->student_permit ?? 0 }}/{{ $journal->student_alpha ?? 0 }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data jurnal yang ditemukan sesuai filter.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>Mengetahui,<br>Kepala Sekolah / Administrator</p>
            <div class="signature-line"></div>
        </div>
    </div>

</body>
</html>
