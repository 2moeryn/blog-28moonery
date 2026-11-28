@verbatim
<p>Syarat dari saya sendiri: kalau mahasiswa menutup aplikasi atau berpindah tab, ujian otomatis selesai. Saya kira ini butuh trik rumit. Ternyata browser sudah menyediakan event-nya.</p>

<h2>Page Visibility API</h2>
<p>Browser memberi tahu kita saat halaman tidak lagi terlihat lewat event <code>visibilitychange</code>:</p>
<pre><code>document.addEventListener('visibilitychange', () =&gt; {
    if (document.hidden) {
        document.getElementById('form-ujian').submit();
    }
});</code></pre>
<p>Begitu tab disembunyikan, jawaban yang sudah terisi dikirim ke server dan ujian ditandai selesai.</p>

<h2>Yang perlu diwaspadai</h2>
<ul>
    <li>Di HP, notifikasi atau panggilan masuk juga bisa membuat halaman tersembunyi. Aturan ini perlu disosialisasikan sebelum ujian.</li>
    <li>Sisi server tetap harus menolak jawaban yang masuk setelah ujian berstatus selesai.</li>
    <li>Event ini membantu, tetapi bukan jaminan mutlak. Ia pengaman tambahan, bukan satu-satunya.</li>
</ul>
@endverbatim
