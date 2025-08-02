<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaxResource\Pages;
use App\Filament\Resources\TaxResource\RelationManagers;
use App\Models\Tax;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TaxResource extends Resource
{
    protected static ?string $model = Tax::class;

    protected static ?string $navigationLabel = 'Fiscal';

    public static function getPluralLabel(): string
    {
        return 'Registros fiscais'; // Título no plural
    }

    #[\Override]
    public static function getModelLabel(): string
    {
        return __('Registro Fiscal');
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form

    {
        return $form
            ->schema([
 Forms\Components\Select::make('user_id')->relationship('user','name')->required()->label('Usuário'),
 Forms\Components\Select::make('company_id')->relationship('company','name')->required()->label('Empresa'),
            Forms\Components\TextInput::make('type_tax')->label('Tipo de Imposto')->required(),
            Forms\Components\TextInput::make('tax_name')->label('Nome do Imposto')->required(),
            Forms\Components\TextInput::make('value')->numeric()->required(),
            Forms\Components\DatePicker::make('due_date')->required(),
            Forms\Components\DatePicker::make('competence_month')->label('Competência')->required(),
            Forms\Components\Select::make('status')
                ->options([
                'pending' => 'Pendente',
                'paid'    => 'Pago',
                // ...
             ])->required(),
      ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\TextColumn::make('user.name')->label('Usuário'),
            Tables\Columns\TextColumn::make('company.name')->label('Empresa'),
            Tables\Columns\TextColumn::make('type_tax')->label('Tipo'),
            Tables\Columns\TextColumn::make('tax_name')->label('Descrição'),
            Tables\Columns\TextColumn::make('value')->money('BRL'),
            Tables\Columns\TextColumn::make('due_date')->date(),
            Tables\Columns\TextColumn::make('status')->label('Status'),
          ])
          ->filters([
            //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTaxes::route('/'),
            'create' => Pages\CreateTax::route('/create'),
            'edit' => Pages\EditTax::route('/{record}/edit'),
        ];
    }
}
