<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 13px;
            margin: 40px;
        }
        .center { text-align: center; }

        .logo-skolah { width: 120px; }

        .info-sekolah { margin-top: 15px; line-height: 1.35; }

        .tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .tbl th {
            background: #e3e3e3;
            text-align: center;
            font-weight: bold;
            border: 1px solid #777;
            padding: 10px;
        }
        .tbl td {
            border: 1px solid #777;
            padding: 9px 12px;
        }

        .foto-cell {
            width: 160px;
            text-align: center;
            border-left: 1px solid #777;
        }
        .photo-box {
            border: 1px solid #777;
            width: 140px;
            height: 175px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
        }
    </style>
</head>
<body>

{{-- ====================== HEADER ====================== --}}
<div class="center">
    @if($logoset && $logoset->image)
        <img class="logo-skolah" src="{{ public_path('storage/' . $logoset->image) }}">
    @endif

    <h2 style="margin-top: 5px; margin-bottom: 0;">SEKOLAH MENENGAH KEJURUAN ISLAM</h2>
    <h2 style="margin: 0;"><b>SMK ISLAM AL-MUHAJIRIN DEPOK</b></h2>
    <p class="info-sekolah">
        Jl. Nusantara Raya No.313, Depok Jaya, Kec. Pancoran Mas, Kota Depok, Jawa Barat 16432
    </p>
</div>

{{-- ====================== INFO SEKOLAH ====================== --}}
<table style="font-size: 14px; margin-top: 10px;">
    <tr><td><b>Nomor Pendaftaran </b></td><td>: {{ $data->no_registrasi ?? '-' }}</td></tr>
    <tr><td><b>Kode Sekolah</b></td><td>: 20229194</td></tr>
    <tr><td><b>Telp</b></td><td>: (021) 77206274</td></tr>
    <tr><td><b>Email</b></td><td>: -</td></tr>
</table>

{{-- ====================== JUDUL ====================== --}}
<h3 class="center" style="margin-top: 22px;">Bukti Ajuan Pendaftaran PPDB Online</h3>

{{-- ====================== TABEL DATA ====================== --}}
<table class="tbl">
    <tr>
        <th colspan="2">DATA PESERTA</th>
    </tr>

    {{-- ====================== NAMA LENGKAP & FOTO ====================== --}}
    <tr>
        <td style="width: 70%;">
            <b>Nama Lengkap</b> <br>
            {{ $data->biodata->nama_lengkap ?? '-' }}
        </td>

        {{-- FOTO --}}
        <td class="foto-cell" rowspan="6">
            @if($data->files && $data->files->pas_foto)
                <img src="{{ storage_path('app/private/' . $data->files->pas_foto) }}"
                     width="140" height="175" style="border:1px solid #777;">
            @else
                <div class="photo-box">Pas Foto</div>
            @endif
        </td>
    </tr>

    {{-- NISN --}}
    <tr>
        <td>
            <b>NISN</b> <br>
            {{ $data->biodata->nisn ?? '-' }}
        </td>
    </tr>

    {{-- Jenis Kelamin --}}
    <tr>
        <td>
            <b>Jenis Kelamin</b> <br>
            {{ $data->biodata->gender ?? '-' }}
        </td>
    </tr>

    {{-- Tempat Tanggal Lahir --}}
    <tr>
        <td>
            <b>Tempat, Tanggal Lahir</b> <br>
            {{ $data->biodata->tempat_lahir ?? '-' }},
            {{ $data->biodata->tanggal_lahir ?? '-' }}
        </td>
    </tr>

    {{-- Nomor HP --}}
    <tr>
        <td>
            <b>No WA / Telpon Aktif</b> <br>
            {{ $data->biodata->telepon ?? '-' }}
        </td>
    </tr>

    {{-- Tanggal Seleksi --}}
    <tr>
        <td>
            <b>Tanggal Seleksi</b> <br>
            {{ $data->biodata->updated_at ?? '-' }}
        </td>
    </tr>
</table>


<table style="font-size: 14px; margin-top: 10px; color: red;">
    <tr><td><b>PEMBAYARAN PENDAFTARAN DILAKUKAN SECARA LANGSUNG (OFFLINE) DI SMK AL-MUHAJIRIN DEPOK DENGAN MEMBERIKAN BUKTI PENDAFTARAN.</b></td><td></td></tr>
</table>
</body>
</html>
