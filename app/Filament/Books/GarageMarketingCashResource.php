<?php

namespace App\Filament\Books;

use App\Filament\Books\GarageMarketingCashResource\Pages;
use App\Models\GarageMarketingCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GarageMarketingCashResource extends Resource
{
    protected static ?string $model = GarageMarketingCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Boldbarn';

    protected static ?string $modelLabel = 'Money · Boldbarn';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('chase_on')->label('Chase on'),
                Forms\Components\Textarea::make('money_note')->label('Money note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('issued_on')->label('Issued'),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chase_on')->label('Chase on')->date()->sortable(),
                Tables\Columns\TextColumn::make('money_note')->label('Money note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('issued_on')->label('Issued')->date()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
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
