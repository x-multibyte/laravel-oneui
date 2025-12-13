<?php

namespace XMultibyte\OneUI;

use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

class Sidebar extends OneUI
{
    public const POSITION_LEFT    = 'left';
    public const POSITION_RIGHT   = 'right';
    public const DEFAULT_POSITION = self::POSITION_LEFT;
    
    protected string $position          = self::DEFAULT_POSITION;
    protected bool   $scrollable        = true;
    protected bool   $mini              = false;
    protected bool   $dark              = false;
    protected bool   $overlayTransition = false;
    protected array  $items             = [];
    
    /**
     * Set the sidebar position to left.
     *
     * @return static
     */
    public function left(): static
    {
        $this->position = self::POSITION_LEFT;

        return $this;
    }
    
    /**
     * Set the sidebar position to right.
     *
     * @return static
     */
    public function right(): static
    {
        $this->position = self::POSITION_RIGHT;

        return $this;
    }
    
    /**
     * Set the sidebar to dark mode.
     *
     * @param  bool  $enabled
     *
     * @return static
     */
    public function dark(bool $enabled = true): static
    {
        $this->dark = $enabled;

        return $this;
    }
    
    /**
     * Set the sidebar position.
     *
     * @param  string  $position
     *
     * @return static
     */
    public function position(string $position = Sidebar::DEFAULT_POSITION): static
    {
        $this->position = $position;

        return $this;
    }
    
    /**
     * Set the sidebar to mini mode.
     *
     * @param  bool  $enabled
     *
     * @return static
     */
    public function mini(bool $enabled = true): static
    {
        $this->mini = $enabled;

        return $this;
    }
    
    /**
     * Set the sidebar to scrollable.
     *
     * @param  bool  $enabled
     *
     * @return static
     */
    public function scrollable(bool $enabled = true): static
    {
        $this->scrollable = $enabled;

        return $this;
    }
    
    /**
     * Set the sidebar to overlay transition.
     *
     * @param  bool  $enabled
     *
     * @return static
     */
    public function overlayTransition(bool $enabled = true): static
    {
        $this->overlayTransition = $enabled;

        return $this;
    }
    

    /**
     * Get the page container class.
     *
     * @return string
     */
    public function class(): string
    {
        return Str::of('sidebar-o')
                   ->when($this->position === self::POSITION_RIGHT, fn(Stringable $class) => $class->append(' sidebar-r'))
                   ->when($this->scrollable, fn(Stringable $class) => $class->append(' side-scroll'))
                   ->when($this->dark, fn(Stringable $class) => $class->append(' sidebar-dark'))
                   ->when($this->overlayTransition, fn(Stringable $class) => $class->append(' side-trans-enabled'))
                   ->when($this->mini, fn(Stringable $class) => $class->append(' sidebar-mini'));
    }
    

    /**
     * Set the sidebar items.
     *
     * @param  array|\Illuminate\Support\Collection|\XMultibyte\OneUI\Contracts\SidebarItemInterface  $items
     *
     * @return static
     */
    public function items(array|\Illuminate\Support\Collection|Contracts\SidebarItemInterface $items): static
    {
        $this->items = $this->normalizeItems($items);

        return $this;
    }

    /**
     * Normalize the items to the array structure for views.
     *
     * @param  mixed  $items
     * @return array
     */
    protected function normalizeItems(mixed $items): array
    {
        if ($items instanceof \Illuminate\Support\Collection) {
            return $items->map(fn($item) => $this->normalizeItem($item))->toArray();
        }

        if ($items instanceof Contracts\SidebarItemInterface) {
            return [$this->normalizeItem($items)];
        }

        if (is_array($items)) {
            return array_map(fn($item) => $this->normalizeItem($item), $items);
        }

        return [];
    }

    /**
     * Normalize a single item.
     *
     * @param  mixed  $item
     * @return array
     */
    protected function normalizeItem(mixed $item): array
    {
        if ($item instanceof Contracts\SidebarItemInterface) {
            return array_merge($item->toArray(), [
                'title' => $item->getTitle(),
                'url'   => $item->getUrl(),
                'icon'  => $item->getIcon(),
                'type'  => $item->getType(),
                'open'  => $item->isOpen(),
                'items' => $this->normalizeItems($item->getChildren()),
            ]);
        }

        if (is_array($item)) {
            if (isset($item['items']) && is_array($item['items'])) {
                $item['items'] = $this->normalizeItems($item['items']);
            }
            return $item;
        }

        return [];
    }
    
    /**
     * Determine if the sidebar dark mode is enabled.
     *
     * @return bool
     */
    public function isDark(): bool
    {
        return $this->dark;
    }
    
    /**
     * Determine the sidebar position was set to right side.
     *
     * @return bool
     */
    public function rightSide(): bool
    {
        return $this->position === self::POSITION_RIGHT;
    }
    
    /**
     * Determine the sidebar position was set to left side.
     *
     * @return bool
     */
    public function leftSide(): bool
    {
        return $this->position === self::POSITION_LEFT;
    }
    
    /**
     * Determine if the mini mode is enabled.
     *
     * @return bool
     */
    public function isMiniModeEnabled(): bool
    {
        return $this->mini;
    }
    
    /**
     * Determine if the sidebar is scrollable.
     *
     * @return bool
     */
    public function isScrollable(): bool
    {
        return $this->scrollable;
    }
    
    
    /**
     * Determine if the mini navigation is enabled.
     *
     * @return bool
     */
    public function isMiniNavEnabled(): bool
    {
        return config('oneui.sidebar.mini_nav', false);
    }
    
    /**
     * Determine if the overlay transition is enabled.
     *
     * @return bool
     */
    public function isOverlayTransitionEnabled(): bool
    {
        return $this->overlayTransition;
    }
    
    /**
     * Determine if the dark mode dropdown is enabled.
     *
     * @return bool
     */
    public function isDarkModeDropdownEnabled(): bool
    {
        return config('oneui.sidebar.dark_mode_dropdown', false);
    }
    
    
    /**
     * Determine if the theme colors dropdown is enabled.
     *
     * @return bool
     */
    public function isThemeColorsDropdownEnabled(): bool
    {
        return config('oneui.sidebar.theme_dropdown', false);
    }
    
    /**
     * Get the sidebar items.
     *
     * @return array
     */
    public function getItems(): array
    {
        return $this->items;
    }
    
    /**
     * Get the mini navigation main items.
     *
     * @return array
     */
    public function getMiniNavMainItems(): array
    {
        return config('oneui.sidebar.mini_nav_items.main_nav', []);
    }
    
    /**
     * Get the mini navigation user items.
     *
     * @return array
     */
    public function getMiniNavUserItems(): array
    {
        return config('oneui.sidebar.mini_nav_items.user_nav', []);
    }
}
