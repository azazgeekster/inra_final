<?php
namespace App\Filament\Resources;
use App\Filament\Resources\ThesardResource\Pages;
use App\Filament\Resources\ThesardResource\RelationManagers;
use App\Models\Thesard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
class ThesardResource extends Resource
{
    protected static ?string $model = Thesard::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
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
                        Forms\Components\TextInput::make('titre')
                            ->required()
                            ->maxLength(100),
                                                Forms\Components\Select::make('axe')
                            ->options(\App\Models\Axe::all()->mapWithKeys(function ($axe) {
                                return [$axe->numero_axe => $axe->numero_axe . ' - ' . $axe->titre_axe];
                            }))
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->options([
                                'doctorant' => 'Doctorant',
                                'pfe' => 'PFE',
                            ])
                            ->required(),
                        Forms\Components\FileUpload::make('photo')->disk('public')->image(),
                        Forms\Components\FileUpload::make('fichier')->disk('public'),
                        Forms\Components\DatePicker::make('soutenu_le'),
                    ])
                ])
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('titre')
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
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('photo')
                    ->searchable(),
                Tables\Columns\TextColumn::make('fichier')
                    ->label('File')
                    ->formatStateUsing(fn ($state) => $state ? 'View File' : 'No File')
                    ->url(fn ($record) => $record->fichier ? \Illuminate\Support\Facades\Storage::disk('public')->url($record->fichier) : null)
                    ->openUrlInNewTab()
                    ->icon('heroicon-o-document-text')
                    ->searchable(),
                Tables\Columns\TextColumn::make('soutenu_le')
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
            'index' => Pages\ListThesards::route('/'),
            'create' => Pages\CreateThesard::route('/create'),
            'edit' => Pages\EditThesard::route('/{record}/edit'),
        ];
    }
}