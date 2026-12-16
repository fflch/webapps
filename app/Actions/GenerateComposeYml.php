<?php

namespace App\Actions;

use App\Models\DockerImage;
use App\Models\Webapp;
use Symfony\Component\Yaml\Yaml;

class GenerateComposeYml
{
    public static function execute(DockerImage $dockerImage, Webapp $webapp)
    {
        $env_variables = $webapp->appVariables;
        $environment = [];
        $padrao = '^\{\{.*\}\}$^';
        foreach ($env_variables as $env_variable):
            if(preg_match($padrao, (string) $env_variable->value)) {
                $environment[$env_variable->imageVariable->name] = GetDbVariableValue::execute($env_variable);
            } else {
                $environment[$env_variable->imageVariable->name] = $env_variable->value;
            }
        endforeach;

         $composeArray = [
            'services' => [
                'app' => [
                    'image' => "{$dockerImage->path}:{$webapp->version}",
                    'restart' => 'unless-stopped',
                    'ports' => ['8888:80'],
                    'environment' => $environment,
                    'entrypoint' => [
                        'sh',
                        '-c',
                        'php artisan migrate --force && exec apache2-foreground'
                    ]
                ]
            ]
        ];

        $composeYaml = Yaml::dump($composeArray, 4, 2);
        $composeYaml = str_replace("'-c'", "-c", $composeYaml);

        return $composeYaml;
    }
}
