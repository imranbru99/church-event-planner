<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ParishEventResource\Pages;
use App\Models\ParishEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ParishEventResource extends Resource
{
    protected static ?string $model = ParishEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Events';

    protected static ?string $modelLabel = 'Church Event Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('event_name')->label('Event')->required()->maxLength(180),
                Forms\Components\DatePicker::make('meets_on')->label('Meets on'),
                Forms\Components\TextInput::make('room_name')->label('Room')->required()->maxLength(180),
                Forms\Components\TextInput::make('minister')->label('Minister')->required()->maxLength(180),
                Forms\Components\TextInput::make('expected')->label('Headcount')->numeric(),
                Forms\Components\Select::make('kind')->label('Kind')->options(['worship' => 'Worship', 'meeting' => 'Meeting', 'meal' => 'Meal', 'concert' => 'Concert'])->required(),
                Forms\Components\Textarea::make('bulletin_note')->label('Bulletin line')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event_name')->label('Event')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('meets_on')->label('Meets on')->date()->sortable(),
                Tables\Columns\TextColumn::make('room_name')->label('Room')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minister')->label('Minister')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('expected')->label('Headcount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kind')->label('Kind')->badge()->searchable(),
                Tables\Columns\TextColumn::make('bulletin_note')->label('Bulletin line')->limit(40)->toggleable(),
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
