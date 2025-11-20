<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PubgMatchResource\Pages;
use App\Filament\Resources\PubgMatchResource\RelationManagers;
use App\Models\PubgMatch;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class PubgMatchResource extends Resource
{
    protected static ?string $model = PubgMatch::class;
    protected static ?string $navigationIcon = 'heroicon-o-shield-check'; // Icon ပြောင်း

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // League ကို Dropdown (Select) နဲ့ ရွေးခိုင်းမယ်
                Forms\Components\Select::make('league_id')
                    ->relationship('league', 'name') // 'league' relation က 'name' column ကို ပြပါ
                    ->required(),
                Forms\Components\TextInput::make('match_name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('map_name')
                    ->maxLength(255),
                Forms\Components\TextInput::make('stream_link')
                    ->label('Stream URL')
                    ->url() // URL validation
                    ->maxLength(255),

                TextInput::make('registration_fee')
                    ->label('Registration Fee (Ks)')
                    ->numeric()
                    ->default(0)
                    ->required(),
                TextInput::make('total_slots')
                    ->label('Total Slots')
                    ->numeric()
                    ->integer()
                    ->default(0)
                    ->required(),
                Forms\Components\DateTimePicker::make('match_time')
                    ->required(),
                Forms\Components\Select::make('status')
                    ->options([
                        'upcoming' => 'Upcoming',
                        'live' => 'Live',
                        'finished' => 'Finished',
                    ])
                    ->default('upcoming')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('match_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('league.name') 
                    ->label('League')
                    ->sortable(),
                TextColumn::make('registration_fee')
                    ->label('Fee')
                    ->money('MMK')
                    ->sortable(),
                TextColumn::make('total_slots')
                    ->label('Slots')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'upcoming' => 'warning',
                        'live' => 'danger',
                        'finished' => 'success',
                    }),
                Tables\Columns\TextColumn::make('match_time')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'upcoming' => 'Upcoming',
                        'live' => 'Live',
                        'finished' => 'Finished',
                    ])
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPubgMatches::route('/'),
            'create' => Pages\CreatePubgMatch::route('/create'),
            'edit' => Pages\EditPubgMatch::route('/{record}/edit'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\TeamRegistrationsRelationManager::class,
        ];
    }
}
