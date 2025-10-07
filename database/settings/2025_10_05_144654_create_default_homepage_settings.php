<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('homepage.hero_title', '');
        $this->migrator->add('homepage.hero_subtitle', '');
        $this->migrator->add('homepage.hero_button_text', '');
        $this->migrator->add('homepage.hero_button_url', '');
        $this->migrator->add('homepage.hero_image', '');
    }
};
