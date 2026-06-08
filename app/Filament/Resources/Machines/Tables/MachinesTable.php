<?php

namespace App\Filament\Resources\Machines\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class MachinesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('machine_name')
                    ->label('Nombre de Máquina')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('device.device_name')
                    ->label('Dispositivo Asociado')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('process.description')
                    ->label('Proceso Asociado')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('warehouse')
                    ->label('Almacén')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('location')
                    ->label('Ubicación')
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
