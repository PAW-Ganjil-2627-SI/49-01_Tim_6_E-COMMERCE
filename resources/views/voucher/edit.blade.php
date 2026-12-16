<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Voucher</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="admin-header">
        <h1>Voucher & Promo</h1>
    </header>

    <main>
        <h1>Edit Voucher</h1>
        <p>Ubah informasi voucher di bawah ini.</p>

        <form action="{{ url('/voucher/' . $voucher->id) }}" method="POST" class="voucher-form">
            @csrf
            @method('PUT')

            <div>
                <label>Nama Voucher</label>
                <input
                    type="text"
                    name="nama_voucher"
                    value="{{ old('nama_voucher', $voucher->nama_voucher) }}"
                    required
                >
            </div>

            <div>
                <label>Kode Voucher</label>
                <input
                    type="text"
                    name="kode_voucher"
                    value="{{ old('kode_voucher', $voucher->kode_voucher) }}"
                    required
                >
            </div>

            <div>
                <label>Jenis Diskon</label>
                <select name="jenis_diskon" required>
                    <option value="Persen"
                        {{ old('jenis_diskon', $voucher->jenis_diskon) == 'Persen' ? 'selected' : '' }}>
                        Persen
                    </option>

                    <option value="Nominal"
                        {{ old('jenis_diskon', $voucher->jenis_diskon) == 'Nominal' ? 'selected' : '' }}>
                        Nominal
                    </option>
                </select>
            </div>

            <div>
                <label>Nilai Diskon</label>
                <input
                    type="text"
                    name="nilai_diskon"
                    value="{{ old('nilai_diskon', $voucher->nilai_diskon) }}"
                    required
                >
            </div>

            <div>
                <label>Minimal Belanja</label>
                <input
                    type="number"
                    name="minimal_belanja"
                    value="{{ old('minimal_belanja', $voucher->minimal_belanja) }}"
                    required
                >
            </div>

             <button type="submit">Simpan Perubahan</button>

            <a href="{{ url('/') }}" class="btn-back">
                Kembali
            </a>
        </form>
    </main>

</body>
</html>