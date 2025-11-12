<?php

namespace OKamal\LaravelMediaZone\Contracts;

interface MediaZoneConfig
{
    /**
     * Get validation rules for a specific zone.
     */
    public function rules(string $zone): array;

    /**
     * Get custom validation messages for a specific zone.
     */
    public function messages(string $zone): array;

    /**
     * Get all available zones for this model.
     */
    public function zones(): array;

    /**
     * Check if a zone allows multiple files.
     */
    public function isMultiple(string $zone): bool;
}