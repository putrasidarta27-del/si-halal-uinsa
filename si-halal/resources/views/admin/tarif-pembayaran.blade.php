@extends('layouts.dashboard')

@section('title', 'Pengaturan Tarif Pembayaran • SI-HALAL LPH UINSA')

@section('content')
    <div class="welcome-row">
        <div class="welcome-text">
            <h2>Pengaturan Tarif Pembayaran</h2>
            <p>Atur tarif dasar berdasarkan skala usaha serta biaya tambahan per kilometer.</p>
        </div>
        <a href="{{ route('admin.pembayaran') }}" class="btn-action-secondary" style="padding: 9px 14px; text-decoration: none;">
            Kembali ke Verifikasi Pembayaran
        </a>
    </div>

    @if (session('success'))
        <div role="status" style="background: #EDF5EE; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 12px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #991B1B; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 12px;">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card" style="padding: 22px;">
        <p style="font-size: 12px; color: #6A7C70; line-height: 1.6; margin: 0 0 18px;">
            Nominal otomatis dihitung: <strong>tarif dasar + (jarak satu arah dalam km × biaya per km)</strong>.
            Jarak diisi admin berdasarkan alamat/lokasi produksi. Ubah tarif pada halaman ini.
            Isi tarif dasar untuk setiap skala usaha agar perhitungan otomatis aktif. Jika tarif dasar kosong, pengajuan menggunakan nominal manual.
        </p>

        <form action="{{ route('admin.tarif-pembayaran.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="overflow-x: auto;">
                <table class="clean-table" style="min-width: 650px;">
                    <thead>
                        <tr>
                            <th style="padding-left: 12px;">Skala Usaha</th>
                            <th>Tarif Dasar (Rp)</th>
                            <th>Biaya per Km (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skalaUsahaList as $skala)
                            @php
                                $savedTarif = $tarifRows->get($skala);
                                $tarifDasarInput = old('tarif.' . $skala . '.nominal_dasar', $savedTarif->nominal_dasar ?? '');
                                $biayaPerKmInput = old(
                                    'tarif.' . $skala . '.biaya_per_km',
                                    $savedTarif->biaya_per_km ?? \App\Support\TarifPembayaranCalculator::DEFAULT_BIAYA_PER_KM
                                );
                            @endphp
                            <tr>
                                <td style="padding-left: 12px; font-weight: 500;">{{ $skala }}</td>
                                <td>
                                    <input type="hidden"
                                        name="tarif[{{ $skala }}][nominal_dasar]"
                                        id="tarif-dasar-{{ $loop->index }}"
                                        value="{{ $tarifDasarInput }}">
                                    <input type="text" inputmode="numeric" autocomplete="off" maxlength="13"
                                        data-currency-input data-target="tarif-dasar-{{ $loop->index }}"
                                        value="{{ is_numeric($tarifDasarInput) ? number_format((float) $tarifDasarInput, 0, ',', '.') : '' }}"
                                        aria-label="Tarif dasar {{ $skala }} dalam rupiah"
                                        style="width: 100%; min-width: 150px; padding: 8px; border: 1px solid #D5DFD8; border-radius: 6px;">
                                </td>
                                <td>
                                    <input type="hidden"
                                        name="tarif[{{ $skala }}][biaya_per_km]"
                                        id="tarif-km-{{ $loop->index }}"
                                        value="{{ $biayaPerKmInput }}">
                                    <input type="text" inputmode="numeric" autocomplete="off" maxlength="13"
                                        data-currency-input data-target="tarif-km-{{ $loop->index }}"
                                        value="{{ is_numeric($biayaPerKmInput) ? number_format((float) $biayaPerKmInput, 0, ',', '.') : '' }}"
                                        aria-label="Biaya per kilometer {{ $skala }} dalam rupiah"
                                        style="width: 100%; min-width: 150px; padding: 8px; border: 1px solid #D5DFD8; border-radius: 6px;">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 20px;">
                <button type="submit" class="btn-action-primary" style="background: #103F35; color: #FFFFFF; padding: 10px 18px; border: 0; border-radius: 6px; cursor: pointer;">
                    Simpan Tarif
                </button>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-currency-input]').forEach(function (display) {
                const hidden = document.getElementById(display.dataset.target);
                if (!hidden) {
                    return;
                }

                display.addEventListener('input', function () {
                    const digits = display.value.replace(/\D/g, '');
                    hidden.value = digits;
                    display.value = digits ? Number(digits).toLocaleString('id-ID') : '';
                });
            });
        });
    </script>
@endsection
