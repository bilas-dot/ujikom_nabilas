<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolProfileResource\Pages;
use App\Filament\Resources\SchoolProfileResource\RelationManagers\StaffsRelationManager;
use App\Models\SchoolProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
Use illuminate\Support\str;
class SchoolProfileResource extends Resource
{
    protected static ?string $model = SchoolProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Content Management';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\RichEditor::make('vision')
                ->label('Visi')
                ->columnSpanFull(),

            Forms\Components\RichEditor::make('mission')
                ->label('Misi')
                ->columnSpanFull(),

            Forms\Components\RichEditor::make('history')
                ->label('Sejarah Sekolah')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
         return $table
        ->columns([
            Tables\Columns\TextColumn::make('vision')
                ->label('Visi')
                ->html()
                ->wrap()
                ->tooltip(fn ($record) => $record->vision),

            Tables\Columns\TextColumn::make('mission')
                ->label('Misi')
                ->html()
                ->wrap()
                ->tooltip(fn ($record) => $record->mission),

            Tables\Columns\TextColumn::make('history')
                ->label('Sejarah')
                ->html()
                ->wrap()
                ->tooltip(fn ($record) => $record->history),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            StaffsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchoolProfiles::route('/'),
            'create' => Pages\CreateSchoolProfile::route('/create'),
            'edit' => Pages\EditSchoolProfile::route('/{record}/edit'),
        ];
    }
}
