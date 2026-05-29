<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algoritma Greedy Penukaran Uang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
            color: #fff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
        }

        .hero {
            padding: 70px 0 40px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.13);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 22px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(14px);
        }

        .result-card {
            background: #ffffff;
            color: #0f172a;
            border-radius: 18px;
            border: none;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
        }

        .money-box {
            background: #eff6ff;
            border-left: 5px solid #2563eb;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .step-box {
            background: #f8fafc;
            color: #0f172a;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 8px;
            border-left: 5px solid #22c55e;
        }

        .badge-money {
            background: #16a34a;
            font-size: 14px;
            padding: 8px 12px;
        }

        .btn-custom {
            background: #22c55e;
            color: white;
            font-weight: bold;
            border: none;
        }

        .btn-custom:hover {
            background: #16a34a;
            color: white;
        }

        .input-preview {
            font-size: 28px;
            font-weight: bold;
            color: #bbf7d0;
        }

        .section-title {
            font-weight: bold;
        }

        .animasi-step {
            opacity: 0;
            transform: translateX(-25px);
            transition: all 0.5s ease;
        }

        .animasi-step.show {
            opacity: 1;
            transform: translateX(0);
        }

        .alur-box {
            background: rgba(255, 255, 255, 0.13);
            border-radius: 18px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        footer {
            color: #cbd5e1;
            padding: 30px 0;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('greedy.index') }}">
            💰 Greedy Money Changer
        </a>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-4">

            <div class="col-lg-6">
                <h1 class="fw-bold display-5">
                    Simulasi Algoritma Greedy Penukaran Uang
                </h1>

                <p class="mt-3 fs-5">
                    Website ini digunakan untuk mensimulasikan cara kerja algoritma greedy dalam menentukan pecahan uang paling optimal berdasarkan nominal yang dimasukkan.
                </p>

                <div class="glass-card p-4 mt-4">
                    <h4 class="section-title">Apa itu Algoritma Greedy?</h4>
                    <p>
                        Algoritma greedy adalah metode penyelesaian masalah dengan memilih pilihan terbaik pada setiap langkah. Pada kasus penukaran uang, algoritma akan memilih pecahan terbesar terlebih dahulu, lalu melanjutkan ke pecahan berikutnya sampai nominal habis.
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="glass-card p-4">
                    <h3 class="fw-bold mb-3">Masukkan Nominal Uang</h3>

                    <form action="{{ route('greedy.hitung') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nominal Uang</label>
                            <input
                                type="number"
                                name="nominal"
                                id="nominal"
                                class="form-control form-control-lg"
                                placeholder="Contoh: 186000"
                                min="100"
                                value="{{ old('nominal', $nominal ?? '') }}"
                                required
                            >
                        </div>

                        @error('nominal')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="mb-3">
                            <p class="mb-1 fw-bold">Preview Nominal:</p>
                            <div class="input-preview" id="previewNominal">
                                Rp 0
                            </div>
                        </div>

                        <button type="submit" class="btn btn-custom btn-lg w-100">
                            Hitung Penukaran
                        </button>
                    </form>

                    <hr class="border-light">

                    <h5 class="fw-bold">Pecahan yang digunakan:</h5>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <span class="badge badge-money">100.000</span>
                        <span class="badge badge-money">50.000</span>
                        <span class="badge badge-money">20.000</span>
                        <span class="badge badge-money">10.000</span>
                        <span class="badge badge-money">5.000</span>
                        <span class="badge badge-money">2.000</span>
                        <span class="badge badge-money">1.000</span>
                        <span class="badge badge-money">500</span>
                        <span class="badge badge-money">200</span>
                        <span class="badge badge-money">100</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@if(isset($hasil))
