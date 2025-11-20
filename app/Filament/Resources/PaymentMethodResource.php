<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentMethodResource\Pages;
use App\Models\PaymentMethod;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
// (အရေးကြီး) ဒီ use statements ၄ ခုလုံး ပါရဲ့လား သေချာစစ်ဆေးပါ
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\IconColumn;


class PaymentMethodResource extends Resource
{
    protected static ?string $model = PaymentMethod::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Finance';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('account_name')
                    ->label('Admin Account Name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('account_number')
                    ->label('Admin Account Number / Phone')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('qr_code')
                    ->label('QR Code (Optional)')
                    ->disk('public') // Must match the disk used for storage:link
                    ->directory('payment-qrs')
                    ->image()
                    ->nullable(),
                Forms\Components\Toggle::make('is_active')
                    ->label('Is Active?')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('account_number'),
                // Image column must specify the disk
                ImageColumn::make('qr_code') 
                    ->disk('public')
                    ->label('QR Code')
                    ->circular(),
                // Toggle column must specify the disk (if used)
                ToggleColumn::make('is_active'), 
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListPaymentMethods::route('/'),
            'edit' => Pages\EditPaymentMethod::route('/{record}/edit'),
        ];
    }
}