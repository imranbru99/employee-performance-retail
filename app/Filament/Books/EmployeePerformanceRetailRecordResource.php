<?php

namespace App\Filament\Books;

use App\Filament\Books\EmployeePerformanceRetailRecordResource\Pages;
use App\Models\EmployeePerformanceRetailRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmployeePerformanceRetailRecordResource extends Resource
{
    protected static ?string $model = EmployeePerformanceRetailRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Employee Performance Retail';

    protected static ?string $modelLabel = 'Employee Performance Retail';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('counter_name')->label('Counter')->required()->maxLength(180),
                Forms\Components\TextInput::make('sku_code')->label('SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('aisle_code')->label('Aisle')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sold_on')->label('Sold on'),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('counter_name')->label('Counter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sku_code')->label('SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('aisle_code')->label('Aisle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sold_on')->label('Sold on')->date()->sortable(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