<section class="pb-5">
    <div class="container">
        <div class="result-card p-4">
            <h2 class="fw-bold mb-3">Hasil Penukaran</h2>

            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="money-box">
                        Nominal Awal<br>
                        Rp {{ number_format($nominal, 0, ',', '.') }}
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="money-box">
                        Total Pecahan<br>
                        {{ $totalPecahan }} lembar/koin
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="money-box">
                        Sisa Uang<br>
                        Rp {{ number_format($sisa, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <h4 class="fw-bold">Daftar Pecahan yang Dipakai</h4>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Pecahan Uang</th>
                            <th>Jumlah</th>
                            <th>Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>Rp {{ number_format($item['pecahan'], 0, ',', '.') }}</td>
                                <td>{{ $item['jumlah'] }}</td>
                                <td>Rp {{ number_format($item['pecahan'] * $item['jumlah'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <h4 class="fw-bold mt-4">Animasi Langkah-Langkah Algoritma Greedy</h4>

            <p>
                Klik tombol di bawah untuk melihat proses greedy berjalan satu per satu.
            </p>

            <button type="button" class="btn btn-success mb-3" onclick="mulaiSimulasi()">
                Mulai Simulasi
            </button>

            <button type="button" class="btn btn-secondary mb-3" onclick="resetSimulasi()">
                Reset Simulasi
            </button>

            <div id="simulasiContainer" class="mt-3"></div>

            <div id="statusSimulasi" class="alert alert-info mt-3 d-none">
                Simulasi sedang berjalan...
            </div>

            <div class="alert alert-success mt-4">
                Kesimpulan: Algoritma greedy memilih pecahan terbesar terlebih dahulu agar jumlah lembar/koin yang digunakan menjadi lebih sedikit.
            </div>

            <a href="{{ route('greedy.index') }}" class="btn btn-primary mt-2">
                Hitung Nominal Baru
            </a>
        </div>
    </div>
</section>
@endif

<section class="pb-5">
    <div class="container">
        <div class="alur-box">
            <h3 class="fw-bold">Alur Kerja Algoritma</h3>

            <ol class="fs-5 mt-3">
                <li>User memasukkan nominal uang.</li>
                <li>Sistem menyediakan daftar pecahan uang dari terbesar ke terkecil.</li>
                <li>Algoritma memilih pecahan terbesar yang nilainya tidak melebihi sisa uang.</li>
                <li>Sisa uang dikurangi berdasarkan pecahan yang dipilih.</li>
                <li>Proses diulang sampai sisa uang bernilai 0 atau tidak bisa ditukar lagi.</li>
                <li>Hasil penukaran ditampilkan ke halaman web.</li>
            </ol>
        </div>
    </div>
</section>

<footer class="text-center">
    <p class="mb-0">
        Dibuat untuk simulasi algoritma greedy pada kasus penukaran uang.
    </p>
</footer>

<script>
    const inputNominal = document.getElementById('nominal');
    const previewNominal = document.getElementById('previewNominal');

    function formatRupiah(angka) {
        if (!angka || angka < 0) {
            return 'Rp 0';
        }

        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(angka);
    }

    function updatePreview() {
        previewNominal.innerText = formatRupiah(inputNominal.value);
    }

    inputNominal.addEventListener('input', updatePreview);
    updatePreview();
</script>

@if(isset($hasil))
<script>
    const langkahGreedy = @json($langkah ?? []);
    const simulasiContainer = document.getElementById('simulasiContainer');
    const statusSimulasi = document.getElementById('statusSimulasi');

    let prosesSimulasi = null;

    function mulaiSimulasi() {
        resetSimulasi();

        let index = 0;

        statusSimulasi.classList.remove('d-none');
        statusSimulasi.className = 'alert alert-info mt-3';
        statusSimulasi.innerText = 'Simulasi sedang berjalan...';

        prosesSimulasi = setInterval(function () {
            if (index < langkahGreedy.length) {
                const div = document.createElement('div');
                div.className = 'step-box animasi-step';
                div.innerHTML = '<strong>Langkah ' + (index + 1) + ':</strong> ' + langkahGreedy[index];

                simulasiContainer.appendChild(div);

                setTimeout(function () {
                    div.classList.add('show');
                }, 100);

                index++;
            } else {
                clearInterval(prosesSimulasi);
                statusSimulasi.className = 'alert alert-success mt-3';
                statusSimulasi.innerText = 'Simulasi selesai. Semua pecahan sudah diproses menggunakan algoritma greedy.';
            }
        }, 900);
    }

    function resetSimulasi() {
        clearInterval(prosesSimulasi);
        simulasiContainer.innerHTML = '';
        statusSimulasi.classList.add('d-none');
    }
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>