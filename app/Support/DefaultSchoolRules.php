<?php

namespace App\Support;

use App\Models\SchoolRule;

/**
 * Template bawaan Tata Tertib siswa (bersumber dari tatatertib.smpitarrasyid.sch.id).
 * Dipakai saat migrasi awal tiap jenjang serta tombol "Muat Template Bawaan" di panel admin.
 */
class DefaultSchoolRules
{
    /** @return list<array{component: string, category: string, violation: string, score: int, sanction: string, sort: int}> */
    public static function all(): array
    {
        $items = [
            ['component' => 'Kedisiplinan', 'category' => 'Keterlambatan', 'violation' => 'Terlambat < 10 menit', 'score' => 3, 'sanction' => 'Sanksi / tugas dari guru piket atau wali kelas', 'sort' => 1],
            ['component' => 'Kedisiplinan', 'category' => 'Keterlambatan', 'violation' => 'Terlambat > 10 menit', 'score' => 4, 'sanction' => 'Sanksi / tugas dari guru piket atau wali kelas', 'sort' => 2],
            ['component' => 'Kedisiplinan', 'category' => 'Keterlambatan', 'violation' => 'Terlambat > 10 menit lebih dari dua kali', 'score' => 5, 'sanction' => 'Sanksi / tugas dari guru piket atau wali kelas', 'sort' => 3],
            ['component' => 'Kedisiplinan', 'category' => 'Keterlambatan', 'violation' => 'Terlambat pada pergantian jam setelah jam istirahat tanpa izin guru yang bersangkutan', 'score' => 5, 'sanction' => 'Sanksi / tugas dari guru yang mengajar pada saat itu', 'sort' => 4],
            ['component' => 'Kedisiplinan', 'category' => 'Keterlambatan', 'violation' => 'Tidak mengikuti murojaah', 'score' => 3, 'sanction' => 'Sanksi / tugas dari wali kelas', 'sort' => 5],
            ['component' => 'Kedisiplinan', 'category' => 'Keterlambatan', 'violation' => 'Terlambat ikut salat berjamaah (zuhur dan asar)', 'score' => 3, 'sanction' => 'Sanksi / tugas dari penanggung jawab di musholla', 'sort' => 6],
            ['component' => 'Kedisiplinan', 'category' => 'Keterlambatan', 'violation' => 'Meninggalkan pelajaran tanpa izin guru', 'score' => 5, 'sanction' => 'Sanksi / tugas dari guru yang mengajar saat itu', 'sort' => 7],
            ['component' => 'Kedisiplinan', 'category' => 'Ketidakhadiran', 'violation' => '1 hari tanpa keterangan', 'score' => 5, 'sanction' => 'Sanksi / tugas dari wali kelas', 'sort' => 8],
            ['component' => 'Kedisiplinan', 'category' => 'Ketidakhadiran', 'violation' => '2 hari berturut - turut tanpa keterangan', 'score' => 7, 'sanction' => 'Dikomunikasikan dengan orang tua dan sanksi dari wali kelas', 'sort' => 9],
            ['component' => 'Kedisiplinan', 'category' => 'Ketidakhadiran', 'violation' => '3 hari berturut - turut tanpa keterangan', 'score' => 10, 'sanction' => 'Dikomunikasikan dengan orang tua dan sanksi dari wali kelas', 'sort' => 10],
            ['component' => 'Kedisiplinan', 'category' => 'Ketidakhadiran', 'violation' => 'Lebih dari 3 hari berturut - turut tanpa keterangan', 'score' => 15, 'sanction' => 'Orang tua dipanggil membuat surat pernyataan/sanksi dari kurikulum', 'sort' => 11],
            ['component' => 'Kedisiplinan', 'category' => 'Ketidakhadiran', 'violation' => 'Tidak masuk sekolah dengan membuat surat keterangan palsu', 'score' => 20, 'sanction' => 'Sanksi/tugas dari wali kelas', 'sort' => 12],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Memakai seragam tidak rapi', 'score' => 3, 'sanction' => 'Disuruh merapikan pakaiannya', 'sort' => 13],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Tidak memakai atribut sekolah yang lengkap', 'score' => 3, 'sanction' => 'Disuruh memasang saat itu juga', 'sort' => 14],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Tidak memakai ikat pinggang hitam yang berlogo ar-rasyid', 'score' => 3, 'sanction' => 'Barang disita dan mengganti ikat pinggang yang sudah ditentukan', 'sort' => 15],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Tidak memakai kaos kaki berwarna putih/hitam dan 10 cm di atas mata kaki', 'score' => 3, 'sanction' => 'Barang disita dan menggantinya', 'sort' => 16],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Tidak memakai seragam / perlengkapan upacara', 'score' => 5, 'sanction' => 'Melengkapi pada waktu itu juga dan sanksi dari guru kesiswaan', 'sort' => 17],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Tidak memakai sepatu hitam polos (perempuan memakai sepatu pantofel)', 'score' => 10, 'sanction' => 'Barang disita sampai ada penggantinya', 'sort' => 18],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Membuat pakaian tidak sesuai ketentuan sekolah (baju perempuan harus menyentuh lutut dan rok harus sesuai standar sekolah ar-rasyid serta memakai lagging dan sejenisnya)', 'score' => 25, 'sanction' => 'Diberi waktu 10 hari untuk menggantinya', 'sort' => 19],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Murid perempuan memakai baju tembus pandang', 'score' => 10, 'sanction' => 'Orang tua murid dipanggil', 'sort' => 20],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Murid perempuan tidak memakai kerudung berlogo ar-rasyid', 'score' => 10, 'sanction' => 'Mengganti kerudung saat itu juga', 'sort' => 21],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Rambut murid perempuan terlihat karena tidak rapi memakai kerudung (tidak memakai ciput)', 'score' => 10, 'sanction' => 'Ditegur dan dapat sanksi', 'sort' => 22],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Murid perempuan tidak memakai kerudung diluar lingkungan sekolah', 'score' => 5, 'sanction' => 'Dinasehati kepala sekolah dan dapat sanksi', 'sort' => 23],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Memakai sandal bukan pada waktu yang ditentukan', 'score' => 10, 'sanction' => 'Sandal disita dan dapat sanksi dari guru piket', 'sort' => 24],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Sengaja menampakkan aurat', 'score' => 25, 'sanction' => 'Dapat peringatan tertulis dari sekolah dan dapat sanksi', 'sort' => 25],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Tidak memakai celana dengan lebar bawah 20 - 25 cm', 'score' => 10, 'sanction' => 'Diminta merubah dalam waktu 5 hari', 'sort' => 26],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Memakai baju dalam kaos oblong', 'score' => 10, 'sanction' => 'Disuruh melepas dan diberi poin', 'sort' => 27],
            ['component' => 'Kerapian', 'category' => 'Kerapian Berpakaian', 'violation' => 'Tidak memakai kopiah/peci setiap kali salat dengan warna putih (senin/rabu/jumat) dan hitam (selasa/kamis)', 'score' => 0, 'sanction' => 'Berdiri setelah salam', 'sort' => 28],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Rambut murid laki-laki bagian atas dan depan melebihi 4 cm, samping kiri dan kanan melebihi 3 cm', 'score' => 10, 'sanction' => 'Dipotong oleh koordinator kesiswaan dan dapat sanksi', 'sort' => 29],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Rambut disemir', 'score' => 15, 'sanction' => 'Dipotong oleh koordinator kesiswaan dan dapat sanksi', 'sort' => 30],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Murid laki-laki memakai kalung, gelang, dan anting', 'score' => 20, 'sanction' => 'Barang disita tidak dikembalikan dan sanksi dari guru piket', 'sort' => 31],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Badan bertato', 'score' => 25, 'sanction' => 'Dipanggil orang tua dan dihapus', 'sort' => 32],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Memiliki kuku panjang dan dicat kecuali warna merah yang meresap', 'score' => 5, 'sanction' => 'Disuruh memotong saat itu juga', 'sort' => 33],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Murid perempuan memakai anting lebih dari sepasang, bertindik di teling /hidung /lidah /lainnya.', 'score' => 30, 'sanction' => 'Barang disita tidak dikembalikan dan dapat sanksi dari sekolah', 'sort' => 34],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Memakai perhiasan berlebihan', 'score' => 10, 'sanction' => 'Perhiasan disita dan dapat sanksi dari wali kelas', 'sort' => 35],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Memakai asesoris yang bukan sewajarnya', 'score' => 5, 'sanction' => 'Barang disita dan dapat sanksi', 'sort' => 36],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Memakai kawat gigi (behel)', 'score' => 25, 'sanction' => 'Barang disita dan sanksi dari sekolah', 'sort' => 37],
            ['component' => 'Kerapian', 'category' => 'Kerapian Rambut dan Aksesoris', 'violation' => 'Murid perempuan membawa peralatan make up /parfum beralkohol', 'score' => 5, 'sanction' => 'Barang disita selamanya', 'sort' => 38],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Rokok', 'violation' => 'Membawa, menyimpan, atau mengedarkan rokok, rokok elektronik, beserta perlengkapannya di lingkungan sekolah.', 'score' => 20, 'sanction' => 'Barang disita serta sanksi dari sekolah', 'sort' => 39],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Rokok', 'violation' => 'Merokok atau mengisap rokok elektronik di lingkungan sekolah.', 'score' => 50, 'sanction' => 'Barang disita, diberi sanksi dari sekolah, dan dipanggil ortu', 'sort' => 40],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Rokok', 'violation' => 'Merokok atau mengisap rokok elektronik di luar lingkungan sekolah.', 'score' => 50, 'sanction' => 'Barang disita, diberi sanksi dari sekolah, dan dipanggil ortu', 'sort' => 41],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Obat Terlarang, Minuman Keras, Judi, Dll...', 'violation' => 'Membawa obat, minuman, dan kartu judi kesekolah', 'score' => 70, 'sanction' => 'Barang disita serta dipanggil orang tua', 'sort' => 42],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Obat Terlarang, Minuman Keras, Judi, Dll...', 'violation' => 'Menggunakan obat /minuman terlarang di sekolah', 'score' => 100, 'sanction' => 'Barang disita dan murid dikembalikan ke orang tua', 'sort' => 43],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Obat Terlarang, Minuman Keras, Judi, Dll...', 'violation' => 'Menggunakan obat /minuman terlarang di luar sekolah', 'score' => 100, 'sanction' => 'Barang disita dan murid dikembalikan ke orang tua', 'sort' => 44],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Obat Terlarang, Minuman Keras, Judi, Dll...', 'violation' => 'Menjual/mengedarkan obat/minuman terlarang', 'score' => 100, 'sanction' => 'Barang disita dan murid dikembalikan ke orang tua', 'sort' => 45],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Obat Terlarang, Minuman Keras, Judi, Dll...', 'violation' => 'Berjudi dan main kartu di sekolah', 'score' => 100, 'sanction' => 'Barang disita serta dipanggil orang tua dan dapat surat peringatan terakhir', 'sort' => 46],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Obat Terlarang, Minuman Keras, Judi, Dll...', 'violation' => 'Membawa dan main kartu di sekolah', 'score' => 75, 'sanction' => 'Barang disita dan dipanggil orang tua', 'sort' => 47],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Obat Terlarang, Minuman Keras, Judi, Dll...', 'violation' => 'Berjudi dan main kartu di luar sekolah', 'score' => 100, 'sanction' => 'Dipanggil orang tua, dan murid dikembalikan ke orang tua', 'sort' => 48],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Buku, Majalah, Kaset Terlarang dan HP yang Mengandung Unsur Pornografi', 'violation' => 'Membawa buku, majalah, dan kaset terlarang', 'score' => 90, 'sanction' => 'Barang disita dan sanksi dari guru dan dipanggil orang tua', 'sort' => 49],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Buku, Majalah, Kaset Terlarang dan HP yang Mengandung Unsur Pornografi', 'violation' => 'Menjual belikan kaset, buku, dan majalah terlarang', 'score' => 80, 'sanction' => 'Barang disita dan sanksi dari guru dan dipanggil orang tua', 'sort' => 50],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Buku, Majalah, Kaset Terlarang dan HP yang Mengandung Unsur Pornografi', 'violation' => 'Membawa radio, tape, recorder, walkman, gitar, vcd, mp3, dan sejenisnya tanpa izin guru/ sekolah', 'score' => 50, 'sanction' => 'Barang disita dan sanksi dari guru dan dipanggil orang tua', 'sort' => 51],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Buku, Majalah, Kaset Terlarang dan HP yang Mengandung Unsur Pornografi', 'violation' => 'Membawa hp ke sekolah pertama kali', 'score' => 20, 'sanction' => 'Barang disita dan barang dikembalikan ke orang tua', 'sort' => 52],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Buku, Majalah, Kaset Terlarang dan HP yang Mengandung Unsur Pornografi', 'violation' => 'Membawa hp ke sekolah kedua kali', 'score' => 30, 'sanction' => 'Barang disita dan barang menjadi hak milik sekolah (dilelang)', 'sort' => 53],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Buku, Majalah, Kaset Terlarang dan HP yang Mengandung Unsur Pornografi', 'violation' => 'Membawa hp, laptop yang ada film pornografi (lukisan, gambar seksi)', 'score' => 80, 'sanction' => 'Barang disita dan sanksi dirapatkan dengan dewan guru', 'sort' => 54],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Senjata Tajam', 'violation' => 'Membawa senjata tajam tanpa izin guru', 'score' => 50, 'sanction' => 'Barang disita dan murid dipanggil ( membuat surat perjanjian)', 'sort' => 55],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Senjata Tajam', 'violation' => 'Membawa senjata tajam untuk mengancam', 'score' => 70, 'sanction' => 'Barang disita, sanksi dari guru serta dipanggil orang tua', 'sort' => 56],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Senjata Tajam', 'violation' => 'Menggunakan senjata tajam untuk melukai', 'score' => 100, 'sanction' => 'Diserahkan kepada pihat yang berwajib', 'sort' => 57],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Tidak membawa buku pelajaran (perlengkapan belajar) sesuai jadwal', 'score' => 5, 'sanction' => 'Sanksi/tugas bersifat mendidik dari guru bidang studi', 'sort' => 58],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Tidak mencatat pelajaran sesuai perintah guru', 'score' => 5, 'sanction' => 'Ditegur dan disuruh mencatat', 'sort' => 59],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Tidak melaksanakan tugas yang diberikan guru', 'score' => 5, 'sanction' => 'Sanksi dari guru bidang studi', 'sort' => 60],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Membuat keributan didalam kelas, musholla atau masjid', 'score' => 5, 'sanction' => 'Sanksi dari guru bidang studi/penanggung jawab musholla', 'sort' => 61],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Tidak melaksanakan piket kebersihan kelas', 'score' => 5, 'sanction' => 'Sanksi/tugas dari wali kelas', 'sort' => 62],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Menghilangkan buku milik sekolah/perpustakaan', 'score' => 5, 'sanction' => 'Mengganti buku yang hilang', 'sort' => 63],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Tidak sopan kepada guru/karyawan', 'score' => 10, 'sanction' => 'Sanksi dari guru', 'sort' => 64],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Berbicara kotor, mengumpat, menghina', 'score' => 10, 'sanction' => 'Sanksi dari dewan guru', 'sort' => 65],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Mengancam sesama murid', 'score' => 15, 'sanction' => 'Dinasehati oleh dewan guru', 'sort' => 66],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Mengancam guru/karyawan', 'score' => 40, 'sanction' => 'Dipanggil orang tua / sanksi dari dewan guru', 'sort' => 67],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Merusak kendaraan guru/karyawan', 'score' => 50, 'sanction' => 'Mengganti yang rusak dan dipanggil orang tua', 'sort' => 68],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Mengabaikan perintah guru', 'score' => 5, 'sanction' => 'Sanksi dari guru', 'sort' => 69],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Mengupload foto seksi baik foto sendiri maupun foto orang lain di media sosial', 'score' => 70, 'sanction' => 'Akunnya akan ditutup, dipanggil orang tua dan sanksi dari sekolah', 'sort' => 70],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Siaran langsung di media sosial tidak berkerudung bagi murid perempuan', 'score' => 40, 'sanction' => 'Foto disita sanksi dari sekolah', 'sort' => 71],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Perilaku', 'violation' => 'Mengupload foto seksi dengan seragam sekolah di media sosial', 'score' => 80, 'sanction' => 'Akunnya akan ditutup, dipanggil orang tua dan sanksi dari sekolah', 'sort' => 72],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak mengikuti upacara bendera/apel', 'score' => 10, 'sanction' => 'Sanksi/tugas dari guru piket', 'sort' => 73],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Mengganggu jalannya upacara bendera/apel', 'score' => 5, 'sanction' => 'Sanksi/tugas dari guru piket', 'sort' => 74],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak mengikuti kegiatan sekolah (peringatan hari besar)', 'score' => 10, 'sanction' => 'Sanksi/tugas dari guru piket', 'sort' => 75],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak mengikuti kegiatan mabit/outbound (ada surat izin/sakit)', 'score' => 10, 'sanction' => 'Sanksi/tugas dari koordinator kurikulum, serta menunjukkan surat dari dokter', 'sort' => 76],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak mengikuti kegiatan mabit/outbound (tanpa alasan)', 'score' => 15, 'sanction' => 'Sanksi/tugas dari koordinator kurikulum', 'sort' => 77],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak mengikuti simulasi manasik haji (ada surat izin/sakit)', 'score' => 15, 'sanction' => 'Sanksi/tugas dari koordinator kurikulum serta menunjukkan surat dari dokter', 'sort' => 78],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak mengikuti simulasi manasik haji (tanpa alasan)', 'score' => 30, 'sanction' => 'Sanksi/tugas dari kurikulum', 'sort' => 79],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak mengikuti kegiatan ekstrakulikuler', 'score' => 30, 'sanction' => 'Sanksi/tugas dari kesiswaan', 'sort' => 80],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak melaksanakan salat duha', 'score' => 10, 'sanction' => 'Sanksi/tugas dari penanggung jawab musholla', 'sort' => 81],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Keluar kelas pada saat jam pembelajaran/pergantian jam tanpa izin guru', 'score' => 5, 'sanction' => 'Sanksi/tugas dari guru yang mengajar saat itu', 'sort' => 82],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Memukul / menganiaya dengan tangan', 'score' => 50, 'sanction' => 'Sanksi/tugas dari guru piket', 'sort' => 83],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Memukul / menganiaya dengan benda lain', 'score' => 60, 'sanction' => 'Sanksi/tugas dari guru piket', 'sort' => 84],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Perkelahian ringan di sekolah', 'score' => 20, 'sanction' => 'Sanksi/tugas dari guru piket', 'sort' => 85],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Perkelahian ringan diluar', 'score' => 15, 'sanction' => 'Sanksi/tugas dari dewan guru', 'sort' => 86],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Perkelahian dengan benda lain di sekolah', 'score' => 25, 'sanction' => 'Dipanggil orang tua, surat perjanjian', 'sort' => 87],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Perkelahian dengan benda lain di luar sekolah', 'score' => 25, 'sanction' => 'Dipanggil orang tua dirapatkan dewan guru', 'sort' => 88],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Berkelahi dengan melibatkan orang luar sekolah', 'score' => 50, 'sanction' => 'Dipanggil orang tua', 'sort' => 89],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Menghina / mengejek teman sekolah di dalam atau di luar lingkungan sekolah', 'score' => 10, 'sanction' => 'Sanksi dari guru piket, minta maaf kepada yang diejek', 'sort' => 90],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Berbuat keonaran / perbuatan yang dapat menimbulkan citra jelek bagi sekolah maupun di luar sekolah', 'score' => 25, 'sanction' => 'Dipanggil orang tua sanksi dari wali kelas', 'sort' => 91],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Menghapus, menambah, merusak, merobek pengumuman resmi yang dipasang di sekolah', 'score' => 15, 'sanction' => 'Sanksi / tugas dari sekolah', 'sort' => 92],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Berbohong, menghina, merendahkan martabat guru', 'score' => 50, 'sanction' => 'Tugas / sanksi dari kepala sekolah', 'sort' => 93],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Makan minum dilingkungan sekolah / kantin koperasi pada saat pelajaran berlangsung tanpa izin guru', 'score' => 10, 'sanction' => 'Tugas / sanksi dari guru yang mengajar saat itu', 'sort' => 94],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Istirahat dalam kelas', 'score' => 3, 'sanction' => 'Sanksi / tugas dari guru piket', 'sort' => 95],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak tertib dalam pelaksanaan salat jumat, asar/zuhur', 'score' => 5, 'sanction' => 'Sanksi / tugas dari guru di musholla', 'sort' => 96],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidak tertib di dalam perpustakaan, kantin, lab', 'score' => 3, 'sanction' => 'Sanksi / tugas dari guru piket', 'sort' => 97],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Tidur dalam kelas pada saat pembelajaran', 'score' => 5, 'sanction' => 'Disuruh berwudu dan sanksi dari guru pada saat itu', 'sort' => 98],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Berwudu tidak dengan cara yang diajarkan', 'score' => 5, 'sanction' => 'Disuruh mengulangi wudunya', 'sort' => 99],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Berada diarea parkir sekolah saat bukan waktu perpulangan', 'score' => 3, 'sanction' => 'Sanksi / tugas dari guru piket', 'sort' => 100],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Makan minum berdiri dan dengan tangan kiri', 'score' => 5, 'sanction' => 'Sanksi / tugas dari guru piket', 'sort' => 101],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Masuk ke kantor kepala sekolah, guru, tu tanpa izin guru', 'score' => 5, 'sanction' => 'Sanksi / tugas dari guru piket', 'sort' => 102],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Masuk kantor kepala sekolah, guru, tu tidak mengucap salam', 'score' => 5, 'sanction' => 'Sanksi / tugas dari guru piket', 'sort' => 103],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Membawa kendaraan sendiri roda 2 / roda 4', 'score' => 40, 'sanction' => 'Panggil orang tua dan kendaraan disita sementara', 'sort' => 104],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Merayakan ulang tahun dan sejenisnya (valentine) di luar sekolah', 'score' => 40, 'sanction' => 'Panggil orang tua', 'sort' => 105],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Merayakan ulang tahun dan sejenisnya (valentine) di lingkungan sekolah', 'score' => 50, 'sanction' => 'Panggil orang tua', 'sort' => 106],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Ketertiban', 'violation' => 'Menghadiri undangan teman perayaan ulang tahun dan sejenisnya', 'score' => 25, 'sanction' => 'Sanksi / tugas dari sekolah', 'sort' => 107],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Melakukan tindakan pelecehan seksual / tidak senonoh', 'score' => 75, 'sanction' => 'Panggil orang tua, sanksi khusus dari sekolah', 'sort' => 108],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Murid berpacaran/berduaan/bergandengan tangan di sekolah', 'score' => 50, 'sanction' => 'Diberikan peringatan tidak mengulangi dan sanksi / tugas dari wali kelas', 'sort' => 109],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Murid berpacaran/berduaan/bergandengan tangan di luar sekolah', 'score' => 30, 'sanction' => 'Diberi peringatan tidak mengulangi dan sanksi dari wali kelas', 'sort' => 110],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Murid berlainan jenis berpacaran/berduaan/berciuman di sekolah maupun di luar sekolah', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua', 'sort' => 111],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Murid mengirim surat cinta baik bentuk surat ataupun via sms/aplikasi chatting/media sosial', 'score' => 25, 'sanction' => 'Panggil orang tua, sanksi khusus dari sekolah (membuat surat pernyataan)', 'sort' => 112],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Murid menikah / berzina', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua', 'sort' => 113],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Murid perempuan hamil', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua', 'sort' => 114],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Pergaulan Bebas', 'violation' => 'Murid menghamili', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua', 'sort' => 115],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Kriminal', 'violation' => 'Mencuri', 'score' => 30, 'sanction' => 'Dipanggil orang tua serta mengembalikan barang yang dicuri dan sanksi dari sekolah', 'sort' => 116],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Kriminal', 'violation' => 'Mencuri dengan kekerasan', 'score' => 90, 'sanction' => 'Dipanggil orang tua serta mengembalikan barang yang dicuri dan sanksi dari sekolah / diserahkan pihak berwajib', 'sort' => 117],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Kriminal', 'violation' => 'Merampas / memalak', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua / diserahkan ke pihak berwajib', 'sort' => 118],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Kriminal', 'violation' => 'Merampok', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua / diserahkan ke pihak berwajib', 'sort' => 119],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Kriminal', 'violation' => 'Memperkosa', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua / diserahkan ke pihak berwajib', 'sort' => 120],
            ['component' => 'Akhlak dan Perilaku', 'category' => 'Kriminal', 'violation' => 'Membunuh', 'score' => 100, 'sanction' => 'Dikembalikan kepada orang tua / diserahkan ke pihak berwajib', 'sort' => 121],
            ['component' => 'Kebersihan', 'category' => 'Pakaian', 'violation' => 'Ada coretan / tulisan di pakaian yang tidak semestinya', 'score' => 10, 'sanction' => 'Disuruh menghapus dan sanksi dari guru piket', 'sort' => 122],
            ['component' => 'Kebersihan', 'category' => 'Fasilitas Belajar', 'violation' => 'Ada coretan tulisan di tas, buku, sepatu, yang tidak semestinya', 'score' => 10, 'sanction' => 'Disuruh menghapus dan sanksi dari guru piket', 'sort' => 123],
            ['component' => 'Kebersihan', 'category' => 'Fasilitas Belajar', 'violation' => 'Mencoret atau mengotori kursi, meja dalam kelas', 'score' => 10, 'sanction' => 'Disuruh menghapus dan sanksi dari wali kelas', 'sort' => 124],
            ['component' => 'Kebersihan', 'category' => 'Fasilitas Belajar', 'violation' => 'Mencoret atau mengotori dinding / tembok sekolah', 'score' => 25, 'sanction' => 'Disuruh mencat ulang', 'sort' => 125],
            ['component' => 'Kebersihan', 'category' => 'Lingkungan Sekolah', 'violation' => 'Membuang sampah tidak pada tempatnya', 'score' => 10, 'sanction' => 'Memungut sampah', 'sort' => 126],
            ['component' => 'Kebersihan', 'category' => 'Lingkungan Sekolah', 'violation' => 'Merusak lingkungan tanaman sekolah', 'score' => 5, 'sanction' => 'Disuruh memperbaiki dan dapat sanksi', 'sort' => 127],
            ['component' => 'Kebersihan', 'category' => 'Lingkungan Sekolah', 'violation' => 'Tidak ikut piket membersihkan kelas', 'score' => 10, 'sanction' => 'Sanksi dari guru piket', 'sort' => 128],
            ['component' => 'Kebersihan', 'category' => 'Lingkungan Sekolah', 'violation' => 'Tidak ikut kerja bakti di sekolah', 'score' => 10, 'sanction' => 'Sanksi dari guru piket', 'sort' => 129],
            ['component' => 'Kebersihan', 'category' => 'Makanan dan Minuman', 'violation' => 'Membawa makanan selain roti, nasi, lauk pauk, minuman selain air putih, susu, dan teh', 'score' => 10, 'sanction' => 'disita', 'sort' => 9],
        ];

        // Nomor urut dimulai dari 1 pada setiap komponen
        $counters = [];
        foreach ($items as &$item) {
            $key = mb_strtolower($item['component']);
            $counters[$key] = ($counters[$key] ?? 0) + 1;
            $item['sort'] = $counters[$key];
        }
        unset($item);

        return $items;
    }

    /** Isi data bawaan ke satu jenjang sekolah bila belum ada aturan (idempoten). */
    public static function seedForSchool(int $schoolId): int
    {
        if (SchoolRule::where('school_id', $schoolId)->exists()) {
            return 0;
        }

        $now = now();
        $rows = array_map(fn (array $r) => $r + [
            'school_id' => $schoolId,
            'created_at' => $now,
            'updated_at' => $now,
        ], self::all());

        foreach (array_chunk($rows, 50) as $chunk) {
            SchoolRule::insert($chunk);
        }

        return count($rows);
    }
}
