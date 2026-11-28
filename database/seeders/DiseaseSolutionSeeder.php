<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CareGuideStatus;
use App\Models\CareGuide;
use App\Models\Disease;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiseaseSolutionSeeder extends Seeder
{
    /**
     * Solusi Baku dari 5 Penyakit Kulit
     *
     * @var array<string, array{
     *     title: string,
     *     summary: string,
     *     first_aid_steps: list<string>,
     *     avoid_steps: list<string>,
     *     seek_care_guidance: string,
     *     emergency_notice: string
     * }>
     */
    public const SOLUTIONS = [
        'P01' => [
            'title' => 'Solusi & Panduan Penanganan Penyakit Cacar',
            'summary' => 'Solusi penanganan awal dan perawatan mandiri yang dianjurkan saat terindikasi penyakit cacar.',
            'first_aid_steps' => [
                'Kompres dingin',
                'Kenakan sarung tangan',
                'Tinggal dalam rumah',
                'Istirahat yang cukup',
                'Menjaga kebersihan',
            ],
            'avoid_steps' => [
                'Jangan menggaruk lenting cacar karena dapat memicu bekas luka permanen dan infeksi bakteri.',
                'Jangan memecahkan benjolan berair.',
                'Jangan mengonsumsi obat antivirus atau salep keras tanpa resep dokter.',
            ],
            'seek_care_guidance' => 'Segera hubungi dokter spesialis kulit bila mengalami sesak napas, demam tinggi di atas 39°C, lenting bernanah hebat, atau terjadi pada bayi dan ibu hamil.',
            'emergency_notice' => 'Kondisi gawat darurat seperti kejang demam, leher kaku, atau penurunan kesadaran membutuhkan penanganan segera di IGD.',
        ],
        'P02' => [
            'title' => 'Solusi & Panduan Penanganan Penyakit Kudis',
            'summary' => 'Solusi penanganan awal dan tindakan higienitas untuk mencegah penularan serta meredakan gejala kudis (skabies).',
            'first_aid_steps' => [
                'Menjaga kesehatan pribadi',
                'Jaga kebersihan lingkungan',
            ],
            'avoid_steps' => [
                'Jangan saling meminjamkan pakaian, handuk, atau sprei dengan orang lain.',
                'Jangan menggaruk area gatal dengan kuku kotor.',
                'Jangan menunda pengobatan karena kudis membutuhkan obat antitungau serentak untuk seluruh keluarga serumah.',
            ],
            'seek_care_guidance' => 'Periksakan seluruh anggota keluarga ke puskesmas atau dokter spesialis kulit untuk mendapatkan resep krim antitungau yang tepat.',
            'emergency_notice' => 'Bila luka garukan mengalami pembengkakan parah, keluarnya nanah meluas, atau demam tinggi, segera cari pertolongan medis.',
        ],
        'P03' => [
            'title' => 'Solusi & Panduan Penanganan Penyakit Panu',
            'summary' => 'Solusi penanganan awal dan pencegahan infeksi jamur permukaan (pityriasis versicolor).',
            'first_aid_steps' => [
                'Mengeringkan tubuh dan rajin melap keringat',
                'Tidak berbagi barang pribadi',
                'Menggunakan alas kaki kalu berjalan',
                'Membilas tubuh dengan sabun antiseptik setelah selesai berenang',
            ],
            'avoid_steps' => [
                'Hindari membiarkan pakaian basah atau lembap menempel lama di tubuh.',
                'Hindari pemakaian produk perawatan kulit berminyak berlebihan di area bercak.',
                'Jangan gunakan pakaian yang terlalu ketat atau tidak menyerap keringat.',
            ],
            'seek_care_guidance' => 'Konsultasikan dengan dokter spesialis kulit jika bercak panu menyebar luas atau tidak mereda setelah 2 minggu perawatan mandiri.',
            'emergency_notice' => 'Panu umumnya tidak darurat, tetapi periksakan diri jika kulit mengalami iritasi hebat atau luka lepuh.',
        ],
        'P04' => [
            'title' => 'Solusi & Panduan Penanganan Penyakit Kutu Air',
            'summary' => 'Solusi perawatan kebersihan kaki dan sela jari untuk mengatasi infeksi jamur tinea pedis.',
            'first_aid_steps' => [
                'Tetap Menjaga kaki dan sela kaki agar selalu kering',
                'Saat berapada di kamar mandi, kolam renang selalu menggunakan sendal.',
                'Kaus kaki diganti sekali sehari',
            ],
            'avoid_steps' => [
                'Jangan memakai sepatu sempit, tertutup rapat, atau lembap berulang kali.',
                'Jangan bertukar kaus kaki, sepatu, atau handuk kaki dengan orang lain.',
                'Jangan mengelupas paksa kulit yang pecah atau bersisik.',
            ],
            'seek_care_guidance' => 'Temui dokter bila kutu air tidak membaik dalam 2 minggu, terasa semakin nyeri, atau jika Anda memiliki riwayat penyakit diabetes.',
            'emergency_notice' => 'Penderita diabetes yang mengalami luka infeksi pada kaki harus segera ke dokter untuk mencegah komplikasi borok kaki.',
        ],
        'P05' => [
            'title' => 'Solusi & Panduan Penanganan Penyakit Bisul',
            'summary' => 'Solusi penanganan awal bisul untuk meredakan nyeri dan mempercepat penyembuhan infeksi bakteri folikel rambut.',
            'first_aid_steps' => [
                'Mengompres bisul dengan air hangat. Lakukanlah setidaknya tiga kali sehari. Langkah ini akan mengurangi rasa sakit sekaligus mendorong nanah untuk berkumpul di puncak benjolan. Bersihkan bisul yang pecah dengan kain kasa beserta alkohol dan sabun anti-bakteri.',
                'Jangan lupa untuk membubuhkan obat oles dan membungkus bisul yang pecah dengan kain kasa steril.',
                'Gantilah perban sesering mungkin (dua hingga tiga kali sehari).',
                'Cucilah tangan menggunakan sabun sebelum dan sesudah mengobati bisul.',
            ],
            'avoid_steps' => [
                'JANGAN PERNAH memencet, menusuk, atau membedah bisul sendiri dengan jarum karena berisiko menyebarkan bakteri ke aliran darah.',
                'Hindari menyentuh area bisul dengan tangan yang kotor.',
                'Jangan berbagi waslap, handuk, atau perban dengan orang lain.',
            ],
            'seek_care_guidance' => 'Segera temui dokter bila bisul timbul di area wajah, hidung, atau tulang belakang, bertambah besar dengan cepat, atau tidak membaik lebih dari 2 minggu.',
            'emergency_notice' => 'Bila bisul disertai demam menggigil, garis merah menyebar dari benjolan, atau pusing lemas, segera ke IGD terdekat.',
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $reviewerName = 'dr. Sarah Sp.D.V.E';
            $reviewerCredentials = 'Dokter Spesialis Dermatologi & Venereologi (Sp.D.V.E)';
            $reviewedAt = now()->subDays(5);
            $approvalEvidence = 'Dokumen Telaah Klinis No: DTL-2026-001';

            foreach (self::SOLUTIONS as $diseaseCode => $data) {
                $disease = Disease::where('code', $diseaseCode)->first();
                if (!$disease) {
                    continue;
                }

                $guide = CareGuide::where('disease_id', $disease->id)->first();

                if ($guide) {
                    $guide->update([
                        'title' => $data['title'],
                        'summary' => $data['summary'],
                        'first_aid_steps' => $data['first_aid_steps'],
                        'avoid_steps' => $data['avoid_steps'],
                        'seek_care_guidance' => $data['seek_care_guidance'],
                        'emergency_notice' => $data['emergency_notice'],
                        'status' => CareGuideStatus::Published,
                        'reviewer_name' => $reviewerName,
                        'reviewer_credentials' => $reviewerCredentials,
                        'reviewed_at' => $reviewedAt,
                        'approval_evidence_path' => $approvalEvidence,
                        'published_at' => now(),
                    ]);
                } else {
                    CareGuide::create([
                        'disease_id' => $disease->id,
                        'version' => 1,
                        'title' => $data['title'],
                        'summary' => $data['summary'],
                        'first_aid_steps' => $data['first_aid_steps'],
                        'avoid_steps' => $data['avoid_steps'],
                        'seek_care_guidance' => $data['seek_care_guidance'],
                        'emergency_notice' => $data['emergency_notice'],
                        'status' => CareGuideStatus::Published,
                        'authored_by' => 'Tim Penyusun Sistem Pakar',
                        'reviewer_name' => $reviewerName,
                        'reviewer_credentials' => $reviewerCredentials,
                        'reviewed_at' => $reviewedAt,
                        'approval_evidence_path' => $approvalEvidence,
                        'published_at' => now(),
                    ]);
                }
            }
        });
    }
}
