<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GeneroResource\Pages;
use App\Filament\Resources\GeneroResource\RelationManagers;
use App\Models\Genero;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class GeneroResource extends Resource
{
    protected static ?string $model = Genero::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Recursos Humanos';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('genero')
                    ->label('Género')
                    ->required()
                    ->maxLength(45),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_genero')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('genero')->label('Género')->searchable(),
                Tables\Columns\TextColumn::make('created_at')->label('Creado')->dateTime(),
                Tables\Columns\TextColumn::make('updated_at')->label('Actualizado')->dateTime(),

            ])
            ->filters([])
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
            'index' => Pages\ListGeneros::route('/'),
            'create' => Pages\CreateGenero::route('/create'),
            'edit' => Pages\EditGenero::route('/{record}/edit'),
        ];
    }
}
