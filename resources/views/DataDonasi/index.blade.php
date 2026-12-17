
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Donasi Uang</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            padding: 35px;
            color: #101d40;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        h1 {
            font-family: Georgia, serif;
            font-size: 48px;
            margin-bottom: 12px;
        }

        h1 span {
            color: #0870d1;
        }

        .deskripsi {
            color: #52627c;
            font-size: 18px;
            line-height: 1.5;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            display: flex;
            align-items: center;
            padding: 22px;
            border: 1px solid #c9e0ff;
            border-radius: 14px;
            background: #eaf4ff;
            min-height: 125px;
        }

        .card.orange {
            background: #fff5e9;
            border-color: #ffe3c3;
        }

        .icon {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #0878e8;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            flex-shrink: 0;
        }

        .orange .icon {
            background: #ff9d22;
        }

        .card:nth-child(3) .icon {
            background: #0756a8;
        }

        .card-info {
            border-left: 2px solid #c5d1df;
            padding-left: 22px;
            margin-left: 20px;
        }

        .card-info p {
            font-size: 17px;
            color: #465b79;
            margin-bottom: 8px;
        }

        .card-info h2 {
            color: #075eb5;
            font-size: 27px;
        }

        .riwayat {
            background: white;
            border: 1px solid #d8dce2;
            border-radius: 14px;
            padding: 20px;
        }

        .riwayat h2 {
            font-family: Georgia, serif;
            font-size: 27px;
            margin-bottom: 18px;
            border-left: 7px solid #0878e8;
            padding-left: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        thead {
            background: #0758aa;
            color: white;
        }

        th {
            padding: 13px;
            font-size: 16px;
        }

        td {
            padding: 11px;
            border: 1px solid #dce0e5;
            color: #151515;
            font-size: 16px;
        }

        th:first-child {
            border-radius: 8px 0 0 8px;
        }

        th:last-child {
            border-radius: 0 8px 8px 0;
        }

        tbody tr:hover {
            background: #f2f7ff;
        }

        .kosong {
            padding: 25px;
            color: #777;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: 1fr;
            }

            body {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            h1 {
                font-size: 34px;
            }

            .card-info h2 {
                font-size: 21px;
            }

            .icon {
                width: 65px;
                height: 65px;
                font-size: 27px;
            }

            .riwayat {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Data <span>Donasi Uang</span></h1>

    <p class="deskripsi">
        Terima kasih atas kepedulian Anda dalam berbagi
        <br>
        untuk mereka yang membutuhkan.
    </p>

    <!-- Ringkasan Donasi -->
    <div class="cards">

        <div class="card">
            <div class="icon">Rp</div>

            <div class="card-info">
                <p>Total Donasi</p>
                <h2>
                    Rp {{ number_format($totalDonasi, 0, ',', '.') }}
                </h2>
            </div>
        </div>

        <div class="card orange">
            <div class="icon">▦</div>

            <div class="card-info">
                <p>Jumlah Transaksi</p>
                <h2>{{ $jumlahTransaksi }} Donasi</h2>
            </div>
        </div>

        <div class="card">
            <div class="icon">▣</div>

            <div class="card-info">
                <p>Metode Terbanyak</p>
                <h2>{{ $metodeTerbanyak }}</h2>
            </div>
        </div>

    </div>

    <!-- Riwayat Donasi -->
    <div class="riwayat">

        <h2>Riwayat Donasi Uang</h2>

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nominal</th>
                    <th>Tanggal</th>
                    <th>Metode Pembayaran</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($donasi as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $item->donated_at->translatedFormat('d F Y') }}
                        </td>

                        <td>{{ $item->payment_method }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="kosong">
                            Belum ada data donasi.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>
