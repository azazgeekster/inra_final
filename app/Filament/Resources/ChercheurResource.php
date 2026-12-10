<?php
namespace App\Filament\Resources;
use App\Filament\Resources\ChercheurResource\Pages;
use App\Filament\Resources\ChercheurResource\RelationManagers;
use App\Models\Chercheur;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
class ChercheurResource extends Resource
{
    protected static ?string $model = Chercheur::class;
    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    protected static ?string $navigationGroup = 'People';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('full_name')
                            ->required()
                            ->maxLength(45),
                        Forms\Components\Select::make('fonction')
                            ->options([
                                'technicien' => 'Technicien',
                                'chercheur' => 'Chercheur',
                                'administrateur' => 'Administrateur',
                            ])
                            ->required(),
                        Forms\Components\Select::make('typeChercheur')
                            ->options([
                                'inra' => 'Inra',
                                'partenaire' => 'Partenaire',
                            ])
                            ->required(),
                        Forms\Components\FileUpload::make('cv')->disk('public')->acceptedFileTypes(['application/pdf'])
                            ->required(),
                        Forms\Components\FileUpload::make('photo')->disk('public')->image(),
                    ])
                ])
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fonction')
                    ->searchable(),
                Tables\Columns\TextColumn::make('typeChercheur')
                    ->searchable(),
                Tables\Columns\TextColumn::make('cv')
                    ->label('CV')
                    ->formatStateUsing(fn ($state) => $state ? 'View CV' : 'No CV')
                    ->url(fn ($record) => $record->cv ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->cv) : null)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-document-text'),
                Tables\Columns\ImageColumn::make('photo')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable(),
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
            'index' => Pages\ListChercheurs::route('/'),
            'create' => Pages\CreateChercheur::route('/create'),
            'edit' => Pages\EditChercheur::route('/{record}/edit'),
        ];
    }
}