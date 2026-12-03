<?php

namespace App\Filament\Books;

use App\Filament\Books\LivestockManagerDiaryResource\Pages;
use App\Models\LivestockManagerDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LivestockManagerDiaryResource extends Resource
{
    protected static ?string $model = LivestockManagerDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Cedarpost';

    protected static ?string $modelLabel = 'Diary · Cedarpost';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('entry_title')->label('Entry')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('happened_at')->label('Time'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\Select::make('severity')->label('Severity')->options(['info' => 'Info', 'watch' => 'Watch', 'act' => 'Act', 'stop' => 'Stop'])->required(),
                Forms\Components\TextInput::make('cost_impact')->label('Cost impact')->numeric(),
                Forms\Components\TextInput::make('next_step')->label('Next step')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_title')->label('Entry')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_at')->label('Time')->date()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('severity')->label('Severity')->badge()->searchable(),
                Tables\Columns\TextColumn::make('cost_impact')->label('Cost impact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_step')->label('Next step')->searchable()->sortable(),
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
