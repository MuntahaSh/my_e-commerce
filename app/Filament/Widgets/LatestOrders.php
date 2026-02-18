<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LatestOrders extends TableWidget
{
// this to make the widget(latestOrser) for full screen not behibd welcome admin
    protected int | string | array  $columnSpan = 'full';

    // this to make widget latest order the scond of the order stats
    protected static ?int $sort=2;


    public function table(Table $table): Table
    {
        return $table
            ->query(OrderResource::getEloquentQuery())
            ->defaultPaginationPageOption(5)  // by default display 5 record in single page
            ->defaultSort('created_at','desc')  //latest order
            ->columns([
                //copied from OrdersRelationManager
                TextColumn::make('id')
                ->label('Order ID')
                ->searchable(),

                TextColumn::make('user.name')
                ->label('Customer Name')
                ->searchable(),


                TextColumn::make('grand_total')
                ->money('ILS')
                ->sortable(),





                TextColumn::make('status')
                ->badge()  // this to make it as choiced
                ->color(fn(String $state):string =>match($state){
                            'new'=>'info',
                            'processing'=>'warning',
                            'shipped'=>'success',
                            'delivered'=>'success',
                            'canceled'=>'danger'

                })
                ->icon(fn(string $state):string=>match($state){
                            'new'=>'heroicon-m-sparkles',
                            'processing'=>'heroicon-m-arrow-path',
                            'shipped'=>'heroicon-m-truck',
                            'delivered'=>'heroicon-m-check-badge',
                            'canceled'=>'heroicon-m-x-circle'

                })
                ->sortable(),



                TextColumn::make('payment_method')
                ->sortable()
                ->searchable(),



                TextColumn::make('payment_status')
                ->sortable()
                ->searchable()
                ->badge(),

                TextColumn::make('created_at')
                ->label('Date Order')
                ->dateTime()
                ->sortable()
                ->searchable(),



            ])
            ->filters([

            ])
            ->headerActions([

            ])
            ->recordActions([
                //make custom action to make view for detailes
                Action::make('View Order')
                ->url(fn(Order $record):string =>OrderResource::getUrl('view',['record'=>$record]))
                ->color('info')
                ->icon('heroicon-o-eye'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
