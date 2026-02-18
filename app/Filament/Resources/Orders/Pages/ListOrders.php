<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Widgets\OrderStats;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
// to display the widjet over table


    protected function getHeaderWidgets(): array
    {
        return [
            OrderStats::class
        ];
    }

// to display the wedget in footer
    protected function getFooterWidgets(): array
    {
        return [
            OrderStats::class
        ];
    }
// hoe to make tabs
        public function getTabs(): array
    {
        return [
            null => Tab::make('All'),
            'new'=>Tab::make()->query(fn ($query)=>$query->where('status','new')),
            'processing'=>Tab::make()->query(fn ($query)=>$query->where('status','processing')),
            'shipped'=>Tab::make()->query(fn ($query)=>$query->where('status','shipped')),
            'delivered'=>Tab::make()->query(fn ($query)=>$query->where('status','delivered')),
            'canceled'=>Tab::make()->query(fn ($query)=>$query->where('status','canceled')),

                ];
    }






}
