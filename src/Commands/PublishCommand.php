<?php

namespace XMultibyte\OneUI\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use function Laravel\Prompts\multiselect;
use function Laravel\Prompts\info;
use function Laravel\Prompts\warning;

class PublishCommand extends Command
{
    protected $signature = 'oneui:publish
        {--all : Publish all OneUI resources.}
        {--config : Publish the OneUI config file.}
        {--assets : Publish the OneUI assets.}
        {--views : Publish the OneUI views.}
        {--f|force : Overwrite any existing files.}';
    
    protected $description = 'Publish the OneUI assets, config, and views.';
    
    public function handle(): void
    {
        $tags = $this->publishOptions();
        
        if (count($tags) === 0) {
            $tags = multiselect(
                label  : 'What would you like to publish?',
                options: [
                    'oneui-assets' => 'assets',
                    'oneui-config' => 'config',
                    'oneui-views'  => 'views',
                ],
            );
        }
        
        if (empty($tags)) {
            warning('No options selected.');
            warning('No resources will be published.');
            exit(0);
        }
        
        $this->call('vendor:publish', [
            '--provider' => 'XMultibyte\OneUI\OneUIServiceProvider',
            '--tag'      => $tags,
            '--force'    => $this->option('force'),
        ]);
        
        $this->output->writeln('<fg=green;options=bold>OneUI</> <fg=white>' . implode(', ', $tags) . '</> <fg=green;options=bold>have been published.</>');
        $this->output->writeln('');
    }
    
    /**
     * Get the publish options.
     *
     * @return array<string>
     */
    protected function publishOptions(): array
    {
        if ($this->option('all')) {
            return [
                'oneui-assets',
                'oneui-config',
                'oneui-views',
            ];
        }
        
        return collect($this->options())
            ->only([ 'config', 'assets', 'views' ])
            ->mapWithKeys(function ( $value, $key ) {
                return $value ? [ $key => 'oneui-' . $key ] : [];
            })
            ->values()->all();
    }
}
