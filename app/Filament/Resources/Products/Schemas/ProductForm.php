<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)->schema([
                    // Kolom kiri
                    Group::make()->schema([
                        Section::make('Informasi Produk')->schema([
                            TextInput::make('name')
                                ->required()
                                ->maxLength(255)
                                ->label('Nama Produk')
                                ->placeholder('Contoh: Popcorn Caramel Large'),

                            Select::make('product_category_id')
                                ->relationship('category', 'name')
                                ->required()
                                ->searchable()
                                ->preload()
                                ->label('Kategori'),

                            TextInput::make('price')
                                ->required()
                                ->numeric()
                                ->prefix('Rp')
                                ->step(1000)
                                ->label('Harga'),

                            Textarea::make('description')
                                ->label('Deskripsi')
                                ->rows(4)
                                ->placeholder('Jelaskan detail produk, misal: Popcorn manis ukuran besar untuk 2 orang...')
                                ->columnSpanFull(),
                        ])->columns(2),
                    ])->columnSpan(['lg' => 2]),

                    // Kolom kanan: gambar
                    Group::make()->schema([
                        Section::make('Gambar Produk')->schema([
                            FileUpload::make('image')
                                ->image()
                                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp']) // SVG bisa berisi skrip
                                ->directory('products')
                                ->disk('public')
                                ->imageEditor()
                                ->label('Upload Gambar')
                                ->hiddenLabel()
                                ->columnSpanFull(),
                        ]),
                    ])->columnSpan(['lg' => 1]),
                ])->columnSpanFull()
            ]);
    }
}
