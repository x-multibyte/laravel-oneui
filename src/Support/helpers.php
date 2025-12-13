<?php declare( strict_types = 1 );

use XMultibyte\OneUI\OneUI;

if (! function_exists('oneui')) {
    /**
     * Get the package version.
     *
     * @return \XMultibyte\OneUI\OneUI
     */
    function oneui(): OneUI
    {
        return app(OneUI::class);
    }
}

if (! function_exists('oneui_asset')) {
    /**
     * Get the asset path for the package.
     *
     * @param  string  $path
     * @param  bool    $secure
     *
     * @return string
     */
    function oneui_asset( string $path, bool $secure = false ): string
    {
        return app('oneui')->asset($path, $secure);
    }
}
