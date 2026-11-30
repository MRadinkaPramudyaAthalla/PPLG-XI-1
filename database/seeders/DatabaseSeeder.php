<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\ClassProfile;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@webkelas.test'],
            [
                'name' => 'Ketua Kelas',
                'password' => 'password',
            ]
        );

        ClassProfile::firstOrCreate(
            ['class_name' => 'XII RPL 1 / TI-3A'],
            [
                'academic_year' => '2026/2027',
                'homeroom_teacher' => 'Budi Santoso, S.Kom., M.T.',
                'motto' => 'Solid, Kreatif, dan Terus Bertumbuh Bersama.',
                'description' => 'Portal resmi kelas untuk berbagi informasi jadwal, pengumuman tugas, direktori anggota, serta dokumentasi kegiatan bersama sepanjang tahun ajaran.',
            ]
        );

        $members = [
            ['name' => 'Ahmad Fauzi', 'student_id' => '2401001', 'position' => 'Ketua Kelas', 'is_officer' => true, 'officer_order' => 1, 'instagram' => 'ahmadfauzi', 'quote' => 'Tetap tenang, semua tugas pasti selesai.'],
            ['name' => 'Nadia Putri', 'student_id' => '2401002', 'position' => 'Wakil Ketua', 'is_officer' => true, 'officer_order' => 2, 'instagram' => 'nadiaputri', 'quote' => 'Kolaborasi bikin semuanya lebih ringan.'],
            ['name' => 'Rizky Pratama', 'student_id' => '2401003', 'position' => 'Sekretaris', 'is_officer' => true, 'officer_order' => 3, 'instagram' => 'rizky.p', 'quote' => 'Catat hari ini, tenang besok.'],
            ['name' => 'Siti Aisyah', 'student_id' => '2401004', 'position' => 'Bendahara', 'is_officer' => true, 'officer_order' => 4, 'instagram' => 'aisyah.s', 'quote' => 'Jangan lupa bayar uang kas ya!'],
            ['name' => 'Dimas Saputra', 'student_id' => '2401005', 'position' => 'Koordinator Acara', 'is_officer' => true, 'officer_order' => 5, 'instagram' => 'dimassap', 'quote' => 'Siap meramaikan agenda kelas.'],
            ['name' => 'Aulia Rahman', 'student_id' => '2401006', 'position' => 'Anggota', 'is_officer' => false, 'officer_order' => 99, 'instagram' => 'aulia_r', 'quote' => 'Ngopi dulu baru ngoding.'],
            ['name' => 'Bagas Wijaya', 'student_id' => '2401007', 'position' => 'Anggota', 'is_officer' => false, 'officer_order' => 99, 'instagram' => 'bagasw', 'quote' => 'Belajar pelan-pelan yang penting konsisten.'],
            ['name' => 'Citra Lestari', 'student_id' => '2401008', 'position' => 'Anggota', 'is_officer' => false, 'officer_order' => 99, 'instagram' => 'citralestari', 'quote' => 'Desain rapi bikin hati senang.'],
        ];

        foreach ($members as $member) {
            Member::firstOrCreate(['student_id' => $member['student_id']], $member);
        }

        if (Schedule::count() === 0) {
            $schedules = [
                ['day' => 'Senin', 'start_time' => '07:30', 'end_time' => '09:30', 'subject' => 'Pemrograman Web Lanjut', 'lecturer' => 'Budi Santoso, M.T.', 'room' => 'Lab Komputer 1'],
                ['day' => 'Senin', 'start_time' => '10:00', 'end_time' => '12:00', 'subject' => 'Basis Data', 'lecturer' => 'Ratna Dewi, M.Kom.', 'room' => 'R. 204'],
                ['day' => 'Selasa', 'start_time' => '08:00', 'end_time' => '10:00', 'subject' => 'Desain UI/UX', 'lecturer' => 'Andi Wijaya, S.Ds.', 'room' => 'Studio Desain'],
                ['day' => 'Rabu', 'start_time' => '07:30', 'end_time' => '09:30', 'subject' => 'Jaringan Komputer', 'lecturer' => 'Hendra Gunawan, M.T.', 'room' => 'Lab Jaringan'],
                ['day' => 'Kamis', 'start_time' => '09:00', 'end_time' => '11:30', 'subject' => 'Rekayasa Perangkat Lunak', 'lecturer' => 'Budi Santoso, M.T.', 'room' => 'R. 301'],
                ['day' => 'Jumat', 'start_time' => '08:00', 'end_time' => '10:00', 'subject' => 'Bahasa Inggris Profesi', 'lecturer' => 'Diana Sari, M.Pd.', 'room' => 'R. 105'],
            ];

            foreach ($schedules as $schedule) {
                Schedule::create($schedule);
            }
        }

        if (Announcement::count() === 0) {
            $announcements = [
                [
                    'title' => 'Pengumpulan Proyek Web Kelas Semester Ini',
                    'category' => 'Penting',
                    'is_pinned' => true,
                    'content' => "Halo teman-teman!\n\nDimohon untuk seluruh kelompok segera menyelesaikan repository dan dokumentasi proyek web kelas paling lambat hari Jumat pukul 23:59 WIB.\n\nPastikan demo lokal berjalan lancar sebelum presentasi minggu depan.",
                ],
                [
                    'title' => 'Jadwal Foto Angkatan & Dokumentasi Kelas',
                    'category' => 'Acara',
                    'is_pinned' => false,
                    'content' => "Kita akan mengadakan sesi foto bersama di halaman utama pada hari Kamis setelah jam kelas selesai.\n\nDresscode: kemeja atau polo berwarna putih/navy agar seragam.",
                ],
                [
                    'title' => 'Tugas Praktikum Basis Data Pertemuan 6',
                    'category' => 'Tugas',
                    'is_pinned' => false,
                    'content' => "Silakan kerjakan latihan normalisasi dan ERD studi kasus perpustakaan, lalu unggah dalam format PDF ke portal tugas.",
                ],
            ];

            foreach ($announcements as $index => $item) {
                Announcement::create([
                    'user_id' => $admin->id,
                    'title' => $item['title'],
                    'slug' => Str::slug($item['title']),
                    'category' => $item['category'],
                    'content' => $item['content'],
                    'is_pinned' => $item['is_pinned'],
                    'is_published' => true,
                    'published_at' => now()->subDays($index),
                ]);
            }
        }

        if (Gallery::count() === 0) {
            $samples = [
                [
                    'filename' => 'galleries/sample-study.svg',
                    'title' => 'Belajar Bareng Persiapan UTS',
                    'album' => 'Akademik',
                    'event_date' => now()->subDays(14)->toDateString(),
                    'caption' => 'Sesi diskusi kelompok membahas materi pemrograman web dan basis data.',
                    'color' => '#4F46E5',
                ],
                [
                    'filename' => 'galleries/sample-gathering.svg',
                    'title' => 'Makrab & Kebersamaan Kelas',
                    'album' => 'Kebersamaan',
                    'event_date' => now()->subDays(30)->toDateString(),
                    'caption' => 'Momen santai dan games seru untuk mempererat kekompakan kelas.',
                    'color' => '#0EA5E9',
                ],
                [
                    'filename' => 'galleries/sample-project.svg',
                    'title' => 'Presentasi Proyek Akhir',
                    'album' => 'Kegiatan',
                    'event_date' => now()->subDays(5)->toDateString(),
                    'caption' => 'Presentasi hasil karya aplikasi web masing-masing tim di lab.',
                    'color' => '#10B981',
                ],
            ];

            foreach ($samples as $sample) {
                $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="520" viewBox="0 0 800 520">
  <defs>
    <linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="{$sample['color']}" stop-opacity="0.92"/>
      <stop offset="100%" stop-color="#0F172A" stop-opacity="0.95"/>
    </linearGradient>
  </defs>
  <rect width="800" height="520" fill="url(#g)"/>
  <circle cx="680" cy="110" r="130" fill="#FFFFFF" fill-opacity="0.08"/>
  <circle cx="130" cy="430" r="160" fill="#FFFFFF" fill-opacity="0.06"/>
  <text x="60" y="250" fill="#FFFFFF" font-family="sans-serif" font-size="34" font-weight="bold">{$sample['title']}</text>
  <text x="60" y="295" fill="#E2E8F0" font-family="sans-serif" font-size="20">{$sample['album']} • Dokumentasi Kelas</text>
</svg>
SVG;
                Storage::disk('public')->put($sample['filename'], $svg);

                Gallery::create([
                    'title' => $sample['title'],
                    'album' => $sample['album'],
                    'image_path' => $sample['filename'],
                    'event_date' => $sample['event_date'],
                    'caption' => $sample['caption'],
                ]);
            }
        }
    }
}
