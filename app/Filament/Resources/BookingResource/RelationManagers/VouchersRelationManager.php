<?php

namespace App\Filament\Resources\BookingResource\RelationManagers;

use App\Models\Voucher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VouchersRelationManager extends RelationManager
{
    protected static string $relationship = 'vouchers';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('service_type')
                    ->options([
                        'hotel' => 'Hotel',
                        'transport' => 'Transport',
                        'activity' => 'Activity',
                        'guide' => 'Guide',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('provider_name')
                    ->label('Service Provider')
                    ->required()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('details')
                    ->label('Voucher Details (Remarks/Confirmation #)')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'generated' => 'Generated',
                        'sent' => 'Sent',
                    ])
                    ->default('pending')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('provider_name')
            ->columns([
                Tables\Columns\TextColumn::make('service_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hotel' => 'primary',
                        'transport' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('provider_name')->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge(),
                Tables\Columns\TextColumn::make('created_at')->date(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('pdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (Voucher $record) => route('vouchers.pdf', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
