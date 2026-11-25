<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CareGuideStatus;
use App\Models\CareGuide;
use App\Models\Disease;
use App\Models\KnowledgeVersion;
use App\Models\MedicalSource;
use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\Symptom;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalKnowledgeSeeder extends Seeder
{
    /**
     * Exact 19 symptoms from the journal (pp. 52-53).
     *
     * @var list<array{code: string, original_number: int, description: string}>
     */
    public const SYMPTOMS = [
        ['code' => 'G20', 'original_number' => 20, 'description' => 'Muncul bentol besar dan keras'],
        ['code' => 'G21', 'original_number' => 21, 'description' => 'Terasa sangat gatal di malam hari'],
        ['code' => 'G22', 'original_number' => 22, 'description' => 'Terasa demam dan pusing'],
        ['code' => 'G23', 'original_number' => 23, 'description' => 'Muncul bercak putih di area kulit'],
        ['code' => 'G24', 'original_number' => 24, 'description' => 'Adanya kerak tebal pada kulit'],
        ['code' => 'G25', 'original_number' => 25, 'description' => 'Terasa sakit saat tersenggol'],
        ['code' => 'G26', 'original_number' => 26, 'description' => 'Terjadi perubahan pada tekstur kulit'],
        ['code' => 'G27', 'original_number' => 27, 'description' => 'Muncul bentol kecil berisi cairan'],
        ['code' => 'G28', 'original_number' => 28, 'description' => 'Terasa sangat gatal dan perih'],
        ['code' => 'G29', 'original_number' => 29, 'description' => 'Terasa sangat gatal di sela-sela kaki'],
        ['code' => 'G30', 'original_number' => 30, 'description' => 'Terbentuk titik putih di bagian puncak benjolan'],
        ['code' => 'G31', 'original_number' => 31, 'description' => 'Adanya luka akibat tergaruk'],
        ['code' => 'G32', 'original_number' => 32, 'description' => 'Terasa nyeri'],
        ['code' => 'G33', 'original_number' => 33, 'description' => 'Muncul bercak dengan garis tepi yang tegas'],
        ['code' => 'G34', 'original_number' => 34, 'description' => 'Kulit kering, pecah-pecah dan terasa gatal'],
        ['code' => 'G35', 'original_number' => 35, 'description' => 'Berwarna kemerahan dan hangat saat tersentuh'],
        ['code' => 'G36', 'original_number' => 36, 'description' => 'Terjadi perubahan warna kulit (menjadi gelap/terang)'],
        ['code' => 'G37', 'original_number' => 37, 'description' => 'Nafsu makan berkurang'],
        ['code' => 'G38', 'original_number' => 38, 'description' => 'Kuku kaki berubah warna, tebal, dan rapuh'],
    ];

    /**
     * Exact 5 diseases and rules from the journal.
     *
     * @var list<array{
     *     code: string,
     *     rule_code: string,
     *     original_number: int,
     *     name: string,
     *     description: string,
     *     required_symptoms: list<string>
     * }>
     */
    public const DISEASES_AND_RULES = [
        [
            'code' => 'P01',
            'rule_code' => 'R01',
            'original_number' => 1,
            'name' => 'Cacar',
            'description' => 'Penyakit infeksi kulit yang ditandai dengan bentol lenting berisi cairan serta gejala sistemik seperti demam dan penurunan nafsu makan.',
            'required_symptoms' => ['G22', 'G27', 'G32', 'G37'],
        ],
        [
            'code' => 'P02',
            'rule_code' => 'R02',
            'original_number' => 2,
            'name' => 'Kudis',
            'description' => 'Infeksi kulit akibat tungau (skabies) yang menimbulkan rasa gatal intens terutama di malam hari serta perubahan tekstur dan kerak pada kulit.',
            'required_symptoms' => ['G21', 'G26', 'G24', 'G31', 'G36'],
        ],
        [
            'code' => 'P03',
            'rule_code' => 'R03',
            'original_number' => 3,
            'name' => 'Panu',
            'description' => 'Infeksi jamur pada kulit (pityriasis versicolor) yang menimbulkan bercak putih/berubah warna dengan batas tegas disertai gatal atau perih.',
            'required_symptoms' => ['G23', 'G28', 'G33'],
        ],
        [
            'code' => 'P04',
            'rule_code' => 'R04',
            'original_number' => 4,
            'name' => 'Kutu air',
            'description' => 'Infeksi jamur tinea pedis pada kaki yang menyebabkan gatal hebat pada sela-sela jari kaki, kulit mengelupas/pecah-pecah, dan kelainan kuku.',
            'required_symptoms' => ['G29', 'G34', 'G38'],
        ],
        [
            'code' => 'P05',
            'rule_code' => 'R05',
            'original_number' => 5,
            'name' => 'Bisul',
            'description' => 'Infeksi folikel rambut oleh bakteri yang menghasilkan benjolan besar, keras, nyeri, memerah, hangat, dan membentuk titik nanah putih.',
            'required_symptoms' => ['G20', 'G25', 'G30', 'G35'],
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            $sourceReference = 'Ni Wayan Priscila Yuni Praditya, Evi Purnamasari, Ricky Maulana Fajri, “Perancangan Sistem Pakar Diagnosis Penyakit Kulit Dengan Menggunakan Algoritma Forward Chaining,” Jurnal Ilmiah Informatika Global, Vol. 16 No. 1, April 2025, hlm. 50–56.';

            // Calculate deterministic checksum of baseline data
            $rawPayload = json_encode([
                'symptoms' => self::SYMPTOMS,
                'diseases_and_rules' => self::DISEASES_AND_RULES,
            ], JSON_THROW_ON_ERROR);
            $checksum = hash('sha256', $rawPayload);

            $version = KnowledgeVersion::firstOrCreate(
                ['version_code' => 'journal-2025-v1'],
                [
                    'label' => 'Baseline Jurnal (Praditya et al., 2025)',
                    'source_reference' => $sourceReference,
                    'status' => 'ACTIVE',
                    'checksum' => $checksum,
                    'is_baseline' => true,
                ]
            );

            // Seed Symptoms
            $symptomModels = [];
            foreach (self::SYMPTOMS as $symptomData) {
                $symptom = Symptom::firstOrCreate(
                    [
                        'knowledge_version_id' => $version->id,
                        'code' => $symptomData['code'],
                    ],
                    [
                        'original_number' => $symptomData['original_number'],
                        'description' => $symptomData['description'],
                    ]
                );
                $symptomModels[$symptomData['code']] = $symptom;
            }

            // Seed Diseases, Rules, and Conditions
            $diseaseModels = [];
            foreach (self::DISEASES_AND_RULES as $diseaseData) {
                $disease = Disease::firstOrCreate(
                    [
                        'knowledge_version_id' => $version->id,
                        'code' => $diseaseData['code'],
                    ],
                    [
                        'original_number' => $diseaseData['original_number'],
                        'name' => $diseaseData['name'],
                        'description' => $diseaseData['description'],
                    ]
                );
                $diseaseModels[$diseaseData['code']] = $disease;

                $rule = Rule::firstOrCreate(
                    [
                        'knowledge_version_id' => $version->id,
                        'code' => $diseaseData['rule_code'],
                    ],
                    [
                        'disease_id' => $disease->id,
                        'is_active' => true,
                    ]
                );

                foreach ($diseaseData['required_symptoms'] as $order => $symptomCode) {
                    $symptom = $symptomModels[$symptomCode];
                    RuleCondition::firstOrCreate(
                        [
                            'rule_id' => $rule->id,
                            'symptom_id' => $symptom->id,
                        ],
                        [
                            'operator' => 'AND',
                            'sort_order' => $order + 1,
                        ]
                    );
                }
            }

            // Seed Medical Sources for Care Guides
            $sourcesData = [
                [
                    'key' => 'cdc_chickenpox',
                    'title' => 'How to Treat Chickenpox',
                    'organization' => 'Centers for Disease Control and Prevention (CDC)',
                    'url' => 'https://www.cdc.gov/chickenpox/treatment/',
                    'accessed_at' => '2026-11-20',
                    'notes' => 'Referensi penanganan awal cacar air (varisela), menunggu konfirmasi klinis jenis cacar.',
                ],
                [
                    'key' => 'cdc_scabies_prev',
                    'title' => 'Preventing Scabies',
                    'organization' => 'Centers for Disease Control and Prevention (CDC)',
                    'url' => 'https://www.cdc.gov/scabies/prevention/index.html',
                    'accessed_at' => '2026-11-20',
                    'notes' => 'Pencegahan transmisi tungau skabies dan higienitas lingkungan.',
                ],
                [
                    'key' => 'cdc_scabies_treat',
                    'title' => 'Treatment of Scabies',
                    'organization' => 'Centers for Disease Control and Prevention (CDC)',
                    'url' => 'https://www.cdc.gov/scabies/treatment/',
                    'accessed_at' => '2026-11-20',
                    'notes' => 'Prinsip pengobatan skabies membutuhkan panduan dokter.',
                ],
                [
                    'key' => 'nhs_pityriasis',
                    'title' => 'Pityriasis versicolor',
                    'organization' => 'National Health Service (NHS UK)',
                    'url' => 'https://www.nhs.uk/conditions/pityriasis-versicolor/',
                    'accessed_at' => '2026-11-20',
                    'notes' => 'Informasi klinis penanganan bercak panu dan perawatan antifungal.',
                ],
                [
                    'key' => 'nhs_athletes_foot',
                    'title' => "Athlete's foot",
                    'organization' => 'National Health Service (NHS UK)',
                    'url' => 'https://www.nhs.uk/conditions/athletes-foot/',
                    'accessed_at' => '2026-11-20',
                    'notes' => 'Perawatan kebersihan kaki dan penanganan infeksi jamur sela jari.',
                ],
                [
                    'key' => 'nhs_boils',
                    'title' => 'Boils and carbuncles',
                    'organization' => 'National Health Service (NHS UK)',
                    'url' => 'https://www.nhs.uk/conditions/boils/',
                    'accessed_at' => '2026-11-20',
                    'notes' => 'Kompres hangat dan larangan memencet bisul untuk cegah bakteremia.',
                ],
            ];

            $savedSources = [];
            foreach ($sourcesData as $item) {
                $key = $item['key'];
                unset($item['key']);
                $source = MedicalSource::firstOrCreate(['url' => $item['url']], $item);
                $savedSources[$key] = $source;
            }

            // Seed Care Guide Drafts with status DRAFT (waiting for clinical approval)
            $careGuidesDraft = [
                'P01' => [
                    'title' => 'Panduan Edukasi Awal Indikasi Cacar (Draf)',
                    'summary' => 'Draf panduan penanganan awal untuk indikasi cacar. Publikasi ditahan hingga ada konfirmasi jenis cacar dan verifikasi klinis.',
                    'first_aid_steps' => [
                        'Jaga kuku tetap pendek dan bersih untuk mencegah luka infeksi sekunder akibat garukan.',
                        'Istirahat cukup dan konsumsi cairan yang cukup.',
                        'Gunakan pakaian longgar berbahan katun yang lembut dan menyerap keringat.',
                        'Kompres dingin atau mandi air suam kuku bila rasa gatal sangat mengganggu.',
                    ],
                    'avoid_steps' => [
                        'Jangan menggaruk lenting cacar karena dapat memicu bekas luka permanen dan infeksi bakteri.',
                        'Jangan memecahkan benjolan berair.',
                        'Jangan mengonsumsi obat resep/antivirus tanpa rekomendasi dokter.',
                    ],
                    'seek_care_guidance' => 'Segera hubungi dokter bila mengalami sesak napas, demam sangat tinggi, lenting menjadi sangat merah/panas/bernanah hebat, atau terjadi pada bayi dan ibu hamil.',
                    'emergency_notice' => 'Kondisi gawat darurat seperti penurunan kesadaran, kejang demam, atau leher kaku memerlukan penanganan medis di IGD terdekat.',
                    'status' => CareGuideStatus::Draft,
                    'authored_by' => 'Tim Penyusun Sistem Pakar',
                    'sources' => ['cdc_chickenpox'],
                ],
                'P02' => [
                    'title' => 'Panduan Edukasi Awal Indikasi Kudis / Skabies (Draf)',
                    'summary' => 'Panduan awal untuk mencegah penularan kudis kepada anggota keluarga lain dan menjaga kebersihan pakaian.',
                    'first_aid_steps' => [
                        'Cuci pakaian, sprei, dan handuk yang digunakan dalam 3 hari terakhir dengan air panas (minimal 60°C).',
                        'Simpan barang yang tidak dapat dicuci dalam kantong plastik tertutup selama minimal 72 jam.',
                        'Hindari kontak kulit langsung dengan orang lain di rumah sampai mendapatkan pengobatan.',
                    ],
                    'avoid_steps' => [
                        'Jangan saling meminjamkan pakaian, handuk, atau tempat tidur dengan orang lain.',
                        'Jangan menggaruk area gatal dengan kuku kotor.',
                        'Jangan membeli obat oles antiscabies bebas tanpa petunjuk cara pakai dari apoteker/dokter.',
                    ],
                    'seek_care_guidance' => 'Kudis memerlukan obat antitungau yang tepat untuk seluruh anggota keluarga serumah. Periksakan diri ke puskesmas atau dokter spesialis kulit.',
                    'emergency_notice' => 'Bila luka garukan menimbulkan bengkak merah meluas, nyeri hebat, atau demam tinggi, segera cari pertolongan medis.',
                    'status' => CareGuideStatus::Draft,
                    'authored_by' => 'Tim Penyusun Sistem Pakar',
                    'sources' => ['cdc_scabies_prev', 'cdc_scabies_treat'],
                ],
                'P03' => [
                    'title' => 'Panduan Edukasi Awal Indikasi Panu (Draf)',
                    'summary' => 'Panduan penanganan kebersihan kulit untuk infeksi jamur permukaan.',
                    'first_aid_steps' => [
                        'Jaga kulit tetap kering dan bersih, terutama setelah berolahraga atau berkeringat.',
                        'Gunakan pakaian yang longgar dan menyerap keringat.',
                        'Ganti pakaian segera jika basah atau berkeringat.',
                    ],
                    'avoid_steps' => [
                        'Hindari membiarkan pakaian lembap menempel di kulit dalam waktu lama.',
                        'Hindari penggunaan produk perawatan kulit berminyak berlebihan di area bercak.',
                        'Jangan menyimpulkan bahwa perubahan warna kulit pasti panu tanpa diagnosis medis.',
                    ],
                    'seek_care_guidance' => 'Konsultasikan dengan dokter atau apoteker mengenai sampo/krim antijamur yang sesuai jika bercak menyebar luas atau tidak kunjung membaik.',
                    'emergency_notice' => 'Panu umumnya tidak berbahaya, namun jika disertai nyeri hebat, panas membakar, atau lepuh nanah, periksakan ke dokter.',
                    'status' => CareGuideStatus::Draft,
                    'authored_by' => 'Tim Penyusun Sistem Pakar',
                    'sources' => ['nhs_pityriasis'],
                ],
                'P04' => [
                    'title' => 'Panduan Edukasi Awal Indikasi Kutu Air (Draf)',
                    'summary' => 'Panduan kebersihan kaki dan sela jari untuk mengatasi kelembapan dan infeksi jamur.',
                    'first_aid_steps' => [
                        'Cuci kaki dengan sabun lembut setiap hari dan keringkan sela-sela jari kaki secara menyeluruh dengan handuk bersih khusus.',
                        'Gunakan kaus kaki bersih berbahan katun dan ganti minimal sekali sehari.',
                        'Gunakan alas kaki yang memiliki ventilasi baik di tempat umum yang lembap (kolam renang, ruang ganti).',
                    ],
                    'avoid_steps' => [
                        'Jangan memakai sepatu sempit atau lembap secara berulang.',
                        'Jangan meminjamkan kaus kaki, sepatu, atau handuk kaki.',
                        'Jangan mengelupas paksa kulit yang pecah atau mengelupas.',
                    ],
                    'seek_care_guidance' => 'Temui tenaga kesehatan bila kutu air tidak membaik dalam 2 minggu penggunaan krim antijamur mandiri, atau jika Anda menderita diabetes.',
                    'emergency_notice' => 'Penderita diabetes dengan luka di kaki harus segera memeriksakan diri ke dokter karena risiko komplikasi infeksi.',
                    'status' => CareGuideStatus::Draft,
                    'authored_by' => 'Tim Penyusun Sistem Pakar',
                    'sources' => ['nhs_athletes_foot'],
                ],
                'P05' => [
                    'title' => 'Panduan Edukasi Awal Indikasi Bisul (Draf)',
                    'summary' => 'Langkah pertolongan pertama penanganan benjolan bisul menggunakan kompres hangat.',
                    'first_aid_steps' => [
                        'Kompres bisul dengan kain bersih yang dibasahi air hangat selama 10–15 menit, 3–4 kali sehari.',
                        'Cuci tangan dengan sabun dan air mengalir sebelum dan sesudah menyentuh area sekitar bisul.',
                        'Tutup bisul dengan kassa steril kering jika mulai mengeluarkan nanah agar tidak menular.',
                    ],
                    'avoid_steps' => [
                        'JANGAN PERNAH memencet, menusuk, atau membedah bisul sendiri karena dapat menyebarkan bakteri ke aliran darah.',
                        'Hindari menyentuh bisul dengan tangan kotor.',
                        'Jangan berbagi handuk atau waslap dengan orang lain.',
                    ],
                    'seek_care_guidance' => 'Segera temui dokter bila bisul timbul di area wajah/hidung/tulang belakang, bertambah besar dengan cepat, atau tidak membaik lebih dari 2 minggu.',
                    'emergency_notice' => 'Bila bisul disertai demam menggigil, garis merah menyebar dari benjolan, atau pusing lemas, segera ke fasilitas gawat darurat.',
                    'status' => CareGuideStatus::Draft,
                    'authored_by' => 'Tim Penyusun Sistem Pakar',
                    'sources' => ['nhs_boils'],
                ],
            ];

            foreach ($careGuidesDraft as $diseaseCode => $guideData) {
                $disease = $diseaseModels[$diseaseCode];
                $sources = $guideData['sources'];
                unset($guideData['sources']);

                $guide = CareGuide::firstOrCreate(
                    [
                        'disease_id' => $disease->id,
                        'version' => 1,
                    ],
                    array_merge($guideData, [
                        'disease_id' => $disease->id,
                    ])
                );

                foreach ($sources as $sourceKey) {
                    if (isset($savedSources[$sourceKey])) {
                        $guide->sources()->syncWithoutDetaching([$savedSources[$sourceKey]->id]);
                    }
                }
            }
        });
    }
}
