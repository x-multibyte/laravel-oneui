<?php

namespace XMultibyte\OneUI\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use function Laravel\Prompts\ {
    alert, warning, error, info, intro, note, confirm
};
use function Laravel\Prompts\table;


class ExampleCommand extends Command
{
    const INFO    = 'info';
    const INTRO   = 'intro';
    const ALERT   = 'alert';
    const WARNING = 'warning';
    const ERROR   = 'error';
    const NOTE    = 'note';
    
    /**
     * @var string
     */
    protected $signature = 'oneui:example';
    
    /**
     * @var string
     */
    protected $description = 'Create example of OneUI components.';
    
    /**
     * @var \Illuminate\Filesystem\Filesystem
     */
    protected Filesystem $file;
    
    public function handle(): void
    {
        $this->file = app('files');
    }
    
    /**
     * Display a message.
     *
     * @param  string  $message
     * @param  string  $type
     *
     * @return void
     */
    public function message( string $message, string $type = self::INFO ): void
    {
        if (! empty($message)) {
            $this->newLine();
            match ( $type ) {
                self::INFO    => info($message),
                self::INTRO   => intro($message),
                self::ALERT   => alert($message),
                self::WARNING => warning($message),
                self::ERROR   => error($message),
                self::NOTE    => note($message),
            };
        }
    }
    
    /**
     * Prompt the user for confirmation.
     *
     * @param  string  $message
     * @param  bool    $default
     *
     * @return bool
     */
    public function confirmation( string $message = 'Confirm to perform the operation?', bool $default = false ): bool
    {
        return confirm($message, $default);
    }
    
    /**
     * Display a data table.
     *
     * @param  array  $column
     * @param  array  $rows
     *
     * @return void
     */
    public function dataTable( array $column, array $rows ): void
    {
        table($column, $rows);
    }
    
    public function hasStub( string $name ): bool
    {
        return $this->file->exists(__DIR__ . "/../stubs/$name.stub");
    }
    
    public function getStub( string $name ): string | null
    {
        try {
            return $this->file->get(__DIR__ . "/../stubs/$name.stub");
        }
        catch (FileNotFoundException) {
            $this->message("Stub file not found: $name", self::ERROR);
        }
        
        return null;
    }
    
    /**
     * Replace placeholders in the content with the given replacements.
     *
     * @param  array<string, string>  $replacements
     * @param  string                 $content
     *
     * @return string
     */
    public function replace( array $replacements, string $content ): string
    {
        $search  = array_keys($replacements);
        $replace = array_values($replacements);
        
        return str_replace($search, $replace, $content);
    }
    
    /**
     *
     * @param  null|string  $path
     * @param  null|string  $content
     *
     * @return string|bool|int|\Illuminate\Filesystem\Filesystem
     */
    protected function file( null | string $path = null, null | string $content = null ): string | bool | int | Filesystem
    {
        if ($path && ! $content) {
            return $this->get($path);
        }
        
        if ($path && $content) {
            return $this->put($path, $content);
        }
        
        return $this->file;
    }
    
    protected function copy( string $from, string $to ): void
    {
        $this->file()->copy($from, $to);
    }
    
    /**
     * Read the content of the specified path.
     *
     * @param  string  $path
     *
     * @return string|null
     */
    protected function get( string $path ): string | null
    {
        try {
            return $this->file->get($path);
        }
        catch (FileNotFoundException) {
            $this->message("File not found: $path", self::ERROR);
        }
        
        return null;
    }
    
    /**
     * Write the given content to the specified path.
     *
     * @param  string  $path
     * @param  string  $content
     *
     * @return bool|int
     */
    protected function put( string $path, string $content ): bool | int
    {
        try {
            return $this->file->put($path, $content);
        }
        catch (Exception) {
            $this->message("Error writing file: $path", self::ERROR);
        }
        
        return false;
    }
    
    /**
     * Create a directory.
     *
     * @param  string  $path
     *
     * @return bool
     */
    protected function makeDir( string $path ): bool
    {
        return $this->file->makeDirectory($path, 0755, true);
    }
    
    protected function delete( string $path ): bool
    {
        return $this->file->delete($path);
    }
}
