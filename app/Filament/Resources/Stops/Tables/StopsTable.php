<?php

namespace App\Filament\Resources\Stops\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class StopsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('stop_datetime_end')
                    ->label('Fecha Paro')
                    ->sortable()
                    ->dateTime()
                    ->alignCenter(),
                TextColumn::make('operator.name')
                    ->label('Operador')
                    ->sortable()
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('code.code')
                    ->label('Código de Paro')
                    ->sortable()
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('product.product_name')
                    ->label('Producto')
                    ->sortable()
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('machine.machine_name')
                    ->label('Máquina')
                    ->sortable()
                    ->searchable()
                    ->alignCenter(),
                
            ])
            ->defaultSort('stop_datetime_end', 'desc')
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
