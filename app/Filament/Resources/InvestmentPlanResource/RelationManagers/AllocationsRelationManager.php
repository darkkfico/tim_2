<?php

namespace App\Filament\Resources\InvestmentPlanResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Table;

class AllocationsRelationManager extends RelationManager
{
    protected static string $relationship = 'allocations';

    protected static ?string $title = 'Category Allocations';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('category.name_en')
            ->columns([
                Tables\Columns\TextColumn::make('category.name_en')
                    ->label('Category (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name_mk')
                    ->label('Category (MK)')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('percentage')
                    ->label('Allocation (%)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix('%')
                    ->summarize(Sum::make()->label('Total')->numeric(decimalPlaces: 2)->suffix('%'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('allocated_amount_eur')
                    ->label('Allocated Amount')
                    ->money('EUR')
                    ->summarize(Sum::make()->label('Total')->money('EUR'))
                    ->sortable(),
            ])
            ->filters([])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}
