@verbatim
<p>RBAC (Role-Based Access Control) terdengar rumit di slide kuliah. Di aplikasi ujian saya, ia menjawab satu pertanyaan sederhana: <strong>siapa boleh melihat apa?</strong></p>

<h2>Tiga peran, tiga dunia</h2>
<ul>
    <li><strong>Admin</strong>: mengelola kelas, jurusan, guru, paket ujian, dan melihat semua hasil.</li>
    <li><strong>Guru</strong>: hanya mengelola kelas dan jurusan yang ditugaskan kepadanya, dan boleh melihat hasil.</li>
    <li><strong>Mahasiswa</strong>: hanya mengerjakan ujian. Nilai tidak ditampilkan.</li>
</ul>

<h2>Kesalahan awal saya</h2>
<p>Saya mengira cukup menyembunyikan menu. Mahasiswa tidak melihat tombol "Hasil", jadi aman. Salah. Siapa pun bisa mengetik alamat halamannya langsung di browser. Pengecekan peran harus dilakukan <strong>di setiap halaman di sisi server</strong>, bukan hanya di tampilan.</p>
<pre><code>// di bagian atas setiap halaman khusus admin/guru
if (!in_array($_SESSION['role'], ['admin', 'guru'])) {
    header('Location: login.php');
    exit;
}</code></pre>

<h2>Pelajarannya</h2>
<p>Menyembunyikan tombol itu urusan kenyamanan. Mengunci pintu itu urusan keamanan. Keduanya perlu, tapi hanya yang kedua yang melindungi data.</p>
@endverbatim
