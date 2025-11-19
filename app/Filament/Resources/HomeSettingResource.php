<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HomeSettingResource\Pages;
use App\Filament\Resources\HomeSettingResource\RelationManagers;
use App\Models\HomeSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HomeSettingResource extends Resource
{
    protected static ?string $model = HomeSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $navigationGroup = 'Content Management'; 

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('school_name')->label('Nama Sekolah')->required(),
            Forms\Components\FileUpload::make('logo')->label('Logo')->image()->directory('logos'),
            Forms\Components\TextInput::make('address')->label('Alamat'),
            Forms\Components\TextInput::make('email')->label('Email'),
            Forms\Components\TextInput::make('phone')->label('Nomor Telepon'),
            Forms\Components\TextInput::make('working_hours')->label('Jam Kerja')->placeholder('08.00 - 17.00'),
            Forms\Components\Textarea::make('maps_embed_code')->label('Google Maps Embed Code')->placeholder('<iframe ...></iframe>'),

            Forms\Components\TextInput::make('facebook_url')->label('Facebook URL'),
            Forms\Components\TextInput::make('instagram_url')->label('Instagram URL'),
            Forms\Components\TextInput::make('youtube_url')->label('YouTube URL'),
            Forms\Components\TextInput::make('tiktok_url')->label('TikTok URL'),
            Forms\Components\TextInput::make('x_url')->label('X (Twitter) URL'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')->label('Logo'),
                Tables\Columns\TextColumn::make('school_name')->label('Nama Sekolah'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('phone'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }


    public static function getRelations(): array
    {
        return [
            RelationManagers\HeroImagesRelationManager::class,
            RelationManagers\PartnersRelationManager::class,
        ];
    }


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHomeSettings::route('/'),
            'create' => Pages\CreateHomeSetting::route('/create'),
            'edit' => Pages\EditHomeSetting::route('/{record}/edit'),
        ];
    }
}
