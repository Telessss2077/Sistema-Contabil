<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinancialResource\Pages;
use App\Filament\Resources\FinancialResource\RelationManagers;
use App\Models\Financial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FinancialResource extends Resource
{
    protected static ?string $model = Financial::class;

    protected static ?string $navigationLabel = 'Financeiro';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getPluralLabel(): string
    {
        return 'Registro Financeiro'; // Título no plural
    }

    #[\Override]
    public static function getModelLabel(): string
    {
        return __('Financeiro');
    }


    
    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->label('Usuário')
                ->required(),

            Forms\Components\Select::make('company_id')
                ->relationship('company', 'name')
                ->label('Empresa')
                ->required(),

            Forms\Components\TextInput::make('type')
                ->label('Tipo')
                ->required(),

            Forms\Components\TextInput::make('description')
                ->label('Descrição')
                ->required(),

            Forms\Components\TextInput::make('value')
                ->label('Valor')
                ->numeric()
                ->required(),

            Forms\Components\DatePicker::make('date')
                ->label('Data')
                ->required(),

            Forms\Components\DatePicker::make('competence_month')
                ->label('Competência')
                ->required(),
        ]);
}


public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('user.name')
                ->label('Usuário')
                ->default('Sem usuário'),

            TextColumn::make('company.name')
                ->label('Empresa'),

            TextColumn::make('type')
                ->label('Tipo'),

            TextColumn::make('description')
                ->label('Descrição'),

            TextColumn::make('value')
                ->label('Valor')
                ->money('BRL'),

            TextColumn::make('date')
                ->label('Data')
                ->date(),

            TextColumn::make('competence_month')
                ->label('Competência')
                ->date(),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFinancials::route('/'),
            'create' => Pages\CreateFinancial::route('/create'),
            'edit' => Pages\EditFinancial::route('/{record}/edit'),
        ];
    }
}
