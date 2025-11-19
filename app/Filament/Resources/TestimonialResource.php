<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';
    protected static ?string $navigationGroup = 'Content Management';
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama')
                ->required()
                ->maxLength(255),

            Forms\Components\FileUpload::make('photo')
                ->label('Foto')
                ->image()
                ->directory('testimonials')
                ->hint('Foto orang yang memberi testimoni (opsional).'),

            Forms\Components\RichEditor::make('content')
                ->label('Isi Testimoni')
                ->required()
                ->toolbarButtons([
                    'bold', 'italic', 'strike', 'bulletList', 'numberList', 'link', 'undo', 'redo'
                ]),

            Forms\Components\FileUpload::make('university_logo')
                ->label('Logo Universitas')
                ->image()
                ->directory('universities'),

            Forms\Components\TextInput::make('university_name')
                ->label('Nama Universitas')
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('photo')->label('Foto')->rounded()->height(48)->width(48),
            Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
            Tables\Columns\TextColumn::make('university_name')->label('Universitas')->searchable(),
            Tables\Columns\ImageColumn::make('university_logo')->label('Logo Univ')->height(36)->width(36),
            Tables\Columns\TextColumn::make('content')
                ->label('Isi')
                ->limit(80)
                ->html()
                ->wrap()
                ->toggleable(isToggledHiddenByDefault: true),
            Tables\Columns\TextColumn::make('created_at')->label('Dibuat')->dateTime('d M Y'),
        ])->filters([
            //
        ])->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
