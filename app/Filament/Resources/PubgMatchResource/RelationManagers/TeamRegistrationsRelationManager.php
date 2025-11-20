<?php

namespace App\Filament\Resources\PubgMatchResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class TeamRegistrationsRelationManager extends RelationManager
{
    protected static string $relationship = 'teamRegistrations';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('team_name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('team_name')
            ->columns([
                Tables\Columns\TextColumn::make('slot_id')
                    ->label('Slot')
                    ->sortable(),
                Tables\Columns\TextColumn::make('team_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Registered By')
                    ->searchable(),
                Tables\Columns\TextColumn::make('captain_contact')
                    ->label('Contact')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Team Details')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('team_name'),
                        Infolists\Components\TextEntry::make('slot_id')->label('Slot #'),
                        Infolists\Components\TextEntry::make('user.name')->label('Registered By'),
                        Infolists\Components\TextEntry::make('captain_contact')->label('Captain Contact'),
                    ]),
                Infolists\Components\Section::make('Player Roster')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('players')
                            ->schema([
                                Infolists\Components\TextEntry::make('ign')
                                    ->label('IGN (In-Game Name)'),
                                Infolists\Components\TextEntry::make('pubg_id')
                                    ->label('PUBG ID'),
                            ])
                            ->columns(2)
                    ]),
            ]);
    }
}