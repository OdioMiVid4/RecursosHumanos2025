<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContratoResource\Pages;
use App\Filament\Resources\ContratoResource\RelationManagers;
use App\Models\Contrato;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContratoResource extends Resource
{
    protected static ?string $model = Contrato::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Recursos Humanos';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_empleado')
                    ->label('Empleado')
                    ->relationship('empleado', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('id_cargo')
                    ->label('Cargo')
                    ->relationship('cargo', 'nombre')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\DatePicker::make('fecha_inicio')
                    ->label('Fecha de Inicio')
                    ->required(),

                Forms\Components\DatePicker::make('fecha_final')
                    ->label('Fecha Final')
                    ->required(),

                Forms\Components\TextInput::make('sueldo')
                    ->label('Sueldo')
                    ->numeric()
                    ->prefix('S/')
                    ->required(),

                Forms\Components\TextInput::make('tipo_contrato')
                    ->label('Tipo de Contrato')
                    ->placeholder('Ej: Tiempo completo, Parcial, Prácticas')
                    ->required(),
            ]);
    }



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_contrato')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('empleado.nombre')->label('Empleado')->searchable(),
                Tables\Columns\TextColumn::make('cargo.nombre')->label('Cargo'),
                Tables\Columns\TextColumn::make('tipo_contrato')->label('Tipo')->searchable(),
                Tables\Columns\TextColumn::make('fecha_inicio')->label('Inicio')->date(),
                Tables\Columns\TextColumn::make('fecha_final')->label('Final')->date(),
                Tables\Columns\TextColumn::make('sueldo')->label('Sueldo')->money('PEN', true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListContratos::route('/'),
            'create' => Pages\CreateContrato::route('/create'),
            'edit' => Pages\EditContrato::route('/{record}/edit'),
        ];
    }
}
