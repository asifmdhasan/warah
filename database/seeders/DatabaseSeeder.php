<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $images = [
            'aanya' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/DSCF7793-scaled-qwc3ikqjgmadiu5n226264tviqzqyi52gadt1ju5ps.jpg',
            'aarohi' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/DSCF7964-scaled-qwc3qstp9flcg4hzlqbo8613r9yk08iy43th3akkhw.jpg',
            'sahar' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/KAUS2404-scaled-qwc1r3ovydfyuwn89qm519dcj7cmvdw0x8e59gvn44.jpg',
            'pari' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/KAUS2452-scaled-qwc210vk3eza2lxyreu8m5bh5gxxfajlf8cxr18m7k.jpg',
            'kishori' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/KAUS1722-scaled-qwc2lht0xj02ww7j89dqwzcuvk1p1zt5kjtlzyvypc.jpg',
            'chhaya' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/KAUS2744-scaled-qwc2aploiyab225urpqyjt8inkpag2qfyabso9szb8.jpg',
            'diya' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/KAUS1994-scaled-qwc2zldvg2ckeg0ogyyf216srs237min1g1j0ywslg.jpg',
            'buland' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/6-q4wi1l8l6xh0zom00fyizquzhuc1jyo0fsear5df8w.jpg',
            'lush-grove' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/4-1-qbvekqoutsb79jnsg2tiwjpljsmg4kbyuo10c3skp0.jpg',
            'sultanam' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/15-q4whytlp2hqa54x5qv27e1x5n5hbl4ew976jreeksk.jpg',
            'mumtaz' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/16-q4wi4gmu2pg7swq8tatmcmopydolrqsx143ff61jgk.jpg',
            'bahar' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/Cover-photo-pwrzcw8ad1rs0tmdqgw1xlqz0smip51i8vhl4ylzus.png',
            'hemant' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/Cover-1-pxidf6shzejotbmksuckc9v2fo2jqvk0tiz2ygymp0.jpg',
            'gauhar' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/Cover-photo-1-pwttp7fhfp568a6d3ppa3ta30pfstyqjet2vymicts.jpg',
            'parhez' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/Cover-5-pxr6ifzop56qbvo8282wts3ie26gbbb1ja5pz5z4ng.jpg',
            'long-shirt' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/Untitled-3-pxuqe19mrd4riaortjgbcx53cxzn44a08po8zie7w0.png',
            'the-private-grove' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/7-1-qbvey30du4kq2aa3jcfvsoi53ov0dwat0pe4ki0edg.jpg',
            'timeless-timbers' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/TML3342-1-qbvepkkzy4vllacro1tdh7wubxb5zhrvngs48ppbhs.jpg',
            'asmat' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/14-q4whx5g0x3ea5z23xivy7v6mic7n7f1n5thr63ycmo.jpg',
            'gulbadan' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/10-6-q53m9weluowjmm2q3bg3tmrle2dzxr9u6zt3jtbop0.jpg',
            'dilras' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/3-q4wi35mwkznvoemifqi9vyjo94492vmc6nh5fbz83o.jpg',
            'roshan' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/7-q4wi5k421qwm0eugu5ptiqt1seru1yf7nfk3p7hkz4.jpg',
            'chandra' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/Cover-photo-pwtto4w3nhof09qccr1krl06nwpr2dhjlibzaa3hww.jpg',
            'mehek' => 'https://rumanachowdhury.com/wp-content/uploads/elementor/thumbs/Cover-Photo-4-pxr77qtd3bcgfyjnz854t6iuqnbocx98ow957qkokw.jpg',
        ];
        $names = ['Aanya','Pari','Aarohi','Sahar','Kishori','Chhaya','Diya','Buland','Lush Grove','Sultanam','Mumtaz','Bahar','Hemant','Gauhar','Parhez','Long Shirt','The Private Grove','Timeless Timbers','Asmat','Gulbadan','Dilras','Roshan','Chandra','Mehek'];
        foreach ($names as $index => $name) {
            $slug = str($name)->slug()->toString();
            Category::updateOrCreate(['slug' => $slug], ['name' => $name, 'image' => $images[$slug] ?? null, 'is_active' => true, 'sort_order' => $index]);
        }

        // Sample catalog data provides an editable storefront; replace sample prices/details in Admin before launch.
        $samples = [
            ['Ivory Hand-Finished Set','aanya',18500,'DSCF7762-scaled.jpg'],
            ['Aanya Embroidered Occasion Set','aanya',24500,'DSCF7799-scaled.jpg'],
            ['Aarohi Modern Classic','aarohi',16800,'DSCF7818-scaled.jpg'],
            ['Pari Celebration Ensemble','pari',22000,'DSCF7834-scaled.jpg'],
            ['Kishori Everyday Craft Set','kishori',12500,'DSCF7838-scaled.jpg'],
            ['Chhaya Evening Edit','chhaya',19800,'DSCF7850-scaled.jpg'],
            ['Diya Heritage Look','diya',17400,'DSCF7877-scaled.jpg'],
            ['Sahar Signature Set','sahar',26500,'DSCF7890-scaled.jpg'],
        ];
        foreach ($samples as $index => [$name, $category, $price, $image]) {
            Product::updateOrCreate(['slug' => str($name)->slug()->toString()], [
                'category_id' => Category::where('slug', $category)->value('id'),
                'name' => $name, 'sku' => 'WRH-SAMPLE-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'description' => 'Sample catalog entry. Replace product copy, sizes, stock and price from the Warah admin panel before taking live orders.',
                'price' => $price, 'compare_at_price' => null, 'stock' => 8,
                'sizes' => ['S','M','L','XL'],
                'image' => 'https://rumanachowdhury.com/wp-content/uploads/2024/10/'.$image,
                'is_active' => true, 'is_featured' => $index < 4,
            ]);
        }
    }
}
