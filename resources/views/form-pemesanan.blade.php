<!DOCTYPE html>
<html>

<head>
    <title>Form Pemesanan</title>
    <meta charset="utf-8">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-lg">
        <h1 class="text-2xl font-bold mb-6 text-center text-gray-800">Form Pemesanan Tiket</h1>

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Pesan sukses / gagal dari session --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form id="pesananForm" action="{{ route('pesanan.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-medium">Nama</label>
                <input type="text" name="nama" required
                    class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Nomor Identitas</label>
                <input type="text" name="nomor_identitas" id="nomor_identitas" pattern="\d{16}" minlength="16"
                    maxlength="16" required placeholder="Masukkan 16 digit nomor identitas"
                    class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
                <p id="identitasError" class="text-red-500 text-sm mt-1 hidden">
                    Nomor identitas harus 16 digit angka.
                </p>
            </div>



            <div>
                <label class="block text-gray-700 font-medium">No HP</label>
                <input type="number" name="no_hp" required
                    class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Tempat Wisata</label>
                <select id="tempat_wisata_id" name="tempat_wisata_id" required
                    class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
                    <option value="">--Pilih--</option>
                    @foreach ($tempatWisatas as $tw)
                        <option value="{{ $tw->id }}" data-harga="{{ $tw->harga }}"
                            {{ (string) old('tempat_wisata_id', $selectedId ?? '') === (string) $tw->id ? 'selected' : '' }}>
                            {{ $tw->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan" required
                    class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Pengunjung Dewasa</label>
                <input type="number" id="dewasa" name="pengunjung_dewasa" min="0"
                    value="{{ old('pengunjung_dewasa', 0) }}" required
                    class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
            </div>

            <div>
                <label class="block text-gray-700 font-medium">Pengunjung Anak</label>
                <input type="number" id="anak" name="pengunjung_anak" min="0"
                    value="{{ old('pengunjung_anak', 0) }}" required
                    class="w-full border rounded-lg p-2 mt-1 focus:ring focus:ring-blue-200">
            </div>

            {{-- Hidden input untuk harga dan total bayar --}}
            <input type="hidden" id="harga_tiket" name="harga_tiket" value="{{ old('harga_tiket', 0) }}">
            <input type="hidden" id="total_bayar" name="total_bayar" value="{{ old('total_bayar', 0) }}">

            <div id="displayHarga" class="font-semibold text-purple-700 mt-2">Harga Tiket: -</div>
            <div id="hasil" class="font-semibold text-blue-700 mt-2"></div>

            <div class="flex gap-2 mt-4">
                <button type="button" id="btnHitung"
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 rounded-lg shadow">
                    Hitung Total
                </button>
                <button type="submit"
                    class="flex-1 bg-purple-500 hover:bg-purple-600 text-white font-semibold py-2 rounded-lg shadow">
                    Pesan
                </button>
                <a href="{{ route('app') }}"
                    class="flex-1 justify-center items-center flex bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded-lg shadow">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('tempat_wisata_id');
            const dewasaInput = document.getElementById('dewasa');
            const anakInput = document.getElementById('anak');
            const hargaInput = document.getElementById('harga_tiket');
            const totalInput = document.getElementById('total_bayar');
            const hasilDiv = document.getElementById('hasil');
            const displayHarga = document.getElementById('displayHarga');
            const btnHitung = document.getElementById('btnHitung');
            const form = document.getElementById('pesananForm');
            const identitasInput = document.getElementById('nomor_identitas');
            const identitasError = document.getElementById('identitasError');

            function getSelectedHarga() {
                const opt = select.options[select.selectedIndex];
                if (!opt) return 0;
                const h = opt.getAttribute('data-harga');
                const parsed = parseFloat(h);
                return Number.isFinite(parsed) ? parsed : 0;
            }

            function formatIDR(number) {
                return number.toLocaleString('id-ID');
            }

            function updateHargaDisplay() {
                const harga = getSelectedHarga();
                if (harga > 0) {
                    displayHarga.textContent = `Harga Tiket: Rp ${formatIDR(harga)}`;
                } else {
                    displayHarga.textContent = 'Harga Tiket: -';
                }
                hargaInput.value = harga;
            }

            function hitungTotal() {
                const harga = getSelectedHarga();
                const dewasa = parseInt(dewasaInput.value) || 0;
                const anak = parseInt(anakInput.value) || 0;

                const total = Math.round((dewasa * harga) + (anak * (harga * 0.5)));

                hargaInput.value = harga;
                totalInput.value = total;

                hasilDiv.textContent = `Total Bayar: Rp ${formatIDR(total)}`;
            }

            // Event harga
            updateHargaDisplay();
            select.addEventListener('change', updateHargaDisplay);

            btnHitung.addEventListener('click', function() {
                if (!select.value) {
                    alert('Pilih tempat wisata terlebih dahulu.');
                    return;
                }
                hitungTotal();
            });

            // Validasi sebelum submit
            form.addEventListener('submit', function(e) {
                const total = parseFloat(totalInput.value) || 0;
                const identitas = identitasInput.value.trim();
                const identitasValid = /^\d{16}$/.test(identitas);

                if (!identitasValid) {
                    e.preventDefault();
                    identitasError.classList.remove('hidden');
                    identitasInput.classList.add('border-red-500');
                    return false;
                } else {
                    identitasError.classList.add('hidden');
                    identitasInput.classList.remove('border-red-500');
                }

                if (total <= 0) {
                    e.preventDefault();
                    alert('Silakan hitung total terlebih dahulu.');
                    return false;
                }
            });
        });
    </script>


</body>

</html>
