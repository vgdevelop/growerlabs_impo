<?php
namespace App\Console\Commands;
use App\Models\User; use Illuminate\Console\Command; use Illuminate\Support\Str;
class MakeShopAdmin extends Command {
    protected $signature='shop:make-admin {email}'; protected $description='Promueve o crea una cuenta administradora local';
    public function handle(): int { $email=Str::lower(trim($this->argument('email'))); $user=User::where('email',$email)->first(); $password=null; if(!$user){$password=Str::password(20);$user=User::create(['name'=>'Administrador VG Import','email'=>$email,'password'=>$password,'is_admin'=>true]);}else{$user->forceFill(['is_admin'=>true])->save();}$this->info("Administrador habilitado: {$email}");if($password)$this->warn("Contraseña temporal: {$password}");else$this->line('Se conservó la contraseña existente.');return self::SUCCESS; }
}
