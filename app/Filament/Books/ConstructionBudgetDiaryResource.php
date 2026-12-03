<?php

namespace App\Filament\Books;

use App\Filament\Books\ConstructionBudgetDiaryResource\Pages;
use App\Models\ConstructionBudgetDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConstructionBudgetDiaryResource extends Resource
{
    protected static ?string $model = ConstructionBudgetDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Orchardforge';

    protected static ?string $modelLabel = 'Diary · Orchardforge';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('witness_name')->label('Witness')->required()->maxLength(180),
                Forms\Components\TextInput::make('cost_impact')->label('Cost impact')->numeric(),
                Forms\Components\Toggle::make('public_flag')->label('Visible to the team'),
                Forms\Components\Textarea::make('diary_note')->label('Extra note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
                Forms\Components\DatePicker::make('follow_up_on')->label('Follow up'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('witness_name')->label('Witness')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cost_impact')->label('Cost impact')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('public_flag')->label('Visible to the team')->boolean(),
                Tables\Columns\TextColumn::make('diary_note')->label('Extra note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
                Tables\Columns\TextColumn::make('follow_up_on')->label('Follow up')->date()->sortable(),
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
