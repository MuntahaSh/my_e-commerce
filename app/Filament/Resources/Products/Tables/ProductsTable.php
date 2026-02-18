<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Group;
use Filament\Support\View\Components\IconButtonComponent;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->searchable(),

                TextColumn::make('category.name')  // ==> category.name ==>according to category relationship inside Product model
                ->sortable(),

                TextColumn::make('brand.name')  // ==> brand.name ==>according to brand relationship inside Product model
                ->sortable(),

                TextColumn::make('price')
                ->sortable()
                ->money('ILS'),


                IconColumn::make('is_featured')
                ->boolean(),

                IconColumn::make('is_active')
                ->boolean(),

                IconColumn::make('in_stock')
                ->boolean(),

                IconColumn::make('on_sale')
                ->boolean(),

                TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault:true),


                 TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault:true),







                //



            ])
            ->filters([  // i put filters according to relashionship inside Product model

                SelectFilter::make('category')
                ->relationship('category','name'),

                SelectFilter::make('brand')
                ->relationship('brand','name'),
                //
            ])
            ->recordActions([
            ActionGroup::make([
                                    ViewAction::make(),

                    EditAction::make(),
                    DeleteAction::make()
            ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
