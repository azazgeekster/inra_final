<?php
namespace App\Filament\Resources;
use App\Filament\Resources\PublicationResource\Pages;
use App\Filament\Resources\PublicationResource\RelationManagers;
use App\Models\Publication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
class PublicationResource extends Resource
{
    protected static ?string $model = Publication::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationGroup = 'Outputs';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('auteur')
                            ->required()
                            ->maxLength(30),
                        Forms\Components\TextInput::make('lien')
                            ->maxLength(255),
                        Forms\Components\Select::make('axe')
                            ->options(\App\Models\Axe::all()->mapWithKeys(function ($axe) {
                                return [$axe->numero_axe => $axe->numero_axe . ' - ' . $axe->titre_axe];
                            }))
                            ->searchable()
                            ->required(),
                        Forms\Components\FileUpload::make('fichier')->disk('public')
                            ->required()
                            ->columnSpanFull(),
                    ])
                ])
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('auteur')
                    ->searchable(),
                Tables\Columns\TextColumn::make('fichier')
                    ->label('File')
                    ->formatStateUsing(fn ($state) => $state ? 'View File' : 'No File')
                    ->url(fn ($record) => $record->fichier ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->fichier) : null)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-document-text')
                    ->searchable(),
                Tables\Columns\TextColumn::make('lien')
                    ->searchable(),
                Tables\Columns\TextColumn::make('axe')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListPublications::route('/'),
            'create' => Pages\CreatePublication::route('/create'),
            'edit' => Pages\EditPublication::route('/{record}/edit'),
        ];
    }
}