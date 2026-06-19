<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket {{ $transaction->no_tiket }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            color: #222;
            background: #f5f5f5;
        }
        .ticket-wrapper {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
            background: #fff;
            padding: 32px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
        }
        .brand {
            text-align: center;
            margin-bottom: 20px;
        }
        .brand h3 {
            margin: 0;
            letter-spacing: 4px;
            font-size: 18px;
        }
        .brand p {
            margin: 4px 0;
            font-size: 11px;
            color: #555;
        }
        .ticket-title {
            text-align: center;
            margin-bottom: 24px;
        }
        .ticket-title h2 {
            margin: 0;
            font-size: 20px;
            letter-spacing: 1px;
        }
        .ticket-title p {
            margin: 4px 0;
            font-size: 14px;
            color: #333;
        }
        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .details td {
            padding: 8px 0;
            font-size: 13px;
            vertical-align: top;
        }
        .details .label {
            width: 35%;
            font-weight: bold;
            color: #333;
        }
        .details .value {
            color: #333;
        }
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: #555;
        }
        .footer strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="ticket-wrapper">
        <div class="brand">
            <h3>SIJA PARKING</h3>
            <p>Jl. Raya Karadenan No. 7, Karadenan</p>
            <p>Kec. Cibinong, Kabupaten Bogor, Jawa Barat</p>
            <p>16111</p>
        </div>

        @php
            $vehicleLabel = $transaction->type->jenis === 'motorcycle' ? 'Motor' : ($transaction->type->jenis === 'car' ? 'Car' : 'Truck');
        @endphp

        <div class="ticket-title">
            <h2>TIKET PARKIR</h2>
            <p>{{ $transaction->location->location_name }}</p>
            <p>{{ $vehicleLabel }}</p>
        </div>

        <table class="details">
            <tr>
                <td class="label">No Tiket</td>
                <td class="value">: {{ $transaction->no_tiket }}</td>
            </tr>
            <tr>
                <td class="label">No Polisi</td>
                <td class="value">: {{ $transaction->no_polisi }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal</td>
                <td class="value">: {{ $transaction->masuk->format('Y-m-d H:i:s') }}</td>
            </tr>
            <tr>
                <td class="label">Jenis</td>
                <td class="value">: {{ $vehicleLabel }}</td>
            </tr>
            <tr>
                <td class="label">Gedung</td>
                <td class="value">: {{ $transaction->location->location_name }}</td>
            </tr>
        </table>

        <div class="footer">
            <p>JANGAN MENINGGALKAN TIKET DAN BARANG BERHARGA DALAM KENDARAAN</p>
            <p><strong>TERIMA KASIH TELAH MENGGUNAKAN LAYANAN KAMI</strong></p>
        </div>
    </div>
</body>
</html>
