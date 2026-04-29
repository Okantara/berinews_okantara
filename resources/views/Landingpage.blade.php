<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Tailwind CSS (modern CDN setup) -->
    <script>
      window.tailwind = {
        config: {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                secondary: "#bb000f",
                primary: "#002068",
                background: "#fcf9f8",
                "on-surface": "#1c1b1b",
                "on-surface-variant": "#444653",
                "outline-variant": "#c4c5d5",
                "surface-container-high": "#eae7e7",
              },
              fontFamily: {
                display: ["Work Sans", "sans-serif"],
                body: ["Inter", "sans-serif"],
              },
            },
          },
        },
      };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fonts (optimized, no duplicate imports) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Work+Sans:wght@400;600;700;800;900&display=swap"
      rel="stylesheet"
    />

    <!-- Material Symbols -->
    <link
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
      rel="stylesheet"
    />

    <style>
      .news-ticker-container {
        overflow: hidden;
        white-space: nowrap;
      }

      .article-progress {
        height: 3px;
        background: #bb000f;
        position: fixed;
        top: 0;
        left: 0;
        width: 35%;
        z-index: 100;
      }
    </style>
  </head>

  <body class="bg-background text-on-surface font-body">
    <!-- progress bar -->
    <div class="article-progress"></div>

    <!-- NAVBAR -->
    <nav class="fixed top-0 w-full z-50 bg-white border-b shadow-sm">
      <div class="flex justify-between items-center h-16 max-w-7xl mx-auto px-6">
        <div class="text-2xl font-black text-red-600 font-display">
          K-BeriNews
        </div>

        <div class="hidden md:flex gap-6">
          <a class="text-red-600 font-bold uppercase text-sm" href="#">Ekonomi</a>
          <a class="text-slate-700 hover:text-red-600 text-sm font-semibold" href="#">Politik</a>
          <a class="text-slate-700 hover:text-red-600 text-sm font-semibold" href="#">Hukum</a>
          <a class="text-slate-700 hover:text-red-600 text-sm font-semibold" href="#">Hiburan</a>
          <a class="text-slate-700 hover:text-red-600 text-sm font-semibold" href="#">Teknologi</a>
          <a class="text-slate-700 hover:text-red-600 text-sm font-semibold" href="#">Video</a>
        </div>

        <div class="flex items-center gap-4">
          <button class="material-symbols-outlined text-slate-700">
            search
          </button>
          <button onclick="window.location='{{ route('login') }}'" class="px-4 py-2 border border-primary text-primary text-sm font-bold rounded-sm hover:bg-slate-100">
            Masuk
          </button>
        </div>
      </div>
    </nav>

    <!-- BREAKING NEWS -->
    <div class="mt-16 bg-secondary text-white py-2 overflow-hidden">
      <div class="max-w-7xl mx-auto px-6 flex items-center gap-4">
        <span class="bg-white text-secondary text-xs font-bold px-2 py-1 rounded-sm">
          BREAKING
        </span>
        <div class="news-ticker-container text-sm font-semibold italic">
          Pemerintah Umumkan Kebijakan Ekonomi Baru — IHSG Menguat — Cuaca Ekstrim Diprediksi Melanda Jawa.
        </div>
      </div>
    </div>

    <!-- MAIN -->
    <main class="max-w-7xl mx-auto px-6 pt-8">

      <!-- HERO SECTION -->
      <section class="grid lg:grid-cols-12 gap-6 mb-16">

        <div class="lg:col-span-8 relative rounded-lg overflow-hidden group">
          <img
            class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuA3G1Bz6uUYS-_42Ah18qIfWEYnHV5IGl5j0HJthpVDek5Vmj_3uqlmjz-9oaJ9GBmjLtMHaEiTIwdsNp731t2luJYMMsNWNaaoSFEODI42MtgRiscvYfxzAiLibJKOvEeyb8DAOIHgvYNvfTSNtrTx5AHIazY1DgaJc7LhPWVviurlGTE3WCbMFeD5N0Y98mG08gVIXLSWykF9SEhArKKpRx5x1vLSF87nZc01FMLMMn_XcUyXSzA7sBfxaUZh3BSfC04JESXzOGs"
            alt="news"
          />

          <div class="absolute inset-0 bg-gradient-to-t from-black/90 to-transparent flex flex-col justify-end p-8">
            <span class="bg-secondary text-white text-xs px-2 py-1 w-fit rounded-sm mb-3">
              Ekonomi
            </span>
            <h1 class="text-white text-3xl font-bold mb-2">
              Langkah Strategis BI Menghadapi Volatilitas Pasar Global
            </h1>
            <p class="text-white/80 text-sm max-w-xl">
              Bank Indonesia memperkuat kebijakan moneter untuk menjaga stabilitas rupiah.
            </p>
          </div>
        </div>

        <!-- sidebar trending -->
        <aside class="lg:col-span-4 bg-surface-container-high p-6 rounded-lg">
          <h2 class="text-secondary font-bold mb-4">Trending Now</h2>

          <div class="space-y-4 text-sm font-semibold">
            <p>01. Debat RUU Cipta Kerja</p>
            <p>02. Timnas Indonesia Bertanding</p>
            <p>03. Startup Ekspansi Asia</p>
            <p>04. Gerhana Matahari Total</p>
          </div>
        </aside>

      </section>

      <!-- NEWS GRID -->
      <section class="grid md:grid-cols-3 gap-6">

        <article class="bg-white border rounded overflow-hidden">
          <img class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAboihiknw-UK8-gmzeK-SCNdG6YtQJRyKl8MihYXnqhz3v4pzhU4loRzP0TUukyi_ntNSLhVOHVc1LZXMyDd4kP_hwgNW2EYpvJzmIkz865SMZ0pfb9zUfo39RLItUmAT0ThpMraFbive8ZH4Z3BoA7ZjkhTcP3f2LD-poc_0j3SAFxALuSCgAr28Rhwgb2Z21yi9cJmQTudefQ7OoU3OFcj00FKxnf2npAgFQjAO1tbYy-tJPCq9dXgHM3QHkjwynhuEUNE1kvY0" />
          <div class="p-4">
            <h3 class="font-bold">Peta Politik Pilkada</h3>
            <p class="text-sm text-slate-600">Analisis koalisi partai besar.</p>
          </div>
        </article>

        <article class="bg-white border rounded overflow-hidden">
          <img class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-QbMNw_T_7qBlon7F_r66OCq_HY73_41Cvl28lPp4Yeti9lDQ-Bpc4KsXBYaV_VOpqMFQWPxMLfeHwCZO-flN4MPPEDG6i8mT9JDoDEd_QF3mD2txF8nTCsHAuuyfHusBcFFWPEG4ZgC2pk9WdnWkFYRR8TrHkSsB6ux6LRrDM6LaWB6SeevbIXXdL6VrVXGfxs_w0OctJQRaFjG3A1ez2BD1QjZN3Kg0DoSE-UZ27WFyI2UDM9RjZPQJRwWFS8qzoPnJ9mVu11Y" />
          <div class="p-4">
            <h3 class="font-bold">AI di Pemerintahan</h3>
            <p class="text-sm text-slate-600">Digitalisasi layanan publik.</p>
          </div>
        </article>

        <article class="bg-white border rounded overflow-hidden">
          <img class="h-48 w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDzkRu7LUYtbwAilBJKZ8Q9bLrVsSdlzeF-C4u-bMCDHHVAV2EMz06pm63sj4wllcaouW3q2Cc-4MHIKoBvNQAsN_okSPOkqXmYNiqzw0RT5WnSDTQV3aW6qxlqMRCCmw5dD2I0HeMpFxpWzz9_i_J_ywQ9W0sZDWh2aXvguGQDLi9NHvhFewYpK_zfYZLdWL0cCS1KdDez2jXd40e4GNQW_NIF2oz3_llDU_dXhsKAUjJzQrWEXUbZhG4kGaLb8MRuG6VU7IAOP_8" />
          <div class="p-4">
            <h3 class="font-bold">Musisi Indonesia Go Internasional</h3>
            <p class="text-sm text-slate-600">Kolaborasi global artis lokal.</p>
          </div>
        </article>

      </section>

    </main>

    <!-- FOOTER -->
    <footer class="mt-16 border-t bg-slate-50">
      <div class="max-w-7xl mx-auto px-6 py-10 text-sm text-slate-600">
        © 2024 K-BeriNews. Suara Nasional Terpercaya.
        zzz
      </div>
    </footer>

  </body>
</html>