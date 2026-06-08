<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product_name')
                    ->label('Nombre del Producto')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('process.description')
                    ->label('Proceso Asociado')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('family.family_name')
                    ->label('Familia Asociada')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('metal_type')
                    ->label('Tipo de Metal')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
