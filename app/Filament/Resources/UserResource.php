<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;
use App\Models\WalletTransaction;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('phone_number') 
                    ->label('Phone Number')
                    ->tel()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\TextInput::make('email') 
                    ->email()
                    ->nullable()
                    ->maxLength(255),

                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('phone_number') 
                    ->label('Phone')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('email') 
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true), // Hidden by default

                Tables\Columns\TextColumn::make('wallet_balance')
                    ->label('Balance')
                    ->money('MMK')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                
                // (Wallet Actions remains the same)
                Tables\Actions\Action::make('deposit')
                    ->color('success')
                    ->icon('heroicon-o-arrow-up-circle')
                    ->modalHeading(fn (User $record) => "Deposit Funds to: {$record->name}")
                    ->form([
                        Forms\Components\TextInput::make('amount')
                            ->label('Deposit Amount (Ks)')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                    ])
                    ->action(function (array $data, User $record): void {
                        DB::transaction(function () use ($data, $record) {
                            $record->wallet_balance += $data['amount'];
                            $record->save();

                            WalletTransaction::create([
                                'user_id' => $record->id,
                                'type' => 'deposit',
                                'amount' => $data['amount'],
                                'payment_method' => 'Admin Adjustment',
                                'transaction_id' => 'ADMIN-' . time(),
                                'status' => 'approved',
                                'admin_note' => 'Direct deposit by admin.',
                            ]);
                        });
                        Notification::make()->title('Deposit successful!')->success()->send();
                    }),

                Tables\Actions\Action::make('withdraw')
                    ->color('danger')
                    ->icon('heroicon-o-arrow-down-circle')
                    ->modalHeading(fn (User $record) => "Withdraw Funds from: {$record->name}")
                    ->form([
                        Forms\Components\TextInput::make('amount')
                            ->label('Withdraw Amount (Ks)')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                    ])
                    ->action(function (array $data, User $record): void {
                        if ($data['amount'] > $record->wallet_balance) {
                            Notification::make()->title("Insufficient Funds! User's current balance: " . number_format($record->wallet_balance) . " Ks")->danger()->send();
                            return;
                        }
                        
                        DB::transaction(function () use ($data, $record) {
                            $record->wallet_balance -= $data['amount'];
                            $record->save();

                            WalletTransaction::create([
                                'user_id' => $record->id,
                                'type' => 'withdraw',
                                'amount' => $data['amount'],
                                'payment_method' => 'Admin Adjustment',
                                'transaction_id' => 'ADMIN-' . time(),
                                'status' => 'approved',
                                'admin_note' => 'Direct withdrawal by admin.',
                            ]);
                        });
                        Notification::make()->title('Withdrawal recorded.')->success()->send();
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }    
}