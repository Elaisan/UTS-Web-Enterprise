<!--
Bagus Banil Mustopa
41523010011
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Frame Bootstrap Example - Skema Tabel</title>

    <!-- ✅ Bootstrap CDN -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    />

    <style>
        body {
            background: #ffffffff;
        }

        /* Table layout grid */
        .frame-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border: 3px solid #e96b00;
            gap: 0;
        }

        .frame-cell {
            border: 2px solid #ff9a33;
            background: #ffe5c2;
            padding: 15px;
            min-height: 140px;
        }

        /* Row 1: full width */
        .header-row {
            grid-column: 1 / span 3;
            background: #ff8c00;
            color: white;
            text-align: center;
            padding: 20px 10px;
            font-weight: bold;
            font-size: 20px;
        }

        /* Row 2 = 2 cells */
        .row-2 {
            grid-column: 1 / span 3;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        /* Row 3 = 3 cells (default) */

        .scroll-text {
            overflow: hidden;
            white-space: nowrap;
            display: block;
        }

        .scroll-text span {
            display: inline-block;
            animation: scroll-left 10s linear infinite;
        }

        @keyframes scroll-left {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .blink {
            animation: blink 1s linear infinite;
        }

        @keyframes blink {
            50% { opacity: 0; }
        }

        img {
            max-width: 100%;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container my-5">

    <div class="frame-grid">

        <!-- ✅ ROW 1 -->
        <div class="header-row">
            First Frame: Name and Address
        </div>

        <!-- ✅ ROW 2 (Second + Third) -->
        <div class="row-2">
            <div class="frame-cell">
                <h6 class="fw-bold">Second frame</h6>
                <p>Bulleted list of qualifications</p>
                <ul>
                    <li>Sarjana Teknik Informatika</li>
                    <li>Certified Web Developer</li>
                    <li>3+ Tahun Pengalaman</li>
                </ul>
            </div>

            <div class="frame-cell">
                <h6 class="fw-bold">Third frame</h6>
                <p>Links to favourite sites</p>
                <ul>
                    <li><a href="https://google.com" target="_blank"> Google</a></li>
                    <li><a href="https://github.com" target="_blank"> GitHub</a></li>
                    <li><a href="https://stackoverflow.com" target="_blank"> Stack Overflow</a></li>
                </ul>
            </div>
        </div>

        <!-- ✅ ROW 3 (Fourth + Fifth + Sixth) -->
        <div class="frame-cell">
            <h6 class="fw-bold">Fourth frame</h6>
            <p>Scrolling message</p>

            <div class="scroll-text bg-light rounded border p-2">
                <span>
                    🌟 Pendaftaran dibuka hingga 30 November. Daftar Sekarang! 🌟
                </span>
            </div>
        </div>

        <div class="frame-cell">
            <h6 class="fw-bold">Fifth frame</h6>
            <p>Blinking reminders</p>

            <p class="blink fw-bold text-danger fs-6 mb-1">
                ⚠ Jangan lupa submit laporan hari ini!
            </p>
            <small>Deadline: pukul 23.59</small>
        </div>

        <div class="frame-cell text-center">
            <h6 class="fw-bold">Sixth frame</h6>
            <p>Image</p>

            <p>Image (GIF)</p>
            <img
                src="https://media1.tenor.com/m/_foBVNxSeFsAAAAC/mr-fresh-mr-fresh-cat.gif"
                alt="Mr Fresh Cat GIF"
                class="img-fluid rounded"
                style="max-height: 100px; object-fit: contain;" /* Menjaga agar GIF tidak terlalu besar */
            />
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>