<!DOCTYPE html>
<html>
<head>
    <title>Daftar Barang Rental</title>
</head>
<body>

<h2>Daftar Barang Rental Kamera & Camping</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Sewa / Hari</th>
        <th>Stok</th>
    </tr>

    @foreach($items as $item)
    <tr>
        <td>{{ $item['nama'] }}</td>
        <td>{{ $item['kategori'] }}</td>
        <td>Rp {{ number_format($item['harga']) }}</td>
        <td>{{ $item['stok'] }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>