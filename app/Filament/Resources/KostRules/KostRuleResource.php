<?php

namespace App\Filament\Resources\KostRules;

use App\Filament\Resources\KostRules\Pages\ManageKostRules;
use App\Models\KostRule;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class KostRuleResource extends Resource
{
    protected static ?string $model = KostRule::class;

    protected static string|BackedEnum|null $navigationIcon =
        'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Aturan Kos';

    protected static ?string $modelLabel = 'Aturan Kos';

    protected static ?string $pluralModelLabel = 'Aturan Kos';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Judul Aturan')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Textarea::make('description')
                ->label('Isi Peraturan')
                ->required()
                ->rows(5)
                ->maxLength(10000)
                ->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Nomor Urutan')
                ->numeric()
                ->rules(['integer'])
                ->minValue(1)
                ->maxValue(999999)
                ->default(fn () => (KostRule::max('sort_order') ?? 0) + 1)
                ->required(),

            Toggle::make('is_active')
                ->label('Tampilkan kepada penghuni')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Judul Aturan')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('description')
                    ->label('Isi Peraturan')
                    ->limit(90)
                    ->searchable()
                    ->wrap(),

                ToggleColumn::make('is_active')
                    ->label('Aktif'),

                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aturan')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),

                DeleteAction::make()
                    ->label('Hapus')
                    ->requiresConfirmation(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageKostRules::route('/'),
        ];
    }
}
