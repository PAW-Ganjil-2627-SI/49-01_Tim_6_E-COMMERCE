<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Voucher</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="admin-header">
        <h1>Voucher & Promo</h1>
    </header>

    <main>

        <h2>Tambah Voucher</h2>
        <p>Masukkan informasi voucher baru di bawah ini.</p>

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Form tambah voucher --}}
        <form action="{{ url('/voucher') }}" method="POST" class="voucher-form">
            @csrf

            <div>
                <label>Nama Voucher</label>
                <input type="text" name="nama_voucher"
                    value="{{ old('nama_voucher') }}" required>
            </div>

            <div>
                <label>Kode Voucher</label>
                <input type="text" name="kode_voucher"
                    value="{{ old('kode_voucher') }}" required>
            </div>

            <div>
                <label>Jenis Diskon</label>
                <select name="jenis_diskon" required>
                    <option value="">Pilih Jenis Diskon</option>
                    <option value="Persen">Persen</option>
                    <option value="Nominal">Nominal</option>
                </select>
            </div>

            <div>
                <label>Nilai Diskon</label>
                <input type="text" name="nilai_diskon"
                    value="{{ old('nilai_diskon') }}" required>
            </div>

            <div>
                <label>Minimal Belanja</label>
                <input type="number" name="minimal_belanja"
                    value="{{ old('minimal_belanja') }}" required>
            </div>

            <button type="submit">Tambah Voucher</button>

            <a href="{{ url('/') }}" class="btn-back">
                Kembali
            </a>
        </form>

    </main>

</body>
</html>