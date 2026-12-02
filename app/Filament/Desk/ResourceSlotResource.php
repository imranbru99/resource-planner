<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ResourceSlotResource\Pages;
use App\Models\ResourceSlot;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResourceSlotResource extends Resource
{
    protected static ?string $model = ResourceSlot::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Resources';

    protected static ?string $modelLabel = 'Resource Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('person')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('project')->label('Project')->required()->maxLength(180),
                Forms\Components\DatePicker::make('week_of')->label('Week'),
                Forms\Components\TextInput::make('percent')->label('Percent')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('project')->label('Project')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('week_of')->label('Week')->date()->sortable(),
                Tables\Columns\TextColumn::make('percent')->label('Percent')->searchable()->sortable(),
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
