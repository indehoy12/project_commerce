<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // ── Kategori ─────────────────────────
        $kategori = [
            ['nama' => 'Material PVC',           'slug' => 'material-pvc'],
            ['nama' => 'Lis Figura & Molding',   'slug' => 'lis-figura-molding'],
            ['nama' => 'Lis PVC & Gold',         'slug' => 'lis-pvc-gold'],
            ['nama' => 'WPC & Panel',            'slug' => 'wpc-panel'],
            ['nama' => 'Lampu & Ornamen',        'slug' => 'lampu-ornamen'],
            ['nama' => 'Aksesori & Alat',        'slug' => 'aksesori-alat'],
            ['nama' => 'Dekorasi & Finishing',   'slug' => 'dekorasi-finishing'],
        ];

        $now = date('Y-m-d H:i:s');

        foreach ($kategori as &$k) {
            $this->db->table('categories')->ignore(true)->insert([
                'nama_kategori' => $k['nama'],
                'slug'          => $k['slug'],
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            $k['id'] = $this->db->table('categories')
                ->where('slug', $k['slug'])->get()->getRow()->id;
        }

        $catId = function ($slug) use ($kategori) {
            foreach ($kategori as $k) {
                if ($k['slug'] === $slug) {
                    return $k['id'];
                }
            }
            return 0;
        };

        $products = [

    ['nama' => 'PVC 7mm','harga' => 12000,'satuan' => 'm','stok' => 100,'kat' => 'material-pvc',
     'deskripsi' => 'PVC ketebalan 7mm dengan pilihan panjang 3m, 4m, dan 6m. Cocok untuk plafon dan dinding, ringan, tahan air, dan mudah dipasang.'],

    ['nama' => 'PVC 8mm','harga' => 13000,'satuan' => 'm','stok' => 100,'kat' => 'material-pvc',
     'deskripsi' => 'PVC ketebalan 8mm dengan panjang 3m, 4m, dan 6m. Lebih kuat dan tahan lama untuk kebutuhan interior.'],

    ['nama' => 'Lis Figura 4cm','harga' => 40000,'satuan' => 'pcs','stok' => 50,'kat' => 'lis-figura-molding',
     'deskripsi' => 'Lis figura ukuran 4cm dengan panjang 4m, cocok untuk finishing plafon agar terlihat rapi dan elegan.'],

    ['nama' => 'Lis Figura 6cm','harga' => 50000,'satuan' => 'pcs','stok' => 50,'kat' => 'lis-figura-molding',
     'deskripsi' => 'Lis figura ukuran 6cm panjang 4m, memberikan tampilan lebih mewah pada sudut plafon dan dinding.'],

    ['nama' => 'Lis Figura Siku','harga' => 43000,'satuan' => 'pcs','stok' => 50,'kat' => 'lis-figura-molding',
     'deskripsi' => 'Lis figura siku panjang 4m untuk sudut ruangan agar lebih rapi dan estetis.'],

    ['nama' => 'Lis PVC 6cm','harga' => 55000,'satuan' => 'pcs','stok' => 80,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis PVC ukuran 6cm panjang 4m, cocok untuk sambungan panel dan finishing dinding.'],

    ['nama' => 'Lis PVC 5cm','harga' => 50000,'satuan' => 'pcs','stok' => 80,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis PVC ukuran 5cm panjang 4m, memberikan hasil akhir yang rapi dan modern.'],

    ['nama' => 'Skrup 6x1','harga' => 60000,'satuan' => 'dus','stok' => 100,'kat' => 'aksesori-alat',
     'deskripsi' => 'Skrup ukuran 6x1 dalam kemasan dus, digunakan untuk pemasangan material ringan hingga sedang.'],

    ['nama' => 'Skrup 6x2','harga' => 65000,'satuan' => 'dus','stok' => 100,'kat' => 'aksesori-alat',
     'deskripsi' => 'Skrup ukuran 6x2 dalam kemasan dus, cocok untuk pemasangan yang membutuhkan daya cengkeram lebih kuat.'],

    ['nama' => 'Hollow 2x4','harga' => 14000,'satuan' => 'pcs','stok' => 100,'kat' => 'wpc-panel',
     'deskripsi' => 'Besi hollow ukuran 2x4 sebagai rangka plafon atau dinding, kuat dan tahan lama.'],

    ['nama' => 'Hollow 4x4','harga' => 18000,'satuan' => 'pcs','stok' => 100,'kat' => 'wpc-panel',
     'deskripsi' => 'Besi hollow ukuran 4x4 untuk rangka konstruksi yang lebih kokoh.'],

    ['nama' => 'Ornamen Lampu 60cm','harga' => 200000,'satuan' => 'pcs','stok' => 30,'kat' => 'lampu-ornamen',
     'deskripsi' => 'Ornamen lampu diameter 60cm untuk dekorasi plafon dengan tampilan elegan.'],

    ['nama' => 'Ornamen Lampu 45cm','harga' => 120000,'satuan' => 'pcs','stok' => 30,'kat' => 'lampu-ornamen',
     'deskripsi' => 'Ornamen lampu ukuran 45cm, cocok untuk ruangan minimalis dan modern.'],

    ['nama' => 'Ornamen Lampu 30cm','harga' => 65000,'satuan' => 'pcs','stok' => 30,'kat' => 'lampu-ornamen',
     'deskripsi' => 'Ornamen lampu ukuran 30cm dengan desain simpel dan ekonomis.'],

    ['nama' => 'Fitting Lampu 15cm','harga' => 20000,'satuan' => 'pcs','stok' => 50,'kat' => 'lampu-ornamen',
     'deskripsi' => 'Fitting lampu ukuran 15cm untuk instalasi lampu plafon.'],

    ['nama' => 'Lampu Downlight 3+3W','harga' => 25000,'satuan' => 'pcs','stok' => 50,'kat' => 'lampu-ornamen',
     'deskripsi' => 'Lampu downlight 3+3 watt hemat energi dengan pencahayaan terang dan fokus.'],

    ['nama' => 'Lampu LED Strip','harga' => 10000,'satuan' => 'm','stok' => 100,'kat' => 'lampu-ornamen',
     'deskripsi' => 'Lampu LED strip fleksibel per meter, cocok untuk dekorasi pencahayaan interior.'],

    ['nama' => 'Paku Beton','harga' => 25000,'satuan' => 'dus','stok' => 100,'kat' => 'aksesori-alat',
     'deskripsi' => 'Paku beton dalam kemasan dus, kuat untuk pemasangan pada permukaan keras.'],

    ['nama' => 'WPC 3m','harga' => 85000,'satuan' => 'pcs','stok' => 40,'kat' => 'wpc-panel',
     'deskripsi' => 'WPC panjang 3 meter, tahan air dan cocok untuk interior maupun eksterior.'],

    ['nama' => 'WPC 4m','harga' => 115000,'satuan' => 'pcs','stok' => 40,'kat' => 'wpc-panel',
     'deskripsi' => 'WPC panjang 4 meter dengan daya tahan tinggi dan tampilan natural.'],

    ['nama' => 'UV Marble 120x240','harga' => 450000,'satuan' => 'pcs','stok' => 20,'kat' => 'dekorasi-finishing',
     'deskripsi' => 'Panel UV marble ukuran 120x240 cm dengan motif marmer elegan untuk dinding.'],

    ['nama' => 'UV Marble 120x290','harga' => 550000,'satuan' => 'pcs','stok' => 20,'kat' => 'dekorasi-finishing',
     'deskripsi' => 'Panel UV marble ukuran 120x290 cm dengan tampilan premium dan mewah.'],

    ['nama' => 'Klip WPC','harga' => 2000,'satuan' => 'pcs','stok' => 500,'kat' => 'wpc-panel',
     'deskripsi' => 'Klip WPC untuk pemasangan agar lebih rapi dan kuat.'],

    ['nama' => 'PVC Wall Panel','harga' => 115000,'satuan' => 'pcs','stok' => 60,'kat' => 'material-pvc',
     'deskripsi' => 'Panel PVC ukuran 290cm x 30cm, siap pasang untuk dinding dengan tampilan modern.'],

    ['nama' => 'Krawangan PVC','harga' => 65000,'satuan' => 'pcs','stok' => 40,'kat' => 'material-pvc',
     'deskripsi' => 'Krawangan PVC ukuran 80cm x 40cm dengan motif dekoratif untuk sekat ruangan.'],

    ['nama' => 'Wall Sticker Marble','harga' => 130000,'satuan' => 'roll','stok' => 50,'kat' => 'dekorasi-finishing',
     'deskripsi' => 'Wall sticker motif marmer ukuran 120cm x 280cm, praktis dan mudah dipasang.'],

    ['nama' => 'Lem Sealant','harga' => 36000,'satuan' => 'pcs','stok' => 80,'kat' => 'aksesori-alat',
     'deskripsi' => 'Lem sealant untuk merekatkan dan menutup celah agar hasil lebih rapi.'],

    ['nama' => 'Wall Board','harga' => 170000,'satuan' => 'pcs','stok' => 30,'kat' => 'wpc-panel',
     'deskripsi' => 'Wall board ukuran 290cm x 40cm untuk dinding interior modern.'],

    ['nama' => 'Lis Molding Figura 3cm','harga' => 35000,'satuan' => 'pcs','stok' => 50,'kat' => 'lis-figura-molding',
     'deskripsi' => 'Lis molding ukuran 3cm panjang 3m untuk dekorasi plafon dan dinding.'],

    ['nama' => 'Lis Molding Figura 4cm','harga' => 40000,'satuan' => 'pcs','stok' => 50,'kat' => 'lis-figura-molding',
     'deskripsi' => 'Lis molding ukuran 4cm panjang 3m dengan desain elegan.'],

    ['nama' => 'Panel PVC 3D','harga' => 40000,'satuan' => 'pcs','stok' => 60,'kat' => 'material-pvc',
     'deskripsi' => 'Panel PVC 3D ukuran 50cm x 50cm dengan efek timbul dekoratif.'],

    ['nama' => 'Lis Gold PVC 1.5cm','harga' => 10000,'satuan' => 'm','stok' => 100,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis gold PVC ukuran 1.5cm per meter untuk aksen mewah.'],

    ['nama' => 'Lis Gold PVC 2cm','harga' => 13000,'satuan' => 'm','stok' => 100,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis gold PVC ukuran 2cm untuk finishing elegan.'],

    ['nama' => 'Lis Gold PVC 3cm','harga' => 16000,'satuan' => 'm','stok' => 100,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis gold PVC ukuran 3cm untuk tampilan lebih premium.'],

    ['nama' => 'Lis Gold Stainless 1.5cm','harga' => 50000,'satuan' => 'roll','stok' => 60,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis stainless gold ukuran 1.5cm dalam roll, tahan lama dan anti karat.'],

    ['nama' => 'Lis Gold Stainless 2cm','harga' => 55000,'satuan' => 'roll','stok' => 60,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis stainless gold ukuran 2cm untuk dekorasi modern.'],

    ['nama' => 'Lis Gold Stainless 3cm','harga' => 60000,'satuan' => 'roll','stok' => 60,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis stainless gold ukuran 3cm dengan tampilan premium.'],

    ['nama' => 'Lis Gold Sticker 2cm','harga' => 50000,'satuan' => 'roll','stok' => 60,'kat' => 'lis-pvc-gold',
     'deskripsi' => 'Lis sticker gold ukuran 2cm, praktis dan mudah dipasang.'],
];
        $rows = [];
        foreach ($products as $p) {
            $rows[] = [
                'kategori_id' => $catId($p['kat']),
                'nama_produk' => $p['nama'],
                'deskripsi'   => null,
                'harga'       => $p['harga'],
                'satuan'      => $p['satuan'],
                'stok'        => $p['stok'],
                'gambar'      => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ];
        }

        $this->db->table('products')->insertBatch($rows);
    }
}
