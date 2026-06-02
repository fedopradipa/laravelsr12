<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $products = [
            // Kategori 1: Acne Care
            ['id_produk' => 53, 'id_kategori_produk' => 1, 'kode_produk' => 'ACN001', 'nama_produk' => 'Acne Total Tube 10 g', 'harga' => 59000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 54, 'id_kategori_produk' => 1, 'kode_produk' => 'ACN002', 'nama_produk' => 'Acne Cream 12,5 g', 'harga' => 85000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 2: Masker
            ['id_produk' => 55, 'id_kategori_produk' => 2, 'kode_produk' => 'MSK001', 'nama_produk' => 'Coffee Mask Tube 20 g', 'harga' => 82000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 56, 'id_kategori_produk' => 2, 'kode_produk' => 'MSK002', 'nama_produk' => 'Kefir Peeling Mask Powder 50 g', 'harga' => 42000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 57, 'id_kategori_produk' => 2, 'kode_produk' => 'MSK003', 'nama_produk' => 'Sheet Mask Acne', 'harga' => 63000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 58, 'id_kategori_produk' => 2, 'kode_produk' => 'MSK004', 'nama_produk' => 'Sheet Mask Brightening', 'harga' => 63000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 59, 'id_kategori_produk' => 2, 'kode_produk' => 'MSK005', 'nama_produk' => 'Mugwort Clay Mask 60 g', 'harga' => 73500.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 3: Face Wash & Soap
            ['id_produk' => 60, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS001', 'nama_produk' => 'Bulus Soap 60 g', 'harga' => 28000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 61, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS002', 'nama_produk' => 'Coffee Soap 60 g', 'harga' => 23000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 62, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS003', 'nama_produk' => 'Honey Soap 60 g', 'harga' => 25000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 63, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS004', 'nama_produk' => 'Rice Soap 60 g', 'harga' => 25000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 64, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS005', 'nama_produk' => 'DNA Natural Soap Bar 60 g', 'harga' => 33500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 65, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS006', 'nama_produk' => 'FW Bulus 100 ml', 'harga' => 56000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 66, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS007', 'nama_produk' => 'FW Coffee 100 ml', 'harga' => 61000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 67, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS008', 'nama_produk' => 'FW Green Tea 100ml', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 68, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS009', 'nama_produk' => 'FW with Green Tea 100ml', 'harga' => 47500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 69, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS010', 'nama_produk' => 'FW with Green Tea 250 ml', 'harga' => 84000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 70, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS011', 'nama_produk' => 'FW Honey 100ml', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 71, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS012', 'nama_produk' => 'FF Glutasion with Collagen', 'harga' => 82000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 72, 'id_kategori_produk' => 3, 'kode_produk' => 'FWS013', 'nama_produk' => 'Bundling Package Coffee Soap', 'harga' => 460000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 4: Kids Care
            ['id_produk' => 73, 'id_kategori_produk' => 4, 'kode_produk' => 'KID001', 'nama_produk' => 'SRKiddos Baby Care Package', 'harga' => 173500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 74, 'id_kategori_produk' => 4, 'kode_produk' => 'KID002', 'nama_produk' => 'Bubble Bath Daun Bidara 100ml', 'harga' => 35000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 75, 'id_kategori_produk' => 4, 'kode_produk' => 'KID003', 'nama_produk' => 'Bubble Bath Daun Bidara 300ml (Pump)', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 76, 'id_kategori_produk' => 4, 'kode_produk' => 'KID004', 'nama_produk' => 'Shampoo & Conditioner Daun Bidara 100ml', 'harga' => 52000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 77, 'id_kategori_produk' => 4, 'kode_produk' => 'KID005', 'nama_produk' => 'Shampoo & Conditioner Daun Bidara 300ml (Pump)', 'harga' => 115500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 78, 'id_kategori_produk' => 4, 'kode_produk' => 'KID006', 'nama_produk' => 'Lotion Telon Bidara 100 g', 'harga' => 40000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 5: Pasta Gigi
            ['id_produk' => 79, 'id_kategori_produk' => 5, 'kode_produk' => 'TPT001', 'nama_produk' => 'Pasta Gigi Charcoal 100 g', 'harga' => 48000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 80, 'id_kategori_produk' => 5, 'kode_produk' => 'TPT002', 'nama_produk' => 'Pasta Gigi Charcoal 170 g', 'harga' => 60000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 81, 'id_kategori_produk' => 5, 'kode_produk' => 'TPT003', 'nama_produk' => 'Pasta Gigi Siwak & Sirih 100 g', 'harga' => 46000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 82, 'id_kategori_produk' => 5, 'kode_produk' => 'TPT004', 'nama_produk' => 'Pasta Gigi Siwak & Sirih 170 g', 'harga' => 60000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 6: Parfum
            ['id_produk' => 83, 'id_kategori_produk' => 6, 'kode_produk' => 'PRF001', 'nama_produk' => 'Booperi EDP Misteriosa 30 ml', 'harga' => 61000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 84, 'id_kategori_produk' => 6, 'kode_produk' => 'PRF002', 'nama_produk' => 'Booperi EDP Fantasy 30 ml', 'harga' => 61000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 85, 'id_kategori_produk' => 6, 'kode_produk' => 'PRF003', 'nama_produk' => 'Booperi EDP Secret Amor 100 ml', 'harga' => 295000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 86, 'id_kategori_produk' => 6, 'kode_produk' => 'PRF004', 'nama_produk' => 'Booperi EDP Vanilla Romance 100 ml', 'harga' => 295000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 87, 'id_kategori_produk' => 6, 'kode_produk' => 'PRF005', 'nama_produk' => 'Booperi EDP Cherry Pop 20 ml', 'harga' => 45000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 88, 'id_kategori_produk' => 6, 'kode_produk' => 'PRF006', 'nama_produk' => 'Booperi EDP Too Blush 20 ml', 'harga' => 45000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 89, 'id_kategori_produk' => 6, 'kode_produk' => 'PRF007', 'nama_produk' => 'Booperi EDP Velvet Oud 20 ml', 'harga' => 45000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 7: Hair Care
            ['id_produk' => 90, 'id_kategori_produk' => 7, 'kode_produk' => 'HRC001', 'nama_produk' => 'Alarise Shampoo 100 ml', 'harga' => 37000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 91, 'id_kategori_produk' => 7, 'kode_produk' => 'HRC002', 'nama_produk' => 'Alarise Shampoo 280ml (Pump)', 'harga' => 89500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 92, 'id_kategori_produk' => 7, 'kode_produk' => 'HRC003', 'nama_produk' => 'Coconut Shampoo 280 ml (Pump)', 'harga' => 89500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 93, 'id_kategori_produk' => 7, 'kode_produk' => 'HRC004', 'nama_produk' => 'Hair Conditioner 125 ml', 'harga' => 71500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 94, 'id_kategori_produk' => 7, 'kode_produk' => 'HRC005', 'nama_produk' => 'Hair Tonic Protection Spray', 'harga' => 185000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 95, 'id_kategori_produk' => 7, 'kode_produk' => 'HRC006', 'nama_produk' => 'Hair Serum Jasmine Oil', 'harga' => 36000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 96, 'id_kategori_produk' => 7, 'kode_produk' => 'HRC007', 'nama_produk' => 'Hair Serum Rose Oil', 'harga' => 36000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 8: Body Care
            ['id_produk' => 97, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC001', 'nama_produk' => 'Body Wash Aloe Vera 100 ml (Tube)', 'harga' => 31500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 98, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC002', 'nama_produk' => 'Body Wash Aloe Vera 250 ml (Tube)', 'harga' => 63000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 99, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC003', 'nama_produk' => 'Body Wash Black Coffee 100 ml (Tube)', 'harga' => 31500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 100, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC004', 'nama_produk' => 'Body Wash Black Coffee 250 ml (Tube)', 'harga' => 63000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 101, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC005', 'nama_produk' => 'Deodorant Spray 60 ml', 'harga' => 42000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 102, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC006', 'nama_produk' => 'Deodorant Spray Premium 60 ml', 'harga' => 63000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 103, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC007', 'nama_produk' => 'Bundling Deodorant Spray (Isi 20 pcs)', 'harga' => 840000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 104, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC008', 'nama_produk' => 'Bundling Deodorant Spray Premium (Isi 20 pcs)', 'harga' => 1260000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 105, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC009', 'nama_produk' => 'Massage Oil Bulus 20 ml', 'harga' => 100000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 106, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC010', 'nama_produk' => 'Lightening Body Lotion 100 ml (Tube)', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 107, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC011', 'nama_produk' => 'Lightening Body Lotion 50 ml (Tube)', 'harga' => 37000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 108, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC012', 'nama_produk' => 'Whitening Night Body Lotion 100 ml', 'harga' => 84000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 109, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC013', 'nama_produk' => 'Whitening Moisturizing Cream 100 ml', 'harga' => 94500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 110, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC014', 'nama_produk' => 'Miss Manja Wash & Spray', 'harga' => 85000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 111, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC015', 'nama_produk' => 'Miss Manja Wash', 'harga' => 48000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 112, 'id_kategori_produk' => 8, 'kode_produk' => 'BDC016', 'nama_produk' => 'Miss Manja Spray', 'harga' => 48000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 9: Makeup & Cosmetics
            ['id_produk' => 113, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC001', 'nama_produk' => 'Daily Cover Natural 10 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 114, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC002', 'nama_produk' => 'Daily Cover Beige 10 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 115, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC003', 'nama_produk' => 'Daily Cover Pink 10 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 116, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC004', 'nama_produk' => 'Perfect Eye Brow 0,35 g', 'harga' => 68500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 117, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC005', 'nama_produk' => 'Perfect 2 In 1 0,35 g & 0,6 g', 'harga' => 121000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 118, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC006', 'nama_produk' => 'Matte Cover Natural Loose Powder 15 g', 'harga' => 89500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 119, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC007', 'nama_produk' => 'Perfect Cushion Natural 15 g', 'harga' => 168000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 120, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC008', 'nama_produk' => 'Perfect Cushion Ivory 15 g', 'harga' => 168000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 121, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC009', 'nama_produk' => 'Refill Perfect Cushion Natural 15 g', 'harga' => 126000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 122, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC010', 'nama_produk' => 'Refill Perfect Cushion Ivory 15 g', 'harga' => 126000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 123, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC011', 'nama_produk' => 'Nail Polish Peel Off 6 ml', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 124, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC012', 'nama_produk' => 'Lip Care Cherry 5 g', 'harga' => 26500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 125, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC013', 'nama_produk' => 'Lip Care Natural 5 g', 'harga' => 26500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 126, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC014', 'nama_produk' => 'Lip Cream SR01 4 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 127, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC015', 'nama_produk' => 'Lip Cream SR01 2 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 128, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC016', 'nama_produk' => 'Lip Cream SR04 4 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 129, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC017', 'nama_produk' => 'Lip Cream SR04 2 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 130, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC018', 'nama_produk' => 'Lip Cream SR13 4 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 131, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC019', 'nama_produk' => 'Lip Cream SR13 2 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 132, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC020', 'nama_produk' => 'Lip Matte Cream Cherish Me 4 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 133, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC021', 'nama_produk' => 'Lip Matte Cream Cherish Me 2 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 134, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC022', 'nama_produk' => 'Lip Matte Cream Nude Barry 4 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 135, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC023', 'nama_produk' => 'Lip Matte Cream Nude Barry 2 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 136, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC024', 'nama_produk' => 'Lip Matte Cream Sweet Pink 4 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 137, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC025', 'nama_produk' => 'Lip Matte Cream Sweet Pink 2 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 138, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC026', 'nama_produk' => 'Lip Matte Cream Honey Barry 4 g', 'harga' => 105000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 139, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC027', 'nama_produk' => 'Lip Matte Cream Honey Barry 2 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 140, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC028', 'nama_produk' => 'Lip Scrub Exfoliator & Moisturizer', 'harga' => 39000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 141, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC029', 'nama_produk' => 'Lip Glow Serum', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 142, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC030', 'nama_produk' => 'Lip Mousse Cream 2 g', 'harga' => 60500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 143, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC031', 'nama_produk' => 'Lip Mousse Rose Pink 2 g', 'harga' => 60500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 144, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC032', 'nama_produk' => 'Lip Mousse Sweet Brown 2 g', 'harga' => 60500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 145, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC033', 'nama_produk' => 'Lip Tint Gel Sweet Orange 2 g', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 146, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC034', 'nama_produk' => 'Lip Potion Cold Fire 8 g', 'harga' => 50000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 147, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC035', 'nama_produk' => 'Perfect Cover BB Cream Natural Beige', 'harga' => 68500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 148, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC036', 'nama_produk' => 'Perfect Cream Blush Peach 3g', 'harga' => 40000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 149, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC037', 'nama_produk' => 'Perfect Cream Blush Pink 3g', 'harga' => 40000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 150, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC038', 'nama_produk' => 'Lip Treatment Package', 'harga' => 115000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 151, 'id_kategori_produk' => 9, 'kode_produk' => 'PRC039', 'nama_produk' => 'Cherry Lip Balm Moisturizer & Lip Colour', 'harga' => 42000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 10: Skin Care Set
            ['id_produk' => 152, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS001', 'nama_produk' => 'Sacteo Face & Body Barsoap', 'harga' => 27500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 153, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS002', 'nama_produk' => 'Majie Face & Body Barsoap', 'harga' => 27500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 154, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS003', 'nama_produk' => 'Sicad Face & Body Barsoap', 'harga' => 27500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 155, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS004', 'nama_produk' => 'I Need Me Time Body Serum', 'harga' => 72000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 156, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS005', 'nama_produk' => 'Playing At The Garden Body Serum', 'harga' => 69000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 157, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS006', 'nama_produk' => 'Sweet Berry Crush Body Serum', 'harga' => 69000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 158, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS007', 'nama_produk' => 'I Need Me Time Body Scrub', 'harga' => 91000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 159, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS008', 'nama_produk' => 'Playing At The Garden Body Scrub', 'harga' => 72500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 160, 'id_kategori_produk' => 10, 'kode_produk' => 'SKS009', 'nama_produk' => 'Sweet Berry Crush Body Scrub', 'harga' => 77000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 11: Face Care
            ['id_produk' => 161, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC001', 'nama_produk' => 'Brightening Day Cream 10 g', 'harga' => 121000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 162, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC002', 'nama_produk' => 'Brightening Night Cream 10 g', 'harga' => 121000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 163, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC003', 'nama_produk' => 'Milk Cleanser Tube 100 ml', 'harga' => 70500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 164, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC004', 'nama_produk' => 'GGS Series', 'harga' => 278500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 165, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC005', 'nama_produk' => 'Glow Glass Skin Gel', 'harga' => 194500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 166, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC006', 'nama_produk' => 'Micellar Water 100 ml', 'harga' => 47500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 167, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC007', 'nama_produk' => 'Nature Rose Water 60 ml', 'harga' => 36000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 168, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC008', 'nama_produk' => 'Nature Rose Water 100 ml', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 169, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC009', 'nama_produk' => 'Nature Secret Water 60 ml', 'harga' => 36000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 170, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC010', 'nama_produk' => 'Nature Secret Water 100 ml', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 171, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC011', 'nama_produk' => 'Revitalizing Serum by SR12 20 ml', 'harga' => 91500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 172, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC012', 'nama_produk' => 'Serum Retinol 20 ml', 'harga' => 147000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 173, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC013', 'nama_produk' => 'Spot Essense Day Cream 10 g', 'harga' => 136500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 174, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC014', 'nama_produk' => 'Spot Essence Night Cream 10 g', 'harga' => 136500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 175, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC015', 'nama_produk' => 'Suncare Lotion 15 g', 'harga' => 55500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 176, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC016', 'nama_produk' => 'Sunblock 15 g', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 177, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC017', 'nama_produk' => 'Toner Chamomile 60 ml', 'harga' => 63000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 178, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC018', 'nama_produk' => 'Toner AHA 60 ml', 'harga' => 73500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 179, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC019', 'nama_produk' => 'Toner BHA 60 ml', 'harga' => 73500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 180, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC020', 'nama_produk' => 'Ceramide Skin Barrier Care 16 g', 'harga' => 93500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 181, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC021', 'nama_produk' => 'Paket DNA Salmon', 'harga' => 187000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 182, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC022', 'nama_produk' => 'DNA Salmon Toner 70 ml', 'harga' => 40000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 183, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC023', 'nama_produk' => 'DNA Salmon Day Cream 12 g', 'harga' => 60000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 184, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC024', 'nama_produk' => 'DNA Salmon Night Cream 12 g', 'harga' => 60000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 185, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC025', 'nama_produk' => 'Face Oil Natural Serum', 'harga' => 125000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 186, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC026', 'nama_produk' => 'Sunscreen Gel SPF 50', 'harga' => 116000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 187, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC027', 'nama_produk' => '2% Copper Peptidev + 12x Multipeptide', 'harga' => 185000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 188, 'id_kategori_produk' => 11, 'kode_produk' => 'FCC028', 'nama_produk' => 'Beauty Peeling 12% Peeling Serum', 'harga' => 57000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 12: Herbal & Health
            ['id_produk' => 189, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB001', 'nama_produk' => 'GoMilku Original 200 g', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 190, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB002', 'nama_produk' => 'GoMilku Original 600 g', 'harga' => 131500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 191, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB003', 'nama_produk' => 'GoMilku Original Pouch (Isi 40 Sachet)', 'harga' => 215000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 192, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB004', 'nama_produk' => 'GoMilku Cokelat 200 g', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 193, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB005', 'nama_produk' => 'GoMilku Cokelat 600 g', 'harga' => 131500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 194, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB006', 'nama_produk' => 'GoMilku Cokelat Pouch (Isi 40 Sachet)', 'harga' => 215000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 195, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB007', 'nama_produk' => 'GoMilku Stroberi 200 g', 'harga' => 52500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 196, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB008', 'nama_produk' => 'GoMilku Stroberi 600 g', 'harga' => 131500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 197, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB009', 'nama_produk' => 'GoMilku Stroberi Pouch (Isi 40 Sachet)', 'harga' => 215000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 198, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB010', 'nama_produk' => 'GoMilku Gold 200 g', 'harga' => 85000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 199, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB011', 'nama_produk' => 'GoMilku Gold 600 g', 'harga' => 136000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 200, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB012', 'nama_produk' => 'GoMilku Gold Pouch (Isi 40 Sachet)', 'harga' => 220000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 201, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB013', 'nama_produk' => 'LemonKuh 250 ml', 'harga' => 73500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 202, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB014', 'nama_produk' => 'LemonKuh 500 ml', 'harga' => 104000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 203, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB015', 'nama_produk' => 'Manjakani SR12 Kapsul 60 kapsul', 'harga' => 73500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 204, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB016', 'nama_produk' => 'Manjakani SR12 Pil 60 Pil', 'harga' => 73500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 205, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB017', 'nama_produk' => 'Madu Hutan Baduy 300 g', 'harga' => 110000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 206, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB018', 'nama_produk' => 'Madu Hutan Baduy 140 g', 'harga' => 60000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 207, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB019', 'nama_produk' => 'Maxi Propolis 10ml', 'harga' => 125000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 208, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB020', 'nama_produk' => 'Salimah Oil 60 kapsul', 'harga' => 70000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 209, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB021', 'nama_produk' => 'Sari Kurma 350 g', 'harga' => 63000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 210, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB022', 'nama_produk' => 'V-Co Oil SR12 60 ml', 'harga' => 40000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 211, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB023', 'nama_produk' => 'V-Co Oil SR12 100 ml', 'harga' => 51500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 212, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB024', 'nama_produk' => 'V-Co Oil SR12 250 ml', 'harga' => 94500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 213, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB025', 'nama_produk' => 'V-Co Kapsul SR12 100 kapsul', 'harga' => 58000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 214, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB026', 'nama_produk' => 'Habbatussauda Oil Capsule', 'harga' => 115000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 215, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB027', 'nama_produk' => 'Stevia12 10 ml', 'harga' => 38000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 216, 'id_kategori_produk' => 12, 'kode_produk' => 'HRB028', 'nama_produk' => 'Stevia12 15 ml', 'harga' => 75000.00, 'created_at' => null, 'updated_at' => null],

            // Kategori 13: Beauty Drink
            ['id_produk' => 217, 'id_kategori_produk' => 13, 'kode_produk' => 'BDR001', 'nama_produk' => 'Shiyou Collagen Drink 200 g', 'harga' => 157500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 218, 'id_kategori_produk' => 13, 'kode_produk' => 'BDR002', 'nama_produk' => 'Shiyou Collagen Drink 100 g', 'harga' => 89500.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 219, 'id_kategori_produk' => 13, 'kode_produk' => 'BDR003', 'nama_produk' => 'Shiyou Collagen Sachet', 'harga' => 195000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 220, 'id_kategori_produk' => 13, 'kode_produk' => 'BDR004', 'nama_produk' => 'SR12 GlowMill 200 g', 'harga' => 147000.00, 'created_at' => null, 'updated_at' => null],
            ['id_produk' => 221, 'id_kategori_produk' => 13, 'kode_produk' => 'BDR005', 'nama_produk' => 'SR12 GlowMill 100 g', 'harga' => 84000.00, 'created_at' => null, 'updated_at' => null],
        ];

        // Insert dalam batch untuk performa lebih baik
        foreach (array_chunk($products, 50) as $chunk) {
            DB::table('produk')->insert($chunk);
        }

        $this->command->info('✅ Berhasil memasukkan ' . count($products) . ' produk ke database!');
    }
}