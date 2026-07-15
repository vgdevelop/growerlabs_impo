<?php

namespace App\Console\Commands;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImportDemoProducts extends Command
{
    protected $signature = 'shop:import-demo {--limit=8 : Máximo por categoría}';
    protected $description = 'Importa productos tecnológicos de demostración desde DummyJSON';

    public function handle(): int
    {
        $limit=max(1,min(20,(int)$this->option('limit')));
        $sources=['laptops'=>'Portátiles','smartphones'=>'Smartphones','tablets'=>'Tablets','mobile-accessories'=>'Accesorios móviles'];
        $category=Category::updateOrCreate(['slug'=>'tecnologia'],['name'=>'Tecnología','description'=>'Equipos y accesorios tecnológicos de demostración.','active'=>true,'position'=>1]);
        $imported=0;
        foreach($sources as $remoteCategory=>$localName) {
            try {
                $response=Http::retry(3,500)->timeout(20)->acceptJson()->get("https://dummyjson.com/products/category/{$remoteCategory}",['limit'=>$limit]);
                $response->throw();
                $subcategory=Subcategory::updateOrCreate(['category_id'=>$category->id,'slug'=>Str::slug($localName)],['name'=>$localName,'description'=>'Catálogo de ejemplo importado desde DummyJSON.','active'=>true,'position'=>$imported]);
                foreach($response->json('products',[]) as $data) { $this->importProduct($subcategory,$data,$imported); $imported++; }
            } catch(Throwable $e) { $this->warn("No se pudo importar {$remoteCategory}: {$e->getMessage()}"); }
        }
        $this->info("Importación terminada: {$imported} productos procesados.");
        return $imported>0 ? self::SUCCESS : self::FAILURE;
    }

    private function importProduct(Subcategory $subcategory,array $data,int $position): void
    {
        $brand=null;
        if(!empty($data['brand'])) $brand=Brand::updateOrCreate(['name'=>$data['brand']],['active'=>true,'position'=>$position]);
        $externalId=(string)$data['id'];
        $product=Product::firstOrNew(['source'=>'dummyjson','external_id'=>$externalId]);
        $imagePath=$product->image_path;
        $imageUrl=$data['thumbnail'] ?? ($data['images'][0] ?? null);
        if($imageUrl && !$imagePath) {
            try {
                $image=Http::retry(3,500)->timeout(25)->get($imageUrl); $image->throw();
                $type=$image->header('Content-Type'); $extension=str_contains($type,'png')?'png':(str_contains($type,'webp')?'webp':'jpg');
                $imagePath="products/demo-dummyjson-{$externalId}.{$extension}"; Storage::disk('public')->put($imagePath,$image->body());
            } catch(Throwable $e) { $this->warn("Imagen omitida para {$data['title']}"); }
        }
        $product->fill([
            'subcategory_id'=>$subcategory->id,'brand_id'=>$brand?->id,'name'=>$data['title'],'model'=>$data['title'],
            'slug'=>Str::slug($data['title'].'-'.$externalId),'sku'=>$data['sku']??"DEMO-{$externalId}",'description'=>$data['description']??null,
            'slide_text'=>'Producto de demostración importado mediante API pública.','price'=>$data['price']??0,'stock'=>$data['stock']??0,
            'position'=>$position,'image_path'=>$imagePath,'active'=>true,'featured'=>$position<8,'on_home'=>true,'on_slides'=>$position<3,
            'source_url'=>"https://dummyjson.com/products/{$externalId}",'source_synced_at'=>now(),
        ])->save();
        $this->line("[{$externalId}] {$data['title']}");
    }
}
