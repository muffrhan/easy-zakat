<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table style="width: 100%; border-spacing: 0; font-size: 10px;">
        <thead>
            <tr>
                <th style="width: 5%; border: 0.5px solid black; background-color: aquamarine;">Urut</th>
                <th style="width: 19%; border: 0.5px solid black; background-color: aquamarine;">Nama</th>
                <th style="width: 19%; border: 0.5px solid black; background-color: aquamarine;" colspan="2">Zakat</th>
                <th style="width: 19%; border: 0.5px solid black; background-color: aquamarine;" colspan="2">Infaq</th>
                <th style="width: 19%; border: 0.5px solid black; background-color: aquamarine;" colspan="2">Fidyah</th>
                <th style="width: 19%; border: 0.5px solid black; background-color: aquamarine;" colspan="2">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td style="text-align: center; border: 0.5px solid black">{{ $item->no_urut }}</td>
                <td style="padding-left: 3px; border: 0.5px solid black">{{ $item->nama }}</td>
                <td style="text-align: center; border: 0.5px solid black">{{ $item->zakat_beras ?? 0 }} Kg</td>
                <td style="text-align: center; border: 0.5px solid black">Rp {{ number_format($item->zakat_uang,2,',','.') }}</td>
                <td style="text-align: center; border: 0.5px solid black">{{ $item->infaq_beras ?? 0 }} Kg</td>
                <td style="text-align: center; border: 0.5px solid black">Rp {{ number_format($item->infaq_uang,2,',','.') }}</td>
                <td style="text-align: center; border: 0.5px solid black">{{ $item->fidyah_beras ?? 0 }}  Kg</td>
                <td style="text-align: center; border: 0.5px solid black">Rp {{ number_format($item->fidyah * $item->hari_fidyah,2,',','.') }}</td>
                <td style="text-align: center; border: 0.5px solid black">{{ $item->total_beras ?? 0 }}  Kg</td>
                <td style="text-align: center; border: 0.5px solid black">Rp {{ number_format($item->total_uang,2,',','.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="10" style="height: 20px"></td>
            </tr>
            <tr>
                <td colspan="6"></td>
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large;">Fidyah Beras</td>
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large">{{ $dataFidyah->sum('total_beras') ?? 0 }}  Kg</td>
                {{-- <td style="text-align: center; border: 0.5px solid black; font-weight: bold;">Rp {{ number_format($data->sum('total_uang'),0,',','.') }}</td> --}}
            </tr>
            <tr>
                <td colspan="6"></td>
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large">Fidyah Uang</td>
                {{-- <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold;">{{ $data->sum('total_beras') ?? 0 }}  Kg</td> --}}
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large">Rp {{ number_format($dataFidyah->sum('total_uang'),0,',','.') }}</td>
            </tr>
            <tr>
                <td colspan="10" style="height: 20px"></td>
            </tr>
            <tr>
                <td colspan="6"></td>
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large;">Total Beras</td>
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large">{{ $data->sum('total_beras') ?? 0 }}  Kg</td>
                {{-- <td style="text-align: center; border: 0.5px solid black; font-weight: bold;">Rp {{ number_format($data->sum('total_uang'),0,',','.') }}</td> --}}
            </tr>
            <tr>
                <td colspan="6"></td>
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large">Total Uang</td>
                {{-- <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold;">{{ $data->sum('total_beras') ?? 0 }}  Kg</td> --}}
                <td colspan="2" style="text-align: center; border: 0.5px solid black; font-weight: bold; font-size: large">Rp {{ number_format($data->sum('total_uang'),0,',','.') }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>