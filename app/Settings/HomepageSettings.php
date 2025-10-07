<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class HomepageSettings extends Settings
{
    public ?string $hero_title;
    public ?string $hero_subtitle;
    public ?string $hero_button_text;
    public ?string $hero_button_url;
    public ?string $hero_image;

    public static function group(): string
    {
        return 'homepage';
    }
}
