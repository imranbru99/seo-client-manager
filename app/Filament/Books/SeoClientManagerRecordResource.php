<?php

namespace App\Filament\Books;

use App\Filament\Books\SeoClientManagerRecordResource\Pages;
use App\Models\SeoClientManagerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SeoClientManagerRecordResource extends Resource
{
    protected static ?string $model = SeoClientManagerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'SEO Client Manager';

    protected static ?string $modelLabel = 'SEO Client Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('matter_code')->label('Matter')->required()->maxLength(180),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('hours_logged')->label('Hours')->numeric(),
                Forms\Components\Toggle::make('billable')->label('Billable'),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('matter_code')->label('Matter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('hours_logged')->label('Hours')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('billable')->label('Billable')->boolean(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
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
