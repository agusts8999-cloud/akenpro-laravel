<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('main_category')
                    ->label('Kategori Utama')
                    ->options([
                        'hardware' => 'Hardware',
                        'software' => 'Software',
                    ])
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => $set('category', null)),
                
                Forms\Components\Select::make('category')
                    ->label('Sub-Kategori')
                    ->options(function (callable $get) {
                        $mainCategory = $get('main_category');
                        
                        if ($mainCategory === 'hardware') {
                            return [
                                'pos' => 'POS System',
                                'minipc' => 'Mini PC',
                                'cctv' => 'CCTV',
                                'peripheral' => 'Peripheral',
                            ];
                        } elseif ($mainCategory === 'software') {
                            return [
                                'software' => 'Software Kasir',
                                'kasir' => 'Kasir',
                                'inventory' => 'Inventory',
                                'accounting' => 'Accounting',
                                'custom' => 'Custom Application',
                            ];
                        }
                        
                        return [];
                    })
                    ->required()
                    ->disabled(fn (callable $get) => !$get('main_category'))
                    ->helperText('Pilih kategori utama terlebih dahulu'),
                
                Forms\Components\TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                
                Forms\Components\FileUpload::make('image')
                    ->label('Gambar Produk')
                    ->image()
                    ->directory('products')
                    ->maxSize(2048)
                    ->imageEditor()
                    ->columnSpanFull(),
                
                Forms\Components\TextInput::make('price')
                    ->label('Harga')
                    ->required()
                    ->placeholder('Rp 3.500.000'),
                
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(3)
                    ->columnSpanFull(),
                
                Forms\Components\TagsInput::make('specifications')
                    ->label('Spesifikasi')
                    ->placeholder('Tambah spesifikasi')
                    ->columnSpanFull(),
                
                Forms\Components\TagsInput::make('features')
                    ->label('Fitur')
                    ->placeholder('Tambah fitur')
                    ->columnSpanFull(),
                
                Forms\Components\Toggle::make('is_featured')
                    ->label('Produk Unggulan')
                    ->default(false),
                
                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
                
                Forms\Components\TextInput::make('order')
                    ->label('Urutan Tampilan')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('main_category')
                    ->label('Kategori Utama')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hardware' => 'info',
                        'software' => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('category')
                    ->label('Sub-Kategori')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\ImageColumn::make('image')
                    ->label('Gambar'),
                
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->searchable(),
                
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('order')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order')
            ->filters([
                Tables\Filters\SelectFilter::make('main_category')
                    ->label('Kategori Utama')
                    ->options([
                        'hardware' => 'Hardware',
                        'software' => 'Software',
                    ]),
                
                Tables\Filters\SelectFilter::make('category')
                    ->label('Sub-Kategori')
                    ->options([
                        'pos' => 'POS System',
                        'minipc' => 'Mini PC',
                        'cctv' => 'CCTV',
                        'peripheral' => 'Peripheral',
                        'software' => 'Software Kasir',
                        'kasir' => 'Kasir',
                        'inventory' => 'Inventory',
                        'accounting' => 'Accounting',
                        'custom' => 'Custom Application',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
