<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ActivityLogResource\Pages;
use App\Models\ActivityLog;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ActivityLogResource extends Resource
{
    protected static ?string $model = ActivityLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 5;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Audit Event')
                    ->columns(2)
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Timestamp')
                            ->dateTime(),
                        Infolists\Components\TextEntry::make('actor.name')
                            ->label('Actor')
                            ->placeholder('System'),
                        Infolists\Components\TextEntry::make('action')
                            ->badge()
                            ->color(fn (string $state): string => self::getActionColor($state)),
                        Infolists\Components\TextEntry::make('subject_type')
                            ->label('Subject')
                            ->formatStateUsing(fn (?string $state, ActivityLog $record): string => filled($state)
                                ? class_basename($state).' #'.$record->subject_id
                                : '—'),
                        Infolists\Components\TextEntry::make('description_en')
                            ->label('Description (EN)')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('description_mk')
                            ->label('Description (MK)')
                            ->columnSpanFull(),
                        Infolists\Components\KeyValueEntry::make('metadata')
                            ->label('Metadata')
                            ->state(fn (ActivityLog $record): array => collect($record->metadata ?? [])
                                ->map(fn (mixed $value): string => is_scalar($value) || $value === null
                                    ? (string) ($value ?? 'null')
                                    : (string) json_encode($value, JSON_UNESCAPED_UNICODE))
                                ->all())
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Timestamp')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('actor.name')
                    ->label('Actor')
                    ->placeholder('System')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('action')
                    ->badge()
                    ->color(fn (string $state): string => self::getActionColor($state))
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description_en')
                    ->label('Description (EN)')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('description_mk')
                    ->label('Description (MK)')
                    ->wrap()
                    ->searchable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListActivityLogs::route('/'),
            'view' => Pages\ViewActivityLog::route('/{record}'),
        ];
    }

    private static function getActionColor(string $action): string
    {
        return match (true) {
            str_contains($action, 'completed'), str_contains($action, 'reviewed') => 'success',
            str_contains($action, 'updated') => 'info',
            str_contains($action, 'submitted') => 'warning',
            default => 'gray',
        };
    }
}
