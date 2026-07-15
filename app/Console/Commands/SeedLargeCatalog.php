<?php
namespace App\Console\Commands;
use App\Models\Category; use App\Models\Product; use App\Models\ProductSegment; use App\Models\Subcategory;
use Illuminate\Console\Command; use Illuminate\Support\Str;
class SeedLargeCatalog extends Command {
    protected $signature='shop:seed-large-catalog'; protected $description='Crea un catálogo demostrativo idempotente con más de 200 artículos clasificados';
    public function handle(): int {
        $catalog=[
            ['Componentes PC','Motherboards',['AMD','Intel'],['ASUS TUF Gaming','MSI MAG Tomahawk','Gigabyte AORUS Elite','ASRock Steel Legend','Biostar Racing']],
            ['Componentes PC','Procesadores',['AMD Ryzen','Intel Core'],['Ryzen 5 7600','Ryzen 7 7800X3D','Ryzen 9 7950X','Core i5 14600K','Core i7 14700K']],
            ['Componentes PC','Tarjetas gráficas',['NVIDIA GeForce','AMD Radeon'],['RTX 4060','RTX 4070 Super','RTX 4080 Super','RX 7600 XT','RX 7900 GRE']],
            ['Componentes PC','Memoria RAM',['DDR4','DDR5'],['Kingston Fury Beast 16GB','Corsair Vengeance 32GB','G.Skill Trident Z 32GB','Crucial Pro 64GB','TeamGroup T-Force 16GB']],
            ['Componentes PC','Almacenamiento',['NVMe','SATA'],['Samsung 990 EVO 1TB','WD Black SN850X 2TB','Crucial P3 Plus 1TB','Kingston KC600 1TB','Seagate Barracuda 4TB']],
            ['Componentes PC','Fuentes de poder',['Modular','No modular'],['Corsair RM750e','Seasonic Focus GX-850','EVGA SuperNOVA 650','Cooler Master MWE 750','Thermaltake Toughpower 1000']],
            ['Componentes PC','Refrigeración',['Aire','Líquida'],['Noctua NH-D15','DeepCool AK620','Cooler Master Hyper 212','Arctic Liquid Freezer III','Corsair iCUE H150i']],
            ['Componentes PC','Gabinetes',['ATX','Micro-ATX'],['NZXT H5 Flow','Corsair 4000D Airflow','Fractal North','Lian Li Lancool 216','Cooler Master Q300L']],
            ['Periféricos','Teclados',['Mecánicos','Inalámbricos'],['Logitech G Pro X','Keychron K2','Corsair K70','Razer BlackWidow V4','HyperX Alloy Origins']],
            ['Periféricos','Mouse',['Gaming','Oficina'],['Logitech G502 X','Razer DeathAdder V3','SteelSeries Aerox 5','Logitech MX Master 3S','Microsoft Bluetooth Mouse']],
            ['Periféricos','Monitores',['Gaming','Profesional'],['LG UltraGear 27 165Hz','Samsung Odyssey G5 32','ASUS ProArt 27','Dell UltraSharp U2723QE','AOC 24G2SP']],
            ['Audio','Auriculares',['Bluetooth','Gaming'],['Sony WH-1000XM5','Bose QuietComfort Ultra','Sennheiser Momentum 4','HyperX Cloud III','SteelSeries Arctis Nova 7']],
            ['Audio','Parlantes',['Portátiles','Escritorio'],['JBL Flip 6','Sony SRS-XG300','Bose SoundLink Flex','Edifier R1280DB','Logitech Z407']],
            ['Audio','Micrófonos',['USB','XLR'],['Blue Yeti','Audio-Technica AT2020','Shure MV7','Rode NT-USB Mini','HyperX QuadCast S']],
            ['Electrónica','Tablets',['Android','iPadOS'],['Samsung Galaxy Tab S9','Lenovo Tab P12','Xiaomi Pad 6','Apple iPad Air','Apple iPad Pro']],
            ['Electrónica','Smartphones',['Android','iOS'],['Samsung Galaxy S24','Google Pixel 8','Motorola Edge 50','Xiaomi 14','Apple iPhone 15']],
            ['Electrónica','Cámaras',['Mirrorless','Acción'],['Sony Alpha A6400','Canon EOS R50','Nikon Z fc','GoPro HERO12','DJI Osmo Action 4']],
            ['Redes','Routers',['Wi-Fi 6','Wi-Fi 7'],['TP-Link Archer AX55','ASUS RT-AX86U','Ubiquiti UniFi Express','Netgear Nighthawk RS700','MikroTik hAP ax3']],
            ['Redes','Switches',['Gestionables','PoE'],['TP-Link TL-SG108E','Ubiquiti USW-Lite-8-PoE','MikroTik CRS326','Netgear GS308EP','Cisco CBS250-8T-D']],
            ['Hogar inteligente','Iluminación',['Wi-Fi','Zigbee'],['Philips Hue White','TP-Link Tapo L530E','Aqara Ceiling Light','Sonoff LED Strip','Nanoleaf Shapes']],
            ['Hogar inteligente','Seguridad',['Cámaras','Sensores'],['Reolink E1 Zoom','TP-Link Tapo C320WS','Aqara Door Sensor','Ring Video Doorbell','Eufy Indoor Cam']],
            ['Accesorios','Cables y adaptadores',['USB-C','HDMI'],['Anker USB-C 100W','UGREEN Hub USB-C','Belkin Thunderbolt 4','Cable Matters HDMI 2.1','Baseus DisplayPort 1.4']],
            ['Accesorios','Energía',['UPS','Cargadores'],['APC Back-UPS 1200VA','CyberPower UPS 1500VA','Anker Prime 100W','UGREEN Nexode 140W','Belkin BoostCharge 65W']],
            ['Almacenamiento externo','Discos externos',['SSD','HDD'],['Samsung T7 Shield 2TB','SanDisk Extreme Pro 2TB','Crucial X9 Pro 1TB','WD My Passport 4TB','Seagate Expansion 8TB']],
        ];
        $position=100; $created=0; $updated=0;
        foreach($catalog as [$categoryName,$subcategoryName,$segmentNames,$names]){
            $category=Category::updateOrCreate(['slug'=>Str::slug($categoryName)],['name'=>$categoryName,'description'=>"Productos de {$categoryName}.",'active'=>true]);
            $subcategory=Subcategory::updateOrCreate(['category_id'=>$category->id,'slug'=>Str::slug($subcategoryName)],['name'=>$subcategoryName,'description'=>"Selección de {$subcategoryName}.",'active'=>true]);
            foreach($segmentNames as $segmentIndex=>$segmentName){
                $segment=ProductSegment::updateOrCreate(['subcategory_id'=>$subcategory->id,'slug'=>Str::slug($segmentName)],['name'=>$segmentName,'description'=>"Filtro {$segmentName} para {$subcategoryName}.",'position'=>$segmentIndex,'active'=>true]);
                foreach($names as $nameIndex=>$baseName) foreach(['Estándar','Plus'] as $variantIndex=>$variant){
                    $externalId=Str::slug($categoryName.'-'.$subcategoryName.'-'.$segmentName.'-'.$baseName.'-'.$variant); $product=Product::firstOrNew(['source'=>'curated-demo','external_id'=>$externalId]); $exists=$product->exists;
                    $product->fill(['subcategory_id'=>$subcategory->id,'segment_id'=>$segment->id,'name'=>$baseName.' '.$variant,'model'=>$baseName.' '.$variant,'slug'=>'demo-'.$externalId,'sku'=>'DEMO-'.strtoupper(substr(hash('sha256',$externalId),0,12)),'description'=>"Artículo demostrativo de {$subcategoryName}, familia {$segmentName}. Confirma precio, stock y especificaciones antes de una publicación comercial.",'price'=>round(29+($position%37)*11.35+($nameIndex*17.9)+($variantIndex*24),2),'stock'=>5+(($position+$nameIndex)%46),'position'=>$position++,'active'=>true,'featured'=>$position%31===0,'on_home'=>true,'on_slides'=>false,'source_synced_at'=>now()])->save(); $exists?$updated++:$created++;
                }
            }
        }
        $this->info("Catálogo listo: {$created} creados, {$updated} actualizados.");
        $this->table(['Métrica','Total'],[['Categorías',Category::count()],['Subcategorías',Subcategory::count()],['Filtros',ProductSegment::count()],['Productos',Product::count()],['Productos activos',Product::where('active',true)->count()]]); return self::SUCCESS;
    }
}
