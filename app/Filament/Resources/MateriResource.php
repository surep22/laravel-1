<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MateriResource\Pages;
use App\Models\Materi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\{
    TextInput,
    Select,
    RichEditor,
    FileUpload,
    Section,
    Textarea
};

class MateriResource extends Resource
{
    protected static ?string $model = Materi::class;

    protected static ?string $navigationLabel = 'Materi';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Informasi Materi')
                    ->schema([
                        Select::make('kategori_id')
                            ->label('Kategori')
                            ->relationship('kategori', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('judul')
                            ->label('Judul Materi')
                            ->required()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Konten Materi')
                    ->schema([
                        RichEditor::make('konten')
                            ->label('Isi Materi')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'h2',
                                'h3',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'link',
                                'undo',
                                'redo',
                            ]),
                    ]),

                Section::make('File & Video')
                    ->schema([
                        FileUpload::make('pdf')
                            ->label('Upload File PDF')
                            ->directory('materi/pdf')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240) // 10MB
                            ->downloadable()
                            ->openable(),

                        TextInput::make('youtube_url')
                            ->label('Link Video YouTube')
                            ->placeholder('https://www.youtube.com/watch?v=xxxxx')
                            ->url()
                            ->nullable(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kategori.nama')
                    ->label('Kategori')
                    ->sortable(),

                Tables\Columns\IconColumn::make('file_pdf')
                    ->label('PDF')
                    ->boolean()
                      ->trueIcon('heroicon-o-document-text')
    ->falseIcon('heroicon-o-x-mark')
    ->state(fn ($record) => filled($record->pdf)),

                Tables\Columns\IconColumn::make('youtube_url')
                    ->label('Video')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->date('d M Y'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMateris::route('/'),
            'create' => Pages\CreateMateri::route('/create'),
            'edit' => Pages\EditMateri::route('/{record}/edit'),
        ];
    }
}
