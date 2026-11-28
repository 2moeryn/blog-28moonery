@verbatim
<p>Semua bermula dari satu kalimat di proposal skripsi saya: <strong>"soal diacak agar mahasiswa tidak bisa menyontek"</strong>. Kalimatnya enak ditulis. Mengerjakannya? Itu cerita lain.</p>

<h2>Versi pertama: localStorage dan optimisme</h2>
<p>Awalnya aplikasi ujian saya hanya satu file HTML dengan data di localStorage. Untuk mengacak soal, saya pakai trik yang banyak beredar di internet:</p>
<pre><code>soal.sort(() =&gt; Math.random() - 0.5);</code></pre>
<p>Jalan, kelihatan acak, dan saya lanjut ke fitur lain. Sampai saya iseng mengacak lima soal seribu kali dan menghitung hasilnya. Sebagian urutan muncul jauh lebih sering daripada yang lain. Ternyata <code>sort()</code> dengan pembanding acak itu <strong>bias</strong>: ia tidak dirancang untuk mengacak, jadi peluang tiap urutan tidak sama.</p>

<h2>Bertemu Fisher-Yates</h2>
<p>Saya mencari algoritma pengacakan yang benar dan menemukan Fisher-Yates. Ide dasarnya sederhana: mulai dari elemen paling belakang, tukar dengan elemen acak di posisi sebelumnya (termasuk dirinya sendiri), lalu mundur satu langkah. Setiap urutan punya peluang yang sama.</p>
<pre><code>function fisherYates(array $data): array
{
    for ($i = count($data) - 1; $i &gt; 0; $i--) {
        $j = random_int(0, $i);
        [$data[$i], $data[$j]] = [$data[$j], $data[$i]];
    }
    return $data;
}</code></pre>
<p>Hanya lima baris, kompleksitasnya O(n), dan hasilnya adil. Saya jalankan lagi uji seribu kali tadi, dan kali ini sebarannya merata.</p>

<h2>Pindah ke XAMPP dan PHP</h2>
<p>Ketika aplikasi saya pecah menjadi banyak file dan pindah ke PHP + MySQL di XAMPP, algoritmanya ikut pindah. Pengacakan dilakukan di server, sekali untuk tiap mahasiswa, lalu urutannya disimpan. Jadi kalau halaman di-refresh, soal tidak berubah urutan.</p>

<h2>Yang saya bawa pulang</h2>
<ul>
    <li><strong>Kode yang "kelihatan jalan" belum tentu benar.</strong> Selalu uji, terutama yang melibatkan peluang.</li>
    <li><strong>Algoritma klasik ada karena alasan.</strong> Kuliah Struktur Data dan Algoritma tiba-tiba terasa berguna.</li>
    <li><strong>Menulis penjelasan membuat paham.</strong> Saya baru benar-benar mengerti Fisher-Yates saat harus menjelaskannya untuk bab skripsi.</li>
</ul>
<p>Berikutnya: bagaimana saya memisahkan hak akses admin, guru, dan mahasiswa.</p>
@endverbatim
