<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TrackResource\Pages;
use App\Filament\Resources\TrackResource\RelationManagers;
use App\Models\Track;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TrackResource extends Resource
{
    protected static ?string $model = Track::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title'),
                Forms\Components\Select::make('artist_id')
                    ->label('Artist')
                    ->options(\App\Models\User::role('artist')->pluck('name', 'id')->toArray()),
                Forms\Components\FileUpload::make('audio_path')
                    ->label('Track file')
                    ->acceptedFileTypes(['audio/mpeg'])
                    ->directory('tracks')
                    ->visibility('public')
                    ->maxSize(10240),
                // Forms\Components\TextInput::make('slug')
                //     ->disabled(),
                Forms\Components\Select::make('genre_id')
                    ->label('Genre')
                    ->options(\App\Models\Category::all()->pluck('name', 'id')->toArray()),
                Forms\Components\FileUpload::make('cover_path')
                    // ->image()
                    ->label('Track photo')
                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTracks::route('/'),
            'create' => Pages\CreateTrack::route('/create'),
            'edit' => Pages\EditTrack::route('/{record}/edit'),
        ];
    }
}
