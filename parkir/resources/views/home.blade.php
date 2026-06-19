<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>{{ config('app.name', 'Master Parkir') }}</title>
        <style>
            body {
                margin: 0;
                font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                background: #f3f4f6;
                color: #111827;
            }
            .app {
                max-width: 1150px;
                margin: 0 auto;
                padding: 2.5rem 1.5rem;
            }
            .header {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                margin-bottom: 2rem;
            }
            .brand {
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.5rem 0.85rem;
                border-radius: 9999px;
                background: #1f2937;
                color: #f9fafb;
                font-weight: 700;
                letter-spacing: 0.02em;
            }
            .panel {
                background: #ffffff;
                border-radius: 24px;
                box-shadow: 0 24px 80px rgba(15, 23, 42, 0.12);
                padding: 2rem;
                border: 1px solid rgba(229, 231, 235, 0.75);
            }
            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                gap: 1rem;
                margin-top: 1.5rem;
            }
            .card {
                background: #f9fafb;
                border-radius: 18px;
                padding: 1.3rem 1.4rem;
                border: 1px solid rgba(229, 231, 235, 0.9);
            }
            .card strong {
                display: block;
                margin-bottom: 0.5rem;
                color: #4b5563;
                font-size: 0.95rem;
            }
            .card span {
                font-size: 2rem;
                font-weight: 700;
                color: #111827;
            }
            .section {
                margin-top: 2rem;
            }
            .section h2 {
                margin: 0 0 1rem;
                font-size: 1.25rem;
            }
            .button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.95rem 1.3rem;
                border-radius: 9999px;
                background: #111827;
                color: #ffffff;
                text-decoration: none;
                font-weight: 600;
            }
            .note {
                margin-top: 1.5rem;
                font-size: 0.95rem;
                color: #4b5563;
            }
        </style>
    </head>
    <body>
        <main class="app">
            <div class="header">
                <div>
                    <span class="brand">Master Parkir</span>
                    <h1 style="margin: 0.75rem 0 0; font-size: 2rem;">Dashboard Parkir Sederhana</h1>
                    <p style="margin: 0.75rem 0 0; color: #6b7280; max-width: 640px;">Ini adalah tampilan awal aplikasi parkir. Kamu bisa tambah rute, controller, dan database untuk menjalankan logika parkir kendaraan.</p>
                </div>
                <a class="button" href="#slots">Cek Slot</a>
            </div>

            <div class="panel">
                <div class="grid">
                    <div class="card">
                        <strong>Total Kapasitas</strong>
                        <span>120</span>
                    </div>
                    <div class="card">
                        <strong>Slot Tersedia</strong>
                        <span>96</span>
                    </div>
                    <div class="card">
                        <strong>Mobil Masuk</strong>
                        <span>24</span>
                    </div>
                    <div class="card">
                        <strong>Tarif / Jam</strong>
                        <span>Rp 3.000</span>
                    </div>
                </div>

                <div class="section" id="slots">
                    <h2>Ringkasan Parkir</h2>
                    <p style="color: #374151; line-height: 1.75;">Tampilan ini hanya contoh halaman depan untuk aplikasi parkir kamu. Nantinya di sini bisa ditambahkan tabel kendaraan, input nomor polisi, jam masuk, dan status slot parkir.</p>
                    <p class="note">Kalau ingin lanjut, aku bisa buatkan halaman CRUD kendaraan dan tabel parkir berikut route-nya.</p>
                </div>
            </div>
        </main>
    </body>
</html>
