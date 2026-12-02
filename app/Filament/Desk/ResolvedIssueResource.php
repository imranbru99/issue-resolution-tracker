<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ResolvedIssueResource\Pages;
use App\Models\ResolvedIssue;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResolvedIssueResource extends Resource
{
    protected static ?string $model = ResolvedIssue::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';

    protected static ?string $navigationLabel = 'Resolved';

    protected static ?string $modelLabel = 'Issue Resolution Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('issue')->label('Issue')->required()->maxLength(180),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\Textarea::make('fix')->label('Fix')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('owner')->label('Owner')->required()->maxLength(180),
                Forms\Components\Toggle::make('closed')->label('Closed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('issue')->label('Issue')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('fix')->label('Fix')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('owner')->label('Owner')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('closed')->label('Closed')->boolean(),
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
