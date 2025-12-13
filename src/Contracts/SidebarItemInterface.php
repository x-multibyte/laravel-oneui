<?php

namespace XMultibyte\OneUI\Contracts;

interface SidebarItemInterface
{
    /**
     * Get the title of the sidebar item.
     */
    public function getTitle(): string;

    /**
     * Get the URL of the sidebar item.
     * Return '#' or javascript:void(0) if it has children.
     */
    public function getUrl(): string;

    /**
     * Get the icon class of the sidebar item.
     */
    public function getIcon(): ?string;

    /**
     * Get the type of the sidebar item ('sidebar-item', 'sidebar-heading', etc.).
     */
    public function getType(): string;

    /**
     * Determine if the item is active/open.
     */
    public function isOpen(): bool;

    /**
     * Get the child items, if any.
     *
     * @return iterable<SidebarItemInterface>|array
     */
    public function getChildren(): iterable;

    /**
     * Get extra attributes/data as array.
     */
    public function toArray(): array;
}
