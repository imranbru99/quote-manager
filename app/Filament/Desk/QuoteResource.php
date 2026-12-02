<?php

namespace App\Filament\Desk;

use App\Filament\Desk\QuoteResource\Pages;
use App\Models\Quote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuoteResource extends Resource
{
    protected static ?string $model = Quote::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Quotes';

    protected static ?string $modelLabel = 'Quote Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('number')->label('Number')->required()->maxLength(180),
                Forms\Components\TextInput::make('client')->label('Client')->required()->maxLength(180),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\Toggle::make('accepted')->label('Accepted'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')->label('Number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('client')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('accepted')->label('Accepted')->boolean(),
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
