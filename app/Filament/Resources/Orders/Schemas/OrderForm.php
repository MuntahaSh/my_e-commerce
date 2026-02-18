<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\OrderItem;
use App\Models\Product;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Number;
use Illuminate\Support\Str;
use Livewire\Attributes\Reactive;
use PhpParser\Node\Stmt\Foreach_;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()->schema([
                    Section::make('Order Information')->schema([
                        Select::make('user_id')->label('Customer')
                        ->relationship('user','name')
                        ->searchable()
                        ->required()
                        ->preload(),


                        Select::make('payment_method')
                        ->options([
                            'stripe'=>'Stripe' ,  // this{Stripe}=>appear in dropdown  , and this {stripe}==>store in database
                            'cod'=>'Cash on Delivery'
                        ])
                        ->required(),



                        Select::make('payment_status')
                        ->options([
                            'pending'=>'Pending',
                            'paid'=>'Paid',
                            'failed'=>'Failed'
                        ])
                        ->default('Pending')
                        ->required(),


                        ToggleButtons::make('status')
                        ->options([
                            'new'=>'New',
                            'processing'=>'Processing',
                            'shipped'=>'Shipped',
                            'delivered'=>'Delivered',
                            'canceled'=>'Cancelled'
                        ])->inline()
                        ->default('new')
                        ->required()
                        ->colors([
                            'new'=>'info',
                            'processing'=>'warning',
                            'shipped'=>'success',
                            'delivered'=>'success',
                            'canceled'=>'danger'
                        ])
                        ->icons([

                            'new'=>'heroicon-m-sparkles',
                            'processing'=>'heroicon-m-arrow-path',
                            'shipped'=>'heroicon-m-truck',
                            'delivered'=>'heroicon-m-check-badge',
                            'canceled'=>'heroicon-m-x-circle'
                        ]),


                        Select::make('currency')->options([
                            'usd'=>'USD',
                            'ils'=>'ILS',
                            'eur'=>'EUR',
                            'jd'=>'JD',
                        ])->default('ILS')->required(),



                        Select::make('shipping_method')
                        ->options([
                            'fedex'=>'FedEx',
                            'ups'=>'UPS',
                            'dhl'=>'DHL',
                            'usps'=>'USPS'
                        ]),


                        Textarea::make('notes')
                        ->columnSpanFull(),


                    ])->columns(2),// end section 1




                    Section::make('Order Items')->schema([
                        Repeater::make('items')  //items==> this is the relation inside order model
                        ->relationship()
                        ->schema([

                            Select::make('product_id')
                            ->relationship('product','name')   //product ==> this is the relation inside orderItem model
                            ->searchable()
                            ->preload()
                            ->required()
                            ->distinct()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->columnSpan(4)
                            // to make unit amount appar when choose product
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $product = Product::find($state);
                                $set('unite_amount', $product ? $product->price : 0);

                            })
                            ->afterStateUpdated(function ($state, callable $set) {
                                $product = Product::find($state);

                                $set('total_amount', $product ? $product->price : 0);

                            })
                            ->afterStateUpdated(function ($state, callable $set) {
                                $product = Product::find($state);
                                $set('quantity', $product ? 1 : 1);
                            })

                            ,



                            TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1)
                            ->reactive()
                            ->columnSpan(2)
                            ->live(onBlur:true) // to make total_amount re write of quantity >1
                            // to make total amount appar when change quantity
                            ->afterStateUpdated(function ($state, callable $set, $get) {

                                $set('total_amount', $state * $get('unite_amount'));

                            })

                            ,


                            TextInput::make('unite_amount')
                            ->numeric()
                            ->required()
                            ->disabled()
                            ->columnSpan(3)
                            ->dehydrated() // this to make value inserted inside database


                            ,



                            TextInput::make('total_amount')
                            ->numeric()
                            ->required()
                            ->columnSpan(3)
                            ->disabled()
                            ->dehydrated(),// this to make value inserted inside database


                            ])->columns(12),


                            Placeholder::make('grand_total_placeholder')
                            ->label('Grand Total')
                            ->content(function(Get $get,Set $set){
                                $total=0;
                                if (!$repeaters=$get('items')){
                                    return $total;
                                }foreach($repeaters as $key =>$repeaters){
                                    $total += $get("items.{$key}.total_amount");

                                }
                                $set ('grand_total',$total);
                                return Number::currency($total,'ILS');  // to put it as mony and number structure

                                }),

                                Hidden::make('grand_total') //insert grand total inside grand total column inside order table
                                ->default(0) // there is no value then store 0




                    ])

                ])->columnSpanFull()// end group



                //
            ]);
    }
}
