<?php

namespace App\Filament\Desk;

use App\Filament\Desk\NiyyahAimResource\Pages;
use App\Models\NiyyahAim;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NiyyahAimResource extends Resource
{
    protected static ?string $model = NiyyahAim::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Goals';

    protected static ?string $modelLabel = 'Islamic Goals Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('niyyah_name')->label('Niyyah')->required()->maxLength(180),
                Forms\Components\DatePicker::make('review_on')->label('Review Friday'),
                Forms\Components\TextInput::make('proof')->label('Proof you accept')->required()->maxLength(180),
                Forms\Components\Toggle::make('seen')->label('Seen'),
                Forms\Components\TextInput::make('weeks')->label('Weeks')->numeric(),
                Forms\Components\Select::make('sphere')->label('Sphere')->options(['salah' => 'Salah', 'quran' => 'Quran', 'character' => 'Character', 'family' => 'Family', 'wealth' => 'Wealth'])->required(),
                Forms\Components\Textarea::make('review')->label('Review')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('niyyah_name')->label('Niyyah')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('review_on')->label('Review Friday')->date()->sortable(),
                Tables\Columns\TextColumn::make('proof')->label('Proof you accept')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('seen')->label('Seen')->boolean(),
                Tables\Columns\TextColumn::make('weeks')->label('Weeks')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sphere')->label('Sphere')->badge()->searchable(),
                Tables\Columns\TextColumn::make('review')->label('Review')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
