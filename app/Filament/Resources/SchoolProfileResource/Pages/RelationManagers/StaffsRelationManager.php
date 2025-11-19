<?php

namespace App\Filament\Resources\SchoolProfileResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class StaffsRelationManager extends RelationManager
{
    protected static string $relationship = 'staffs';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama')
                ->required(),

            Forms\Components\Select::make('position')
                ->label('Jabatan')
                ->options([
                    'Kepala Sekolah' => 'Kepala Sekolah',
                    'Wakil' => 'Wakil',
                    'Guru' => 'Guru',
                    'Staff' => 'Staff',
                ])
                ->required(),

            Forms\Components\FileUpload::make('photo')
                ->label('Foto')
                ->image()
                ->directory('staffs'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('photo')->label('Foto'),
            Tables\Columns\TextColumn::make('name')->label('Nama'),
            Tables\Columns\TextColumn::make('position')->label('Jabatan'),
        ])
        ->headerActions([
            Tables\Actions\CreateAction::make(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }
}
