<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Product Details')
                    ->description('Enter the smartphone information below.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('e.g., iPhone 15 Pro'),

                        Forms\Components\Select::make('category')
                            ->options([
                                'New' => 'Brand New',
                                'Refurbished' => 'Refurbished',
                                'Accessories' => 'Accessories',
                                'Spares' => 'Spares & Parts',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->prefix('KES')
                            ->required(),

                        // 1. ADDED: Quantity Field for Creating/Updating Stock
                        Forms\Components\TextInput::make('quantity')
                            ->label('Stock Quantity')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->placeholder('e.g., 10')
                            ->helperText('This updates the total available stock.'),

                        Forms\Components\TextInput::make('ram')
                            ->label('RAM (GB)')
                            ->placeholder('e.g., 8'),

                        Forms\Components\TextInput::make('storage')
                            ->label('Storage (GB)')
                            ->placeholder('e.g., 128'),

                        Forms\Components\FileUpload::make('image')
                            ->image()
                            ->directory('products')
                            ->required(),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('Feature on Home Page')
                            ->helperText('Enable to show this in the Featured Deals section.')
                            ->onIcon('heroicon-m-bolt')
                            ->offIcon('heroicon-m-x-mark')
                            ->default(false),

                        Forms\Components\Textarea::make('description')
                            ->columnSpanFull()
                            ->rows(3),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                // 2. ADDED: Quantity Column in the List
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->sortable()
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state <= 0 => 'gray',
                        $state <= 5 => 'danger', // Red if low stock
                        default => 'success',    // Green if healthy
                    }),

                Tables\Columns\TextColumn::make('ram')
                    ->label('RAM')
                    ->suffix('GB')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean()
                    ->sortable()
                    ->toggleable()
                    ->trueColor('warning'),

                Tables\Columns\TextColumn::make('category')
                    ->badge(),

                Tables\Columns\TextColumn::make('price')
                    ->money('KES')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured Status'),

                // 3. OPTIONAL: Filter for Low Stock
                Tables\Filters\Filter::make('low_stock')
                    ->query(fn ($query) => $query->where('quantity', '<=', 5))
                    ->label('Low Stock Warning'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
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
