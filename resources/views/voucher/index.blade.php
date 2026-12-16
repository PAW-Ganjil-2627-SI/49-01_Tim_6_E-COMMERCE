<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher & Promo</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="admin-header">
        <h1>Voucher & Promo</h1>
    </header>

    <main class="catalog-page">

        @if (session('success'))
            <p class="success-message">
                {{ session('success') }}
            </p>
        @endif

        <div class="page-heading">
            <div class="heading-text">
                <p class="eyebrow">YOUR STORE, YOUR STYLE</p>
                <h2>Katalog Voucher</h2>
                <p>Kelola voucher dan promo toko kamu.</p>
            </div>

            <a href="{{ url('/voucher/create') }}" class="btn-add">
                <span>＋</span> Add Voucher
            </a>
        </div>

        <div class="voucher-table">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Voucher</th>
                        <th>Kode Voucher</th>
                        <th>Jenis Diskon</th>
                        <th>Nilai Diskon</th>
                        <th>Minimal Belanja</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $voucher->nama_voucher }}</td>
                            <td>{{ $voucher->kode_voucher }}</td>
                            <td>{{ $voucher->jenis_diskon }}</td>
                            <td>{{ $voucher->nilai_diskon }}</td>
                            <td>{{ $voucher->minimal_belanja }}</td>

                            <td class="action-buttons">
                                <a href="{{ url('/voucher/' . $voucher->id . '/edit') }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ url('/voucher/' . $voucher->id) }}"
                                      method="POST"
                                      class="delete-form"
                                      onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada voucher.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>