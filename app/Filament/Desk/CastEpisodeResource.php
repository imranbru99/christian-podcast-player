<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CastEpisodeResource\Pages;
use App\Models\CastEpisode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CastEpisodeResource extends Resource
{
    protected static ?string $model = CastEpisode::class;

    protected static ?string $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $navigationLabel = 'Episodes';

    protected static ?string $modelLabel = 'Christian Podcast Player';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('episode_title')->label('Episode')->required()->maxLength(180),
                Forms\Components\TextInput::make('speaker_name')->label('Speaker')->required()->maxLength(180),
                Forms\Components\DatePicker::make('heard_on')->label('Heard'),
                Forms\Components\TextInput::make('scripture')->label('Scripture')->required()->maxLength(180),
                Forms\Components\TextInput::make('paused_at')->label('Paused minute')->numeric(),
                Forms\Components\Toggle::make('finished')->label('Finished'),
                Forms\Components\Textarea::make('takeaway')->label('Takeaway')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('episode_title')->label('Episode')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('speaker_name')->label('Speaker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('heard_on')->label('Heard')->date()->sortable(),
                Tables\Columns\TextColumn::make('scripture')->label('Scripture')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('paused_at')->label('Paused minute')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('finished')->label('Finished')->boolean(),
                Tables\Columns\TextColumn::make('takeaway')->label('Takeaway')->limit(40)->toggleable(),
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
