<?php
namespace App\Filament\Resources;
use App\Filament\Resources\RapportResource\Pages;
use App\Filament\Resources\RapportResource\RelationManagers;
use App\Models\Rapport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
class RapportResource extends Resource
{
    protected static ?string $model = Rapport::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';
    protected static ?string $navigationGroup = 'Outputs';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(70),
                        Forms\Components\Select::make('type_rapport')
                            ->options([
                                'semestriel' => 'Semestriel',
                                'annuel' => 'Annuel',
                            ])
                            ->required(),
                        Forms\Components\Select::make('axe')
                            ->options(\App\Models\Axe::all()->mapWithKeys(function ($axe) {
                                return [$axe->numero_axe => $axe->numero_axe . ' - ' . $axe->titre_axe];
                            }))
                            ->searchable()
                            ->required(),
                        Forms\Components\DatePicker::make('date')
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
                Tables\Columns\TextColumn::make('type_rapport')
                    ->searchable(),
                Tables\Columns\TextColumn::make('axe')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('fichier')
                    ->label('File')
                    ->formatStateUsing(fn ($state) => $state ? 'View File' : 'No File')
                    ->url(fn ($record) => $record->fichier ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->fichier) : null)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-document-text')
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
            'index' => Pages\ListRapports::route('/'),
            'create' => Pages\CreateRapport::route('/create'),
            'edit' => Pages\EditRapport::route('/{record}/edit'),
        ];
    }
}