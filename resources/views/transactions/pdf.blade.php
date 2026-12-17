<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Transaksi MakmurJaya</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #1d4ed8;
            font-size: 23px;
            margin: 0;
        }

        .header p {
            margin: 6px 0;
            color: #64748b;
        }

        .summary {
            margin-bottom: 20px;
            width: 100%;
            border-collapse: collapse;
        }

        .summary td {
            padding: 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            text-align: center;
            width: 33.33%;
        }

        .summary strong {
            display: block;
            font-size: 15px;
            color: #1d4ed8;
            margin-top: 6px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th {
            background: #1e40af;
            color: white;
            padding: 10px 7px;
            border: 1px solid #1e3a8a;
            text-align: left;
        }

        .report-table td {
            padding: 8px 7px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }

        .report-table tr:nth-child(even) {
            background: #f8fafc;
        }

        .detail {
            margin-bottom: 7px;
        }

        .detail-name {
            font-weight: bold;
        }

        .detail-info {
            color: #64748b;
            font-size: 9px;
        }

        .money {
            text-align: right;
            white-space: nowrap;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
            font-size: 9px;
            color: #64748b;
        }

        .total-row {
            background: #dbeafe;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <!-- HEADER LAPORAN -->

    <div class="header">

        <h1>MAKMURJAYA CAMERA STORE</h1>

        <p>Professional Camera Store</p>

        <h2>LAPORAN TRANSAKSI PENJUALAN</h2>

        <p>
            Tanggal Cetak:
            {{ now()->format('d-m-Y H:i') }}
        </p>

    </div>

    <!-- RINGKASAN -->

    <table class="summary">

        <tr>

            <td>
                Total Transaksi

                <strong>
                    {{ $totalTransaksi }}
                </strong>
            </td>

            <td>
                Total Kamera Terjual

                <strong>
                    {{ $totalTerjual }} Unit
                </strong>
            </td>

            <td>
                Total Penjualan

                <strong>
                    Rp {{ number_format(
                        $totalPendapatan,
                        0,
                        ',',
                        '.'
                    ) }}
                </strong>
            </td>

        </tr>

    </table>

    <!-- RIWAYAT TRANSAKSI -->

    <table class="report-table">

        <thead>

            <tr>
                <th width="5%">No</th>
                <th width="10%">ID Transaksi</th>
                <th width="18%">Tanggal</th>
                <th width="37%">Detail Kamera</th>
                <th width="10%">Jumlah Unit</th>
                <th width="20%">Total Harga</th>
            </tr>

        </thead>

        <tbody>

            @forelse($transactions as $transaction)

                <tr>

                    <td class="center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        TRX-{{ str_pad(
                            $transaction->id,
                            5,
                            '0',
                            STR_PAD_LEFT
                        ) }}
                    </td>

                    <td>
                        {{ $transaction->created_at
                            ->format('d-m-Y H:i') }}
                    </td>

                    <td>

                        @if($transaction->items->isNotEmpty())

                            @foreach($transaction->items as $item)

                                <div class="detail">

                                    <div class="detail-name">
                                        {{ $item->nama_kamera }}
                                    </div>

                                    <div class="detail-info">

                                        {{ $item->jumlah }} unit x
                                        Rp {{ number_format(
                                            $item->harga_satuan,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                        <br>

                                        Subtotal:
                                        Rp {{ number_format(
                                            $item->subtotal,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </div>

                                </div>

                            @endforeach

                        @else

                            <div class="detail-name">
                                {{ $transaction->nama_kamera }}
                            </div>

                            <div class="detail-info">
                                {{ $transaction->jumlah }} unit x
                                Rp {{ number_format(
                                    $transaction->harga_satuan,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>

                        @endif

                    </td>

                    <td class="center">
                        {{ $transaction->jumlah }}
                    </td>

                    <td class="money">

                        Rp {{ number_format(
                            $transaction->total_harga,
                            0,
                            ',',
                            '.'
                        ) }}

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="center">
                        Belum ada transaksi penjualan.
                    </td>
                </tr>

            @endforelse

            @if($transactions->isNotEmpty())

                <tr class="total-row">

                    <td colspan="4">
                        TOTAL KESELURUHAN
                    </td>

                    <td class="center">
                        {{ $totalTerjual }}
                    </td>

                    <td class="money">

                        Rp {{ number_format(
                            $totalPendapatan,
                            0,
                            ',',
                            '.'
                        ) }}

                    </td>

                </tr>

            @endif

        </tbody>

    </table>

    <!-- FOOTER -->

    <div class="footer">

        <p>
            Dokumen ini dibuat secara otomatis oleh
            sistem MakmurJaya Camera Store.
        </p>

        <p>
            Laporan mencakup seluruh transaksi
            yang tercatat di database.
        </p>

    </div>

</body>

</html>