<?php


//php artisan make:filament-relation-manager OrderResource address street_address

// handel the file to match the data input and data coloum as address model
namespace App\Filament\Resources\Orders\RelationManagers;

use App\Models\Order;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use function Laravel\Prompts\textarea;

class AddressRelationManager extends RelationManager
{
    protected static string $relationship = 'address';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('first_name')
                    ->required()
                    ->maxLength(255),


                TextInput::make('last_name')
                    ->required()
                    ->maxLength(255),



                TextInput::make('phone')
                    ->required()
                    ->tel()
                    ->maxLength(255),


                TextInput::make('city')
                    ->required()
                    ->maxLength(255),



                TextInput::make('state')
                    ->required()
                    ->maxLength(255),



                TextInput::make('zip_code')
                    ->required()
                    ->maxLength(255),


                Textarea::make('street_address')
                    ->required()
                    ->columnSpanFull()
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('street_address')
            ->columns([

                TextColumn::make('full_name')
                ->label('Full Name')
                    ->searchable(),


                TextColumn::make('phone'),


                TextColumn::make('city'),

                TextColumn::make('state'),

                TextColumn::make('zip_code'),



                TextColumn::make('street_address')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([

// to make customer put the address only one time
                CreateAction::make()
                ->visible(fn () => $this->getOwnerRecord()->address === null),
// $this->getOwnerRecord()== >“Get the address related to this order”


            ])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
