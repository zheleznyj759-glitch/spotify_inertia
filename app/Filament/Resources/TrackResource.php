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
use getID3;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;

class TrackResource extends Resource
{
    protected static ?string $model = Track::class;

    protected static ?string $navigationIcon = 'heroicon-o-musical-note';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Group::make([
                    Forms\Components\Section::make('File Information')->columns(1)->schema([
                        Forms\Components\FileUpload::make('cover_path')
                        ->label('Cover image')
                        ->directory('covers')
                        ->visibility('public')
                        ->afterStateUpdated(function (Forms\Set $set, $state, Forms\Get $get) {
                            if (!$state instanceof \Livewire\TemporaryUploadedFile) return;

                            $title = $get('title');
                            if (!$title) return;

                            $extension = $state->getClientOriginalExtension();
                            $safeName = \Str::slug($title) . '.' . $extension;
                            $newPath = 'tracks/' . $safeName;

                            $oldPath = $get('cover_path');
                            if ($oldPath && $oldPath !== $newPath && \Storage::disk('public')->exists($oldPath)) {
                                \Storage::disk('public')->delete($oldPath);
                            }

                            $storedPath = $state->storeAs('covers', $safeName, 'public');

                            $set('cover_path', $storedPath);
                        }),
                        Forms\Components\FileUpload::make('temp_audio_file')
                        ->label('Track file')
                        ->directory('tracks')
                        ->visibility('public')
                        ->required()
                        ->dehydrated(false)
                        ->storeFiles(false)
                        ->afterStateUpdated(function (Forms\Set $set, $state, Forms\Get $get) {
                            if (!$state instanceof TemporaryUploadedFile) return;

                            $title = $get('title');

                            if (!$title) return;

                            $extension = $state->getClientOriginalExtension();
                            $safeName = \Str::slug($title) . '.' . $extension;
                            $newPath = 'tracks/' . $safeName;

                            $oldPath = $get('audio_path');
                            if ($oldPath && $oldPath !== $newPath && \Storage::disk('public')->exists($oldPath)) {
                                \Storage::disk('public')->delete($oldPath);
                            }

                            $storedPath = $state->storeAs('tracks', $safeName, 'public');
                            $filePath = storage_path('app/public/' . $storedPath);

                            if (file_exists($filePath)) {
                                
                                $getID3 = new \getID3;
                                $info = $getID3->analyze($filePath);
                                $set('audio_path', $storedPath);
                                $set('file_name', $safeName);
                                $set('file_type', $info['fileformat']);
                                $set('slug', \Str::slug($title) ?? null);
                                $set('codec_name', $info['audio']['dataformat'] ?? null);
                                $set('bit_rate', $info['audio']['bitrate'] ?? null);
                                $set('sample_rate', $info['audio']['sample_rate'] ?? null);
                                $set('duration', $info['playtime_seconds'] ?? null);
                            }
                        }),
                    ]),
                ])->columnSpan(['lg' => 2]),
                Forms\Components\Group::make([
                    Forms\Components\Section::make('General Information')->columns(1)->schema([
                        Forms\Components\TextInput::make('title'),
                        Forms\Components\Select::make('artist_id')
                            ->label('Artist')
                            ->options(\App\Models\User::role('artist')->pluck('name', 'id')->toArray()),
                        Forms\Components\Select::make('genre_id')
                            ->label('Genre')
                            ->options(\App\Models\Category::all()->pluck('name', 'id')->toArray()),
                    ]),
                ])->columnSpan(['lg' => 1]),
                Forms\Components\Section::make('Other Information')->columns(2)->schema([
                Forms\Components\TextInput::make('audio_path')->disabled()->dehydrated(),
                        Forms\Components\TextInput::make('file_name')->disabled()->dehydrated(),
                        Forms\Components\TextInput::make('codec_name')->disabled()->dehydrated(),
                        Forms\Components\TextInput::make('bit_rate')->disabled()->dehydrated(),
                        Forms\Components\TextInput::make('sample_rate')->disabled()->dehydrated(),
                        Forms\Components\TextInput::make('duration')->disabled()->dehydrated(),
                        Forms\Components\TextInput::make('slug')->disabled()->dehydrated(),
                        Forms\Components\TextInput::make('file_type')->disabled()->dehydrated(),
                        Forms\Components\Hidden::make('created_by')
                            ->default(fn () => Filament::auth()->user()?->id)
                            ->dehydrated(),
                ])
            ])->columns(['lg' => 3]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('cover_path')
                    ->disk('public')
                    ->getStateUsing(fn ($record) => asset("storage/{$record->cover_path}"))
                    ->circular()
                    ->label('Cover image'),
                Tables\Columns\TextColumn::make('artist.name'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Release date')
                    ->formatStateUsing(fn ($state) => Carbon::parse($state)->format('F d, Y')),
                Tables\Columns\TextColumn::make('genre.name'),
                // Tables\Columns\TextColumn::make('duration')
                // ->formatStateUsing(function (?int $state) {
                //     if (!$state) return '00:00';

                //     $hours = floor($state / 3600);
                //     $minutes = floor(($state % 3600) / 60);
                //     $seconds = $state % 60;

                //     if ($hours > 0) {
                //         return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
                //     }

                //     return sprintf('%02d:%02d', $minutes, $seconds);
                // }),
                Tables\Columns\ViewColumn::make('audio_path')
                    ->label('Audio')
                    ->view('filament.components.audio-player'),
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
