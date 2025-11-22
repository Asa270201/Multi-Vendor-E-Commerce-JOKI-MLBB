<!DOCTYPE html>
<html>
<head>
    <title>Test Image</title>
</head>
<body>
    <h1>Gambar Produk</h1>

    @if ($product && $product->getFirstMediaUrl('images', 'thumb'))
        <img src="{{ $product->getFirstMediaUrl('images', 'thumb') }}" alt="Thumb" style="border-radius: 50%; width: 100px;">
    @else
        <p>Tidak ada gambar ditemukan.</p>
    @endif
</body>
</html>
