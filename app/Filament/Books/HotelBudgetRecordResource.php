<?php

namespace App\Filament\Books;

use App\Filament\Books\HotelBudgetRecordResource\Pages;
use App\Models\HotelBudgetRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HotelBudgetRecordResource extends Resource
{
    protected static ?string $model = HotelBudgetRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Hotel Budget';

    protected static ?string $modelLabel = 'Hotel Budget';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('folio_no')->label('Folio')->required()->maxLength(180),
                Forms\Components\TextInput::make('room_code')->label('Room')->required()->maxLength(180),
                Forms\Components\DatePicker::make('arrive_on')->label('Arrive'),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('folio_no')->label('Folio')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('room_code')->label('Room')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('arrive_on')->label('Arrive')->date()->sortable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
