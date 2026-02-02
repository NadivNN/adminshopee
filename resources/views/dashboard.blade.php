<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Shopee - Ternity Premium</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('logo.jpeg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { animation: fadeInPage 0.8s ease-in-out; -webkit-tap-highlight-color: transparent; }
        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #0b0f1a; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
    </style>
</head>
<body class="bg-[#0b0f1a] text-slate-300 min-h-screen pb-10">

    <header class="sticky top-0 z-40 flex justify-between items-center px-4 md:px-6 py-4 bg-[#0f172a]/80 backdrop-blur-md border-b border-slate-800">
        <div class="flex items-center gap-2 md:gap-3">
            <img src="{{ asset('logo.jpeg') }}" class="w-8 h-8 md:w-10 md:h-10 rounded-full border border-[#c5a059]">
            <div class="flex flex-col">
                <span class="font-bold text-white text-[11px] md:text-base leading-none">Admin Shopee</span>
                <span class="text-[9px] md:text-[10px] text-slate-500 uppercase tracking-widest mt-1">Ternity Premium</span>
            </div>
        </div>

        <div class="flex gap-2 items-center">
            <a href="{{ route('logout') }}"
               class="bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white px-3 py-1.5 md:px-4 md:py-2 rounded-lg text-[10px] md:text-xs font-bold transition border border-red-500/20 uppercase">
                LOGOUT
            </a>
        </div>
    </header>

    <main class="flex flex-col items-center justify-start pt-6 md:pt-12 px-3 md:px-4">
        <div class="w-full max-w-4xl bg-[#0f172a] rounded-2xl border border-slate-800 shadow-2xl overflow-hidden mb-6">
            <div class="p-5 md:p-6">
                <h1 class="text-base md:text-lg font-bold text-white uppercase tracking-wider text-center md:text-left">Stok Produk Shopee</h1>

                <div class="grid grid-cols-2 md:flex md:flex-wrap gap-2 mt-6">
                    @foreach(['Canva', 'Netflix', 'PrimeVideo', 'Spotify', 'Viu', 'CapCut', 'AlightMotion'] as $produk)
                    @php $key = strtolower($produk); @endphp
                    <button onclick="selectProduct('{{ $key }}', '{{ $produk }}')" id="tab-{{ $key }}"
                        class="tab-btn px-4 py-3 rounded-xl border border-slate-800 bg-[#161e31] hover:bg-slate-700 transition text-[10px] md:text-xs font-bold uppercase tracking-tight">
                        {{ $produk }}
                    </button>
                    @endforeach
                </div>
            </div>

            <div id="content-area" class="hidden border-t border-slate-800 p-6 md:p-8 text-center bg-[#0d121f]">
                <div class="mb-6">
                    <h2 id="display-name" class="text-3xl md:text-4xl font-black text-white uppercase tracking-tighter italic"></h2>
                    <p class="text-blue-500 font-mono text-[10px] md:text-sm mt-1 uppercase tracking-widest font-bold">SISA STOK: <span id="display-count" class="font-bold text-lg">0</span></p>
                </div>

                <div class="flex flex-col items-center gap-4 mb-10">
                    <button onclick="ambilAkun()" id="btn-ambil" class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white px-12 py-4 rounded-2xl font-black shadow-lg shadow-blue-900/20 transition transform active:scale-95 text-xs md:text-sm uppercase tracking-widest">
                        KLIK AMBIL STOK
                    </button>
                    <button onclick="openModalAdd()" class="text-[10px] text-slate-500 hover:text-blue-400 underline transition uppercase tracking-widest font-bold">
                        + Tambah Akun Baru
                    </button>
                </div>

                <div class="text-left mb-10">
                    <h3 class="text-white font-bold mb-4 text-xs border-l-4 border-blue-600 pl-3 uppercase italic">Daftar Stok Ready</h3>
                    <div class="overflow-hidden rounded-xl border border-slate-800">
                        <table class="w-full text-left text-slate-400">
                            <thead class="text-[9px] md:text-[10px] uppercase bg-[#161e31] text-slate-500 border-b border-slate-800">
                                <tr>
                                    <th class="px-4 py-3 hidden md:table-cell">ID</th>
                                    <th id="th-content" class="px-4 py-3 text-sm">Email / Content</th>
                                    <th id="th-password" class="px-4 py-3 hidden md:table-cell text-sm">Password</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="stock-table-body" class="divide-y divide-slate-800 text-sm md:text-base font-semibold text-white"></tbody>
                        </table>
                    </div>
                </div>

                <div id="expired-section" class="hidden w-full bg-red-900/10 rounded-2xl border border-red-900/20 overflow-hidden text-left">
                    <div class="p-4 bg-red-900/20 flex justify-between items-center border-b border-red-900/30">
                        <h3 class="text-red-500 font-bold text-xs uppercase tracking-widest">⚠️ Akun Kadaluarsa (Usage Full)</h3>
                        <span class="text-[9px] text-red-500/80 italic font-bold">Limit 5/5 Slot</span>
                    </div>
                    <div class="p-2 overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="text-[10px] uppercase text-white border-b border-red-900/30 bg-red-900/20 font-bold">
                                <tr>
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Password</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="expired-table-body" class="divide-y divide-red-900/10 text-sm md:text-base font-bold text-red-100 italic"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="modalAdd" class="hidden fixed inset-0 bg-black/95 flex items-center justify-center p-4 z-50 backdrop-blur-sm">
        <div class="bg-[#0f172a] border border-slate-800 w-full max-w-lg rounded-2xl p-6 shadow-2xl">
            <h2 class="text-lg font-bold text-white mb-4 italic uppercase">Tambah Stok: <span id="modal-title" class="text-blue-500"></span></h2>
            <textarea id="list_akun" rows="8"
                class="w-full bg-[#0b0f1a] border border-slate-800 rounded-xl p-4 text-base text-white font-mono focus:border-blue-500 outline-none placeholder:text-slate-700 leading-relaxed"
                placeholder="email:password (Satu baris satu akun)"></textarea>
            <div class="flex flex-col gap-2 mt-6">
                <button onclick="simpanStok()" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-black text-xs uppercase tracking-widest transition shadow-lg active:scale-95">SIMPAN STOK</button>
                <button onclick="closeModalAdd()" class="w-full py-3 text-[10px] text-slate-500 font-bold uppercase tracking-widest hover:text-white">Batal</button>
            </div>
        </div>
    </div>

    <script>
        let currentType = '';
        let stockCounts = @json($counts);

        function selectProduct(type, name) {
            currentType = type;

            // Reset semua tab
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-blue-500', 'bg-blue-600/10', 'text-blue-400');
                btn.classList.add('border-slate-800', 'bg-[#161e31]', 'text-slate-300');
            });

            // Aktifkan tab yang dipilih
            const activeTab = document.getElementById('tab-' + type);
            activeTab.classList.add('border-blue-500', 'bg-blue-600/10', 'text-blue-400');
            activeTab.classList.remove('border-slate-800', 'bg-[#161e31]', 'text-slate-300');

            // Tampilkan content area
            document.getElementById('content-area').classList.remove('hidden');
            document.getElementById('display-name').innerText = name;
            document.getElementById('display-count').innerText = stockCounts[type] || 0;

            // Load stock list
            loadStockList(type);
        }

        function loadStockList(type) {
            const tbody = document.getElementById('stock-table-body');
            const expiredBody = document.getElementById('expired-table-body');
            const expiredSection = document.getElementById('expired-section');
            const thContent = document.getElementById('th-content');
            const thPassword = document.getElementById('th-password');

            // Atur header tabel berdasarkan type
            if (type === 'canva') {
                thContent.innerText = 'LINK INVITE';
                thPassword.style.display = 'none';
            } else {
                thContent.innerText = 'EMAIL / CONTENT';
                thPassword.style.display = window.innerWidth > 768 ? 'table-cell' : 'none';
            }

            tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-8 text-center text-slate-700 text-[10px] italic tracking-widest uppercase text-white font-bold">Memuat stok...</td></tr>';

            fetch(`/get-stock-list?type=${type}`)
                .then(res => res.json())
                .then(data => {
                    tbody.innerHTML = '';
                    expiredBody.innerHTML = '';
                    let hasExpired = false;

                    data.forEach(acc => {
                        let parts = acc.content.split(':');

                        // Akun yang sudah expired (hanya Netflix & PrimeVideo)
                        if (acc.is_expired) {
                            hasExpired = true;
                            expiredBody.innerHTML += `
                            <tr class="hover:bg-red-900/5 transition-colors border-b border-red-900/10" id="row-${acc.id}">
                                <td class="px-4 py-4 font-mono text-slate-600 w-10 text-xs">${acc.id}</td>
                                <td class="px-4 py-4 text-red-100 font-bold text-sm md:text-base italic">${parts[0]}</td>
                                <td class="px-4 py-4 text-red-100 font-mono italic text-sm md:text-base">${parts[1] || '---'}</td>
                                <td class="px-4 py-4 text-center">
                                    <button onclick="hapusStok(${acc.id})" class="text-red-500/30 hover:text-red-500 transition transform hover:scale-125">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>`;
                        } else {
                            // Akun yang masih aktif
                            let passwordCol = (type === 'canva' || window.innerWidth <= 768) ? '' : `<td class="px-4 py-3 text-slate-600 font-mono italic text-sm">********</td>`;

                            tbody.innerHTML += `
                            <tr class="hover:bg-slate-800/30 transition-colors border-b border-slate-800/50" id="row-${acc.id}">
                                <td class="px-4 py-4 text-slate-600 font-mono text-xs hidden md:table-cell">${acc.id}</td>
                                <td class="px-4 py-4 text-white font-bold break-all leading-relaxed italic">
                                    ${acc.display_email}
                                    ${(type === 'netflix' || type === 'primevideo') ? '<span class="text-blue-500 text-[10px] ml-1 font-black">(' + acc.usage_count + '/5)</span>' : ''}
                                </td>
                                ${passwordCol}
                                <td class="px-4 py-4 text-center">
                                    <button onclick="hapusStok(${acc.id})" class="text-red-500/40 hover:text-red-500 p-2 transition transform hover:scale-125">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>`;
                        }
                    });

                    // Tampilkan/sembunyikan section expired
                    expiredSection.classList.toggle('hidden', !hasExpired);

                    if (tbody.innerHTML === '') {
                        tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-12 text-center text-slate-700 text-[10px] tracking-widest uppercase italic tracking-tighter font-black">TIDAK ADA STOK TERSEDIA</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error loading stock:', error);
                    tbody.innerHTML = '<tr><td colspan="4" class="px-4 py-12 text-center text-red-500 text-[10px] tracking-widest uppercase italic tracking-tighter font-black">ERROR MEMUAT DATA</td></tr>';
                });
        }

        async function ambilAkun() {
            const btn = document.getElementById('btn-ambil');
            const originalText = btn.innerText;
            btn.disabled = true;
            btn.innerText = 'MENGAMBIL...';

            try {
                const res = await fetch(`/take-account?type=${currentType}`);
                const data = await res.json();

                btn.disabled = false;
                btn.innerText = originalText;

                if (data.success) {
                    // Copy ke clipboard
                    await navigator.clipboard.writeText(data.data);

                    // Update count LANGSUNG
                    const countsRes = await fetch('/get-counts');
                    const counts = await countsRes.json();
                    stockCounts = counts;
                    document.getElementById('display-count').innerText = stockCounts[currentType] || 0;

                    // Reload stock list LANGSUNG
                    loadStockList(currentType);

                    // Tampilkan notifikasi sukses
                    Swal.fire({
                        title: 'BERHASIL!',
                        html: `<pre class="text-left text-sm font-mono bg-slate-900 p-4 rounded-lg mt-2 whitespace-pre-wrap">${data.data}</pre><p class="mt-3 text-green-400 font-bold">✓ Data Berhasil Disalin ke Clipboard!</p>`,
                        icon: 'success',
                        background: '#0f172a',
                        color: '#fff',
                        confirmButtonColor: '#2563eb',
                        confirmButtonText: 'OK'
                    });
                } else {
                    Swal.fire({
                        title: 'STOK HABIS!',
                        text: data.message || 'Stok sudah kosong.',
                        icon: 'error',
                        background: '#0f172a',
                        color: '#fff',
                        confirmButtonColor: '#ef4444'
                    });
                }
            } catch (error) {
                btn.disabled = false;
                btn.innerText = originalText;
                console.error('Error:', error);
                Swal.fire({
                    title: 'ERROR!',
                    text: 'Terjadi kesalahan saat mengambil stok',
                    icon: 'error',
                    background: '#0f172a',
                    color: '#fff'
                });
            }
        }

        async function hapusStok(id) {
            const result = await Swal.fire({
                title: 'HAPUS DATA?',
                text: 'Data akan dihapus permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                background: '#0f172a',
                color: '#fff',
                confirmButtonText: 'YA, HAPUS!',
                cancelButtonText: 'Batal'
            });

            if (result.isConfirmed) {
                try {
                    const res = await fetch(`/delete-stock/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                    const data = await res.json();

                    if(data.success) {
                        // Update count LANGSUNG
                        const countsRes = await fetch('/get-counts');
                        const counts = await countsRes.json();
                        stockCounts = counts;
                        document.getElementById('display-count').innerText = stockCounts[currentType] || 0;

                        // Reload stock list LANGSUNG
                        loadStockList(currentType);

                        // Tampilkan notifikasi
                        Swal.fire({
                            title: 'TERHAPUS!',
                            text: 'Data berhasil dihapus',
                            icon: 'success',
                            background: '#0f172a',
                            color: '#fff',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'ERROR!',
                        text: 'Gagal menghapus data',
                        icon: 'error',
                        background: '#0f172a',
                        color: '#fff'
                    });
                }
            }
        }

        function openModalAdd() {
            document.getElementById('modal-title').innerText = currentType.toUpperCase();
            document.getElementById('modalAdd').classList.remove('hidden');
            document.getElementById('list_akun').focus();
        }

        function closeModalAdd() {
            document.getElementById('modalAdd').classList.add('hidden');
            document.getElementById('list_akun').value = '';
        }

        async function simpanStok() {
            const list = document.getElementById('list_akun').value;

            if(!list.trim()) {
                Swal.fire({
                    title: 'PERHATIAN!',
                    text: 'Silakan masukkan data akun terlebih dahulu',
                    icon: 'warning',
                    background: '#0f172a',
                    color: '#fff'
                });
                return;
            }

            try {
                const res = await fetch('/store-stock', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        type: currentType,
                        list_akun: list
                    })
                });
                const data = await res.json();

                if(data.success) {
                    closeModalAdd();

                    // Update count LANGSUNG
                    const countsRes = await fetch('/get-counts');
                    const counts = await countsRes.json();
                    stockCounts = counts;
                    document.getElementById('display-count').innerText = stockCounts[currentType] || 0;

                    // Reload stock list LANGSUNG
                    loadStockList(currentType);

                    // Tampilkan notifikasi
                    Swal.fire({
                        title: 'BERHASIL!',
                        text: 'Stok berhasil ditambahkan',
                        icon: 'success',
                        background: '#0f172a',
                        color: '#fff',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    title: 'ERROR!',
                    text: 'Gagal menyimpan stok',
                    icon: 'error',
                    background: '#0f172a',
                    color: '#fff'
                });
            }
        }

        // Close modal ketika klik di luar
        document.getElementById('modalAdd').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModalAdd();
            }
        });
    </script>
</body>
</html>
