@extends('layouts.app')

@section('title', 'Deteksi Dini Penyakit Cabai')

@section('content')
<section id="home" class="relative overflow-hidden pt-20 pb-32 bg-gradient-to-b from-green-50 to-white">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-green-700 uppercase bg-green-100 rounded-full">
                Powered by Machine Learning
            </span>
            <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
                Deteksi Dini <span class="text-green-600">Penyakit Cabai</span> Dengan Mudah.
            </h1>
            <p class="text-lg text-slate-600 mb-10 max-w-xl leading-relaxed">
                CabaiKu membantu petani mengenali penyakit pada tanaman cabai melalui foto daun.
                Sistem akan menganalisis gambar dan memberikan informasi serta saran penanganan.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#fitur" class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-green-200 transition transform hover:-translate-y-1">
                    Mulai Deteksi
                </a>
                <a href="#tentang" class="bg-white border border-slate-200 px-8 py-4 rounded-2xl font-bold text-slate-700 hover:bg-slate-50 transition">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
        <div class="relative">
            <div class="relative z-10 rounded-3xl overflow-hidden shadow-2xl">
                <img src="https://images.unsplash.com/photo-1681569128828-cf4d1e0391af?auto=format&fit=crop&w=800&q=80" alt="Tanaman Cabai" class="w-full h-full object-cover">
            </div>
            <div class="absolute -bottom-6 -right-6 bg-white p-6 rounded-2xl shadow-xl z-20 flex items-center gap-4">
                <div class="bg-green-500 p-3 rounded-xl text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-900">Akurasi Deteksi</p>
                    <p class="text-2xl font-black text-green-600">98.5%</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="fitur" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 text-center mb-16">
        <h2 class="text-3xl font-extrabold text-slate-900 mb-4">Fitur Unggulan CabaiKu</h2>
        <p class="text-slate-500 max-w-2xl mx-auto text-lg">Dilengkapi teknologi Cloud Computing untuk memberikan analisis real-time di manapun Anda berada.</p>
    </div>
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8">
        <div class="group p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-green-600 transition-all duration-300">
            <div class="w-14 h-14 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-500 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-3 group-hover:text-white transition">Scan Daun Cabai</h3>
            <p class="text-slate-500 group-hover:text-green-50 transition leading-relaxed">Ambil atau unggah foto daun cabai yang ingin diperiksa.</p>
        </div>

        <div class="group p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-green-600 transition-all duration-300">
            <div class="w-14 h-14 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-500 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-3 group-hover:text-white transition">Deteksi Otomatis</h3>
            <p class="text-slate-500 group-hover:text-green-50 transition leading-relaxed"> Sistem menganalisis gambar dan menampilkan kemungkinan penyakit yang terdeteksi.</p>
        </div>

        <div class="group p-8 rounded-3xl bg-slate-50 border border-slate-100 hover:bg-green-600 transition-all duration-300">
            <div class="w-14 h-14 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-green-500 group-hover:text-white transition">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
            </div>
            <h3 class="text-xl font-bold mb-3 group-hover:text-white transition">Rekomendasi Penanganan</h3>
            <p class="text-slate-500 group-hover:text-green-50 transition leading-relaxed"> Pengguna mendapatkan rekomendasi tindakan awal untuk membantu menjaga kesehatan tanaman.</p>
        </div>
    </div>
</section>

<section id="tentang" class="py-24 bg-green-900 text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
        <div>
            <h2 class="text-4xl font-bold mb-8">Dashboard Monitoring & Riwayat Diagnosis</h2>
            <p class="text-green-100 text-lg mb-8 leading-relaxed">
                Pantau perkembangan kesehatan lahan melalui grafik yang informatif. Semua hasil deteksi tersimpan aman di Cloud, memungkinkan Anda melihat riwayat diagnosis kapan saja.
            </p>
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="bg-green-500/20 p-2 rounded-full text-green-400">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                    </div>
                    <span>Manajemen User & Keamanan Data</span>
                </div>
                <div class="flex items-center gap-4">
                    <div class="bg-green-500/20 p-2 rounded-full text-green-400">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
                    </div>
                    <span>Grafik Perkembangan Penyakit</span>
                </div>
            </div>
        </div>
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 p-8 rounded-[2rem]">
            <div class="space-y-4">
                <div class="h-8 w-1/2 bg-white/20 rounded-lg"></div>
                <div class="h-32 w-full bg-white/10 rounded-xl flex items-end justify-between p-4 gap-2">
                    <div class="w-1/6 bg-green-400 h-[40%] rounded-t-md"></div>
                    <div class="w-1/6 bg-green-400 h-[70%] rounded-t-md"></div>
                    <div class="w-1/6 bg-green-400 h-[50%] rounded-t-md"></div>
                    <div class="w-1/6 bg-green-400 h-[90%] rounded-t-md"></div>
                    <div class="w-1/6 bg-green-400 h-[60%] rounded-t-md"></div>
                    <div class="w-1/6 bg-green-400 h-[80%] rounded-t-md"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="h-20 bg-white/10 rounded-xl"></div>
                    <div class="h-20 bg-white/10 rounded-xl"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="kontak" class="py-24 bg-slate-50">
    <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-black text-slate-900 mb-4">Hubungi Kami</h2>
            <p class="text-slate-500"> Jika memiliki pertanyaan atau kendala dalam penggunaan sistem CabaiKu,
                                         silakan kirim pesan melalui form berikut.</p>
        </div>
        <form class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100">
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Nama Lengkap</label>
                    <input type="text" placeholder="Budi Santoso" class="w-full bg-slate-50 border border-slate-200 px-5 py-4 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Email</label>
                    <input type="email" placeholder="budi@example.com" class="w-full bg-slate-50 border border-slate-200 px-5 py-4 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none transition">
                </div>
            </div>
            <div class="space-y-2 mb-8">
                <label class="text-sm font-bold text-slate-700 ml-1">Pesan</label>
                <textarea rows="4" placeholder="Tuliskan pertanyaan Anda..." class="w-full bg-slate-50 border border-slate-200 px-5 py-4 rounded-2xl focus:ring-2 focus:ring-green-500 outline-none resize-none transition"></textarea>
            </div>
            <button class="w-full bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl font-bold text-lg shadow-lg shadow-green-200 transition transform hover:scale-[1.02]">
                Kirim Pesan Sekarang
            </button>
        </form>
    </div>
</section>
@endsection
