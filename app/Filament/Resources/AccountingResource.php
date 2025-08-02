<?php

namespace App\Filament\Resources;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Column;
use Filament\Forms\Components\Field;
use App\Filament\Resources\AccountingResource\Pages;
use App\Filament\Resources\AccountingResource\RelationManagers;
use App\Models\Accounting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AccountingResource extends Resource
{
    protected static ?string $model = Accounting::class;

    protected static ?string $navigationLabel = 'Contábil';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    #[\Override]
    public static function getModelLabel(): string
    {
        return __('Contábilidade');
    }

    public static function getPluralLabel(): string
    {
        return 'Registros Contábeis'; // Título no plural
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
 ->default('Sem usuário')
 ->sortable(),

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
            'index' => Pages\ListAccountings::route('/'),
            'create' => Pages\CreateAccounting::route('/create'),
            'edit' => Pages\EditAccounting::route('/{record}/edit'),
        ];
    }
}