<?php
namespace App\Filament\Resources;
use App\Filament\Resources\FicheTechniqueResource\Pages;
use App\Filament\Resources\FicheTechniqueResource\RelationManagers;
use App\Models\FicheTechnique;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
class FicheTechniqueResource extends Resource
{
    protected static ?string $model = FicheTechnique::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'Outputs';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(100),
                                                Forms\Components\Select::make('axe')
                            ->options(\App\Models\Axe::all()->mapWithKeys(function ($axe) {
                                return [$axe->numero_axe => $axe->numero_axe . ' - ' . $axe->titre_axe];
                            }))
                            ->searchable()
                            ->required(),
                        Forms\Components\FileUpload::make('image')->disk('public')
                            ->image()
                            ->required(),
                        Forms\Components\FileUpload::make('fichier')->disk('public')
                            ->required(),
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
                Tables\Columns\ImageColumn::make('image')->disk('public'),
                Tables\Columns\TextColumn::make('fichier')
                    ->label('File')
                    ->formatStateUsing(fn ($state) => $state ? 'View File' : 'No File')
                    ->url(fn ($record) => $record->fichier ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->fichier) : null)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-document-text')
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
            'index' => Pages\ListFicheTechniques::route('/'),
            'create' => Pages\CreateFicheTechnique::route('/create'),
            'edit' => Pages\EditFicheTechnique::route('/{record}/edit'),
        ];
    }
}