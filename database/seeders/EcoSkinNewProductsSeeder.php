<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class EcoSkinNewProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            // 1. Mascarilla
            [
                'name' => 'Mascarilla Facial Zen Floral',
                'description' => 'Sumérgete en la relajación profunda con nuestra Mascarilla Facial Zen Floral. Formulada con extractos de lavanda y arcillas naturales purificantes. Ayuda a limpiar profundamente los poros mientras calma e hidrata la piel, dejándola con un brillo radiante y una suavidad inigualable.',
                'category_name' => 'Mascarillas',
                'price' => 350.00,
                'cost_price' => 120.00,
                'stock' => 50,
                'image' => 'products/mascarilla_zen_floral.jpg'
            ],
            // 2. Geles y Cremas (Tubos corporales)
            [
                'name' => 'Gel Corporal Aloe Vera',
                'description' => 'Un refrescante gel corporal elaborado con Aloe Vera 100% puro. Ideal para después de asolearse, afeitarse o depilarse. Hidrata sin sensación grasosa, calma la irritación y devuelve la vitalidad a tu piel con un efecto ultra-reparador.',
                'category_name' => 'Cremas Corporales',
                'price' => 220.00,
                'cost_price' => 80.00,
                'stock' => 100,
                'image' => 'products/tubo_aloe_vera.jpg'
            ],
            [
                'name' => 'Crema Corporal Cacao Nutritiva',
                'description' => 'Envuelve tu cuerpo en la deliciosa suavidad del cacao artesanal. Esta crema súper nutritiva es ideal para pieles secas. Su rica manteca de cacao penetra profundamente para una hidratación duradera, aportando antioxidantes naturales y un ligero aroma a chocolate.',
                'category_name' => 'Cremas Corporales',
                'price' => 240.00,
                'cost_price' => 85.00,
                'stock' => 80,
                'image' => 'products/tubo_cacao.jpg'
            ],
            [
                'name' => 'Crema Corporal Cítricos Vitales',
                'description' => 'Una explosión de energía para tu piel. Formulación rica en vitamina C extraída de naranjas dulces y limones. revitaliza, mejora el tono de la piel y deja una estela de frescura cítrica durante todo el día. Textura ligera de rápida absorción.',
                'category_name' => 'Cremas Corporales',
                'price' => 220.00,
                'cost_price' => 80.00,
                'stock' => 90,
                'image' => 'products/tubo_citricos.jpg'
            ],
            // 3. Jabones
            [
                'name' => 'Jabón Artesanal Miel y Avena',
                'description' => 'Limpia suavemente mientras nutre. Con miel cruda y hojuelas de avena orgánica, este jabón ayuda a calmar picores y suavizar la piel. Excelente para uso facial y corporal en pieles sensibles o atópicas.',
                'category_name' => 'Jabones',
                'price' => 120.00,
                'cost_price' => 40.00,
                'stock' => 80,
                'image' => 'products/jabon_miel_avena.jpg'
            ],
            [
                'name' => 'Jabón de Lavanda Relajante',
                'description' => 'Disfruta de una ducha relajante antes de dormir. Este jabón de color violeta suave, hecho a mano con aceites esenciales de lavanda y aceite de oliva, ayuda a liberar tensiones mientras limpia e hidrata tu piel. Libre de sulfatos.',
                'category_name' => 'Jabones',
                'price' => 120.00,
                'cost_price' => 45.00,
                'stock' => 70,
                'image' => 'products/jabon_lavanda.jpg'
            ],
            [
                'name' => 'Jabón Exfoliante de Café',
                'description' => 'Despierta tu piel y combate la celulitis con partículas reales de café tostado. Proporciona una exfoliación vigorizante que renueva la epidermis y promueve la circulación. Aroma intenso y delicioso.',
                'category_name' => 'Jabones',
                'price' => 135.00,
                'cost_price' => 42.00,
                'stock' => 85,
                'image' => 'products/jabon_cafe.jpg'
            ],
            // 4. Bálsamos
            [
                'name' => 'Bálsamo Labial Miel y Cera',
                'description' => 'Reparación intensiva para labios resecos o agrietados. Hecho con cera de abeja local, extracto de miel y manteca de karité, empacado en un tubo de cartón 100% biodegradable. Sella la humedad por horas.',
                'category_name' => 'Bálsamos',
                'price' => 90.00,
                'cost_price' => 30.00,
                'stock' => 150,
                'image' => 'products/balsamo_miel.jpg'
            ],
            [
                'name' => 'Bálsamo Labial Rocío Cítrico',
                'description' => 'Una ligera y refrescante mezcla de aceite esencial de naranja dulce. Mantiene tus labios súper hidratados con un efecto ligeramente brillante pero no pegajoso. Empaque biodegradable, sin plásticos.',
                'category_name' => 'Bálsamos',
                'price' => 90.00,
                'cost_price' => 30.00,
                'stock' => 150,
                'image' => 'products/balsamo_citrico.jpg'
            ],
            [
                'name' => 'Bálsamo Labial Beso de Cacao',
                'description' => 'Cacao natural para el cuidado profundo de tus labios. Contiene manteca de cacao sin refinar que además de hidratar, deleita con su sabor a chocolate negro original y empaque 100% compostable.',
                'category_name' => 'Bálsamos',
                'price' => 90.00,
                'cost_price' => 30.00,
                'stock' => 120,
                'image' => 'products/balsamo_cacao.jpg'
            ],
            [
                'name' => 'Bálsamo Labial Menta Glacial',
                'description' => 'Frescura extrema y alivio para labios irritados. El aceite esencial de menta piperita brinda una sensación fría y turgente. Protector ideal durante los meses fríos o de viento fuerte.',
                'category_name' => 'Bálsamos',
                'price' => 90.00,
                'cost_price' => 30.00,
                'stock' => 120,
                'image' => 'products/balsamo_menta.jpg'
            ],
            // 5. Sérums y Aceites
            [
                'name' => 'Sérum Facial Aloe Vera',
                'description' => 'Lujo e hidratación profunda en un frasco con dispensador de bambú. Este sérum concentrado de aloe vera reduce rojeces, ayuda a cicatrizar marcas de acné y prepara la piel para tu crema habitual. Perfecto para la rutina de noche y día.',
                'category_name' => 'Sérums y Aceites',
                'price' => 450.00,
                'cost_price' => 180.00,
                'stock' => 60,
                'image' => 'products/serum_aloe.jpg'
            ],
            [
                'name' => 'Aceite de Cacao Nutritivo',
                'description' => 'Oro líquido para tu piel. Un aceite seco de rápida absorción elaborado con extracto puro de semilla de cacao macerado. Aporta una tremenda elasticidad sin tapar los poros. Aplicación de lujo con bomba dosificadora sostenible.',
                'category_name' => 'Sérums y Aceites',
                'price' => 480.00,
                'cost_price' => 195.00,
                'stock' => 40,
                'image' => 'products/aceite_cacao.jpg'
            ],
            [
                'name' => 'Mezcla Aceites Esenciales',
                'description' => 'Un blend propietario de lujo enfocado en relajar y regenerar la dermis. Mezcla base de almendras dulces, jojoba y aceites esenciales cítricos-florales. Solo unas gotas bastan para revitalizar rostro y cuello.',
                'category_name' => 'Sérums y Aceites',
                'price' => 520.00,
                'cost_price' => 210.00,
                'stock' => 35,
                'image' => 'products/aceite_esencial.jpg'
            ],
        ];

        foreach ($products as $data) {
            // Find or Create the category
            $catSlug = Str::slug($data['category_name']);
            $category = Category::firstOrCreate(
                ['slug' => $catSlug],
                [
                    'name' => $data['category_name'],
                    'description' => 'Colección premium de ' . strtolower($data['category_name']) . ' naturales.'
                ]
            );

            // Create product
            $p = Product::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'price' => $data['price'],
                'cost_price' => $data['cost_price'],
                'stock' => $data['stock'],
                'category' => $catSlug, // legacy column
                'category_id' => $category->id,
                'image' => $data['image'],
            ]);

            // Sync category relationship Many-to-Many
            $p->categories()->sync([$category->id]);
            
            $this->command->info("Creado: {$p->name} -> " . $data['image']);
        }
    }
}
