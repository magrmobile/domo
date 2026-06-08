<?php

namespace App\Filament\Resources\Rounds\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class RoundsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('machine.machine_name')
                    ->label('Máquina')
                    ->sortable()
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('user.username')
                    ->label('Supervisor')
                    ->sortable()
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('shift')
                    ->label('Turno')
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('round_date')
                    ->label('Fecha')
                    ->sortable()
                    ->date()
                    ->alignCenter(),
                TextColumn::make('hour')
                    ->label('Hora')
                    ->time()
                    ->sortable()
                    ->alignCenter(),
                TextColumn::make('produced_meters')
                    ->label('Metros')
                    ->numeric()
                    ->alignCenter(),
                TextColumn::make('production_speed')
                    ->label('Velocidad')
                    ->numeric()
                    ->alignCenter(),
                TextColumn::make('product.product_name')
                    ->label('Producto')
                    ->sortable()
                    ->searchable()
                    ->alignCenter(),
                TextColumn::make('percentage_achievement')
                    ->label('% Eficiencia')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 2) . '%' : 'N/A')
                    ->alignCenter(),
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
