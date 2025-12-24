<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuotationResource\Pages;
use App\Models\Agent;
use App\Models\Booking;
use App\Models\ItineraryTemplate;
use App\Models\Market;
use App\Models\Quotation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class QuotationResource extends Resource
{
    protected static ?string $model = Quotation::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Agent Details')
                    ->schema([
                        Forms\Components\Select::make('market_id')
                            ->label('Market')
                            ->options(Market::query()->pluck('name', 'id'))
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('agent_id', null))
                            ->required(),

                        Forms\Components\Select::make('agent_id')
                            ->label('Travel Agent')
                            ->options(fn (Get $get): Collection => Agent::query()
                                ->where('market_id', $get('market_id'))
                                ->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Customer Info')
                    ->schema([
                        Forms\Components\TextInput::make('quote_number')
                            ->default('Q-'.date('Ymd').'-'.rand(100,999))
                            ->readOnly()
                            ->required(),
                        Forms\Components\TextInput::make('customer_name')
                            ->required(),
                        Forms\Components\TextInput::make('pax_adults')
                            ->label('Adults')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        Forms\Components\TextInput::make('pax_children')
                            ->label('Children')
                            ->numeric()
                            ->default(0),
                        Forms\Components\DatePicker::make('arrival_date')
                            ->required(),
                        Forms\Components\DatePicker::make('departure_date')
                            ->afterOrEqual('arrival_date')
                            ->required(),
                        Forms\Components\Select::make('currency')
                            ->options([
                                'USD' => 'USD',
                                'EUR' => 'EUR',
                                'GBP' => 'GBP',
                            ])
                            ->default('USD')
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('Itinerary')
                    ->schema([
                        Forms\Components\Select::make('itinerary_template_id')
                            ->label('Load Itinerary Template (Optional)')
                            ->options(ItineraryTemplate::query()->pluck('name', 'id'))
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state) {
                                if ($state) {
                                    $template = ItineraryTemplate::find($state);
                                    if ($template && is_array($template->itinerary_data)) {
                                        $set('itinerary', $template->itinerary_data);
                                    }
                                }
                            }),

                        Forms\Components\Repeater::make('itinerary')
                            ->relationship()
                            ->schema([
                                Forms\Components\TextInput::make('day_number')
                                    ->numeric()
                                    ->required()
                                    ->default(fn ($get) => count($get('../../itinerary') ?? []) + 1),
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
                Tables\Columns\TextColumn::make('quote_number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('customer_name')->searchable(),
                Tables\Columns\TextColumn::make('agent.name')->label('Agent')->sortable(),
                Tables\Columns\TextColumn::make('arrival_date')->date(),
                Tables\Columns\TextColumn::make('total_price')->money(fn ($record) => $record->currency),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'sent' => 'info',
                        'accepted', 'converted' => 'success',
                        'rejected' => 'danger',
                        default => 'primary',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Quotation $record) => route('quotations.pdf', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('confirm')
                    ->label('Confirm Booking')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Quotation $record) => $record->status !== 'converted')
                    ->action(function (Quotation $record) {
                        DB::transaction(function () use ($record) {
                            $record->update(['status' => 'converted']);

                            Booking::create([
                                'quotation_id' => $record->id,
                                'tour_number' => 'TOUR-' . date('Ymd') . '-' . rand(1000, 9999),
                                'start_date' => $record->arrival_date,
                                'end_date' => $record->departure_date,
                                'status' => 'confirmed'
                            ]);
                        });

                        Notification::make()
                            ->title('Booking Confirmed')
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListQuotations::route('/'),
            'create' => Pages\CreateQuotation::route('/create'),
            'edit' => Pages\EditQuotation::route('/{record}/edit'),
        ];
    }
}
