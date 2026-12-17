<!DOCTYPE html>
<html>
<head>

    <title>MakmurJaya Camera Store</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        h1{
            text-align:center;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:8px;
        }

        th{
            background:#eeeeee;
        }

    </style>

</head>

<body>

    <h1>
        MakmurJaya Camera Store
    </h1>

    <p>
        Laporan Data Kamera
    </p>

    <table>

        <thead>

            <tr>
                <th>Nama Kamera</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
            </tr>

        </thead>

        <tbody>

            @foreach($products as $product)

            <tr>

                <td>
                    {{ $product->nama_barang }}
                </td>

                <td>
                    Rp {{ number_format($product->harga,0,',','.') }}
                </td>

                <td>
                    {{ $product->stok }}
                </td>

                <td>
                    {{ $product->deskripsi }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>