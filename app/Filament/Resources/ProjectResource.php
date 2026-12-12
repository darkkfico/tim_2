<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Project Information')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label('Investment Category')
                            ->relationship('category', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('location')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('title_en')
                            ->label('Title (EN)')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('title_mk')
                            ->label('Title (MK)')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->required()
                            ->rows(4),
                        Forms\Components\Textarea::make('description_mk')
                            ->label('Description (MK)')
                            ->required()
                            ->rows(4),
                        Forms\Components\TextInput::make('image_url')
                            ->label('Image URL')
                            ->url()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Financials & Progress')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('invested_amount_eur')
                            ->label('Invested Amount (EUR)')
                            ->numeric()
                            ->step('0.01')
                            ->minValue(0)
                            ->prefix('€')
                            ->required(),
                        Forms\Components\TextInput::make('target_value_eur')
                            ->label('Target Value (EUR)')
                            ->numeric()
                            ->step('0.01')
                            ->minValue(0)
                            ->prefix('€')
                            ->required(),
                        Forms\Components\TextInput::make('target_return_pct')
                            ->label('Target Return (%)')
                            ->numeric()
                            ->step('0.01')
                            ->minValue(0)
                            ->maxValue(999.99)
                            ->suffix('%')
                            ->required(),
                        Forms\Components\TextInput::make('progress_pct')
                            ->label('Progress (%)')
                            ->integer()
                            ->minValue(0)
                            ->maxValue(100)
                            ->suffix('%')
                            ->default(0)
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'completed' => 'Completed',
                            ])
                            ->default('active')
                            ->required(),
                        Forms\Components\Select::make('data_type')
                            ->label('Data Type')
                            ->options([
                                'actual' => 'Actual',
                                'historical' => 'Historical',
                                'target' => 'Target',
                                'simulated' => 'Simulated',
                            ])
                            ->default('simulated')
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Image')
                    ->square()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Project')
                    ->description(fn (Project $record): string => $record->title_mk)
                    ->searchable(['title_en', 'title_mk'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name_en')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('location')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('invested_amount_eur')
                    ->label('Invested')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('target_value_eur')
                    ->label('Target Value')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('target_return_pct')
                    ->label('Target Return')
                    ->numeric(decimalPlaces: 2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('progress_pct')
                    ->label('Progress')
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'info',
                        'completed' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('data_type')
                    ->label('Data Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'actual' => 'success',
                        'historical' => 'gray',
                        'target' => 'warning',
                        'simulated' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'completed' => 'Completed',
                    ]),
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name_en')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('data_type')
                    ->label('Data Type')
                    ->options([
                        'actual' => 'Actual',
                        'historical' => 'Historical',
                        'target' => 'Target',
                        'simulated' => 'Simulated',
                    ]),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
