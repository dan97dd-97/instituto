<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateModels extends Command
{
    protected $signature = 'generate:models';

    protected $description = 'Crear modelos, factorias y seeder a partir del fichero config/resources.php';

    public function handle()
    {
        $resources = config('resources');
        foreach ($resources as $resource => $data) {
            if (isset($data['role']))
                continue;

            $model = Str::studly(Str::singular($resource));
            $this->call('make:model', [
                'name' => $model,
                '--migration' => true,
                '--factory' => true,
                '--seed' => true,
            ]);

            $fillable = $this->getStringFillable($data['fields']); // ← $this->
            $getFields = $this->getStringGetFields($resource);      // ← $this->

            $modelPath = app_path("Models/$model.php"); // ← / en vez de \
            $this->getContentFileModel($modelPath, $fillable, $getFields);
        }
        $this->info('Models generados');
    }

    private function getStringFillable(array $fields): string
    {
        $items = array_map(fn($f) => "'$f'", array_keys($fields)); // ← lógica corregida
        $list = implode(', ', $items);
        return "\tprotected \$fillable = [$list];";
    }

    private function getStringGetFields(string $resource): string
    {
        $function = <<<FIN
    public static function getFields(): array
    {
        return __('$resource.fields'); // ← comillas corregidas
    }
FIN;
        return $function;
    }

    private function getContentFileModel(string $modelPath, string $fillable, string $getFields): void
    {
        $content = file_get_contents($modelPath);
        $searched = "use HasFactory;";
        $replace = "use HasFactory;\n\n$fillable\n\n$getFields";
        $content = str_replace($searched, $replace, $content);
        file_put_contents($modelPath, $content);
    }
}
