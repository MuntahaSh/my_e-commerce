<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use App\Models\Product;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([  // group
                    Section::make('Product Information')->schema([ //section 2
                        TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur:true)
                        ->afterStateUpdated(function ($state ,callable $set){
                            $set ('slug', Str::slug($state));
                        }
                        ),


                        TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->disabled()
                        ->dehydrated()  // to make value of slug enterd inside database according to it valeue which disabled
                        //to allaw database to enterd value inside it according to it disabled
                        ->unique(Product::class,'slug',ignoreRecord:true),  // make it unique in product table and ignor when edit product


                        MarkdownEditor::make('description')
                        ->columnSpanFull()
                        ->fileAttachmentsDirectory('products')


                    ])->columns(2),  // end section 1

                    Section::make('Images')->schema([   // section 2
                        FileUpload::make('images')
                        ->multiple() // to make multiple upload
                        ->directory('products')
                        ->maxFiles(5)
                        ->reorderable() // make me to re order the image which one or which last
                    ])// end section 2

                    ])->columnSpan(2), /// end group


                    Group::make()->schema([   //group 2
                        Section::make('Price')->schema([   //section 3
                            TextInput::make('price')
                            ->required()
                            ->prefix('ILS')
                        ]), // end section 3

                        Section::make('Association')->schema([  //section 4
                            Select::make('category_id')
                            ->required()
                            ->searchable()
                            ->preload()   //load of the category in the DB
                            ->relationship('category','name'),   // the Product Model have category relationship ==> this is used here


                            Select::make('brand_id')
                            ->required()
                            ->searchable()
                            ->preload()   //load of the brand in the DB
                            ->relationship('brand','name')  ,   // the Product Model have brand relationship ==> this is used here
                        ]), // end section 4

                        Section::make('Status')->schema([   //section 5
                            Toggle::make('in_stock')
                            ->required()
                            ->default(true),


                            Toggle::make('is_active')
                            ->required()
                            ->default(true),

                            Toggle::make('is_featured')
                            ->required(),

                            Toggle::make('on_sale')
                            ->required()

                        ]) //section 5


                    ])->columnSpan(1)    //end group 2


                //
            ])->columns(3);
    }
}
