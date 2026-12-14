<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Prestasi - GEMPI</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 p-4">
   <div class="bg-white rounded-lg shadow p-6 text-center" style="max-width: 420px; margin: 40px auto;">
        <p class="text-green-700 font-semibold">✔ Terverifikasi oleh GEMPI</p>
        <h1 class="text-xl font-bold mt-3">{{ $prestasi->juara }} - {{ $prestasi->nama_lomba }}</h1>
        <p class="mt-2">{{ $prestasi->user->name }}</p>
        <p class="text-sm text-gray-500">{{ $prestasi->tingkat->nama }} · {{ $prestasi->penyelenggara }}</p>
        <img src="{{ route('bukti.qr', $prestasi) }}" alt="QR Code" class="mx-auto mt-5" width="200" height="200">
        <a href="{{ route('beranda') }}" class="block mt-4 text-sm text-indigo-600">Ke beranda</a>
    </div>
</body>
</html>