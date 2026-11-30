<?php

namespace App\Filament\Admin\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Código')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Cliente')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof OrderStatus ? $state->label() : $state)
                    ->color(function ($state): string {
                        $valor = $state instanceof OrderStatus ? $state->value : $state;

                        return match ($valor) {
                            'pendiente' => 'warning',
                            'preparando' => 'info',
                            'en_camino' => 'primary',
                            'entregado' => 'success',
                            'cancelado' => 'danger',
                            default => 'gray',
                        };
                    }),
                IconColumn::make('paid_at')
                    ->label('Pagado')
                    ->boolean()
                    ->getStateUsing(fn ($record) => $record->paid_at !== null),
                TextColumn::make('payment_method')
                    ->label('Método de pago')
                    ->badge()
                    ->searchable(),
                TextColumn::make('delivery_type')
                    ->label('Entrega')
                    ->badge()
                    ->searchable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('PEN')
                    ->sortable(),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->searchable(),
                TextColumn::make('address')
                    ->label('Dirección')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('delivery_zone_id')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('subtotal')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('delivery_fee')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Fecha')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(
                        collect(OrderStatus::cases())
                            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
                            ->all()
                    ),
                TernaryFilter::make('paid_at')
                    ->label('Pago')
                    ->placeholder('Todos')
                    ->trueLabel('Pagados')
                    ->falseLabel('Sin pagar')
                    ->nullable(),
            ])
            ->recordActions([
                Action::make('marcarPagado')
                    ->label('Marcar pagado')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record) => $record->paid_at === null)
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['paid_at' => now()])),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
