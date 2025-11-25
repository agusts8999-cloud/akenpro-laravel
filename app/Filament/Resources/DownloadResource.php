<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DownloadResource\Pages;
use App\Filament\Resources\DownloadResource\RelationManagers;
use App\Models\Download;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DownloadResource extends Resource
{
    protected static ?string $model = Download::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-tray';
    
    protected static ?string $navigationGroup = 'Content';
    
    protected static ?int $navigationSort = 7;
    
    protected static ?string $modelLabel = 'Download';
    
    protected static ?string $pluralModelLabel = 'Downloads';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi File')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->columnSpanFull(),
                        
                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'documentation' => 'Dokumentasi',
                                'utility' => 'Utility',
                                'driver' => 'Driver',
                            ])
                            ->required()
                            ->default('documentation'),
                        
                        Forms\Components\Select::make('product_id')
                            ->label('Produk Terkait')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->helperText('Opsional - hubungkan dengan produk tertentu'),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('File Upload')
                    ->schema([
                        Forms\Components\FileUpload::make('file_path')
                            ->label('File')
                            ->required()
                            ->directory('downloads')
                            ->maxSize(512000) // 500MB in KB
                            ->acceptedFileTypes(['application/pdf', 'application/zip', 'application/x-zip-compressed', 'application/x-rar-compressed', 'application/octet-stream', 'application/x-msdownload', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/msword'])
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull()
                            ->helperText('Maksimal 500MB. Format: PDF, ZIP, RAR, EXE, DOCX')
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    // Get file info
                                    $set('file_name', $state->getClientOriginalName());
                                    $set('file_size', $state->getSize());
                                    $set('file_type', $state->getMimeType());
                                }
                            }),
                    ]),
                
                Forms\Components\Section::make('Informasi Versi')
                    ->schema([
                        Forms\Components\TextInput::make('version')
                            ->label('Versi')
                            ->placeholder('1.0.0')
                            ->helperText('Contoh: 1.0.0, 2.5.1, v3.2'),
                        
                        Forms\Components\DatePicker::make('release_date')
                            ->label('Tanggal Rilis')
                            ->default(now()),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Pengaturan')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('File hanya bisa diunduh jika aktif'),
                        
                        Forms\Components\TextInput::make('order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0)
                            ->helperText('Urutan tampilan (semakin kecil semakin di depan)'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => $record->description ? \Str::limit($record->description, 50) : null),
                
                Tables\Columns\BadgeColumn::make('category')
                    ->label('Kategori')
                    ->colors([
                        'primary' => 'documentation',
                        'success' => 'utility',
                        'warning' => 'driver',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'documentation' => 'Dokumentasi',
                        'utility' => 'Utility',
                        'driver' => 'Driver',
                        default => $state,
                    })
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('file_name')
                    ->label('Nama File')
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->file_name),
                
                Tables\Columns\TextColumn::make('formatted_file_size')
                    ->label('Ukuran')
                    ->sortable(query: function ($query, $direction) {
                        return $query->orderBy('file_size', $direction);
                    }),
                
                Tables\Columns\TextColumn::make('version')
                    ->label('Versi')
                    ->searchable()
                    ->placeholder('-'),
                
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')
                    ->searchable()
                    ->placeholder('-')
                    ->limit(20),
                
                Tables\Columns\TextColumn::make('download_count')
                    ->label('Download')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
                
                Tables\Columns\TextColumn::make('release_date')
                    ->label('Rilis')
                    ->date('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'documentation' => 'Dokumentasi',
                        'utility' => 'Utility',
                        'driver' => 'Driver',
                    ]),
                
                Tables\Filters\SelectFilter::make('product_id')
                    ->label('Produk')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua')
                    ->trueLabel('Aktif')
                    ->falseLabel('Tidak Aktif'),
            ])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => route('downloads.file', $record->id))
                    ->openUrlInNewTab(),
                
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
            'index' => Pages\ListDownloads::route('/'),
            'create' => Pages\CreateDownload::route('/create'),
            'edit' => Pages\EditDownload::route('/{record}/edit'),
        ];
    }
}
