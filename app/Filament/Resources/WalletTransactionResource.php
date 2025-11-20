<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletTransactionResource\Pages;
use App\Models\WalletTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class WalletTransactionResource extends Resource
{
    protected static ?string $model = WalletTransaction::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Finance';

    // Admin က ကြည့်ဖို့နဲ့ ပြင်ဖို့ Form (Edit/View)
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->disabled(), // Admin မပြင်ရ
                Forms\Components\TextInput::make('type')
                    ->disabled(),
                Forms\Components\TextInput::make('amount')
                    ->numeric()
                    ->disabled(),
                Forms\Components\TextInput::make('payment_method'),
                Forms\Components\TextInput::make('phone_number'),
                Forms\Components\FileUpload::make('receipt_image')
                    ->disk('public')
                    ->image()
                    ->openable(), // ပုံကြီးကြည့်လို့ရအောင်
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ])
                    ->required(),
                Forms\Components\Textarea::make('admin_note'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Date'),
                Tables\Columns\TextColumn::make('user.name')->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'deposit' => 'success',
                        'withdraw' => 'warning',
                    }),
                Tables\Columns\TextColumn::make('amount')->money('MMK'),
                Tables\Columns\TextColumn::make('payment_method'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'approved' => 'success',
                        'rejected' => 'danger',
                    }),
            ])
            ->actions([
                // Approve Action
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (WalletTransaction $record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(function (WalletTransaction $record) {
                        $user = $record->user;

                        if ($record->type === 'deposit') {
                            $user->wallet_balance += $record->amount;
                        } elseif ($record->type === 'withdraw') {
                            if ($user->wallet_balance < $record->amount) {
                                Notification::make()->title('User has insufficient balance!')->danger()->send();
                                return;
                            }
                            $user->wallet_balance -= $record->amount;
                        }

                        $user->save();
                        $record->update(['status' => 'approved']);
                        
                        Notification::make()->title('Transaction Approved')->success()->send();
                    }),

                // Reject Action
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (WalletTransaction $record) => $record->status === 'pending')
                    ->requiresConfirmation()
                    ->action(fn (WalletTransaction $record) => $record->update(['status' => 'rejected'])),
            ]);
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWalletTransactions::route('/'),
            // 'create' => Pages\CreateWalletTransaction::route('/create'), // Admin က create လုပ်စရာမလိုပါ
            'edit' => Pages\EditWalletTransaction::route('/{record}/edit'),
        ];
    }
}