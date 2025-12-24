<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ItineraryTemplateResource\Pages;
use App\Models\ItineraryTemplate;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ItineraryTemplateResource extends Resource
{
    protected static ?string $model = ItineraryTemplate::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('duration_days')
                    ->numeric()
                    ->required(),

                Forms\Components\Section::make('Itinerary Details')
                    ->schema([
                        Forms\Components\Repeater::make('itinerary_data')
                            ->schema([
                                Forms\Components\TextInput::make('day_number')
                                    ->numeric()
                                    ->required()
                                    ->default(fn ($get) => count($get('../../itinerary_data') ?? []) + 1),
                                Forms\Components\TextInput::make('title')
                                    ->required(),
                                Forms\Components\Textarea::make('description')
                                    ->rows(3),
                                Forms\Components\TextInput::make('hotel_name'),
                                Forms\Components\Select::make('meal_plan')
                                    ->options([
                                        'BB' => 'Bed & Breakfast',
                                        'HB' => 'Half Board',
                                        'FB' => 'Full Board',
                                    ]),
                            ])
                            ->orderColumn('day_number')
                            ->cloneable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => 'Day ' . ($state['day_number'] ?? '?') . ': ' . ($state['title'] ?? '')),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('duration_days'),
                Tables\Columns\TextColumn::make('created_at')->date(),
            ])
            ->filters([
                //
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListItineraryTemplates::route('/'),
            'create' => Pages\CreateItineraryTemplate::route('/create'),
            'edit' => Pages\EditItineraryTemplate::route('/{record}/edit'),
        ];
    }
}
