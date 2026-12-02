<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TripBudgetResource\Pages;
use App\Models\TripBudget;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TripBudgetResource extends Resource
{
    protected static ?string $model = TripBudget::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationLabel = 'Trips';

    protected static ?string $modelLabel = 'Travel Budget';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('trip')->label('Trip')->required()->maxLength(180),
                Forms\Components\TextInput::make('fare')->label('Fare')->numeric(),
                Forms\Components\TextInput::make('stay')->label('Stay')->numeric(),
                Forms\Components\TextInput::make('food')->label('Food')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('trip')->label('Trip')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fare')->label('Fare')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stay')->label('Stay')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('food')->label('Food')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
