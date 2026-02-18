<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use app\Models\Brand;
use Illuminate\Support\Str;



use Filament\Schemas\Schema;
use Filament\Tables\Columns\Column;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema

            ->components([
                Section::make([  // section and grid to make name and slug in frame
                    Grid::make()
                    ->schema([
                TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->live(onBlur:true)
                //live()==> there lating to send the name to server then to make system write slug but with
                // live(onBlur:true)==> it make me to write full input name then leave the input to print the string in the slug input
                ->afterStateUpdated(function ($state, callable $set) {
                    $set('slug', Str::slug($state));
                }),

                TextInput::make('slug')
                    ->required()->maxLength(255)->disabled()->dehydrated()
                    ->unique(Brand::class, 'slug', ignoreRecord: true) //ignor when edit category

             ,

            ])->columns(2),

                FileUpload::make('image')
                    ->image()->directory('brands'),
                Toggle::make('is_active')
                    ->required()->default(true),

                ])

                    //to slug able to write when fill name and copy the value of name and put in slug



            ])->columns(1);
    }
}
