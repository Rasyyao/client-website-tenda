<?php

namespace Database\Seeders;

use App\Models\CoverageLocation;
use App\Models\Page;
use App\Models\PriceItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Services\SiteContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class SiteContentSeeder extends Seeder
{
    /**
     * Track image filenames already copied during this run to avoid redundant disk writes.
     *
     * @var array<string, bool>
     */
    private array $copiedImages = [];

    /**
     * Seed the complete public site content, collections, and settings.
     */
    public function run(): void
    {
        $this->seedSettings();
        $this->seedPages();
        $this->seedProjects();
        $this->seedServices();
        $this->seedCoverageLocations();

        app(SiteContent::class)->flush();
    }

    /**
     * Seed the global settings groups.
     */
    private function seedSettings(): void
    {
        $settings = [
            'site' => [
                'name' => 'Pratama Jaya',
                'legal_name' => 'Pratama Jaya Tenda',
                'tagline' => 'Sewa tenda dan perlengkapan acara — spesialis konser & festival, siap juga untuk pameran, event korporat, pernikahan outdoor, hingga acara kampus. Berpusat di Tangerang & Purwokerto.',
                'meta_description' => 'Sewa tenda event di Tangerang & Purwokerto: tenda roder, sound system, lighting, panggung & LED screen untuk konser, pameran, wisuda, dan pernikahan outdoor.',
                'default_title_suffix' => 'Sewa Tenda Event Tangerang & Purwokerto',
            ],
            'contact' => [
                'phone' => '+62 812-3456-7890',
                'whatsapp' => '6281234567890',
                'email' => 'halo@pratamajayatenda.id',
                'address' => 'Pusat Tangerang & Cabang Purwokerto (Banyumas)',
                'hours' => 'Sen—Sab · 08.00—20.00',
                'opening_days' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens_at' => '08:00',
                'closes_at' => '20:00',
                'whatsapp_message_consult' => 'Halo Pratama Jaya, saya ingin konsultasi sewa tenda & perlengkapan untuk acara saya.',
                'whatsapp_message_quote' => 'Halo Pratama Jaya, saya ingin minta penawaran untuk acara saya.',
            ],
            'social' => [
                'links' => [
                    ['label' => 'Instagram', 'url' => '#'],
                    ['label' => 'TikTok', 'url' => '#'],
                    ['label' => 'YouTube', 'url' => '#'],
                ],
            ],
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }

    /**
     * Seed the five fixed pages and their section content.
     */
    private function seedPages(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Beranda',
                'meta_title' => 'Sewa Tenda Event Tangerang & Purwokerto',
                'meta_description' => 'Sewa tenda event di Tangerang & Purwokerto: tenda roder, sound system, lighting, panggung & LED screen untuk konser, pameran, wisuda, dan pernikahan outdoor.',
                'content' => [
                    'hero' => [
                        'badge' => 'Sewa tenda & produksi event — spesialis konser sejak 2012',
                        'title' => "Dari tenda acara\nhingga panggung\n[[konser besar.]]",
                        'subtitle' => 'Sewa tenda roder, sarnafil, dan dekorasi untuk berbagai skala acara — lengkap dengan FOH sound, stage, lighting, hingga LED screen berstandar konser. Dipasang kru sendiri, tepat waktu, harga transparan.',
                        'background_image' => $this->copyImage('stage-burst.jpg'),
                        'background_image_alt' => 'Panggung konser malam dengan tata cahaya sorot spektakuler',
                        'stat_number' => 650,
                        'stat_suffix' => '+',
                        'stat_label' => 'Konser, pameran & event sukses digelar',
                        'stat_cta_label' => 'Minta Penawaran',
                        'primary_cta_label' => 'Konsultasi Gratis',
                        'secondary_cta_label' => 'Lihat Layanan',
                        'showreel_image' => $this->copyImage('studio.jpg'),
                        'showreel_image_alt' => 'Cuplikan showreel produksi panggung dan sound system',
                        'showreel_label' => 'Showreel 2025',
                        'showreel_aria_label' => 'Putar showreel 2025',
                        'experience_number' => 12,
                        'experience_suffix' => '+',
                        'experience_label' => 'Tahun di belakang panggung',
                    ],
                    'intro' => [
                        'eyebrow' => 'Tentang kami',
                        'heading' => '**Kami bukan sekadar rental tenda dan alat.** Kami kru yang memastikan setiap tenda berdiri kokoh, area tamu nyaman, hingga panggung konser siap [[tepat sebelum acara dimulai.]]',
                        'stats' => [
                            ['value' => '4.000 m²', 'label' => 'Gudang tenda & peralatan sendiri'],
                            ['value' => '80+ kru', 'label' => 'Teknisi & rigger bersertifikat'],
                        ],
                        'cta_label' => 'Kenali kami',
                    ],
                    'projects' => [
                        'eyebrow' => 'Dokumentasi proyek',
                        'heading' => "650+ tenda & panggung,\nsatu per satu.",
                        'description' => 'Dokumentasi asli dari berbagai acara yang kami tangani — mulai dari konser musik & festival besar, pameran korporat, wisuda kampus, hingga resepsi outdoor. Terus scroll untuk menjelajah.',
                        'scroll_hint' => 'Scroll',
                        'counter_suffix' => 'proyek',
                        'all_link_label' => 'Lihat semua dokumentasi',
                        'all_link_url' => 'https://instagram.com',
                    ],
                    'services' => [
                        'eyebrow' => 'Layanan kami',
                        'heading' => "Semua yang acara &\npanggung Anda butuhkan.",
                        'description' => 'Sewa tenda saja untuk acara Anda, atau paket lengkap beserta panggung, sound, dan lighting berstandar konser. Semua unit milik sendiri dan dikawal kru kami di lapangan.',
                        'pricelist_cta_label' => 'Lihat price list lengkap',
                        'starting_prefix' => 'Mulai',
                        'detail_link_label' => 'Lihat detail & harga',
                    ],
                    'coverage' => [
                        'eyebrow' => 'Jangkauan layanan',
                        'heading' => "Pusat di Tangerang\n& Purwokerto.",
                        'stats' => [
                            ['value' => '2 Pusat', 'label' => 'Tangerang & Purwokerto'],
                            ['value' => '10+ Area', 'label' => 'Tangerang Raya & Barlingmascakeb'],
                            ['value' => 'Gratis', 'label' => 'Transport & survei area pusat'],
                        ],
                        'legend_primary' => 'Pusat Tangerang & Purwokerto · gratis transport',
                        'legend_secondary' => 'Banyumas, Purbalingga, Cilacap, Kebumen & Tangerang Raya',
                        'legend_other' => 'Wilayah Jawa lainnya · by request',
                        'mobile_list_prefix' => 'Titik layanan:',
                        'hub_label_prefix' => 'Pusat',
                    ],
                ],
            ],
            [
                'slug' => 'services',
                'title' => 'Layanan & Harga',
                'meta_title' => 'Harga Sewa Tenda, Sound & Panggung',
                'meta_description' => 'Daftar harga sewa tenda roder, sound system, lighting, panggung, LED screen & genset di Tangerang dan Purwokerto. Harga jelas, termasuk pasang & bongkar.',
                'content' => [
                    'hero' => [
                        'image' => $this->copyImage('crowd-orange.jpg'),
                        'image_alt' => 'Penonton konser dengan sorotan lampu panggung oranye',
                        'badge' => 'Katalog sewa 2026 · Tenda & 7 kategori perlengkapan event',
                        'title' => 'Layanan [[&]] Harga',
                        'subtitle' => 'Mulai dari sewa tenda roder & sarnafil untuk berbagai acara, hingga paket FOH, lighting, stage, LED screen, dan genset berstandar konser — milik sendiri dengan harga yang jelas sejak awal.',
                        'primary_cta_label' => 'Lihat Katalog',
                        'secondary_cta_label' => 'Unduh Price List (PDF)',
                        'secondary_cta_url' => '#',
                        'left_note' => 'Termasuk pasang & bongkar',
                        'right_note' => 'Tangerang & Purwokerto · gratis transport',
                        'scroll_label' => 'Scroll ke katalog',
                    ],
                    'catalog' => [
                        'eyebrow' => 'Katalog sewa',
                        'heading' => 'Pilih tenda & alat untuk acara Anda.',
                        'all_filter_label' => 'Semua',
                        'starting_prefix' => 'Mulai',
                        'whatsapp_cta_label' => 'Tanya via WhatsApp',
                        'detail_cta_label' => 'Lihat spesifikasi',
                        'price_list_heading' => 'Daftar harga semua layanan',
                    ],
                    'flow' => [
                        'eyebrow' => 'Alur pemesanan',
                        'heading' => "Dari chat sampai\ntenda & panggung berdiri.",
                        'description' => 'Lima langkah sederhana. Rata-rata klien kami hanya butuh 3—5 hari dari chat pertama sampai tanggal terkunci.',
                        'steps' => [
                            ['icon' => 'chat', 'when' => 'Hari ini', 'title' => 'Konsultasi via WhatsApp', 'text' => 'Kirim tanggal, jenis acara (konser, pameran, korporat, atau resepsi), lokasi venue, serta kebutuhan tenda dan alat.'],
                            ['icon' => 'pin', 'when' => '1 — 2 hari', 'title' => 'Survei & penawaran', 'text' => 'Tim kami survei venue gratis, lalu kirim penawaran lengkap beserta layout tenda dan panggung.'],
                            ['icon' => 'file', 'when' => 'Setelah deal', 'title' => 'DP & kunci tanggal', 'text' => 'Bayar DP 50% — tanggal dan unit langsung terkunci untuk acara Anda.'],
                            ['icon' => 'truck', 'when' => 'H-2 / H-1', 'title' => 'Kirim & pasang', 'text' => 'Kru dan truk tiba di venue, tenda serta perlengkapan dipasang dan diuji.'],
                            ['icon' => 'tent', 'when' => 'Hari H', 'title' => 'Acara & bongkar', 'text' => 'Teknisi standby selama acara, lalu semua dibongkar dan venue bersih kembali.'],
                        ],
                        'banner_text' => 'Siap mulai? Langkah pertama cukup satu chat — kami balas di jam kerja dalam 15 menit.',
                        'banner_cta_label' => 'Mulai langkah 01',
                    ],
                    'benefits' => [
                        'eyebrow' => 'Keuntungan sewa di kami',
                        'heading' => "Yang Anda dapat\ndi setiap sewa.",
                        'description' => 'Semua sudah termasuk dalam harga sewa — tanpa biaya tersembunyi, tanpa sub-vendor.',
                        'items' => [
                            ['icon' => 'box', 'title' => 'Alat milik sendiri', 'text' => 'Tanpa sub-vendor — jadwal, stok, dan kualitas alat kami kendalikan sendiri.'],
                            ['icon' => 'hammer', 'title' => 'Pasang & bongkar oleh kru', 'text' => 'Sudah termasuk harga. Kru terlatih memasang dan membongkar tepat waktu.'],
                            ['icon' => 'pin', 'title' => 'Survei venue gratis', 'text' => 'Kami ukur lahan, cek akses truk, dan titik listrik sebelum penawaran.'],
                            ['icon' => 'shield', 'title' => 'Cek keamanan struktur', 'text' => 'Beban angin dan titik rigging diperiksa sebelum acara dimulai.'],
                            ['icon' => 'clock', 'title' => 'Teknisi standby', 'text' => 'Satu teknisi siaga di venue selama acara berlangsung.'],
                            ['icon' => 'card', 'title' => 'Asuransi peralatan', 'text' => 'Peralatan diasuransikan selama masa sewa — Anda tenang.'],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'about',
                'title' => 'Tentang Kami',
                'meta_title' => 'Tentang Kami: Vendor Tenda Sejak 2012',
                'meta_description' => 'Pratama Jaya Tenda — vendor sewa tenda & panggung konser sejak 2012 dengan 650+ acara. Unit milik sendiri, berpusat di Tangerang dan Purwokerto.',
                'content' => [
                    'hero' => [
                        'image' => $this->copyImage('heart-hands.jpg'),
                        'image_alt' => 'Penonton membentuk hati dengan tangan di depan panggung acara',
                        'badge' => 'Tentang Pratama Jaya · berdiri sejak 2012',
                        'title' => 'Tentang Kami[[.]]',
                        'subtitle' => 'Sejak 2012 kami menyediakan tenda dan produksi panggung untuk 650+ acara — mulai dari konser & festival musik, pameran, event korporat, hingga resepsi besar, dikerjakan kru kami sendiri dari survei sampai bongkar.',
                        'primary_cta_label' => 'Kenali Kami',
                        'secondary_cta_label' => 'Profil Perusahaan (PDF)',
                        'secondary_cta_url' => '#',
                        'left_note' => 'Berdiri sejak 2012',
                        'right_note' => '650+ konser & acara di Jawa',
                        'scroll_label' => 'Scroll untuk kenal kami',
                    ],
                    'profile' => [
                        'eyebrow' => 'Company profile',
                        'heading' => 'Dari 5 tenda sarnafil, jadi mitra tenda & produksi event skala besar.',
                        'lead_paragraph' => 'Pratama Jaya Tenda berdiri tahun 2012, berawal dari penyewaan tenda untuk hajatan, bazar, dan acara warga hingga kini memiliki dua pusat operasional di Tangerang dan Purwokerto.',
                        'body_paragraph' => 'Hari ini kami menjadi vendor utama untuk produksi konser & festival musik, sekaligus melayani sewa tenda untuk pameran, gathering korporat, wisuda kampus, dan resepsi outdoor di wilayah Tangerang Raya, Banyumas, Purbalingga, Cilacap, hingga Kebumen — dengan unit milik sendiri.',
                        'image' => $this->copyImage('stage-blue.jpg'),
                        'image_alt' => 'Panggung festival dengan rigging truss dan ribuan penonton',
                        'image_caption' => 'Workshop & gudang · Tangerang & Purwokerto',
                        'stats' => [
                            ['label' => 'Tahun berdiri', 'value' => '2012', 'count' => null],
                            ['label' => 'Konser & event sukses', 'value' => '650+', 'count' => 650],
                            ['label' => 'Kru & teknisi tetap', 'value' => '80+', 'count' => 80],
                            ['label' => 'Gudang peralatan', 'value' => '4.000 m²', 'count' => null],
                        ],
                        'milestones' => [
                            ['year' => '2012', 'text' => 'Mulai dari 5 tenda sarnafil untuk hajatan, bazar, & acara warga.'],
                            ['year' => '2016', 'text' => 'Ekspansi ke tenda roder bentang lebar, gudang 4.000 m², dan armada truk sendiri.'],
                            ['year' => '2019', 'text' => 'Hadirkan divisi FOH sound system, lighting, dan stage untuk konser & event korporat.'],
                            ['year' => '2023', 'text' => 'Dipercaya menangani tenda & full produksi festival 20.000 penonton.'],
                            ['year' => '2026', 'text' => 'Melayani sewa tenda segala acara & produksi konser di seluruh Pulau Jawa.'],
                        ],
                    ],
                    'vision_mission' => [
                        'eyebrow' => 'Visi & Misi',
                        'vision_label' => 'Visi kami',
                        'vision_heading' => 'Menjadi mitra sewa tenda dan produksi panggung yang paling bisa diandalkan di Indonesia — [[tepat waktu, aman, dan transparan]] dari acara intim hingga konser & festival besar.',
                        'mission_heading' => 'Misi kami',
                        'mission_subtitle' => 'Empat janji yang kami pegang di setiap proyek',
                        'missions' => [
                            ['title' => 'Tepat waktu', 'text' => 'Tenda dan perlengkapan berdiri siap pakai sebelum jadwal acara atau loading panggung — tanpa alasan.'],
                            ['title' => 'Aman & terukur', 'text' => 'Struktur dihitung, kru bersertifikat K3, dan peralatan diasuransikan.'],
                            ['title' => 'Harga transparan', 'text' => 'Price list terbuka untuk semua orang, tanpa biaya tersembunyi di akhir.'],
                            ['title' => 'Tumbuh bersama', 'text' => 'Investasi unit tenda baru, teknologi panggung, dan pelatihan kru setiap tahun untuk segala skala event.'],
                        ],
                    ],
                    'terms' => [
                        'eyebrow' => 'Syarat & ketentuan',
                        'heading' => 'Aturan main yang jelas sejak awal.',
                        'description' => 'Kami ingin setiap klien tahu persis apa yang disepakati — supaya tidak ada kejutan di hari acara.',
                        'download_label' => 'Unduh S&K lengkap (PDF)',
                        'download_url' => '#',
                        'updated_label' => 'Terakhir diperbarui: Januari 2026',
                        'items' => [
                            [
                                'title' => 'Pemesanan & uang muka',
                                'text' => 'Pemesanan dianggap sah setelah DP 50% dari total penawaran kami terima. Setelah itu, tanggal dan unit dikunci khusus untuk acara Anda.',
                                'points' => [
                                    'DP dibayar maksimal 3 hari setelah penawaran disetujui',
                                    'Pelunasan paling lambat H-1 sebelum acara',
                                    'Pembayaran via transfer ke rekening resmi perusahaan',
                                ],
                            ],
                            [
                                'title' => 'Pembatalan & perubahan jadwal',
                                'text' => 'Perubahan jadwal bisa dilakukan tanpa biaya selama unit masih tersedia di tanggal baru. Pembatalan mengikuti ketentuan pengembalian DP.',
                                'points' => [
                                    'Pembatalan H-14 atau lebih: DP kembali 50%',
                                    'Pembatalan kurang dari H-14: DP hangus',
                                    'Reschedule maksimal 1 kali tanpa biaya',
                                ],
                            ],
                            [
                                'title' => 'Akses venue & listrik',
                                'text' => 'Penyewa memastikan akses kendaraan ke lokasi pemasangan dan izin penggunaan lahan dari pengelola venue.',
                                'points' => [
                                    'Akses truk minimal 3 meter ke titik bongkar',
                                    'Sumber listrik atau genset disepakati saat survei',
                                    'Izin keramaian menjadi tanggung jawab penyewa',
                                ],
                            ],
                            [
                                'title' => 'Kerusakan & kehilangan',
                                'text' => 'Peralatan diasuransikan selama masa sewa. Kerusakan akibat kelalaian di luar pengoperasian kru kami ditanggung penyewa sesuai nilai perbaikan.',
                                'points' => [
                                    'Pengecekan kondisi alat bersama saat serah terima',
                                    'Kehilangan unit diganti sesuai harga pasar',
                                    'Kerusakan karena cuaca ekstrem ditanggung asuransi',
                                ],
                            ],
                            [
                                'title' => 'Cuaca & keadaan kahar',
                                'text' => 'Untuk keselamatan, kru berhak menurunkan atap atau menghentikan operasional alat saat angin melebihi batas aman struktur.',
                                'points' => [
                                    'Batas angin mengikuti spesifikasi tiap unit',
                                    'Keadaan kahar dibahas ulang tanpa denda',
                                    'Jadwal pengganti diprioritaskan',
                                ],
                            ],
                            [
                                'title' => 'Durasi sewa & overtime',
                                'text' => 'Harga sewa dihitung per hari acara, tidak termasuk hari pemasangan dan pembongkaran.',
                                'points' => [
                                    '1 hari sewa = maksimal 14 jam operasional',
                                    'Overtime operator dihitung per jam',
                                    'Perpanjangan hari mengikuti harga harian',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'service-detail',
                'title' => 'Detail Layanan',
                'meta_title' => null,
                'meta_description' => null,
                'content' => [
                    'breadcrumb_root' => 'Layanan & Harga',
                    'gallery_video_label' => 'Video proses pasang · 00:48',
                    'gallery_photo_suffix' => 'foto',
                    'estimator' => [
                        'title' => 'Estimasi cepat',
                        'area_note' => 'Area Tangerang & Purwokerto',
                        'duration_label' => 'Durasi',
                        'total_label' => 'Estimasi total',
                        'total_note' => 'Termasuk pasang & bongkar',
                        'order_cta_label' => 'Pesan via WhatsApp',
                        'pdf_cta_label' => 'PDF',
                        'pdf_cta_url' => '#',
                    ],
                    'pricelist' => [
                        'eyebrow' => 'Price list',
                        'heading_prefix' => 'Harga sewa',
                        'description' => 'Semua harga sudah termasuk pemasangan dan pembongkaran oleh kru kami. Ukuran lain bisa disesuaikan dengan venue.',
                        'daily_column' => 'Harga / hari',
                        'package_column' => 'Paket 3 hari',
                        'popular_badge' => 'Paling dipilih',
                        'contact_price_label' => 'Hubungi kami',
                        'order_label' => 'Pesan',
                        'consult_label' => 'Konsultasi',
                        'notes' => [
                            'Termasuk pasang & bongkar',
                            'Gratis transport Tangerang & Purwokerto',
                            'Survei venue gratis',
                        ],
                        'download_label' => 'Unduh price list lengkap (PDF)',
                        'download_url' => '#',
                    ],
                    'addons' => [
                        'heading' => 'Tambahan opsional',
                        'subtitle' => 'Harga per hari, bisa ditambahkan ke ukuran mana pun',
                    ],
                ],
            ],
            [
                'slug' => 'global',
                'title' => 'Global (Navigasi, Footer & CTA)',
                'meta_title' => null,
                'meta_description' => null,
                'content' => [
                    'nav' => [
                        'home_label' => 'Beranda',
                        'services_label' => 'Layanan & Harga',
                        'about_label' => 'Tentang Kami',
                        'contact_label' => 'Kontak',
                        'mobile_contact_label' => 'Kontak via WhatsApp',
                        'skip_to_content' => 'Lewati ke konten',
                    ],
                    'footer' => [
                        'pages_heading' => 'Halaman',
                        'services_heading' => 'Layanan',
                        'contact_heading' => 'Kontak',
                        'copyright_suffix' => 'Semua hak dilindungi.',
                        'back_to_top_label' => 'Kembali ke atas',
                    ],
                    'cta' => [
                        'heading' => 'Siap wujudkan panggung & acara terbaik Anda?',
                        'description' => 'Mulai dari konser musik, festival, pameran, hingga acara korporat dan resepsi outdoor — kirim tanggal, lokasi venue, serta kebutuhan tenda atau panggung Anda. Penawaran lengkap kami kirim dalam 1×24 jam.',
                        'whatsapp_label' => 'Chat via WhatsApp',
                        'phone_prefix' => 'atau telepon',
                        'badge_number' => '1×24',
                        'badge_label' => 'Jam respon',
                        'primary_image' => $this->copyImage('heart-hands.jpg'),
                        'primary_image_alt' => 'Penonton membentuk hati dengan tangan di depan panggung',
                        'secondary_image' => $this->copyImage('crowd-orange.jpg'),
                        'secondary_image_alt' => 'Penonton konser dengan lampu panggung oranye',
                    ],
                ],
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                [
                    'title' => $page['title'],
                    'content' => $page['content'],
                    'meta_title' => $page['meta_title'],
                    'meta_description' => $page['meta_description'],
                ],
            );
        }
    }

    /**
     * Seed the twelve portfolio projects shown in the home horizontal scroller.
     */
    private function seedProjects(): void
    {
        $projects = [
            ['title' => 'Festival Musik & Konser Malam', 'meta' => 'Purwokerto · Tenda Roder + Stage + Lighting', 'year' => 2025, 'image' => 'crowd-faces.jpg'],
            ['title' => 'Konser & Festival Kuliner', 'meta' => 'Tangerang · Tenda Roder + FOH Sound + Barikade', 'year' => 2025, 'image' => 'crowd-orange.jpg'],
            ['title' => 'Expo & Pameran Otomotif', 'meta' => 'BSD Tangerang Selatan · Tenda Roder 20 × 40 + LED', 'year' => 2025, 'image' => 'led-screen.jpg'],
            ['title' => 'Pentas Seni & Konser Akbar', 'meta' => 'Banyumas · Tenda + Full Produksi Panggung', 'year' => 2024, 'image' => 'stage-blue.jpg'],
            ['title' => 'Gathering & Awarding Korporat', 'meta' => 'Karawaci Tangerang · Tenda Dekorasi + FOH + Lighting', 'year' => 2024, 'image' => 'lights-purple.jpg'],
            ['title' => 'Pameran & Bazar UMKM Kabupaten', 'meta' => 'Purbalingga · Tenda Sarnafil & Roder + Genset', 'year' => 2024, 'image' => 'heart-hands.jpg'],
            ['title' => 'Garden Wedding & Resepsi Outdoor', 'meta' => 'Baturraden Purwokerto · Tenda Transparan + Ambient Light', 'year' => 2024, 'image' => 'confetti.jpg'],
            ['title' => 'Konser Pantai & Panggung Laut', 'meta' => 'Cilacap · Stage + Rigging + Line Array', 'year' => 2024, 'image' => 'studio.jpg'],
            ['title' => 'Wisuda & Dies Natalis Universitas', 'meta' => 'Purwokerto · Tenda Roder 30 × 50 + AC + Sound', 'year' => 2023, 'image' => 'spotlight.jpg'],
            ['title' => 'Tabligh & Konser Religi Akbar', 'meta' => 'Kebumen · Tenda Roder 30 × 50 + Sound + Barikade', 'year' => 2023, 'image' => 'crowd-purple.jpg'],
            ['title' => 'Festival Band & Pensi Pelajar', 'meta' => 'Cikupa Tangerang · Stage + Rigging + Sound', 'year' => 2023, 'image' => 'stage-yellow.jpg'],
            ['title' => 'Pesta Rakyat & Panggung HUT RI', 'meta' => 'Cilacap & Banyumas · Tenda + Stage + Genset', 'year' => 2022, 'image' => 'stage-burst.jpg'],
        ];

        foreach ($projects as $index => $project) {
            Project::query()->updateOrCreate(
                ['title' => $project['title']],
                [
                    'meta' => $project['meta'],
                    'year' => $project['year'],
                    'image' => $this->copyImage($project['image']),
                    'image_alt' => $project['title'].' — '.$project['meta'],
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            );
        }
    }

    /**
     * Seed service categories, services, and price items.
     */
    private function seedServices(): void
    {
        $categories = [
            'tenda' => ['name' => 'Tenda', 'short_description' => 'Tenda roder bentang lebar, sarnafil kerucut, dan tenda dekorasi.'],
            'sound' => ['name' => 'Sound', 'short_description' => 'FOH line array, subwoofer, mixer digital, dan sound engineer.'],
            'lighting' => ['name' => 'Lighting', 'short_description' => 'Moving head, beam, wash, dan ambient lighting panggung.'],
            'stage' => ['name' => 'Stage', 'short_description' => 'Panggung modular, ground support, dan truss rigging bersertifikat.'],
            'led' => ['name' => 'LED Screen', 'short_description' => 'Videotron P3.9 outdoor & indoor dengan processor dan operator.'],
            'power' => ['name' => 'Power & Barikade', 'short_description' => 'Genset silent 60–500 kVA, mojo barrier, dan pagar pembatas.'],
        ];

        /** @var array<string, ServiceCategory> $categoryModels */
        $categoryModels = [];
        $categoryOrder = 0;

        foreach ($categories as $slug => $data) {
            $categoryModels[$slug] = ServiceCategory::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'short_description' => $data['short_description'],
                    'is_active' => true,
                    'sort_order' => $categoryOrder++,
                ],
            );
        }

        $services = [
            [
                'slug' => 'tenda-roder',
                'meta_title' => 'Sewa Tenda Roder & Sarnafil',
                'meta_description' => 'Sewa tenda roder & sarnafil di Tangerang dan Purwokerto mulai Rp 85rb/m² — untuk konser, pameran, wisuda, hingga pernikahan outdoor. Termasuk pasang & bongkar.',
                'name' => 'Tenda Roder & Sarnafil',
                'short_name' => 'Tenda Roder & Event',
                'category' => 'tenda',
                'kicker' => 'Tenda — Roder, Sarnafil & Dekorasi',
                'badge' => 'Paling dicari',
                'image' => 'stage-blue.jpg',
                'gallery' => ['stage-blue.jpg', 'crowd-orange.jpg', 'stage-yellow.jpg', 'confetti.jpg', 'crowd-purple.jpg', 'lights-purple.jpg', 'stage-burst.jpg', 'heart-hands.jpg'],
                'starting_price' => 85000,
                'unit' => 'm²',
                'summary' => 'sarnafil & roder bentang 10—40 m · termasuk pasang & bongkar',
                'show_price' => 'Rp 85rb / m²',
                'description' => 'Tenda roder bentang lebar tanpa tiang tengah hingga tenda sarnafil kerucut — andalan utama untuk area konser & festival, sekaligus ideal untuk pameran/expo, gathering korporat, wisuda, bazar, hingga resepsi pernikahan outdoor. Tersedia opsi atap PVC putih maupun transparan.',
                'teaser' => 'Tenda roder bentang lebar, sarnafil, hingga atap transparan untuk konser, festival, pameran, korporat, dan resepsi outdoor.',
                'tags' => ['Roder Bentang Lebar', 'Tenda Sarnafil', 'Atap Putih / Transparan', 'Flooring & Dekorasi'],
                'stats' => ['350+ konser & event', 'Stok 4.000+ m²', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Bentang', 'value' => '5 — 40 m'],
                    ['label' => 'Tinggi tiang', 'value' => '3 — 6 m'],
                    ['label' => 'Rangka', 'value' => 'Aluminium 6061'],
                    ['label' => 'Atap', 'value' => 'PVC 650 gsm / Transparan'],
                    ['label' => 'Tahan angin', 'value' => 's.d. 80 km/jam'],
                    ['label' => 'Waktu pasang', 'value' => '1 — 2 hari'],
                ],
                'price_columns' => ['Tipe & Ukuran', 'Luas', 'Kapasitas & Kegunaan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua ukuran'],
                    ['key' => 'small', 'label' => 'Sarnafil & Acara Kecil'],
                    ['key' => 'medium', 'label' => 'Korporat, Wedding & Expo'],
                    ['key' => 'festival', 'label' => 'Konser & Festival Besar'],
                ],
                'prices' => [
                    ['label' => 'Sarnafil 5 × 5 m', 'area' => '25 m²', 'capacity' => 'Booth bazar, FOH & backstage', 'group' => 'small', 'daily' => 1750000, 'package' => 4500000],
                    ['label' => 'Roder 10 × 10 m', 'area' => '100 m²', 'capacity' => '± 200 orang · Gathering & acara kecil', 'group' => 'small', 'daily' => 9500000, 'package' => 24000000],
                    ['label' => 'Roder 10 × 20 m', 'area' => '200 m²', 'capacity' => '± 400 orang · Resepsi & acara kampus', 'group' => 'small', 'daily' => 17000000, 'package' => 43000000],
                    ['label' => 'Roder 15 × 25 m', 'area' => '375 m²', 'capacity' => '± 750 orang · Pameran & event korporat', 'group' => 'medium', 'daily' => 30000000, 'package' => 76000000],
                    ['label' => 'Roder 20 × 30 m', 'area' => '600 m²', 'capacity' => '± 1.200 orang · Konser, expo & wisuda', 'group' => 'medium', 'daily' => 48000000, 'package' => 120000000, 'popular' => true],
                    ['label' => 'Roder 20 × 40 m', 'area' => '800 m²', 'capacity' => '± 1.600 orang · Konser & exhibition hall', 'group' => 'festival', 'daily' => 62000000, 'package' => 155000000],
                    ['label' => 'Roder 30 × 50 m', 'area' => '1.500 m²', 'capacity' => '± 3.000 orang · Festival & konser akbar', 'group' => 'festival', 'daily' => 112500000, 'package' => 280000000],
                    ['label' => 'Roder 40 × 60 m', 'area' => '2.400 m²', 'capacity' => '± 4.800 orang · Mega festival & expo', 'group' => 'festival', 'daily' => null, 'package' => null],
                ],
                'addons' => [
                    ['name' => 'Dinding samping', 'note' => 'Terpal PVC putih / transparan', 'price' => 15000, 'unit' => 'm'],
                    ['name' => 'Lantai & flooring', 'note' => 'Rangka besi + multiplek 18 mm', 'price' => 45000, 'unit' => 'm²'],
                    ['name' => 'Karpet & kain dekorasi', 'note' => 'Karpet event & plafon serut custom', 'price' => 12000, 'unit' => 'm²'],
                    ['name' => 'Lampu tenda', 'note' => 'Par LED warm white + kabel', 'price' => 250000, 'unit' => 'titik'],
                    ['name' => 'Talang air', 'note' => 'Untuk sambungan antar tenda', 'price' => 35000, 'unit' => 'm'],
                    ['name' => 'AC standing', 'note' => '5 PK, termasuk operator', 'price' => 1500000, 'unit' => 'unit'],
                ],
            ],
            [
                'slug' => 'foh-sound-system',
                'meta_title' => 'Sewa Sound System & FOH Konser',
                'meta_description' => 'Sewa sound system line array & FOH standar konser di Tangerang dan Purwokerto mulai Rp 6,5 jt/show — lengkap dengan mixer digital dan sound engineer.',
                'name' => 'FOH & Sound System',
                'short_name' => 'FOH & Sound System',
                'category' => 'sound',
                'kicker' => 'Sound — Line Array & Audio',
                'badge' => null,
                'image' => 'studio.jpg',
                'gallery' => ['studio.jpg', 'crowd-faces.jpg', 'stage-yellow.jpg', 'spotlight.jpg'],
                'starting_price' => 6500000,
                'unit' => 'show',
                'summary' => '5.000—40.000 watt · termasuk sound engineer',
                'show_price' => 'Rp 6,5 jt / show',
                'description' => 'Line array, subwoofer, mixer digital, dan monitor panggung lengkap — dirancang dengan standar konser & festival musik, serta siap mendukung gathering korporat, wisuda, maupun acara outdoor dan indoor.',
                'teaser' => 'Line array, subwoofer, dan mixer digital berstandar konser untuk panggung musik hingga acara korporat.',
                'tags' => ['Line Array', 'Subwoofer', 'Mixer Digital', 'Sound Engineer'],
                'stats' => ['300+ konser & acara', 'Stok 4 set', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Daya', 'value' => '5 — 40 kW'],
                    ['label' => 'Speaker', 'value' => 'Line array 12"'],
                    ['label' => 'Mixer', 'value' => 'Digital 32—48 ch'],
                    ['label' => 'Monitor', 'value' => 'Wedge & IEM'],
                    ['label' => 'Kru', 'value' => '2 — 4 orang'],
                    ['label' => 'Waktu pasang', 'value' => '4 — 6 jam'],
                ],
                'price_columns' => ['Paket', 'Daya', 'Kapasitas & Acara'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua paket'],
                    ['key' => 'small', 'label' => 'Gathering & Acara Kecil'],
                    ['key' => 'festival', 'label' => 'Konser & Festival'],
                ],
                'prices' => [
                    ['label' => 'Paket S', 'area' => '5.000 W', 'capacity' => '± 300 orang · Gathering, talkshow & akustik', 'group' => 'small', 'daily' => 6500000, 'package' => 17000000],
                    ['label' => 'Paket M', 'area' => '10.000 W', 'capacity' => '± 800 orang · Konser kampus, wedding & gala', 'group' => 'medium', 'daily' => 12000000, 'package' => 32000000, 'popular' => true],
                    ['label' => 'Paket L', 'area' => '20.000 W', 'capacity' => '± 2.500 orang · Konser outdoor & panggung utama', 'group' => 'festival', 'daily' => 22000000, 'package' => 58000000],
                    ['label' => 'Paket Festival', 'area' => '40.000 W', 'capacity' => '± 10.000 orang · Festival musik skala besar', 'group' => 'festival', 'daily' => null, 'package' => null],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'lighting-effects',
                'meta_title' => 'Sewa Lighting Panggung & Effects',
                'meta_description' => 'Sewa lighting panggung: moving head, beam, wash & follow spot, diprogram lighting designer. Melayani Tangerang, Jakarta & Purwokerto mulai Rp 8,5 jt/show.',
                'name' => 'Lighting & Effects',
                'short_name' => 'Lighting & Effects',
                'category' => 'lighting',
                'kicker' => 'Lighting — Stage & Ambient',
                'badge' => null,
                'image' => 'lights-purple.jpg',
                'gallery' => ['lights-purple.jpg', 'spotlight.jpg', 'stage-yellow.jpg', 'confetti.jpg'],
                'starting_price' => 8500000,
                'unit' => 'show',
                'summary' => 'moving head, beam, wash · termasuk operator',
                'show_price' => 'Rp 8,5 jt / show',
                'description' => 'Moving head, beam, wash, follow spot, hingga ambient lighting tenda — diprogram lighting designer kami untuk memeriahkan panggung konser, malam penghargaan korporat, maupun resepsi outdoor.',
                'teaser' => 'Moving head, beam, wash, hingga ambient lighting untuk panggung konser, gala dinner, dan resepsi outdoor.',
                'tags' => ['Moving Head', 'Beam & Wash', 'Hazer & CO₂ Jet', 'Lighting Operator'],
                'stats' => ['250+ konser & event', 'Stok 120+ fixture', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Moving head', 'value' => '12 — 48 unit'],
                    ['label' => 'Beam & wash', 'value' => '8 — 32 unit'],
                    ['label' => 'Kontrol', 'value' => 'grandMA / Avolites'],
                    ['label' => 'Efek', 'value' => 'Hazer, CO₂ jet'],
                    ['label' => 'Operator', 'value' => '1 — 2 orang'],
                    ['label' => 'Waktu pasang', 'value' => '4 — 8 jam'],
                ],
                'price_columns' => ['Paket', 'Fixture', 'Skala Panggung & Acara'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua paket'],
                    ['key' => 'small', 'label' => 'Acara & Gala'],
                    ['key' => 'festival', 'label' => 'Konser & Festival'],
                ],
                'prices' => [
                    ['label' => 'Paket Basic', 'area' => '24 fixture', 'capacity' => 's.d. 8 × 6 m · Gathering, wedding & pensi', 'group' => 'small', 'daily' => 8500000, 'package' => 22000000],
                    ['label' => 'Paket Konser', 'area' => '48 fixture', 'capacity' => 's.d. 12 × 8 m · Konser & awarding night', 'group' => 'medium', 'daily' => 16000000, 'package' => 42000000, 'popular' => true],
                    ['label' => 'Paket Festival', 'area' => '96+ fixture', 'capacity' => '16 × 10 m ke atas · Festival & konser utama', 'group' => 'festival', 'daily' => null, 'package' => null],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'stage-rigging',
                'meta_title' => 'Sewa Panggung, Stage & Rigging',
                'meta_description' => 'Sewa panggung modular, ground support & truss rigging bersertifikat di Tangerang dan Purwokerto mulai Rp 350rb/m² untuk konser, festival & acara instansi.',
                'name' => 'Stage & Rigging',
                'short_name' => 'Stage & Rigging',
                'category' => 'stage',
                'kicker' => 'Stage — Panggung Modular & Truss',
                'badge' => null,
                'image' => 'stage-yellow.jpg',
                'gallery' => ['stage-yellow.jpg', 'stage-blue.jpg', 'stage-burst.jpg', 'crowd-purple.jpg'],
                'starting_price' => 350000,
                'unit' => 'm²',
                'summary' => 'panggung modular + truss · termasuk rigger',
                'show_price' => 'Rp 350rb / m²',
                'description' => 'Panggung modular, ground support, dan truss atap — dihitung beban dan dipasang rigger bersertifikat untuk panggung konser, festival, peluncuran produk, hingga seremoni instansi.',
                'teaser' => 'Panggung modular, ground support, dan truss atap untuk konser, festival, hingga seremoni korporat.',
                'tags' => ['Stage Modular', 'Ground Support', 'Truss Atap', 'Rigger K3'],
                'stats' => ['200+ panggung', 'Stok 600 m²', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Ukuran', 'value' => '6 × 4 — 20 × 12 m'],
                    ['label' => 'Tinggi deck', 'value' => '0,6 — 2 m'],
                    ['label' => 'Truss', 'value' => 'Aluminium 30 cm'],
                    ['label' => 'Beban', 'value' => 's.d. 750 kg/m²'],
                    ['label' => 'Rigger', 'value' => 'Bersertifikat K3'],
                    ['label' => 'Waktu pasang', 'value' => '1 hari'],
                ],
                'price_columns' => ['Ukuran', 'Luas', 'Keterangan & Acara'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua ukuran'],
                    ['key' => 'small', 'label' => 'Panggung Acara'],
                    ['key' => 'festival', 'label' => 'Konser & Festival'],
                ],
                'prices' => [
                    ['label' => '8 × 6 m', 'area' => '48 m²', 'capacity' => 'Deck + tangga · Gathering, talkshow & pensi', 'group' => 'small', 'daily' => 16800000, 'package' => 42000000],
                    ['label' => '12 × 8 m', 'area' => '96 m²', 'capacity' => 'Deck + truss atap · Konser & acara korporat', 'group' => 'medium', 'daily' => 33600000, 'package' => 85000000, 'popular' => true],
                    ['label' => '16 × 10 m', 'area' => '160 m²', 'capacity' => 'Deck + ground support · Festival & konser besar', 'group' => 'festival', 'daily' => null, 'package' => null],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'led-screen-videotron',
                'meta_title' => 'Sewa LED Screen & Videotron',
                'meta_description' => 'Sewa LED screen / videotron P3.9 outdoor & indoor mulai Rp 450rb/m², termasuk processor dan operator. Melayani Tangerang, Jakarta & Purwokerto.',
                'name' => 'LED Screen & Videotron',
                'short_name' => 'LED Screen & Videotron',
                'category' => 'led',
                'kicker' => 'LED — Videotron Outdoor & Indoor',
                'badge' => null,
                'image' => 'led-screen.jpg',
                'gallery' => ['led-screen.jpg', 'stage-blue.jpg', 'crowd-purple.jpg', 'confetti.jpg'],
                'starting_price' => 450000,
                'unit' => 'm²',
                'summary' => 'P3.9 high-brightness · termasuk operator & processor',
                'show_price' => 'Rp 450rb / m²',
                'description' => 'Videotron P3.9 dengan processor dan operator — tajam di bawah matahari maupun di dalam tenda roder, ideal untuk visual panggung konser, backdrop seminar & pameran, hingga layar live cam acara.',
                'teaser' => 'Videotron P3.9 untuk visual panggung konser, pameran, gathering korporat, dan layar penonton.',
                'tags' => ['P3.9 Outdoor/Indoor', 'Processor', 'Live Camera', 'Operator'],
                'stats' => ['180+ acara', 'Stok 120 m²', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Pixel pitch', 'value' => 'P3.9 outdoor'],
                    ['label' => 'Kecerahan', 'value' => '5.000 nits'],
                    ['label' => 'Ukuran', 'value' => '4 × 3 — 12 × 6 m'],
                    ['label' => 'Rangka', 'value' => 'Ground stack / hang'],
                    ['label' => 'Operator', 'value' => '1 — 2 orang'],
                    ['label' => 'Waktu pasang', 'value' => '4 — 6 jam'],
                ],
                'price_columns' => ['Ukuran', 'Luas', 'Keterangan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua ukuran'],
                    ['key' => 'small', 'label' => 'Side & Booth Screen'],
                    ['key' => 'festival', 'label' => 'Backdrop Panggung'],
                ],
                'prices' => [
                    ['label' => '4 × 3 m', 'area' => '12 m²', 'capacity' => 'Side screen, booth expo & seminar', 'group' => 'small', 'daily' => 5400000, 'package' => 14000000],
                    ['label' => '6 × 4 m', 'area' => '24 m²', 'capacity' => 'Backdrop konser & acara korporat', 'group' => 'medium', 'daily' => 10800000, 'package' => 28000000, 'popular' => true],
                    ['label' => '12 × 6 m', 'area' => '72 m²', 'capacity' => 'Backdrop utama festival & konser besar', 'group' => 'festival', 'daily' => null, 'package' => null],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'genset-power',
                'meta_title' => 'Sewa Genset Silent 60–500 kVA',
                'meta_description' => 'Sewa genset silent 60–500 kVA untuk event mulai Rp 3,5 jt/hari — panel distribusi, kabel & operator standby. Melayani Tangerang dan Purwokerto.',
                'name' => 'Genset & Power',
                'short_name' => 'Genset & Power',
                'category' => 'power',
                'kicker' => 'Power — Genset Silent',
                'badge' => null,
                'image' => 'crowd-orange.jpg',
                'gallery' => ['crowd-orange.jpg', 'stage-burst.jpg', 'stage-yellow.jpg', 'spotlight.jpg'],
                'starting_price' => 3500000,
                'unit' => 'hari',
                'summary' => '60—500 kVA silent · termasuk operator & BBM standar',
                'show_price' => 'Rp 3,5 jt / hari',
                'description' => 'Genset silent 60—500 kVA dengan panel distribusi dan kabel — operator standby selama acara supaya suplai listrik tenda, AC, sound system, dan panggung konser tidak pernah terputus.',
                'teaser' => 'Genset silent 60—500 kVA untuk suplai listrik tenda, AC, pameran, hingga produksi konser.',
                'tags' => ['Silent Type', 'Panel Distribusi', 'Kabel', 'Operator'],
                'stats' => ['400+ acara', 'Stok 10 unit', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Kapasitas', 'value' => '60 — 500 kVA'],
                    ['label' => 'Tipe', 'value' => 'Silent / canopy'],
                    ['label' => 'Panel', 'value' => 'ATS & distribusi'],
                    ['label' => 'Kabel', 'value' => 's.d. 100 m'],
                    ['label' => 'Operator', 'value' => '1 orang / unit'],
                    ['label' => 'Waktu pasang', 'value' => '2 — 3 jam'],
                ],
                'price_columns' => ['Kapasitas', 'Daya', 'Cocok untuk'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua kapasitas'],
                    ['key' => 'small', 'label' => 'Tenda & Acara Menengah'],
                    ['key' => 'festival', 'label' => 'Konser & Festival Besar'],
                ],
                'prices' => [
                    ['label' => '60 kVA', 'area' => '48 kW', 'capacity' => 'Tenda roder, AC standing & acara menengah', 'group' => 'small', 'daily' => 3500000, 'package' => 9500000],
                    ['label' => '150 kVA', 'area' => '120 kW', 'capacity' => 'Konser menengah, pameran & event korporat', 'group' => 'medium', 'daily' => 6500000, 'package' => 17500000, 'popular' => true],
                    ['label' => '500 kVA', 'area' => '400 kW', 'capacity' => 'Festival musik & produksi panggung penuh', 'group' => 'festival', 'daily' => null, 'package' => null],
                ],
                'addons' => [],
            ],
            [
                'slug' => 'barikade-crowd-control',
                'meta_title' => 'Sewa Barikade & Mojo Barrier',
                'meta_description' => 'Sewa mojo barrier & barikade besi untuk konser, antrean tiket, dan pameran mulai Rp 75rb/m. Melayani area Tangerang, Jakarta & Purwokerto.',
                'name' => 'Barikade & Crowd Control',
                'short_name' => 'Barikade & Crowd Control',
                'category' => 'power',
                'kicker' => 'Barikade — Crowd Control',
                'badge' => null,
                'image' => 'crowd-faces.jpg',
                'gallery' => ['crowd-faces.jpg', 'heart-hands.jpg', 'crowd-purple.jpg', 'confetti.jpg'],
                'starting_price' => 75000,
                'unit' => 'm',
                'summary' => 'mojo barrier & pagar besi · termasuk pemasangan',
                'show_price' => 'Rp 75rb / m',
                'description' => 'Mojo barrier untuk area depan panggung konser serta pagar besi untuk jalur antrean tiket, pembatas area tenda pameran, maupun pengamanan zona VIP.',
                'teaser' => 'Mojo barrier depan panggung konser dan pagar pembatas untuk pameran, bazar, serta jalur antrean.',
                'tags' => ['Mojo Barrier', 'Pagar Besi', 'Jalur Antrean', 'Layout Keamanan'],
                'stats' => ['300+ acara', 'Stok 400 m', 'Tangerang, Purwokerto & Sekitar'],
                'specifications' => [
                    ['label' => 'Mojo barrier', 'value' => 's.d. 120 m'],
                    ['label' => 'Pagar besi', 'value' => 's.d. 400 m'],
                    ['label' => 'Tinggi', 'value' => '1,2 m'],
                    ['label' => 'Material', 'value' => 'Baja galvanis'],
                    ['label' => 'Kru', 'value' => '4 — 8 orang'],
                    ['label' => 'Waktu pasang', 'value' => '3 — 5 jam'],
                ],
                'price_columns' => ['Tipe', 'Panjang', 'Kegunaan'],
                'price_filters' => [
                    ['key' => 'all', 'label' => 'Semua tipe'],
                    ['key' => 'small', 'label' => 'Antrean & Pembatas Area'],
                    ['key' => 'festival', 'label' => 'Barikade Panggung Konser'],
                ],
                'prices' => [
                    ['label' => 'Pagar besi', 'area' => 'per meter', 'capacity' => 'Jalur antrean, pembatas tenda & pameran', 'group' => 'small', 'daily' => 75000, 'package' => 190000],
                    ['label' => 'Mojo barrier', 'area' => 'per meter', 'capacity' => 'Area depan panggung konser & festival', 'group' => 'festival', 'daily' => 250000, 'package' => 650000, 'popular' => true],
                ],
                'addons' => [],
            ],
        ];

        foreach ($services as $index => $serviceData) {
            $gallery = array_map(
                fn (string $filename): string => $this->copyImage($filename),
                $serviceData['gallery'],
            );

            $service = Service::query()->updateOrCreate(
                ['slug' => $serviceData['slug']],
                [
                    'service_category_id' => $categoryModels[$serviceData['category']]->id,
                    'name' => $serviceData['name'],
                    'short_name' => $serviceData['short_name'],
                    'kicker' => $serviceData['kicker'],
                    'badge' => $serviceData['badge'],
                    'image' => $this->copyImage($serviceData['image']),
                    'image_alt' => 'Sewa '.$serviceData['name'].' — Pratama Jaya Tenda',
                    'gallery' => $gallery,
                    'starting_price' => $serviceData['starting_price'],
                    'unit' => $serviceData['unit'],
                    'show_price' => $serviceData['show_price'],
                    'summary' => $serviceData['summary'],
                    'teaser' => $serviceData['teaser'],
                    'description' => $serviceData['description'],
                    'tags' => $serviceData['tags'],
                    'stats' => $serviceData['stats'],
                    'specifications' => $serviceData['specifications'],
                    'price_columns' => $serviceData['price_columns'],
                    'price_filters' => $serviceData['price_filters'],
                    'addons' => $serviceData['addons'],
                    'is_featured' => $serviceData['badge'] !== null,
                    'is_active' => true,
                    'sort_order' => $index,
                    'meta_title' => $serviceData['meta_title'],
                    'meta_description' => $serviceData['meta_description'],
                ],
            );

            foreach ($serviceData['prices'] as $priceIndex => $priceData) {
                PriceItem::query()->updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'label' => $priceData['label'],
                    ],
                    [
                        'area' => $priceData['area'],
                        'capacity' => $priceData['capacity'],
                        'group' => $priceData['group'],
                        'price' => $priceData['daily'],
                        'package_price' => $priceData['package'],
                        'unit' => '/hari',
                        'price_note' => null,
                        'is_popular' => (bool) ($priceData['popular'] ?? false),
                        'is_negotiable' => $priceData['daily'] === null,
                        'sort_order' => $priceIndex,
                    ],
                );
            }
        }
    }

    /**
     * Seed the ten coverage map locations across the Tangerang and Purwokerto hubs.
     */
    private function seedCoverageLocations(): void
    {
        $locations = [
            ['name' => 'Tangerang', 'zone' => 'tangerang', 'is_hub' => true, 'pin_x' => 239.5, 'pin_y' => 213.5, 'label_position' => 'above'],
            ['name' => 'Tangerang Selatan', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 252.5, 'pin_y' => 252.5, 'label_position' => 'below'],
            ['name' => 'Kab. Tangerang', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 200.5, 'pin_y' => 239.5, 'label_position' => 'left'],
            ['name' => 'Serang & Cilegon', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 174.5, 'pin_y' => 200.5, 'label_position' => 'above'],
            ['name' => 'Jakarta & Sekitar', 'zone' => 'tangerang', 'is_hub' => false, 'pin_x' => 291.5, 'pin_y' => 200.5, 'label_position' => 'right'],
            ['name' => 'Purwokerto', 'zone' => 'purwokerto', 'is_hub' => true, 'pin_x' => 577.5, 'pin_y' => 330.5, 'label_position' => 'above'],
            ['name' => 'Banyumas', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 577.5, 'pin_y' => 369.5, 'label_position' => 'below'],
            ['name' => 'Purbalingga', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 603.5, 'pin_y' => 317.5, 'label_position' => 'right'],
            ['name' => 'Cilacap', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 538.5, 'pin_y' => 369.5, 'label_position' => 'left'],
            ['name' => 'Kebumen', 'zone' => 'purwokerto', 'is_hub' => false, 'pin_x' => 629.5, 'pin_y' => 369.5, 'label_position' => 'right'],
        ];

        foreach ($locations as $index => $location) {
            CoverageLocation::query()->updateOrCreate(
                [
                    'name' => $location['name'],
                    'zone' => $location['zone'],
                ],
                [
                    'is_hub' => $location['is_hub'],
                    'pin_x' => $location['pin_x'],
                    'pin_y' => $location['pin_y'],
                    'label_position' => $location['label_position'],
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            );
        }
    }

    /**
     * Copy an image from public/images to the public storage disk under uploads/.
     */
    private function copyImage(string $filename): string
    {
        $targetPath = 'uploads/'.$filename;

        if (! isset($this->copiedImages[$filename])) {
            $sourcePath = public_path('images/'.$filename);

            if (is_file($sourcePath)) {
                $contents = file_get_contents($sourcePath);

                if ($contents !== false) {
                    Storage::disk('public')->put($targetPath, $contents);
                }
            }

            $this->copiedImages[$filename] = true;
        }

        return $targetPath;
    }
}
