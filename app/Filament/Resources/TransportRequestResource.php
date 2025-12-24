<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransportRequestResource\Pages;
use App\Models\TransportRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TransportRequestResource extends Resource
{
    protected static ?string $model = TransportRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Request Details')
                    ->description('To be filled by Operations')
                    ->schema([
                        Forms\Components\Select::make('booking_id')
                            ->relationship('booking', 'tour_number')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('vehicle_type_requested')
                            ->options([
                                'Car' => 'Car',
                                'Mini Coach' => 'Mini Coach',
                                'Large Coach' => 'Large Coach',
                                'High Roof' => 'High Roof',
                                'Flat Roof' => 'Flat Roof',
                            ])
                            ->required(),
                        Forms\Components\Textarea::make('flight_details')
                            ->rows(2),
                        Forms\Components\Textarea::make('routing')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Allocation Details')
                    ->description('To be filled by Transport Department')
                    ->schema([
                        Forms\Components\TextInput::make('allocated_vehicle_number'),
                        Forms\Components\TextInput::make('driver_name'),
                        Forms\Components\TextInput::make('driver_contact'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'allocated' => 'Allocated',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending')
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('booking.tour_number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('booking.quotation.customer_name')->label('Guest'),
                Tables\Columns\TextColumn::make('vehicle_type_requested'),
                Tables\Columns\TextColumn::make('allocated_vehicle_number')->label('Vehicle No'),
                Tables\Columns\TextColumn::make('driver_name'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'allocated' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->date(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'allocated' => 'Allocated',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('allocate')
                    ->label('Allocate')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->form([
                        Forms\Components\TextInput::make('allocated_vehicle_number')->required(),
                        Forms\Components\TextInput::make('driver_name')->required(),
                        Forms\Components\TextInput::make('driver_contact')->required(),
                    ])
                    ->action(function (TransportRequest $record, array $data) {
                        $record->update([
                            'allocated_vehicle_number' => $data['allocated_vehicle_number'],
                            'driver_name' => $data['driver_name'],
                            'driver_contact' => $data['driver_contact'],
                            'status' => 'allocated',
                        ]);

                        Notification::make()
                            ->title('Transport Allocated')
                            ->success()
                            ->send();
                    })
                    ->visible(fn (TransportRequest $record) => $record->status === 'pending'),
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
            'index' => Pages\ListTransportRequests::route('/'),
            'create' => Pages\CreateTransportRequest::route('/create'),
            'edit' => Pages\EditTransportRequest::route('/{record}/edit'),
        ];
    }
}
