

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>KICKS — Toko Sepatu Modern</title>
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-16453856958"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-16453856958');
</script>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .shadow-glow{box-shadow:0 14px 36px rgba(59,130,246,.35)}
    
    .muted{ color:#f4e6d7 }
    /* Gambar banner mobile */
    .mobile-only-banner {
      display: none;
      width: 100%;
    }
     .mobile-only-banner img {
      display: block;
      width: 100%;
      height: 100vh;
      object-fit: contain;
      border: none;
      margin: 0;
      padding: 0;
    }
    
    /* Responsive behavior */
    @media (max-width: 768px) {
      body {
        background-color: black !important;
      }
      .mobile-only-banner {
        display: block;
      }
      .zxc {
        display: none;
      }
    }
  </style>
  </head>

    <a href="https://jabartoko.site/register?referral_code=googleads"
     class="mobile-only-banner" target="_blank">
    <img src="https://gambarjabar.site/img/googleads.png" alt="Promo Mobile" loading="lazy" />
  </a>
<body>
  <div class="zxc">
  <header>
    <nav class="nav">
      <div class="brand">
        <span class="dot"></span>
        <span></span>
      </div>
      <div class="nav-cta">
        <a href="#" id="navWhatsApp" class="btn"></a>
      </div>
    </nav>
  </header> 
<body class="bg-neutral-950 text-neutral-100 antialiased">
  <!-- NAV -->
  <header class="sticky top-0 z-50 bg-neutral-900/80 backdrop-blur border-b border-neutral-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-500 to-cyan-400"></div>
        <span class="font-semibold tracking-wide">KICKS</span>
      </div>
      <nav class="hidden md:flex items-center gap-8 text-sm text-neutral-300">
        <a href="#koleksi" class="hover:text-white">Koleksi</a>
        <a href="#sale" class="hover:text-white">Sale</a>
        <a href="#faq" class="hover:text-white">FAQ</a>
        <a href="#kontak" class="hover:text-white">Kontak</a>
      </nav>
      <button id="cartBtn" class="relative inline-flex items-center gap-2 rounded-full border border-neutral-700 px-4 py-2 bg-neutral-900 hover:bg-neutral-800">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-5 h-5"><path d="M2.25 3a.75.75 0 000 1.5h1.386l.401 2.412 1.28 7.68A3.75 3.75 0 008.999 18h7.002a3.75 3.75 0 003.68-3.03l1.09-5.45A.75.75 0 0020.999 9H6.44l-.3-1.8H21.75a.75.75 0 000-1.5H5.79l-.2-1.2A1.5 1.5 0 004.116 3H2.25z"/></svg>
        <span>Keranjang</span>
        <span id="cartCount" class="absolute -top-2 -right-2 text-xs bg-blue-500 text-white rounded-full px-2 py-0.5">0</span>
      </button>
    </div>
  </header>

  <!-- HERO -->
  <section class="bg-neutral-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-10 items-center py-12 lg:py-20">
      <div>
        <p class="inline-flex items-center gap-2 text-xs font-medium bg-neutral-800 px-3 py-1 rounded-full text-neutral-300">Rilis Baru • SS25</p>
        <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold leading-tight">
          Sepatu Modern & Nyaman<br/>Untuk Setiap Langkah
        </h1>
        <p class="mt-4 max-w-xl text-neutral-300">Sneakers harian, running ringan, sampai boots kasual. Material premium, bantalan empuk, dan desain clean yang mudah dipadu-padankan.</p>
        <div class="mt-8 flex flex-wrap gap-4">
          <a href="#koleksi" class="shadow-glow inline-flex items-center justify-center px-6 py-3 rounded-full bg-blue-500 text-white font-semibold">Belanja Sekarang</a>
          <a href="#sale" class="inline-flex items-center justify-center px-6 py-3 rounded-full border border-neutral-700 bg-neutral-900 font-semibold">Lihat Promo</a>
        </div>
      </div>
      <div class="rounded-3xl overflow-hidden ring-1 ring-neutral-800">
        <img alt="sneakers hero" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1600&auto=format&fit=crop"/>
      </div>
    </div>
  </section>

  <!-- FILTER BAR -->
  <section id="koleksi" class="border-t border-neutral-800 bg-neutral-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-wrap items-center justify-between gap-4">
      <div class="flex items-center gap-3 text-sm">
        <label class="text-neutral-300">Kategori</label>
        <select id="filterCat" class="rounded-full border border-neutral-700 bg-neutral-900 px-3 py-1.5 text-sm">
          <option value="all">Semua</option>
          <option value="sneakers">Sneakers</option>
          <option value="running">Running</option>
          <option value="boots">Boots</option>
          <option value="sandals">Sandals</option>
        </select>
        <label class="ml-4 text-neutral-300">Ukuran</label>
        <select id="filterSize" class="rounded-full border border-neutral-700 bg-neutral-900 px-3 py-1.5 text-sm">
          <option value="all">Semua</option>
          <option>38</option><option>39</option><option>40</option><option>41</option><option>42</option><option>43</option>
        </select>
      </div>
      <div class="text-sm text-neutral-300">Gratis ongkir min. Rp299.000 • COD tersedia</div>
    </div>
  </section>

  <!-- PRODUCTS GRID -->
  <section class="bg-neutral-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-6" id="grid"></div>
  </section>

  <!-- SALE STRIP -->
  <section id="sale" class="bg-gradient-to-r from-blue-500/20 via-cyan-500/20 to-blue-500/20 border-y border-neutral-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-center">
      <p class="text-sm">Diskon s.d. <span class="font-semibold">30%</span> untuk koleksi SS25 • Gunakan kode: <span class="font-mono">KICKS30</span></p>
    </div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="py-16 bg-neutral-950 border-t border-neutral-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-2xl sm:text-3xl font-bold">Pertanyaan Umum</h2>
      <div class="mt-6 divide-y divide-neutral-800 bg-neutral-900 rounded-2xl border border-neutral-800 overflow-hidden">
        <details class="group p-5">
          <summary class="cursor-pointer list-none flex items-center justify-between font-medium">Bahan & kenyamanan?
            <span class="text-neutral-400 group-open:rotate-180 transition">⌄</span>
          </summary>
          <p class="mt-3 text-neutral-300">Insole cushioned EVA, upper breathable knit/synthetic leather, outsole karet anti‑selip.</p>
        </details>
        <details class="group p-5">
          <summary class="cursor-pointer list-none flex items-center justify-between font-medium">Pengiriman & retur?
            <span class="text-neutral-400 group-open:rotate-180 transition">⌄</span>
          </summary>
          <p class="mt-3 text-neutral-300">Kirim tiap hari kerja. Retur/penukaran ukuran 7 hari, syarat & ketentuan berlaku.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer id="kontak" class="bg-neutral-950 border-t border-neutral-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 text-sm text-neutral-300 flex flex-col sm:flex-row items-center justify-between gap-4">
      <p>© 2025 KICKS. All rights reserved.</p>
      <div class="flex items-center gap-6">
        <a href="#" class="hover:text-white">TOS</a>
        <a href="#" class="hover:text-white">Privasi</a>
        <a href="#" class="hover:text-white">WhatsApp</a>
      </div>
    </div>
  </footer>

  <!-- CART DRAWER -->
  <aside id="cart" class="fixed inset-y-0 right-0 w-full max-w-md bg-neutral-900 border-l border-neutral-800 shadow-2xl translate-x-full transition-transform duration-300 z-50 flex flex-col">
    <div class="p-4 border-b border-neutral-800 flex items-center justify-between">
      <h3 class="font-semibold text-lg">Keranjang</h3>
      <button id="closeCart" class="p-2 rounded-full hover:bg-neutral-800">✕</button>
    </div>
    <div id="cartItems" class="flex-1 overflow-auto divide-y divide-neutral-800"></div>
    <div class="p-4 border-t border-neutral-800">
      <div class="flex items-center justify-between font-semibold">
        <span>Total</span>
        <span id="cartTotal">Rp0</span>
      </div>
      <button class="mt-4 w-full rounded-full bg-blue-500 hover:bg-blue-600 text-white py-3 font-semibold">Checkout</button>
    </div>
  </aside>

  <script>
    // ===== Dummy products (sepatu) =====
    const PRODUCTS = [
      {id:1, name:'KICKS Core — White', price:349000, size:['39','40','41','42','43'], cat:'sneakers', img:'https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=1200&auto=format&fit=crop'},
      {id:2, name:'Stride Knit — Black', price:389000, size:['38','39','40','41','42'], cat:'running', img:'https://images.unsplash.com/photo-1520256862855-398228c41684?q=80&w=1200&auto=format&fit=crop'},
      {id:3, name:'Urban High — Coffee', price:459000, size:['40','41','42','43'], cat:'boots', img:'https://images.unsplash.com/photo-1608231387042-66d1773070a5?q=80&w=1200&auto=format&fit=crop'},
      {id:4, name:'Minimal Sandals — Slate', price:189000, size:['39','40','41','42'], cat:'sandals', img:'https://images.unsplash.com/photo-1614252369475-531eba835eb3?q=80&w=1200&auto=format&fit=crop'},
      {id:5, name:'KICKS Core — Black', price:349000, size:['39','40','41','42','43'], cat:'sneakers', img:'https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=1200&auto=format&fit=crop'},
      {id:6, name:'Sprint Lite — Neon', price:399000, size:['39','40','41','42'], cat:'running', img:'https://images.unsplash.com/photo-1519741494240-6b8da01ba4a1?q=80&w=1200&auto=format&fit=crop'}
    ];

    const grid = document.getElementById('grid');
    const cartBtn = document.getElementById('cartBtn');
    const cartEl = document.getElementById('cart');
    const closeCart = document.getElementById('closeCart');
    const cartItems = document.getElementById('cartItems');
    const cartCount = document.getElementById('cartCount');
    const cartTotal = document.getElementById('cartTotal');

    const fmt = n => new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(n);

    function renderProducts(list){
      grid.innerHTML = list.map(p=>`
      <article class="group rounded-2xl border border-neutral-800 bg-neutral-900 overflow-hidden">
        <div class="aspect-[4/5] w-full overflow-hidden">
          <img src="${p.img}" alt="${p.name}" class="w-full h-full object-cover group-hover:scale-105 transition"/>
        </div>
        <div class="p-4">
          <h3 class="font-semibold">${p.name}</h3>
          <p class="text-sm text-neutral-400">EU ${p.size.join(', ')}</p>
          <div class="mt-3 flex items-center justify-between">
            <span class="font-semibold">${fmt(p.price)}</span>
            <button data-id="${p.id}" class="add inline-flex items-center gap-2 rounded-full border border-neutral-700 px-4 py-2 text-sm hover:bg-neutral-800">Tambah</button>
          </div>
        </div>
      </article>`).join('');
    }

    // Filter logic
    const filterCat = document.getElementById('filterCat');
    const filterSize = document.getElementById('filterSize');
    function applyFilter(){
      const c = filterCat.value, s = filterSize.value;
      const filtered = PRODUCTS.filter(p => (c==='all'||p.cat===c) && (s==='all'||p.size.includes(s)) );
      renderProducts(filtered);
    }
    filterCat.addEventListener('change', applyFilter);
    filterSize.addEventListener('change', applyFilter);

    // Cart state
    const CART = [];
    function updateCart(){
      cartItems.innerHTML = CART.map(it=>`
        <div class="flex items-center gap-3 p-4">
          <img src="${it.img}" class="w-16 h-16 object-cover rounded-md border border-neutral-800" alt="${it.name}"/>
          <div class="flex-1">
            <p class="text-sm font-medium">${it.name}</p>
            <p class="text-xs text-neutral-400">EU ${it.size} • ${fmt(it.price)}</p>
          </div>
          <button class="text-neutral-400 hover:text-white" data-rm="${it._id}">Hapus</button>
        </div>`).join('');
      cartCount.textContent = CART.length;
      cartTotal.textContent = fmt(CART.reduce((a,b)=>a+b.price,0));
    }

    // Add to cart
    grid.addEventListener('click', e=>{
      const btn = e.target.closest('.add');
      if(!btn) return;
      const id = +btn.dataset.id;
      const p = PRODUCTS.find(x=>x.id===id);
      const size = (p.size[0]||'41'); // default EU size
      CART.push({_id: crypto.randomUUID(), ...p, size});
      updateCart();
      cartEl.classList.remove('translate-x-full');
    });

    // Remove item
    cartItems.addEventListener('click', e=>{
      const rm = e.target.dataset.rm;
      if(!rm) return;
      const idx = CART.findIndex(x=>x._id===rm);
      if(idx>-1){ CART.splice(idx,1); updateCart(); }
    });

    // Drawer controls
    cartBtn.addEventListener('click', ()=> cartEl.classList.toggle('translate-x-full'));
    closeCart.addEventListener('click', ()=> cartEl.classList.add('translate-x-full'));

    // init
    renderProducts(PRODUCTS);
  </script>
</body>
</html>	
