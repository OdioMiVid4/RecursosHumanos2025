<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmpleadoResource\Pages;
use App\Filament\Resources\EmpleadoResource\RelationManagers;
use App\Models\Empleado;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EmpleadoResource extends Resource
{
    protected static ?string $model = Empleado::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Recursos Humanos';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nro_documento')
                    ->label('N° Documento')
                    ->required()
                    ->maxLength(15),

                Forms\Components\TextInput::make('nombre')
                    ->label('Nombre')
                    ->required(),

                Forms\Components\TextInput::make('apellido')
                    ->label('Apellido')
                    ->required(),

                Forms\Components\Select::make('id_tipo_documento')
                    ->label('Tipo de Documento')
                    ->relationship('tipoDocumento', 'tipo')
                    ->required(),

                Forms\Components\Select::make('id_genero')
                    ->label('Género')
                    ->relationship('genero', 'genero')
                    ->required(),

                Forms\Components\DatePicker::make('fecha_nacimiento')
                    ->label('Fecha de Nacimiento')
                    ->required(),

                Forms\Components\TextInput::make('correo')
                    ->label('Correo')
                    ->email()
                    ->required(),

                Forms\Components\TextInput::make('telefono')
                    ->label('Teléfono')
                    ->maxLength(15),

                Forms\Components\TextInput::make('direccion')
                    ->label('Dirección'),

                Forms\Components\Textarea::make('observaciones')
                    ->label('Observaciones')
                    ->rows(3),

                Forms\Components\Toggle::make('estado')
                    ->label('Activo')
                    ->default(true),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_empleado')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('nro_documento')->label('Documento')->searchable(),
                Tables\Columns\TextColumn::make('nombre')->label('Nombre')->searchable(),
                Tables\Columns\TextColumn::make('apellido')->label('Apellido')->searchable(),
                Tables\Columns\TextColumn::make('tipoDocumento.tipo')->label('Tipo Doc'),
                Tables\Columns\TextColumn::make('genero.genero')->label('Género'),
                Tables\Columns\IconColumn::make('estado')->boolean()->label('Activo'),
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
            'index' => Pages\ListEmpleados::route('/'),
            'create' => Pages\CreateEmpleado::route('/create'),
            'edit' => Pages\EditEmpleado::route('/{record}/edit'),
        ];
    }
}
