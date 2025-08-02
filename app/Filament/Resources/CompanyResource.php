<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanyResource\Pages;
use App\Filament\Resources\CompanyResource\RelationManagers;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CompanyResource extends Resource
{

    protected static ?string $navigationLabel = 'Empresas';

    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getPluralLabel(): string
    {
        return 'Empresas'; // Título no plural
    }

    #[\Override]
    public static function getModelLabel(): string
    {
        return __('Empresa');
    }

public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nome')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('cnpj')
                ->label('CNPJ')
                ->required()
                ->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('email')
                ->label('E-mail')
                ->email()
                ->nullable(),
            Forms\Components\TextInput::make('phone')
                ->label('Telefone')
                ->nullable(),
            Forms\Components\Textarea::make('address')
                ->label('Endereço')
                ->rows(2)
                ->nullable(),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('name')->label('Nome')->searchable(),
            Tables\Columns\TextColumn::make('cnpj')->label('CNPJ')->searchable(),
            Tables\Columns\TextColumn::make('email')->label('E-mail'),
            Tables\Columns\TextColumn::make('phone')->label('Telefone'),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Criado em')
                ->dateTime(),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
