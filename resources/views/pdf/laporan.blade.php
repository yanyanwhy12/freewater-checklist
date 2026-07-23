<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Pemeriksaan Free Water</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .page {
            page-break-before: always;
            position: relative;
            clear: both;
        }
        .page:first-child {
            page-break-before: avoid;
        }
        
        /* Layout Header Kiri & Kanan Tanpa Tabel */
        .header-container {
            width: 100%;
            margin-bottom: 20px;
            display: block;
            position: relative;
        }
        .header-left {
            width: 70%;
            display: inline-block;
            vertical-align: top;
        }
        .header-right {
            width: 28%;
            display: inline-block;
            text-align: right;
            vertical-align: top;
        }
        .title-ba {
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            line-height: 1.4;
            margin-bottom: 8px;
        }
        .info-ba {
            font-size: 11px;
            line-height: 1.5;
        }

        /* Tabel Data Utama */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 4px 4px;
            text-align: center;
            vertical-align: middle;
            /* Mengunci tinggi baris data agar konsisten */
            height: 28px; 
        }
        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            font-size: 10px;
            height: 20px;
        }
        
        /* Indikator Checkbox Centang */
        .cb {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #000;
            margin-right: 2px;
            vertical-align: middle;
            line-height: 9px;
            font-size: 9px;
            font-weight: bold;
            font-family: "DejaVu Sans", sans-serif; 
        }
        .cb-label {
            font-size: 9px;
            vertical-align: middle;
            margin-right: 5px;
        }

        /* Bagian Tanda Tangan */
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        .footer-table td {
            width: 33.3%;
            text-align: center;
            vertical-align: top;
        }
        .signature-space {
            height: 60px;
        }
        .underline {
            text-decoration: underline;
            font-weight: bold;
        }
    </style>
</head>
<body>

@php $globalNo = 1; @endphp

@if(count($dataChunks) > 0)
    @foreach($dataChunks as $pageIndex => $chunk)
        <div class="page">
            
            <!-- HEADER TANPA TABEL -->
            <div class="header-container">
                <div class="header-left">
                    <div class="title-ba">
                        BERITA ACARA <br>
                        CHECKLIST HARIAN PEMERIKSAAN DRY & CLEAN MOBIL TANGKI
                    </div>
                    <div class="info-ba">
                        <strong>Fuel/Integrated Terminal:</strong> Maos <br>
                        <strong>Tanggal:</strong> {{ $tanggal }}
                    </div>
                </div><!--
                --><div class="header-right">
                    <img src="{{ public_path('images/LOGO.PNG') }}" style="height: 35px; width: auto;">
                </div>
            </div>

            <!-- TABEL UTAMA DATA -->
            <table class="data-table">
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 4%;">No</th>
                        <th colspan="2">Identitas Mobil Tangki</th>
                        <th colspan="3">Pemeriksaan Free Water</th>
                        <th rowspan="2" style="width: 18%;">Status</th>
                        <th rowspan="2" style="width: 14%;">Nama AMT</th>
                        <th rowspan="2" style="width: 10%;">Paraf</th>
                    </tr>
                    <tr>
                        <th style="width: 11%;">Nopol</th>
                        <th style="width: 9%;">Jam Gate In</th>
                        <th style="width: 14%;">Compartment 1</th>
                        <th style="width: 14%;">Compartment 2</th>
                        <th style="width: 14%;">Compartment 3</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- 1. LOOPING DATA YANG ADA --}}
                    @foreach($chunk as $item)
                    <tr>
                        <td>{{ $globalNo++ }}</td>
                        <td style="font-weight: bold;">{{ $item->nomor_polisi }}</td>
                        <td>{{ $item->jam_gate_in }}</td>
                        
                        <!-- Compartment 1 -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">{!! $item->compartment_1 == 'Dry & Clean' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Dry & Clean</span>
                            <br>
                            <span class="cb">{!! $item->compartment_1 == 'Not Dry & Clean' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Not Dry & Clean</span>
                        </td>

                        <!-- Compartment 2 -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">{!! $item->compartment_2 == 'Dry & Clean' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Dry & Clean</span>
                            <br>
                            <span class="cb">{!! $item->compartment_2 == 'Not Dry & Clean' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Not Dry & Clean</span>
                        </td>

                        <!-- Compartment 3 -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">{!! $item->compartment_3 == 'Dry & Clean' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Dry & Clean</span>
                            <br>
                            <span class="cb">{!! $item->compartment_3 == 'Not Dry & Clean' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Not Dry & Clean</span>
                        </td>

                        <!-- Status -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">{!! $item->status == 'Layak Beroperasi' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Layak Digunakan</span>
                            <br>
                            <span class="cb">{!! $item->status == 'Tidak Layak Beroperasi' ? '✓' : '&nbsp;' !!}</span>
                            <span class="cb-label">Tidak Layak Digunakan</span>
                        </td>

                        <td>{{ $item->nama_amt }}</td>
                        <td>
                            @if($item->tanda_tangan)
                                <img src="{{ $item->tanda_tangan }}" style="max-height: 24px; max-width: 60px;">
                            @else
                                <span style="color: #ccc; font-size: 8px;">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach

                    {{-- 2. DUMMY LOOP UNTUK BARIS KOSONG (Agar Ukuran & Posisi Konsisten) --}}
                    @for($i = count($chunk); $i < 10; $i++)
                    <tr>
                        <td>{{ $globalNo++ }}</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        
                        <!-- Compartment 1 Empty -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">&nbsp;</span><span class="cb-label">Not Dry & Clean</span><br>
                            <span class="cb">&nbsp;</span><span class="cb-label">Dry & Clean</span>
                        </td>

                        <!-- Compartment 2 Empty -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">&nbsp;</span><span class="cb-label">Not Dry & Clean</span><br>
                            <span class="cb">&nbsp;</span><span class="cb-label">Dry & Clean</span>
                        </td>

                        <!-- Compartment 3 Empty -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">&nbsp;</span><span class="cb-label">Not Dry & Clean</span><br>
                            <span class="cb">&nbsp;</span><span class="cb-label">Dry & Clean</span>
                        </td>

                        <!-- Status Empty -->
                        <td style="text-align: left; padding-left: 6px;">
                            <span class="cb">&nbsp;</span><span class="cb-label">Layak Digunakan</span><br>
                            <span class="cb">&nbsp;</span><span class="cb-label">Tidak Layak Digunakan</span>
                        </td>
                        
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    @endfor
                </tbody>
            </table>

            <!-- BAGIAN TANDA TANGAN (POSISI TETAP KONSISTEN KARENA TINGGI TABEL DIATAS DIKUNCI) -->
            <table class="footer-table">
                <tr>
                    <td>
                        Dibuat Oleh,<br>
                        <div class="signature-space"></div>
                        <span class="underline">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span><br>
                        Site Supervisor PT Patra Log
                    </td>
                    <td>
                        Diperiksa Oleh,<br>
                        <div class="signature-space"></div>
                        <span class="underline">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span><br>
                        Sr. Spv. Quality & Quantity
                    </td>
                    <td>
                        Mengetahui,<br>
                        <div class="signature-space"></div>
                        <span class="underline">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span><br>
                        Sr. Spv. Receiving, Storage & Distribution
                    </td>
                </tr>
            </table>

        </div>
    @endforeach
@else
    <div style="text-align: center; padding: 50px; font-size: 14px; font-family: Arial, sans-serif;">
        Belum ada data pemeriksaan Free Water untuk tanggal ini.
    </div>
@endif

</body>
</html>